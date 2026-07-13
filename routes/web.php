<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Jobs\RunAutoTaskJob;
use App\Http\Controllers\AttachmentController;
use App\Models\Investment;
use App\Models\Profit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/force-run-profit-now', function() {
    // Manual run can touch many users + spread backfill; default 60s is too low on shared hosts.
    @set_time_limit(900);
    @ini_set('max_execution_time', '900');

    $tz = config('app.timezone', 'Asia/Karachi');
    $dateParam = request()->query('date');
    $strictFill = filter_var(request()->query('strict_fill', false), FILTER_VALIDATE_BOOLEAN);

    if ($dateParam !== null) {
        try {
            $runDate = Carbon::createFromFormat('Y-m-d', $dateParam, $tz)->startOfDay();
        } catch (\Throwable $e) {
            return response(
                'Invalid date format. Use ?date=YYYY-MM-DD, e.g. /force-run-profit-now?date=2026-04-19',
                422
            );
        }
    } else {
        $runDate = Carbon::now($tz)->startOfDay();
    }

    $runDateStr = $runDate->toDateString();

    $profitSvc = app(\App\Services\DailyProfitService::class);
    $profitEligibilityService = app(\App\Services\ProfitEligibilityService::class);
    $hasAdminResumeRules = $profitEligibilityService->whitelistedUserIds() !== []
        || $profitEligibilityService->whitelistedPlanIds() !== [];

    if ($profitSvc->isProfitGenerationStopped($runDate) && !$hasAdminResumeRules) {
        return response(
            'Daily profit generation is paused until 2026-06-01. Normal profit resumes from 1 June 2026.',
            403
        );
    }

    cache()->forget('daily_profit_service_ran_' . $runDateStr);

    $backfillDownlineId = null;
    $backfillInvestId = null;
    $bfUsername = request()->query('username');
    $bfDownlineId = request()->query('downline_user_id');
    $bfInvestId = request()->query('invest_id');
    if ($bfUsername !== null && (string) $bfUsername !== '') {
        $u = User::where('username', (string) $bfUsername)->first();
        if (!$u) {
            return response('Username not found.', 404);
        }
        $backfillDownlineId = $u->id;
    } elseif ($bfDownlineId !== null && $bfDownlineId !== '') {
        $backfillDownlineId = (int) $bfDownlineId;
    }
    if ($bfInvestId !== null && $bfInvestId !== '') {
        $backfillInvestId = (int) $bfInvestId;
    }

    $manualAddedCount = 0;

    // Optional strict date fill (global, no username):
    // For each approved investment, if UTC run-date profit is missing, copy nearest UTC day profit row.
    // IMPORTANT: strict_fill skips service run and only fills missing rows for the requested UTC date.
    if ($strictFill) {
        $targetUtcDate = Carbon::createFromFormat('Y-m-d', $runDateStr, 'UTC')->toDateString();
        $prevUtcDate = Carbon::createFromFormat('Y-m-d', $runDateStr, 'UTC')->subDay()->toDateString();
        $nextUtcDate = Carbon::createFromFormat('Y-m-d', $runDateStr, 'UTC')->addDay()->toDateString();
        $targetInsertUtc = Carbon::createFromFormat('Y-m-d H:i:s', $targetUtcDate . ' 12:00:00', 'UTC');
        $profitEligibilityService = app(\App\Services\ProfitEligibilityService::class);

        Investment::where('status', 'approved')
            ->orderBy('id')
            ->chunkById(500, function ($investments) use (&$manualAddedCount, $targetUtcDate, $prevUtcDate, $nextUtcDate, $targetInsertUtc, $profitEligibilityService) {
                foreach ($investments as $investment) {
                    $user = User::find($investment->user_id);
                    if (!$user || $user->status !== 'active') {
                        continue;
                    }

                    $investType = strtolower(trim((string) $investment->invest_type));
                    $giftEnabled = (bool) ($investment->gift_profit_enabled ?? false);
                    if ($investType !== 'real' && !($investType === 'gift' && $giftEnabled)) {
                        continue;
                    }

                    if (!$profitEligibilityService->isInvestmentEligibleForDailyProfit($investment)) {
                        continue;
                    }

                    if ($profitSvc->isProfitGenerationStopped($runDate) && !$profitEligibilityService->shouldBypassGlobalProfitPause($investment)) {
                        continue;
                    }

                    $hasTargetDateProfit = Profit::where('user_id', $user->id)
                        ->where('invest_id', $investment->id)
                        ->whereDate('created_at', $targetUtcDate)
                        ->exists();

                    if ($hasTargetDateProfit) {
                        continue;
                    }

                    $template = Profit::where('user_id', $user->id)
                        ->where('invest_id', $investment->id)
                        ->whereDate('created_at', $nextUtcDate)
                        ->orderBy('id', 'desc')
                        ->first();

                    if (!$template) {
                        $template = Profit::where('user_id', $user->id)
                            ->where('invest_id', $investment->id)
                            ->whereDate('created_at', $prevUtcDate)
                            ->orderBy('id', 'desc')
                            ->first();
                    }

                    if (!$template) {
                        continue;
                    }

                    Profit::insert([
                        'user_id' => $user->id,
                        'invest_id' => $investment->id,
                        'amount' => $template->amount,
                        'percentage' => $template->percentage,
                        'profit' => $template->profit,
                        'created_at' => $targetInsertUtc,
                        'updated_at' => $targetInsertUtc,
                    ]);

                    $user->increment('profit', (float) $template->profit);
                    $manualAddedCount++;
                }
            });
        $bf = app(\App\Services\DailyProfitService::class)->backfillSpreadIncomeForDate($runDateStr, $backfillDownlineId, $backfillInvestId);

        return 'Done! Strict UTC fill complete for ' . $targetUtcDate . ', cache key cleared, added rows: ' . $manualAddedCount
            . '. Spread backfill: profits_scanned=' . $bf['profits_scanned'] . ', spread_runs=' . $bf['spread_runs']
            . ', errors=' . count($bf['errors']) . '.';
    }

    $profitSvc->run($runDateStr);

    $completedKey = 'daily_profit_completed_' . $runDateStr;
    $profitDayComplete = (bool) Cache::get($completedKey);

    $bf = $profitSvc->backfillSpreadIncomeForDate($runDateStr, $backfillDownlineId, $backfillInvestId);

    return 'Done! DailyProfitService run for ' . $runDateStr . '. profit_day_complete=' . ($profitDayComplete ? 'yes' : 'no')
        . ' (if no, hit this URL again — max 120 users per batch). Spread backfill: profits_scanned=' . $bf['profits_scanned']
        . ', spread_runs=' . $bf['spread_runs'] . ', errors=' . count($bf['errors']) . '. Cache key cleared.';
});

