<?php

namespace App\Http\Controllers\Admin;

// use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\CreditWallet;
use App\Models\Withdraw;
use App\Models\Account;
use App\Models\CampaignPromo;
use App\Models\InvestPlan;
use App\Models\Task;
use App\Models\Plan;
use App\Models\PurchaseCard;
use App\Models\TaskView;
use App\Models\SpreadIncome;
use App\Models\RankAchievement;
use App\Models\Profit;
use App\Models\LevelBonus;
use App\Export\WithdrawExport;
use App\Services\EidQurbanPromoService;
use Yajra\DataTables\Facades\DataTables;
use Validator;
use Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class WithdrawController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_withdrawals']);
    }
    public function index()
    {
        // Show latest pending withdrawals first
        $pendingWithdraw = Withdraw::with(['accounts', 'User'])
            ->where('status', 'pending')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.withdrawals.pending', get_defined_vars());
    }

    public function approvedWithdraw()
    {
        $withdrawals = Withdraw::with(['accounts', 'User'])->where('status', 'approved')->orderBy('id', 'desc')->get();
        return view('admin.withdrawals.approved', get_defined_vars());
    }

    public function rejectedWithdraw()
    {
        $withdrawals = Withdraw::with(['accounts', 'User'])->where('status', 'cancel')->orderBy('id', 'desc')->get();
        return view('admin.withdrawals.rejected', get_defined_vars());
    }

    public function verifiedWithdraw()
    {
        // Show latest verified withdrawals first
        $withdrawals = Withdraw::with(['accounts', 'User'])
            ->where('status', 'proccess')
            ->orderBy('id', 'desc')
            ->get();
        return view('admin.withdrawals.verified', get_defined_vars());
    }

    public function WithdrawPaid()
    {
        $withdrawals = Withdraw::with(['accounts', 'User'])->where('status', 'paid')->orderBy('id', 'desc')->get();
        return view('admin.withdrawals.paid', get_defined_vars());
    }

    public function verify($id)
    {
        $withdraw = Withdraw::find($id);
        if ($withdraw->status == 'proccess') {
            return redirect()->back()->with('error', 'This Withdraw Already Verified!');
        }
        $withdraw->status = 'proccess';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        // // Notify User
        // NotificationHelper::send(
        //     $withdraw->user_id,
        //     'Withdrawal Verified',
        //     'Your withdrawal request of $' . $withdraw->amount . ' has been verified by admin.',
        //     'bi-check-circle-fill'
        // );

        return redirect()->back()->with('message', 'Withdrawal has been Verified.');
    }

    public function approve($id)
    {
        $withdraw = Withdraw::find($id);
        $user = User::find($withdraw->user_id);
        if ($withdraw->status == 'approved') {
            return redirect()->back()->with('error', 'This Withdraw Already Approved');
        }
        $withdraw->status = 'approved';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        // // Notify User
        // NotificationHelper::send(
        //     $withdraw->user_id,
        //     'Withdrawal Approved',
        //     'Good news! Your withdrawal of $' . $withdraw->amount . ' has been approved.',
        //     'bi-hand-thumbs-up-fill'
        // );

        return redirect()->back()->with('message', 'Withdrawal has been Approved.');
    }

    public function reject(Request $request)
    {
        $withdraw = Withdraw::find($request->id);
        if ($withdraw->status == 'cancel') {
            return redirect()->back()->with('error', 'This Withdraw Already Rejected');
        }
        $withdraw->status = 'cancel';
        $withdraw->admin_feedback = $request->message;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        $user = User::find($withdraw->user_id);
        if ($withdraw->withdraw_method == 'task-earning') {
            $user->balance += $withdraw->amount + $withdraw->charges;
        } elseif ($withdraw->withdraw_method == 'profit-balance') {
            $user->profit += $withdraw->amount + $withdraw->charges;
        } elseif ($withdraw->withdraw_method == 'level-income') {
            $user->level_income += $withdraw->amount + $withdraw->charges;
        }

        $user->update();
        // // Notify User
        // NotificationHelper::send(
        //     $withdraw->user_id,
        //     'Withdrawal Rejected',
        //     'Your withdrawal was rejected. Reason: ' . $request->message,
        //     'bi-x-circle-fill'
        // );
        return redirect()->back()->with('message', 'Withdrawal has been Rejected.');
    }



    public function paidWithdraw(Request $request)
    {
        $withdraw = Withdraw::find($request->id);
        if ($request->hasfile('attachment')) {
            $string = mt_rand(300000, 400000);
            $image = $request->file('attachment');
            $name = date('d-M-Y-h-i-s') . $string++ . '-' . str_replace(' ', '-', $image->getClientOriginalName());
            $contents = file_get_contents($image->getRealPath());
            $withdraw->attachment_data = base64_encode($contents);
            $withdraw->attachment_mime = $image->getClientMimeType();
            $withdraw->attachment = $name;
            $withdraw->update();
        }
        $withdraw->status = $request->status;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        // Notify User
        // NotificationHelper::send(
        //     $withdraw->user_id,
        //     'Withdrawal Paid',
        //     'Your withdrawal of $' . $withdraw->amount . ' has been successfully paid.',
        //     'bi-cash-stack'
        // );
        return redirect()->back()->with('message', 'Withdrawal has been Paid.');
    }

    public function getUserAccounts(Request $request)
    {
        $username = $request->input('username');
        $user = User::where('username', 'like', '%' . $username . '%')->first();

        if (!isset($user)) {
            return response()->json(['error' => 'Username not found']);
        }

        $accounts = Account::where('user_id', $user->id)->get();
        if ($accounts->isEmpty()) {
            return response()->json(['error' => 'Please First Add User Payment Method']);
        }


        return response()->json($accounts);
    }

    public function getUserAccount($id)
    {
        $paymentMethod = Account::find($id);
        return response()->json([
            'account_type' => $paymentMethod->account_type ?? '',
            'bank_name' => $paymentMethod->bank_name ?? '',
            'account_title' => $paymentMethod->account_title,
            'account_number' => $paymentMethod->account_number,
        ]);
    }

    public function searchAccountDetail(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3',
        ]);
        $user = User::where('username', $request->username)->first();
        if (isset($user)) {
            $accounts = Account::where('user_id', $user->id)->get();

            $totalProfit = Profit::where('user_id', $user->id)->sum('profit');
            $withdrawnProfit = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'profit-balance')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));
            $availableProfit = max(0, $totalProfit - $withdrawnProfit);

            $totalSpread = SpreadIncome::where('user_id', $user->id)->sum('amount');
            $withdrawnSpread = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'spread-income')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));
            $availableSpread = max(0, $totalSpread - $withdrawnSpread);

            $totalLevelIncome = LevelBonus::where('user_id', $user->id)->sum('amount');
            $withdrawnLevelIncome = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'level-income')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));
            $availableLevelIncome = max(0, $totalLevelIncome - $withdrawnLevelIncome);

            $totalRankRewards = RankAchievement::where('user_id', $user->id)->sum('instant_reward_amount');
            $withdrawnRankRewards = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'rank-reward')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));
            $availableRankRewards = max(0, $totalRankRewards - $withdrawnRankRewards);

            return response()->json([
                'accounts' => $accounts,
                'balances' => [
                    'task-earning' => (float) $user->balance,
                    'profit-balance' => (float) $availableProfit,
                    'level-income' => (float) $availableLevelIncome,
                    'spread-income' => (float) $availableSpread,
                    'rank-reward' => (float) $availableRankRewards,
                ],
            ]);
        } else {
            return response()->json([
                'error' => '',
            ]);
        }
    }

    public function addWithdraw(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'withdraw_method' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);
        $user = User::where('username', $request->username)->first();
        if (!isset($user)) {
            return redirect()->back()->with('error', 'Username not found!');
        }

        $totalWithdraw = Withdraw::where('user_id', $user->id)->where('withdraw_method', '!=', 'eid-reward')->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        if ($request->withdraw_method == 'task-earning') {
            if ($request->amount > $user->balance) {
                return redirect()->back()->with('error', 'Your Available Balance is not enough for this transaction.');
            }
            $user->balance -= $request->amount;
        } else {
            if ($request->withdraw_method == 'profit-balance') {
                $totalProfit = Profit::where('user_id', $user->id)->sum('profit');
                $withdrawnProfit = Withdraw::where('user_id', $user->id)
                    ->where('withdraw_method', 'profit-balance')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $availableProfit = max(0, $totalProfit - $withdrawnProfit);

                if ($request->amount > $availableProfit) {
                    return redirect()->back()->with('error', 'Your Available Profit Balance is not enough for this transaction.');
                }


                $user->profit -= $request->amount;
            }

            if ($request->withdraw_method == 'level-income') {
                $totalLevelIncome = LevelBonus::where('user_id', $user->id)->sum('amount');
                $withdrawnLevelIncome = Withdraw::where('user_id', $user->id)
                    ->where('withdraw_method', 'level-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $availableLevelIncome = max(0, $totalLevelIncome - $withdrawnLevelIncome);

                if ($request->amount > $availableLevelIncome) {
                    return redirect()->back()->with('error', 'Your Available Level Income Balance is not enough for this transaction.');
                }
            }

            if ($request->withdraw_method == 'spread-income') {
                $totalSpread = SpreadIncome::where('user_id', $user->id)->sum('amount');
                $withdrawnSpread = Withdraw::where('user_id', $user->id)
                    ->where('withdraw_method', 'spread-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $availableSpread = max(0, $totalSpread - $withdrawnSpread);

                if ($request->amount > $availableSpread) {
                    return redirect()->back()->with('error', 'Your Available Spread Income Balance is not enough for this transaction.');
                }
            }

            if ($request->withdraw_method == 'rank-reward') {
                $totalRankRewards = RankAchievement::where('user_id', $user->id)->sum('instant_reward_amount');
                $withdrawnRankRewards = Withdraw::where('user_id', $user->id)
                    ->where('withdraw_method', 'rank-reward')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));
                $availableRankRewards = max(0, $totalRankRewards - $withdrawnRankRewards);

                if ($request->amount > $availableRankRewards) {
                    return redirect()->back()->with('error', 'Your Available Rank Reward Balance is not enough for this transaction.');
                }
            }
        }

        $checkAccount = Account::find($request->account_type);
        if (!isset($checkAccount)) {
            return redirect()->back()->with('error', 'Your account is invalid!');
        }
        $charges  = $request->amount * (5 / 100);
        $remaining = $request->amount - $charges;
        $withdrawal = new Withdraw();
        $withdrawal->user_id = $user->id;
        $withdrawal->username = $user->username;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $remaining;
        $withdrawal->charges = $charges;
        $withdrawal->currency = 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();
        $user->update();
        return redirect()->back()->with('message', 'Withdraw Added Successfully!');
    }

    public function walletTransfer(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'username' => ['required', 'string', 'max:255'],
            'withdraw_method' => ['required', 'string', 'max:255'],
        ]);
        $user = User::where('username', $request->username)->first();
        if (!isset($user)) {
            return redirect()->back()->with('error', 'This Username Not Found!');
        }

        $totalWithdraw = Withdraw::where('user_id', $user->id)->where('withdraw_method', '!=', 'eid-reward')->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        $userPlan = Plan::find($user->plan);
        $userInvestPlan = InvestPlan::find($user->invest_plan);

        if ($request->withdraw_method == 'task-earning') {

            if ($request->amount > $user->balance) {
                return redirect()->back()->with('error', 'Your Available Balance is not enough for this transaction.');
            }

            $tasks = TaskView::where('user_id', $user->id)->whereDate('created_at', Carbon::today())->count();

            $cardsAmt = PurchaseCard::where('user_id', $user->id)->sum('amount');
            $threeX = $cardsAmt * 3;

            $countReferrals = User::where('referral_id', $user->id)->where('status', 'active')->count();

            $user->balance -= $request->amount;
        }
        // For Investment Transfer
        else {
            $invest = Investment::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
            $invest3x = $invest * 3;


            // check user investment profit
            if ($request->withdraw_method == 'profit-balance') {
                if ($request->amount > $user->profit) {
                    return redirect()->back()->with('error', 'Your Available Profit Balance is not enough for this transaction.');
                }
                $user->profit -= $request->amount;
            }
            // check user investment Level Bonus
            if ($request->withdraw_method == 'level-income') {
                if ($request->amount > $user->level_income) {
                    return redirect()->back()->with('error', 'Your Available Level Income Balance is not enough for this transaction.');
                }
                $user->level_income -= $request->amount;
            }
        }

        $fee = $request->amount * (3 / 100);
        $amount = $request->amount - $fee;
        $withdrawal = new Withdraw();
        $withdrawal->user_id = $user->id;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $amount;
        $withdrawal->charges = $fee;
        $withdrawal->currency = 'USD';
        $withdrawal->detail = 'wallet';
        $withdrawal->trx = getTrx();
        $withdrawal->status = 'paid';
        $withdrawal->save();

        $creditWallet = new CreditWallet();
        $creditWallet->user_id = $user->id;
        $creditWallet->withdraw_id = $withdrawal->id;
        $creditWallet->amount = $withdrawal->amount;
        $creditWallet->fee = 0;
        $creditWallet->source = $request->withdraw_method;
        $creditWallet->status = 'approved';
        $creditWallet->save();

        $user->wallet_balance += $withdrawal->amount;
        $user->update();
        return redirect()->back()->with('message', 'P2P Wallet Transfer Successfully!');
    }


    public function ajaxApprovedWithdrawals(Request $request)
    {
        // DataTables: show latest approved withdrawals first
        $query = Withdraw::where('status', 'approved')
            ->with(['user', 'accounts'])
            ->orderBy('id', 'desc');
        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('amount', function ($row) {
                $amount = (float) $row->amount;
                if (($row->withdraw_method ?? null) === 'eid-reward') {
                    $amount = $amount / 270;
                }
                return number_format($amount, 4);
            })
            ->editColumn('charges', function ($row) {
                $charges = (float) $row->charges;
                if (($row->withdraw_method ?? null) === 'eid-reward') {
                    $charges = $charges / 270;
                }
                return number_format($charges, 4);
            })
            ->editColumn('currency', function ($row) {
                if (($row->withdraw_method ?? null) === 'eid-reward') {
                    return 'USD';
                }
                return $row->currency ?? 'N/A';
            })
            ->addColumn('username', fn($row) => $row->user->username ?? '')
            ->addColumn('account_type', fn($row) => $row->account_type ?? optional($row->accounts)->account_type ?? 'N/A')
            ->addColumn('bank_name', fn($row) => str_replace('_', ' ', $row->accounts->bank_name ?? 'n/a'))
            ->addColumn('account_title', fn($row) => $row->accounts->account_title ?? 'n/a')
            ->addColumn('account_number', fn($row) => $row->account_number ?? optional($row->accounts)->account_number ?? 'N/A')
            ->addColumn('action', function ($row) {
                $totalAmount = (float) $row->amount + (float) $row->charges;
                if (($row->withdraw_method ?? null) === 'eid-reward') {
                    $totalAmount = $totalAmount / 270;
                }
                $totalAmount = number_format($totalAmount, 2);
                return '<a class="btn btn-outline-success btn-sm paidBtn"
                                data-id="' . $row->id . '"
                                data-username="' . ($row->user->username ?? '') . '"
                                data-amount="' . $totalAmount . '"
                                data-action="' . route('admin.paid.withdraw') . '">
                                <i class="fas fa-ban"></i> Add Paid
                            </a>';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d-M-Y h:i A');
            })
            ->editColumn('status', fn($row) => '<span class="badge bg-success">' . $row->status . '</span>')
            ->rawColumns(['action', 'status'])
            ->make(true);
    }


    public function processWithdrawCsv(Request $request)
    {

        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
            'status' => 'required|in:approved,rejected,proccess,pending'
        ]);

        $statusToUpdate = $request->status;
        $file = fopen($request->file('csv_file'), 'r');
        $header = fgetcsv($file); // skip header

        $updated = 0;

        while (($row = fgetcsv($file)) !== false) {
            $trx = trim($row[0]);

            // You can limit to only update certain existing statuses if needed

            $withdrawal = Withdraw::where('trx', $trx)->first();


            if ($withdrawal) {
                $withdrawal->status = $statusToUpdate;
                $withdrawal->save();
                $updated++;
            }
        }

        fclose($file);
    }

    public function promosPage(EidQurbanPromoService $promoService)
    {
        $promoCodes = array_keys($promoService->promos());
        $users = User::where('status', 'active')
            ->whereHas('investment', function ($q) use ($promoCodes) {
                $q->whereIn('promo_code', $promoCodes);
            })
            ->orderBy('id', 'desc')
            ->get();

        $winnerRows = [];
        foreach ($users as $user) {
            foreach ($promoCodes as $promoCode) {
                if (! $promoService->isWon($user, $promoCode)) {
                    continue;
                }

                $existingWithdraw = Withdraw::where('user_id', $user->id)
                    ->where('withdraw_method', 'eid-reward')
                    ->where('detail', $this->promoWithdrawDetail($promoCode))
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->latest('id')
                    ->first();

                $rewardPkr = $promoService->rewardCashPkrForWithdraw($promoCode);

                $winnerRows[] = [
                    'user' => $user,
                    'promo_code' => $promoCode,
                    'promo_title' => $promoService->promos()[$promoCode]['title'] ?? strtoupper(str_replace('_', ' ', $promoCode)),
                    'reward_text' => $promoService->promos()[$promoCode]['reward'] ?? '',
                    'reward_pkr' => $rewardPkr,
                    'accounts' => Account::where('user_id', $user->id)->get(),
                    'is_applied' => (bool) $existingWithdraw,
                    'withdraw' => $existingWithdraw,
                ];
            }
        }

        $campaignPromos = CampaignPromo::orderByDesc('id')->get();
        $activeTab = request('tab') === 'create' ? 'create' : 'winners';
        $builtInPromoCatalog = $promoService->builtInPromoCatalog();
        $editingCampaign = null;
        if ($activeTab === 'create' && request()->filled('edit')) {
            $editingCampaign = $campaignPromos->firstWhere('id', (int) request('edit'));
        }

        return view('admin.withdrawals.promos', compact('winnerRows', 'campaignPromos', 'activeTab', 'builtInPromoCatalog', 'editingCampaign'));
    }

    public function storeCampaignPromo(Request $request)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'personal_target_pkr' => ['required', 'integer', 'min:1'],
            'reward_text' => ['nullable', 'string', 'max:10000'],
            'reward_cash_pkr' => ['nullable', 'integer', 'min:0'],
            'login_banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ];
        for ($i = 1; $i <= 10; $i++) {
            $rules['level_' . $i . '_cap_pkr'] = ['nullable', 'integer', 'min:0'];
        }

        $validated = $request->validate($rules);

        $bannerPath = null;
        if ($request->hasFile('login_banner')) {
            $bannerPath = $request->file('login_banner')->store('campaign_promos/banners', 'public');
        }

        $sumCaps = 0;
        for ($i = 1; $i <= 10; $i++) {
            $sumCaps += (int) $request->input('level_' . $i . '_cap_pkr', 0);
        }
        if ($sumCaps <= 0) {
            return redirect()->back()
                ->withErrors(['level_1_cap_pkr' => 'At least one level team cap (PKR) must be greater than 0.'])
                ->withInput();
        }

        $code = 'cp_' . Str::lower(Str::random(12));
        while (CampaignPromo::where('code', $code)->exists()) {
            $code = 'cp_' . Str::lower(Str::random(12));
        }

        $levelData = [];
        for ($i = 1; $i <= 10; $i++) {
            $key = 'level_' . $i . '_cap_pkr';
            $v = (int) $request->input($key, 0);
            $levelData[$key] = $i <= 3 ? $v : ($v > 0 ? $v : null);
        }

        CampaignPromo::create(array_merge([
            'code' => $code,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $request->boolean('is_active'),
            'personal_target_pkr' => $validated['personal_target_pkr'],
            'reward_text' => $validated['reward_text'] ?? null,
            'reward_cash_pkr' => $request->filled('reward_cash_pkr') ? (int) $request->input('reward_cash_pkr') : null,
            'login_banner_path' => $bannerPath,
        ], $levelData));

        return redirect()->route('admin.promos', ['tab' => 'create'])->with('message', 'Promo campaign created successfully.');
    }

    public function updateCampaignPromo(Request $request, CampaignPromo $campaignPromo)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'is_active' => ['nullable', 'boolean'],
            'personal_target_pkr' => ['required', 'integer', 'min:1'],
            'reward_text' => ['nullable', 'string', 'max:10000'],
            'reward_cash_pkr' => ['nullable', 'integer', 'min:0'],
            'login_banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif', 'max:5120'],
        ];
        for ($i = 1; $i <= 10; $i++) {
            $rules['level_' . $i . '_cap_pkr'] = ['nullable', 'integer', 'min:0'];
        }
        $validated = $request->validate($rules);

        $sumCaps = 0;
        $levelData = [];
        for ($i = 1; $i <= 10; $i++) {
            $key = 'level_' . $i . '_cap_pkr';
            $v = (int) $request->input($key, 0);
            $sumCaps += $v;
            $levelData[$key] = $i <= 3 ? $v : ($v > 0 ? $v : null);
        }
        if ($sumCaps <= 0) {
            return redirect()->back()
                ->withErrors(['level_1_cap_pkr' => 'At least one level team cap (PKR) must be greater than 0.'])
                ->withInput();
        }

        $bannerPath = $campaignPromo->login_banner_path;
        if ($request->hasFile('login_banner')) {
            $newPath = $request->file('login_banner')->store('campaign_promos/banners', 'public');
            if ($bannerPath && Storage::disk('public')->exists($bannerPath)) {
                Storage::disk('public')->delete($bannerPath);
            }
            $bannerPath = $newPath;
        }

        $campaignPromo->update(array_merge([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_active' => $request->boolean('is_active'),
            'personal_target_pkr' => $validated['personal_target_pkr'],
            'reward_text' => $validated['reward_text'] ?? null,
            'reward_cash_pkr' => $request->filled('reward_cash_pkr') ? (int) $request->input('reward_cash_pkr') : null,
            'login_banner_path' => $bannerPath,
        ], $levelData));

        return redirect()->route('admin.promos', ['tab' => 'create', 'edit' => $campaignPromo->id])
            ->with('message', 'Promo campaign updated successfully.');
    }

    public function toggleCampaignPromo(CampaignPromo $campaignPromo)
    {
        $campaignPromo->is_active = ! $campaignPromo->is_active;
        $campaignPromo->save();

        return redirect()->route('admin.promos', ['tab' => 'create'])->with('message', 'Promo active status updated.');
    }

    public function applyPromoWinnerWithdraw(Request $request, EidQurbanPromoService $promoService)
    {
        $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'promo_code' => ['required', 'string'],
            'account_id' => ['required', 'integer', 'exists:accounts,id'],
        ]);

        $user = User::findOrFail($request->user_id);
        $promoCode = $request->promo_code;

        if (! $promoService->isValidPromoCode($promoCode)) {
            return redirect()->back()->with('error', 'Invalid promo code selected.');
        }

        if (! $promoService->isWon($user, $promoCode)) {
            return redirect()->back()->with('error', 'User has not won this promo yet.');
        }

        $rewardPkr = $promoService->rewardCashPkrForWithdraw($promoCode);
        if ($rewardPkr === null || $rewardPkr <= 0) {
            return redirect()->back()->with('error', 'This promo has no PKR cash amount configured for withdrawal (custom / non-cash rewards must be handled manually).');
        }

        $detail = $this->promoWithdrawDetail($promoCode);
        $account = Account::where('id', $request->account_id)
            ->where('user_id', $user->id)
            ->first();

        if (! $account) {
            return redirect()->back()->with('error', 'Please select a valid payment method for this user.');
        }

        $alreadyApplied = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'eid-reward')
            ->where('detail', $detail)
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'Promo withdraw already applied for this user.');
        }

        DB::transaction(function () use ($user, $rewardPkr, $detail, $account) {
            Withdraw::create([
                'user_id' => $user->id,
                'username' => $user->username,
                'withdraw_method' => 'eid-reward',
                'amount' => $rewardPkr,
                'charges' => 0,
                'currency' => 'PKR',
                'account_id' => $account->id,
                'account_type' => $account->account_type,
                'account_number' => $account->account_number,
                'account_title' => $account->account_title,
                'trx' => getTrx(),
                'status' => 'pending',
                'detail' => $detail,
                'action_by' => Auth::user()->username ?? null,
                'action_date' => Carbon::now(),
            ]);
        });

        return redirect()->back()->with('message', 'Promo winner withdrawal applied successfully.');
    }

    /**
     * Deduct any eligible balance bucket, log a paid withdrawal (admin-reinvest), and create an approved investment.
     */
    public function adminReinvestFromBalance(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:100000000'],
            'balance_source' => ['required', 'string', 'in:task-earning,profit-balance,level-income,spread-income,rank-reward'],
            'plan_id' => ['required', 'string', 'max:255'],
            'promo_code' => ['nullable', 'string', 'max:64'],
        ]);

        $user = User::where('username', $request->username)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'Username not found!');
        }
        if ($user->status === 'blocked') {
            return redirect()->back()->with('error', 'User account is blocked.');
        }

        $amount = round((float) $request->amount, 2);
        $source = $request->balance_source;

        DB::beginTransaction();

        try {
            $fee = 0.0;
            $deductMessage = $this->applyBalanceDeductionForReinvest($user, $source, $amount, $fee);
            if ($deductMessage !== null) {
                DB::rollBack();

                return redirect()->back()->with('error', $deductMessage);
            }

            $account = Account::where('user_id', $user->id)->first();

            $withdrawal = new Withdraw();
            $withdrawal->user_id = $user->id;
            $withdrawal->username = $user->username;
            // Same method as balance bucket so totals / caps stay consistent with normal withdrawals.
            $withdrawal->withdraw_method = $source;
            $withdrawal->amount = $amount;
            $withdrawal->charges = $fee;
            $withdrawal->currency = 'USD';
            $withdrawal->trx = getTrx();
            $withdrawal->status = 'paid';
            $withdrawal->detail = json_encode([
                'admin_reinvest' => true,
                'plan_id' => (string) $request->plan_id,
                'note' => 'Admin reinvest → plan #' . $request->plan_id,
            ]);
            $withdrawal->action_by = Auth::user()->username ?? null;
            $withdrawal->action_date = Carbon::now();
            if ($account) {
                $withdrawal->account_id = $account->id;
                $withdrawal->account_type = $account->account_type;
                $withdrawal->account_number = $account->account_number;
            }
            $withdrawal->save();

            $user->refresh();

            /** @var InvestmentController $investCtl */
            $investCtl = app(InvestmentController::class);
            $investCtl->storeApprovedInvestmentForBalanceFunding($user, [
                'plan_id' => $request->plan_id,
                'amount_usd' => $amount,
                'trans_id' => 'REINV-W' . $withdrawal->id . '-' . $withdrawal->trx,
                'promo_code' => $request->promo_code,
                'payment_method' => 'Balance Reinvest (' . $source . ')',
            ]);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('adminReinvestFromBalance failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()->with('error', $e->getMessage());
        }

        return redirect()->back()->with(
            'message',
            'Reinvest completed: $' . number_format($amount, 2) . ' invested, $' . number_format($fee, 2) . ' fee deducted from remaining balance (' . $source . ').'
        );
    }

    /**
     * Same availability rules as {@see addWithdraw}; updates user row when balance/profit columns apply.
     *
     * @return string|null Error message or null on success
     */
    private function applyBalanceDeductionForReinvest(User $user, string $method, float $amount, float &$feeOut = 0): ?string
    {
        if ($method === 'task-earning') {
            $available = (float) $user->balance;
            if ($amount > $available) {
                return 'Insufficient task earning balance.';
            }
            $feeOut = round($amount * (5 / 100), 2);
            $user->balance -= ($amount + $feeOut);
            $user->save();

            return null;
        }

        if ($method === 'profit-balance') {
            $totalProfit = Profit::where('user_id', $user->id)->sum('profit');
            $withdrawnProfit = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'profit-balance')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(DB::raw('amount + charges'));
            $availableProfit = max(0, $totalProfit - $withdrawnProfit);

            if ($amount > $availableProfit) {
                return 'Insufficient profit balance. Available: $' . number_format($availableProfit, 2);
            }
            $feeOut = round($amount * (5 / 100), 2);
            $user->profit -= ($amount + $feeOut);
            $user->save();

            return null;
        }

        if ($method === 'level-income') {
            $totalLevelIncome = LevelBonus::where('user_id', $user->id)->sum('amount');
            $withdrawnLevelIncome = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'level-income')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(DB::raw('amount + charges'));
            $availableLevelIncome = max(0, $totalLevelIncome - $withdrawnLevelIncome);

            if ($amount > $availableLevelIncome) {
                return 'Insufficient level income. Available: $' . number_format($availableLevelIncome, 2);
            }
            $feeOut = round($amount * (5 / 100), 2);

            return null;
        }

        if ($method === 'spread-income') {
            $totalSpread = SpreadIncome::where('user_id', $user->id)->sum('amount');
            $withdrawnSpread = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'spread-income')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(DB::raw('amount + charges'));
            $availableSpread = max(0, $totalSpread - $withdrawnSpread);

            if ($amount > $availableSpread) {
                return 'Insufficient spread income. Available: $' . number_format($availableSpread, 2);
            }
            $feeOut = round($amount * (5 / 100), 2);

            return null;
        }

        if ($method === 'rank-reward') {
            $totalRankRewards = RankAchievement::where('user_id', $user->id)->sum('instant_reward_amount');
            $withdrawnRankRewards = Withdraw::where('user_id', $user->id)
                ->where('withdraw_method', 'rank-reward')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(DB::raw('amount + charges'));
            $availableRankRewards = max(0, $totalRankRewards - $withdrawnRankRewards);

            if ($amount > $availableRankRewards) {
                return 'Insufficient rank reward balance. Available: $' . number_format($availableRankRewards, 2);
            }
            $feeOut = round($amount * (5 / 100), 2);

            return null;
        }

        return 'Invalid balance source.';
    }

    private function promoWithdrawDetail(string $promoCode): string
    {
        return 'eid_qurban_promo_withdraw:' . $promoCode;
    }
}