Route::get('/run-auto-task', function () {
    RunAutoTaskJob::dispatch();
    return "AutoTaskApproveService Job dispatched!";
});

// Attachment streaming routes (images stored in DB)
Route::get('/attachment/withdraw/{id}', [AttachmentController::class, 'withdraw'])->name('attachment.withdraw');
Route::get('/attachment/deposit/{id}', [AttachmentController::class, 'deposit'])->name('attachment.deposit');
Route::get('/attachment/investment/{id}', [AttachmentController::class, 'investment'])->name('attachment.investment');
Route::get('/attachment/purchase-card/{id}', [AttachmentController::class, 'purchaseCard'])->name('attachment.purchase-card');
Route::get('/attachment/merchant/{id}', [AttachmentController::class, 'merchant'])->name('attachment.merchant');

Route::get('/', 'FrontController@index')->name('home');
Route::get('/top-withdrawals', 'FrontController@getTopWithdrawals');

Route::get('/leaderboard', 'FrontController@leaderboard');

Route::post('/otp', 'FrontController@sendOtp')->name('sendOtp');
Route::post('/verify-otp', 'FrontController@verifyOtp')->name('verifyOtp');

Route::middleware(['auth'])->group(function () {

    Route::post('/spin', 'FrontController@spin')->name('spin');

});

Route::get('/privacy', 'FrontController@privacy')->name('privacy');
Route::get('/tos', 'FrontController@tos')->name('tos');
Route::get('/merchant-account/terms-and-conditons', 'FrontController@merchant')->name('merchant.tos');
Route::get('/google/login', 'SocialiteController@loginGoogle')->name('google.login');

Route::get('/auth/google/callback', 'SocialiteController@googleRedirect')->name('google.redirect');
Route::get('/verify/email', 'SocialiteController@verifyEmail')->name('verify.email');

Route::get('my-captcha', 'FrontController@myCaptcha')->name('myCaptcha');
Route::post('my-captcha', 'FrontController@myCaptchaPost')->name('myCaptcha.post');
Route::get('refresh_captcha', 'FrontController@refreshCaptcha')->name('refresh_captcha');

Route::middleware(['auth'])->get('/can-watch-task', 'FrontController@canWatchTask')->name('can.watch.task');

Route::get('/dashboard', function () {
    return view('user.earning');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/get-payment-method-details/{id}', 'FrontController@getUserAccount');

Route::prefix('dashboard')->name('user.')->middleware('auth')->namespace('User')->group(function () {

    Route::post('verification-form', 'UserController@verifyAccount')->name('verify.account');

    Route::get('/', 'UserController@dashboard')->name('dashboard');
    Route::get('/promo-banner/{campaignPromo}', 'UserController@promoBanner')->name('promo.banner');

    Route::get('user/data', 'UserController@userData')->name('ajax.data');
    Route::post('/email/verify-otp', 'UserController@emailVerification')->name('email.verify.otp');

    Route::get('/profits', 'UserController@userProfit')->name('daily.profit');
    Route::get('/spread-income', 'UserController@userSpreadIncome')->name('spread.income');
    Route::get('/diamond-plus-levels', 'UserController@diamondPlusLevels')->name('diamond.plus.levels');
    Route::get('/plan-level-unlocks', 'UserController@planLevelUnlocks')->name('plan.level.unlocks');
    Route::get('/level-income', 'UserController@levelIncome')->name('levelincome');
    Route::get('/team-bonus', 'UserController@teamBonus')->name('team.bonus');
    Route::get('/team-bonus/ajax', 'UserController@teamBonusAjax')->name('team.bonus.ajax');
    Route::get('/last-month-profit', 'UserController@lastMonthProfit')->name('last.profit');

    Route::get('/card-purchase', 'UserController@cardPurchase')->name('card.purchase');

    Route::post('/redeem-spin', 'UserController@redeemSpin')->name('redeem.spin');
    Route::post('/redeem-tp', 'UserController@redeemTP')->name('redeem.tp');


    Route::get('back-to-admin-account', 'UserController@userLoginAdmin')->name('login.admin');

    Route::get('/profile', 'UserController@profile')->name('profile');
    Route::get('/profile/add-detail', 'ProfileController@addDetail')->name('profile.detail');
    Route::post('/profile/store/{step}', 'ProfileController@profileStore')->name('profile.store.step');

    Route::post('/change-password', 'UserController@changePassword')->name('change.password');

    Route::get('/watch/{hash}', 'TaskController@watchTask')->name('task.watch');
    Route::post('/task/confirm/{hash}', 'TaskController@taskConfirm')->name('task.confirm');

    Route::get('/reload/captcha', 'UserController@reloadCaptcha')->name('reload.captcha');

    Route::get('/referrals', 'UserController@referrals')->name('referrals');

    Route::get('/purchase-card', 'UserController@cards')->name('cards');
    Route::get('/card/{plan}/upgrade', 'UserController@purchase')->name('plans.upgrade');
    Route::get('/upgrade-card/{plan}', 'UserController@upgradePlan')->name('upgrade.plan');
    Route::post('/purchase-card/{id}', 'UserController@purchasePlan')->name('purchase.plan');
    Route::post('/card/cashback', 'UserController@cardCashback')->name('card.cashback');

    Route::get('/account', 'AccountController@account')->name('account');
    Route::post('/account/store', 'AccountController@accountStore')->name('account.store');
    Route::get('/account/edit/{id}', 'AccountController@accountEdit')->name('account.edit');
    Route::post('/account/update/', 'AccountController@accountUpdate')->name('account.update');

    Route::post('/avatar/update', 'UserController@avatarUpdate')->name('avatar.update');

    Route::post('/pioneer-achiver/store', 'UserController@pioneerAchiver')->name('pioneer.achiver');

    Route::get('/card-deposits', 'DepositController@index')->name('deposits');
    Route::post('/card-deposit/add-new', 'DepositController@addDeposit')->name('add.deposit');
    Route::post('/deposit/return', 'DepositController@depositReturn')->name('deposit.return');

    // Investment Routes
    Route::get('/invest-now', 'InvestmentController@index')->name('investment');
    Route::post('/investment/add-new', 'InvestmentController@addInvestment')->name('add.investment');
    Route::get('/get-plan-amount', 'InvestmentController@getPlanAmount')->name('plan.amount');
    Route::post('/investment/cashback', 'InvestmentController@cashback')->name('investment.cashback');
    Route::get('/iphone-promo-campaign', 'InvestmentController@iphonePromoCampaign')->name('iphone.promo.campaign');
    Route::get('/eid-qurban-promos', 'InvestmentController@eidQurbanPromos')->name('eid.qurban.promos');

    Route::get('/connect-wallet', 'InvestmentController@connectWallet')->name('connect.wallet');
    // Wallet Connection Routes
    Route::post('/wallet-connect/save', 'InvestmentController@saveWalletAddress')->name('wallet.save');
    Route::post('/wallet-connect/clear', 'InvestmentController@clearWalletAddress')->name('wallet.clear');
    // Web3 Payment Route
    Route::post('/investment/web3-payment', 'InvestmentController@processWeb3Payment')->name('investment.web3.payment');

    // Withdraw Routes
    Route::get('/withdrawals', 'WithdrawalController@index')->name('withdrawals');
    Route::post('/withdraw-request', 'WithdrawalController@withdrawRequest')->name('withdraw.request');

    // Wallet Routes
    Route::get('/p2p-wallet', 'WalletController@index')->name('wallet');
    Route::get('/p2p-wallet/revert/{id}', 'WalletController@creditRevert')->name('wallet.revert');

    Route::post('/wallet-transfer', 'WalletController@walletTransfer')->name('wallet.transfer');
    Route::post('/wallet-debit', 'WalletController@walletDebit')->name('wallet.debit');

    // Kyc
    Route::get('/kyc', 'KycController@kyc')->name('kyc');
    Route::post('/kyc/store', 'KycController@store')->name('kyc.store');
    Route::post('/kyc/update/{id}', 'KycController@update')->name('kyc.update');

    Route::get('/referrals/ajax', 'UserController@referralsAjax')->name('referrals.ajax');
    Route::get('/referrals/stats', 'UserController@referralStats')->name('referrals.stats');

    //Merchant 
    Route::get('/convert-to-merchant-account', 'UserController@convertToMerchant')->name('convert.merchant');
    Route::post('/be-merchnat/store', 'UserController@merchantStore')->name('merchant.store');

    Route::get('/merchant', 'MerchantController@dashboard')->name('merchant.dashboard');
    Route::get('/merchant/profile', 'MerchantController@profile')->name('merchant.profile');
    Route::post('/merchant/profile/update', 'MerchantController@profileUpdate')->name('merchant.profile.update');
    Route::get('back-admin-account', 'MerchantController@userLoginAdmin')->name('merchant.login.admin');
    Route::post('/merchant/account/update', 'MerchantController@accountUpdate')->name('merchant.account.update');
    Route::post('merchant/avatar/update', 'MerchantController@avatarUpdate')->name('merchant.avatar.update');
    Route::post('/merchant/change-password', 'MerchantController@changePassword')->name('merchant.change.password');
    Route::get('/merchant/referrals', 'MerchantController@referrals')->name('merchant.referrals');

    // OTP Verification
    Route::post('/otp', 'UserController@sendOtp')->name('sendOtp');
    Route::post('/verify-otp', 'UserController@verifyOtp')->name('verifyOtp');

    Route::get('/rewards', 'UserController@rewards')->name('reward');

    Route::get('/ranks', 'UserController@ranks')->name('ranks');
    Route::get('/rank-rewards', 'UserController@rankRewards')->name('rankRewards');
    Route::get('/rank-salary', 'UserController@ranksSalary')->name('ranksSalary');

    // spin purchase module
    Route::get('/spin-purchase', 'SpinController@create')->name('spin.purchase.form');
    Route::post('/spin-purchase', 'SpinController@store')->name('spin.purchase.store');
});

Route::prefix('admin')->name('admin.')->middleware('auth')->namespace('Admin')->group(function () {
    Route::get('/dashboard', 'UserController@dashboard')->name('dashboard');
    Route::get('/dashboard/data', 'UserController@dashboardData')->name('dashboard.data');
    Route::get('/admin/users/{id}/withdraw-anytime-toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleWithdrawAnytime'])
        ->name('user.withdrawAnytime.toggle');
    Route::post('/user/verify/{id}', 'UserController@verifyUser')->name('user.verify');
    Route::post('/admin/users/{user}/toggle-gift-profit', [App\Http\Controllers\Admin\UserController::class, 'toggleGiftProfit'])
        ->name('users.toggleGiftProfit');
    Route::post('/admin/users/{user}/toggle-gift-withdraw', [App\Http\Controllers\Admin\UserController::class, 'toggleGiftWithdraw'])
        ->name('users.toggleGiftWithdraw');
    Route::get('/testing', 'UserController@testing')->name('testing');
    Route::get('/download/backup', 'UserController@downloadBackup')->name('download.backup');
    Route::post('/update/plan/', 'UserController@updatePlan')->name('update.plan');

    // Manage Gift Cards
    Route::get('/manage-gift-cards', 'UserController@giftCards')->name('gift.cards');
    Route::post('/gift-card/store', 'UserController@giftCardStore')->name('gift.card.store');

    // calculate profit
    Route::post('/calculate-profit', 'UserController@calculateProfit')->name('calculate.profit');

    Route::post('/add-promo', 'UserController@addPromo')->name('add.promo');
    Route::get('/users', 'UserController@users')->name('users');
    Route::get('/edit/role/{id}', 'UserController@editRole')->name('edit.role');
    Route::post('/update/role/{id}', 'UserController@updateRole')->name('update.role');

    Route::get('/activate/card-status/{id}', 'UserController@activateCardStatus')->name('activate.card');
    Route::get('/disable/card-status/{id}', 'UserController@disableCardStatus')->name('disable.card');

    Route::get('/manage-cards', 'UserController@pendingCards')->name('pending.cards');
    Route::get('/approved-cards', 'UserController@approvedCards')->name('approved.cards');
    Route::get('/rejected-cards', 'UserController@rejectedCards')->name('rejected.cards');
    Route::get('/card/approve/{id}', 'UserController@cardApprove')->name('card.approve');
    Route::post('/card/reject', 'UserController@cardReject')->name('card.reject');

    Route::get('/users/ajax', 'UserController@usersAjax')->name('users.ajax');
    Route::post('/change-password', 'UserController@changePassword')->name('change.password');
    Route::post('/user/block', 'UserController@userBlock')->name('user.block');
    Route::get('/user/activate/{id}', 'UserController@userActivate')->name('user.activate');
    Route::get('/kyc/activate/{id}', 'UserController@kycActivate')->name('kyc.activate');

    Route::post('/user/balance/update', 'UserController@balanceUpdate')->name('balance.update');
    // For networker plan
    Route::get('/networker/plan/{id}', 'UserController@networkerPlanActivate')->name('networker.activate');


    Route::get('/user-login/{id}', 'UserController@loginToUserAccount')->name('login.user');
    Route::post('/users/update/parent', 'UserController@changeParent')->name('change.parent');

    Route::get('/roles', 'PermissionController@index')->name('role');
    Route::get('/roles/edit/{id}', 'PermissionController@edit')->name('roles.edit');
    Route::post('/roles/store', 'PermissionController@store')->name('roles.store');
    Route::post('/roles/update/{id}', 'PermissionController@update')->name('roles.update');

    Route::get('/setting', 'SettingController@setting')->name('setting');
    Route::post('/setting/update', 'SettingController@settingUpdate')->name('setting.update');

    Route::get('/tasks', 'TaskController@index')->name('tasks');
    Route::get('/tasks/disable', 'TaskController@disableTasks')->name('tasks.disable');
    Route::get('/tasks/ajax', 'TaskController@tasksAjax')->name('tasks.ajax');
    Route::get('/tasks/disable/ajax', 'TaskController@tasksDisableAjax')->name('tasks.disable.ajax');


    Route::get('/tasks/create', 'TaskController@create')->name('task.create');
    Route::post('/task/store', 'TaskController@store')->name('task.store');
    Route::get('/task/edit/{id}', 'TaskController@edit')->name('task.edit');
    Route::post('/task/update/{id}', 'TaskController@update')->name('task.update');
    Route::get('/task/delete/{id}', 'TaskController@delete')->name('task.delete');
    Route::get('/task/ativate/{id}', 'TaskController@activate')->name('task.activate');
    Route::get('/task/disable/{id}', 'TaskController@disable')->name('task.disable');

    // user Deposits
    Route::get('/manage-deposits', 'DepositController@pendingDeposits')->name('pending.deposits');
    Route::get('/approved-deposits', 'DepositController@approvedDeposits')->name('approved.deposits');
    Route::get('/rejected-deposits', 'DepositController@rejectedDeposits')->name('rejected.deposits');

    Route::get('/deposit/approve/{id}', 'DepositController@depositApprove')->name('deposit.approve');
    Route::post('/deposit/reject', 'DepositController@depositReject')->name('deposit.reject');
    Route::post('/deposit/update/{id}', 'DepositController@depositUpdate')->name('deposit.update');
    Route::get('/deposits/approved/ajax', 'DepositController@ajaxApprovedDeposits')->name('deposits.approved.ajax');

    // Manage Users Investment
    Route::get('/manage-investment', 'InvestmentController@pendingInvestments')->name('pending.investments');
    Route::get('/approved-investment', 'InvestmentController@approvedInvestments')->name('approved.investments');
    Route::get('/rejected-investment', 'InvestmentController@rejectedInvestments')->name('rejected.investments');

    Route::get('/investment/approve/{id}', 'InvestmentController@investApprove')->name('invest.approve');
    Route::post('/investment/reject', 'InvestmentController@investReject')->name('invest.reject');
    Route::post('/investment/update/{id}', 'InvestmentController@investUpdate')->name('invest.update');
    Route::get('/get-plan-amount', 'InvestmentController@getPlanAmount')->name('plan.amount');
    Route::get('/investment/user-promo-lock', 'InvestmentController@userPromoLock')->name('investment.user.promo.lock');
    Route::post('/investment/add-new', 'InvestmentController@addInvestment')->name('add.investment');
    Route::post('/investment/delete-by-date-range', 'InvestmentController@deleteInvestmentsByDateRange')->name('investment.delete.by.date');
    Route::get('/investment/revert/{id}', 'InvestmentController@investRevert')->name('invest.revert');

    Route::get('/investment/gift/{id}', 'InvestmentController@addGiftStatus')->name('invest.gift');
    Route::get('/investment/real/{id}', 'InvestmentController@addRealStatus')->name('invest.real');

    Route::post('/add-profit', 'InvestmentController@addProfit')->name('add.profit');
    Route::post('/profit-resume-whitelist', 'InvestmentController@storeProfitResumeWhitelist')->name('profit.resume.whitelist.store');
    Route::delete('/profit-resume-whitelist/{id}', 'InvestmentController@destroyProfitResumeWhitelist')->name('profit.resume.whitelist.destroy');
    Route::post('/profit-resume-plan-whitelist', 'InvestmentController@storeProfitResumePlanWhitelist')->name('profit.resume.plan.whitelist.store');
    Route::post('/profit-resume-plan-whitelist/run', 'InvestmentController@runProfitForPlan')->name('profit.resume.plan.whitelist.run');
    Route::delete('/profit-resume-plan-whitelist/{id}', 'InvestmentController@destroyProfitResumePlanWhitelist')->name('profit.resume.plan.whitelist.destroy');

    // Manage Users Withdrawals
    Route::get('/withdrawals', 'WithdrawController@index')->name('withdraw');
    Route::get('/withdrawals/approved', 'WithdrawController@approvedWithdraw')->name('withdraw.approved');
    Route::get('/withdrawals/rejected', 'WithdrawController@rejectedWithdraw')->name('withdraw.rejected');
    Route::get('/withdrawals/verified', 'WithdrawController@verifiedWithdraw')->name('withdraw.verified');

    Route::get('/withdrawals/paids', 'WithdrawController@WithdrawPaid')->name('withdraw.paid');

    Route::get('/withdraw/verify{id}', 'WithdrawController@verify')->name('verify.withdraw');
    Route::get('/withdraw/approve{id}', 'WithdrawController@approve')->name('approve.withdraw');
    Route::post('/withdraw/reject', 'WithdrawController@reject')->name('reject.withdraw');
    Route::post('/withdraw/paid', 'WithdrawController@paidWithdraw')->name('paid.withdraw');
    Route::get('/search-account-detail', 'WithdrawController@searchAccountDetail')->name('withdraw.search.account');
    Route::post('/add-withdraw/store', 'WithdrawController@addWithdraw')->name('add.withdraw');
    Route::post('/wallet-transfer', 'WithdrawController@walletTransfer')->name('wallet.transfer');
    Route::post('/reinvest-from-balance', 'WithdrawController@adminReinvestFromBalance')->name('reinvest.from.balance');
    Route::get('/withdrawals/approved/ajax', 'WithdrawController@ajaxApprovedWithdrawals')->name('approved.withdrawals.ajax');
    Route::post('/admin/withdrawal/upload', 'WithdrawController@processWithdrawCsv')->name('withdrawal.upload.process');
    Route::get('/promos', 'WithdrawController@promosPage')->name('promos');
    Route::post('/promos/campaign', 'WithdrawController@storeCampaignPromo')->name('promos.campaign.store');
    Route::post('/promos/campaign/{campaignPromo}/update', 'WithdrawController@updateCampaignPromo')->name('promos.campaign.update');
    Route::post('/promos/campaign/{campaignPromo}/toggle-active', 'WithdrawController@toggleCampaignPromo')->name('promos.campaign.toggle');
    Route::get('/withdrawals/promo-winners', function () {
        return redirect()->route('admin.promos');
    })->name('withdraw.promo.winners');
    Route::post('/withdrawals/promo-winners/apply', 'WithdrawController@applyPromoWinnerWithdraw')->name('withdraw.promo.winners.apply');


    Route::get('/tasks/verification', 'TaskController@taskVerfication')->name('task.verification');
    Route::get('/tasks/verification/approve/{id}', 'TaskController@taskVerficationApprove')->name('task.verification.approve');
    Route::get('/tasks/verification/reject/{id}', 'TaskController@taskVerficationReject')->name('task.verification.reject');

    // Manage Kyc
    Route::get('/kyc', 'KycController@index')->name('kyc');
    Route::get('/kyc/approved', 'KycController@kycApproved')->name('kyc.approved');
    Route::get('/kyc/cancel', 'KycController@kycCancel')->name('kyc.cancel');

    Route::get('/kyc/approve/{id}', 'KycController@approveKyc')->name('approve.kyc');
    Route::post('/kyc/cancel', 'KycController@cancelKyc')->name('cancel.kyc');
    Route::post('/kyc/edit/{id}', 'KycController@editKyc')->name('edit.kyc');

    Route::get('/approved/kyc-list', 'KycController@approvedKycData')->name('approved.kyc.ajax');

    Route::get('/pioneer-achievers', 'UserController@pioneerAchievers')->name('pioneer.achiever');

    // Reports
    Route::get('/reports', 'ReportController@reports')->name('reports');
    Route::post('/download-csv/withdrawal', 'ReportController@downloadWithdrawal')->name('withdrawal.download');
    Route::post('/download-csv/investment', 'ReportController@downloadInvestment')->name('investment.download');
    Route::post('/download-csv/card-deposits', 'ReportController@downloadDeposits')->name('deposits.download');
    Route::post('/download-csv/user', 'ReportController@downloadUserReport')->name('user.report.download');
    Route::post('/download-csv/website-report', 'ReportController@downloadWebsiteReport')->name('website.report.download');
    Route::post('/download-csv/real-profit-withdraw', 'ReportController@downloadRealProfitWithdrawReport')->name('real.profit.withdraw.report.download');
    Route::post('/download-csv/real-investment-recovery', 'ReportController@downloadRealInvestmentRecoveryReport')->name('real.investment.recovery.report.download');
    Route::post('/download-csv/real-deposit-withdraw', 'ReportController@downloadRealDepositWithdrawReport')->name('real.deposit.withdraw.report.download');

    Route::get('/merchant-account', 'MerchantController@merchantAccount')->name('merchant');
    Route::get('/merchant-account/approved', 'MerchantController@approvedMerchant')->name('approved.merchant');
    Route::get('/merchant-account/rejected', 'MerchantController@rejectedMerchant')->name('rejected.merchant');
    Route::get('/merchant-account/approve/{id}', 'MerchantController@merchantApprove')->name('merchant.approve');
    Route::post('/merchant-account/reject', 'MerchantController@merchantReject')->name('merchant.reject');


    // user spins deposit
    Route::get('/pending-spins', 'SpinController@pendingSpins')->name('pending.spins');
    Route::get('/approved-spins', 'SpinController@approvedSpins')->name('approved.spins');
    Route::get('/rejected-spins', 'SpinController@rejectedSpin')->name('rejected.spins');

    Route::get('/spin/approve/{id}', 'SpinController@spinDepositApprove')->name('spin.approve');
    Route::post('/spin/reject', 'SpinController@spinDepositReject')->name('spin.reject');
    Route::post('/spin/update/{id}', 'SpinController@spinDepositUpdate')->name('spin.update');

});

require __DIR__ . '/auth.php';
