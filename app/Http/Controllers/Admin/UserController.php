<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use Illuminate\Support\Facades\Hash;
use App\Models\TaskView;
use App\Models\Promo;
use App\Models\Profit;
use App\Models\LevelBonus;
use Carbon\Carbon;
use App\Models\Merchant;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentLetterMail;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PioneerForm;
use App\Models\UserDetail;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\ReffEarning;
use App\Models\Reward;
use App\Models\PurchaseCard;
use App\Models\Investment;
use App\Models\Referral;
use App\Models\Plan;
use App\Models\Account;
use App\Models\Deposit;
use App\Models\Transaction;
use Spatie\Permission\Models\Role;
use App\Export\ReferralExport;
use Validator;
use Excel;
use Illuminate\Validation\Rules;
use Str;
use App\Models\Withdraw;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use DB;
use App\Models\Kyc;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:browse_admin']);
        $this->middleware('permission:admin_browse_users', ['only' => ['users', 'usersAjax', 'changePassword', 'changeParent', 'toggleWithdrawAnytime']]);
    }


    public function toggleGiftProfit(User $user)
    {
        // ✅ user ki approved gift investment
        $gift = Investment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
            ->latest('id')
            ->first();

        if (!$gift) {
            return response()->json([
                'success' => false,
                'message' => 'No approved GIFT investment found for this user.'
            ], 404);
        }

        // ✅ toggle
        $gift->gift_profit_enabled = !$gift->gift_profit_enabled;
        $gift->save();

        return response()->json([
            'success' => true,
            'message' => $gift->gift_profit_enabled
                ? 'Gift profit has been ENABLED for this user.'
                : 'Gift profit has been DISABLED for this user.',
            'enabled' => (bool) $gift->gift_profit_enabled,
        ]);
    }

    public function toggleGiftWithdraw(User $user)
    {
        $gift = Investment::where('user_id', $user->id)
            ->where('status', 'approved')
            ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
            ->latest('id')
            ->first();

        if (!$gift) {
            return response()->json([
                'success' => false,
                'message' => 'No approved GIFT investment found for this user.'
            ], 404);
        }

        $gift->gift_withdraw_enabled = !$gift->gift_withdraw_enabled;
        $gift->save();

        return response()->json([
            'success' => true,
            'message' => $gift->gift_withdraw_enabled
                ? 'Gift withdraw has been ENABLED for this user.'
                : 'Gift withdraw has been DISABLED for this user.',
            'enabled' => (bool) $gift->gift_withdraw_enabled,
        ]);
    }
    public function toggleWithdrawAnytime($id)
    {
        $user = User::find($id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found');
        }

        // Toggle permission
        if ($user->can('withdraw_anytime')) {
            $user->revokePermissionTo('withdraw_anytime');
            return redirect()->back()->with('message', 'Withdraw Anytime disabled for this user.');
        } else {
            $user->givePermissionTo('withdraw_anytime');
            return redirect()->back()->with('message', 'Withdraw Anytime enabled for this user.');
        }
    }


    // public function dashboard(){


    //     if(Auth::user()->hasRole('User')){
    //         return redirect()->route('user.dashboard');
    //     }
    //     else if(Auth::user()->hasRole('Merchant')){
    //         return redirect()->route('user.merchant.dashboard');
    //     }
    //     else{
    //         $investments = Investment::where('status','approved')->get();
    //         return view('admin.dashboard',get_defined_vars());
    //     }

    // }
    public function dashboard()
    {
        $user = Auth::user();
        // :white_tick: Admin OR Verification Team OR (anyone who has browse_admin permission)
        if ($user->hasRole('Admin') || $user->hasRole('Verification Team') || $user->hasRole('Customers Support') || $user->can('browse_admin')) {
            $investments = Investment::where('status', 'approved')->get();
            return view('admin.dashboard', get_defined_vars());
        }
        // Merchant
        if ($user->hasRole('Merchant')) {
            return redirect()->route('user.merchant.dashboard');
        }
        // Normal user
        return redirect()->route('user.dashboard');
    }
    public function verifyUser($id)
    {
        try {
            $user = User::findOrFail($id);
            // Email verify karein
            $user->email_verified = 'verified';
            $user->save();
            // KYC approve karein
            $kyc = Kyc::where('user_id', $user->id)->first();
            if ($kyc) {
                $kyc->status = 'approved';
                $kyc->save();
            } else {
                // Agar KYC record nahi hai toh create karein
                Kyc::create([
                    'user_id' => $user->id,
                    'status' => 'approved',
                    'verified_by' => Auth::id(), // Admin ka ID
                    'verified_at' => now()
                ]);
            }
            // // Optional: Email notification send karein
            // sendMail([
            //     'view' => 'mail.account-verified',
            //     'to' => $user->email,
            //     'name' => $user->name,
            //     'subject' => 'Account Verified at ' . env('APP_NAME'),
            //     'data' => [
            //         'name' => $user->name,
            //         'username' => $user->username,
            //     ]
            // ]);
            return response()->json([
                'success' => true,
                'message' => 'User verified successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    public function dashboardData(Request $request)
    {
        $totalUsers = User::count();
        $cardUsers = User::where('plan', '!=', 0)->count();
        $totalTasks = Task::where('status', 'active')->count();
        $totalDeposits = Deposit::where('status', 'approved')->sum('amount');
        $totalInvesments = Investment::where('status', 'approved')->sum('amount');
        $taskAmt = Task::where('status', 'active')->sum('amount');
        $cardPurchase = PurchaseCard::count();
        $totaltaskEarning = TaskView::where('status', 'approved')->sum('amount');
        $totalReffEarning = Reward::where('remarks', 'referral_reward')->sum('amount');
        $totalWithdraw = Withdraw::whereIn('status', ['approved', 'paid'])->sum('amount');

        return response()->json([
            'totalDeposit' => $totalDeposits,
            'totalWithdraw' => $totalWithdraw,
            'totalTasks' => $totalTasks,
            'totalAmt' => $taskAmt,
            'totalInvest' => $totalInvesments,
            'totalUsers' => $totalUsers,
            'cardUsers' => $cardUsers,
            'cardPurchase' => $cardPurchase,
            'totalTaskEarning' => $totaltaskEarning,
            'totalReffEarning' => $totalReffEarning,
        ]);
    }

    public function users()
    {
        $plans = Plan::get();
        return view('admin.users', get_defined_vars());
    }

    // public function usersAjax()
    // {
    //     $users = User::orderBy('id', 'DESC');

    //     return datatables()->of($users)
    //         ->addIndexColumn()

    //         ->addColumn('plan', function ($row) {
    //             $plan = '<span class="badge badge-phoenix badge-phoenix-success">' . ($row->userPlan->title ?? '') . '</span>';
    //             return $plan;
    //         })

    //         ->addColumn('parentId', function ($row) {
    //             return $row->Parent->username ?? '';
    //         })

    //         ->addColumn('balance', function ($row) {
    //             return number_format($row->balance, 3);
    //         })

    //         ->addColumn('role', function ($row) {
    //             $role = '';
    //             if (!empty($row->getRoleNames())) {
    //                 foreach ($row->getRoleNames() as $v) {
    //                     $role = '<span class="badge badge-phoenix badge-phoenix-warning">' . ($v ?? '') . '</span>';
    //                 }
    //             }
    //             return $role;
    //         })

    //         ->addColumn('referrals', function ($row) {
    //             return $row->referrals->count();
    //         })

    //         ->addColumn('promo', function ($row) {
    //             if (isset($row->promo)) {
    //                 return '<span class="badge badge-phoenix badge-phoenix-primary">' . $row->promo->status . '</span>';
    //             }
    //             return '<span class="badge badge-phoenix badge-phoenix-primary">N/A</span>';
    //         })

    //         // ✅ NEW: Withdraw Anytime Status (optional column)
    //         ->addColumn('withdraw_anytime', function ($row) {
    //             if ($row->can('withdraw_anytime')) {
    //                 return '<span class="badge badge-phoenix badge-phoenix-success">Anytime ON</span>';
    //             }
    //             return '<span class="badge badge-phoenix badge-phoenix-secondary">15 Days</span>';
    //         })

    //         ->addColumn('action', function ($row) {

    //             $login = ' <a href="' . route('admin.login.user', $row->id) . '" class="btn btn-sm btn-danger">Login</a>';

    //             $btn = '<div class="btn-group me-1">
    //                 <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
    //                 <div class="dropdown-menu">
    //                     <a class="dropdown-item addPromo" data-userid="' . $row->id . '" data-user="' . $row->username . '" data-action="' . route('admin.add.promo') . '">Add Promo</a>
    //                     <a class="dropdown-item changeBtn" data-id="' . $row->id . '" data-userna="' . $row->username . '" data-action="' . route('admin.change.parent') . '">Change Parent</a>
    //                     <a class="dropdown-item changePassword" data-id="' . $row->id . '" data-username="' . $row->username . '" data-action="' . route('admin.change.password') . '">Change Password</a>
    //                     <a class="dropdown-item" href="' . route('admin.edit.role', $row->id) . '">Edit Role</a>
    //                     <a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.activate', $row->id) . '">Activate</a>';

    //             // ✅ NEW: Withdraw Anytime Toggle
    //             if ($row->can('withdraw_anytime')) {
    //                 $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.withdrawAnytime.toggle', $row->id) . '">Disable Withdraw Anytime</a>';
    //             } else {
    //                 $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.withdrawAnytime.toggle', $row->id) . '">Enable Withdraw Anytime</a>';
    //             }

    //             // ✅ Show "Activate Networker Plan" only if plan != 15
    //             if ($row->plan != 15) {
    //                 $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.networker.activate', $row->id) . '">Activate Networker Plan</a>';
    //             }

    //             if ($row->card_status == 'Normal') {
    //                 $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.activate.card', $row->id) . '">Activate Card Earning</a>';
    //             } else {
    //                 $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.disable.card', $row->id) . '">Disable Card Earning</a>';
    //             }

    //             $btn .= '<a class="dropdown-item blockBtn" data-usrid="' . $row->id . '" data-link="' . route('admin.user.block') . '">Block</a>
    //                 </div>
    //             </div>';

    //             return '<div class="btn-group">' . $login . $btn . '</div>';
    //         })

    //         ->rawColumns(['balance', 'parentId', 'role', 'promo', 'referrals', 'plan', 'withdraw_anytime', 'action'])
    //         ->toArray();
    // }


    public function usersAjax()
    {
        $users = User::orderBy('id', 'DESC');

        return datatables()->of($users)
            ->addIndexColumn()

            ->addColumn('plan', function ($row) {
                $plan = '<span class="badge badge-phoenix badge-phoenix-success">' . ($row->userPlan->title ?? '') . '</span>';
                return $plan;
            })

            ->addColumn('parentId', function ($row) {
                return $row->Parent->username ?? '';
            })

            ->addColumn('balance', function ($row) {
                return number_format($row->balance, 3);
            })

            ->addColumn('role', function ($row) {
                $role = '';
                if (!empty($row->getRoleNames())) {
                    foreach ($row->getRoleNames() as $v) {
                        $role = '<span class="badge badge-phoenix badge-phoenix-warning">' . ($v ?? '') . '</span>';
                    }
                }
                return $role;
            })

            ->addColumn('referrals', function ($row) {
                return $row->referrals->count();
            })

            ->addColumn('promo', function ($row) {
                if (isset($row->promo)) {
                    return '<span class="badge badge-phoenix badge-phoenix-primary">' . $row->promo->status . '</span>';
                }
                return '<span class="badge badge-phoenix badge-phoenix-primary">N/A</span>';
            })

            // ✅ Withdraw Anytime Status (optional column)
            ->addColumn('withdraw_anytime', function ($row) {
                if ($row->can('withdraw_anytime')) {
                    return '<span class="badge badge-phoenix badge-phoenix-success">Anytime ON</span>';
                }
                return '<span class="badge badge-phoenix badge-phoenix-secondary">15 Days</span>';
            })

            ->addColumn('action', function ($row) {

                $login = ' <a href="' . route('admin.login.user', $row->id) . '" class="btn btn-sm btn-danger">Login</a>';

                $btn = '<div class="btn-group me-1">
                <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action</button>
                <div class="dropdown-menu">

                    <a class="dropdown-item addPromo" data-userid="' . $row->id . '" data-user="' . $row->username . '" data-action="' . route('admin.add.promo') . '">Add Promo</a>
                    <a class="dropdown-item changeBtn" data-id="' . $row->id . '" data-userna="' . $row->username . '" data-action="' . route('admin.change.parent') . '">Change Parent</a>
                    <a class="dropdown-item changePassword" data-id="' . $row->id . '" data-username="' . $row->username . '" data-action="' . route('admin.change.password') . '">Change Password</a>
                    <a class="dropdown-item" href="' . route('admin.edit.role', $row->id) . '">Edit Role</a>
                    <a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.activate', $row->id) . '">Activate</a>';

                // ✅ Verify Account Action
                if ($row->email_verified != 'verified') {

                    $kyc = \App\Models\Kyc::where('user_id', $row->id)->first();

                    $btn .= '<a class="dropdown-item verifyUserBtn text-success"
                       data-id="' . $row->id . '"
                       data-username="' . $row->username . '"
                       href="javascript:void(0)">
                       <i class="fa fa-check-circle"></i> Verify Account
                    </a>';
                } else {

                    $kyc = \App\Models\Kyc::where('user_id', $row->id)->first();
                    if ($kyc && $kyc->status == 'approved') {
                        $btn .= '<span class="dropdown-item text-muted disabled">
                           <i class="fa fa-check-circle text-success"></i> Already Verified
                        </span>';
                    } else {
                        $btn .= '<a class="dropdown-item verifyUserBtn text-warning"
                           data-id="' . $row->id . '"
                           data-username="' . $row->username . '"
                           href="javascript:void(0)">
                           <i class="fa fa-check"></i> Approve KYC Only
                        </a>';
                    }
                }

                // ✅ Withdraw Anytime Toggle
                if ($row->can('withdraw_anytime')) {
                    $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.withdrawAnytime.toggle', $row->id) . '">Disable Withdraw Anytime</a>';
                } else {
                    $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.user.withdrawAnytime.toggle', $row->id) . '">Enable Withdraw Anytime</a>';
                }

                // ✅ Activate Networker Plan only if plan != 15
                if ($row->plan != 15) {
                    $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.networker.activate', $row->id) . '">Activate Networker Plan</a>';
                }

                // ✅ Card Earning Toggle
                if ($row->card_status == 'Normal') {
                    $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.activate.card', $row->id) . '">Activate Card Earning</a>';
                } else {
                    $btn .= '<a class="dropdown-item" onclick="confirmation(event)" href="' . route('admin.disable.card', $row->id) . '">Disable Card Earning</a>';
                }

                /* ==========================================================
                 | Gift investments: Daily ROI (gift_profit_enabled) + Gift withdraw toggles.
                 | Show whenever user has any approved GIFT row (even if they also have REAL).
                 ========================================================== */
                $hasGift = \App\Models\Investment::where('user_id', $row->id)
                    ->where('status', 'approved')
                    ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
                    ->exists();

                if ($hasGift) {
                    $giftInv = \App\Models\Investment::where('user_id', $row->id)
                        ->where('status', 'approved')
                        ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
                        ->latest('id')
                        ->first();

                    $enabled = (bool) ($giftInv->gift_profit_enabled ?? false);

                    $text = $enabled ? 'Disable Daily ROI (Gift)' : 'Enable Daily ROI (Gift)';
                    $class = $enabled ? 'text-warning' : 'text-success';

                    $btn .= '<a class="dropdown-item ' . $class . ' toggleGiftProfitBtn"
                           data-id="' . $row->id . '"
                           data-username="' . $row->username . '"
                           href="javascript:void(0)">
                           <i class="fa fa-chart-line me-2"></i> ' . $text . '
                        </a>';

                    $withdrawEnabled = (bool) ($giftInv->gift_withdraw_enabled ?? false);
                    $withdrawText = $withdrawEnabled ? 'Disable Gift Withdraw' : 'Enable Gift Withdraw';
                    $withdrawClass = $withdrawEnabled ? 'text-warning' : 'text-success';

                    $btn .= '<a class="dropdown-item ' . $withdrawClass . ' toggleGiftWithdrawBtn"
                           data-id="' . $row->id . '"
                           data-username="' . $row->username . '"
                           href="javascript:void(0)">
                           <i class="fa fa-money me-2"></i> ' . $withdrawText . '
                        </a>';
                }

                // ✅ Block
                $btn .= '<a class="dropdown-item blockBtn" data-usrid="' . $row->id . '" data-link="' . route('admin.user.block') . '">Block</a>
                </div>
            </div>';

                return '<div class="btn-group">' . $login . $btn . '</div>';
            })

            ->rawColumns(['balance', 'parentId', 'role', 'promo', 'referrals', 'plan', 'withdraw_anytime', 'action'])
            ->toArray();
    }
    public function changePassword(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::find($request->id);
        $user->fill([
            'password' => Hash::make($request->password)
        ])->save();
        return redirect()->back()->with('message', 'Password Change Successfully');
    }

    public function balanceUpdate(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'balance' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();
        if (!isset($user)) {
            return redirect()->back()->with('error', 'User Record Not Found!');
        }

        $user->balance += $request->balance;
        $user->update();
        $adView = new TaskView();
        $adView->user_id = $user->id;
        $adView->task_id = 92;
        $adView->amount = $request->balance;
        $adView->status = 'approved';
        $adView->vdt = Date('Y-m-d');
        $adView->save();
        return redirect()->back()->with('message', 'Balance Update Successfully');
    }

    public function changeParent(Request $request)
    {
        $user = User::find($request->id);
        $checkParent = User::where('username', $request->parent_id)->first();
        if (!isset($checkParent)) {
            return redirect()->back()->with('error', 'This parent username cannot exist');
        }
        $checkReferral = User::where('referral_id', $user->id)->first();
        //    if(isset($checkReferral)){
        //     return redirect()->back()->with('error','You cannot change parent of this account!');
        //    }
        $referral = Referral::where('child_id', $user->id)->get();
        $referral->each->delete();
        $user->referral_id = $checkParent->id;
        $user->update();
        referrals($user->referral_id, $user->id);

        $lvl2users = User::where('referral_id', $user->id)->get();
        foreach ($lvl2users as $user2) {
            $referral = Referral::where('child_id', $user2->id)->get();
            $referral->each->delete();

            referrals($user2->referral_id, $user2->id);
        }
        $lvl2usersids = User::where('referral_id', $user->id)->pluck('id');
        $lvl3users = User::whereIn('referral_id', $lvl2usersids)->get();
        foreach ($lvl3users as $user3) {
            $referral = Referral::where('child_id', $user3->id)->get();
            $referral->each->delete();

            referrals($user3->referral_id, $user3->id);
        }
        return redirect()->back()->with('message', 'Parent change successfully!');
    }

    public function loginToUserAccount($id)
    {
        $adminid = Auth::user()->id;
        $role = Auth::user()->role;

        session()->put('adminUserType', Auth::user()->role);
        session()->put('adminUserObj', Auth::user());
        \Auth::loginUsingId($id);
        session()->put('back_to_admin', true);
        session()->put('Admin_Id', $adminid);
        if ($role) {
            session()->put('role', $role);
        }
        if (Auth::user()->hasRole('Merchant')) {
            return redirect()->route('user.merchant.dashboard');
        } elseif (Auth::user()->hasRole('User')) {
            return redirect()->route('user.dashboard');
        } else {
            return redirect()->route('admin.dashboard');
        }
    }

    public function addPromo(Request $request)
    {
        $request->validate([
            'discount' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255'],
        ]);

        $user = User::find($request->id);
        $checkPromo = Promo::where('user_id', $user->id)->first();
        if (isset($checkPromo)) {
            return redirect()->back()->with('error', 'Promo Code Already Exist!');
        }
        $promo = new Promo();
        $promo->user_id = $user->id;
        $promo->discount = $request->discount;
        $promo->code = $request->code;
        $promo->save();

        return redirect()->back()->with('message', 'Promo Code Added Successfully!');
    }

    public function pendingCards()
    {
        $cards = PurchaseCard::where('status', 'pending')->orderBy('id', 'asc')->get();
        return view('admin.cards.pending', get_defined_vars());
    }
    public function approvedCards()
    {
        $deposits = PurchaseCard::where('status', 'approved')->orderBy('id', 'DESC')->get();
        return view('admin.cards.approved', get_defined_vars());
    }
    public function rejectedCards()
    {
        $deposits = PurchaseCard::where('status', 'cancel')->orderBy('id', 'DESC')->get();
        return view('admin.cards.rejected', get_defined_vars());
    }

    // public function cardApprove($id)
    // {
    //     $card = PurchaseCard::find($id);
    //     if ($card->status == 'approved') {
    //         return redirect()->back()->with('error', 'This Card Upgrade Request Already Approved!');
    //     }
    //     $user = user::find($card->user_id);
    //     if ($user->plan = $card->plan_id) {
    //         return redirect()->back()->with('error', 'This user already on this paln!');
    //     }
    //     $card->action_by = Auth::user()->username;;
    //     $card->action_date = Carbon::now();
    //     $card->status = 'approved';
    //     $card->update();

    //     $user->plan = $card->plan_id;

    //     $user->update();
    //     return redirect()->back()->with('message', 'Card Upgraded Successfully!');
    // }
    public function cardApprove($id)
    {
        $card = PurchaseCard::find($id);

        if (!$card) {
            return redirect()->back()->with('error', 'Card not found!');
        }

        if ($card->status == 'approved') {
            return redirect()->back()->with('error', 'This Card Upgrade Request Already Approved!');
        }

        $user = User::find($card->user_id);

        if (!$user) {
            return redirect()->back()->with('error', 'User not found!');
        }

        // ✅ Check if user is already on this plan
        if ($user->plan == $card->plan_id) {
            return redirect()->back()->with('error', 'This user is already on this plan!');
        }

        // ✅ Update card status
        $card->action_by = Auth::user()->username;
        $card->action_date = Carbon::now();
        $card->status = 'approved';
        $card->update();

        // ✅ Update user plan
        $user->plan = $card->plan_id;
        $user->update();

        return redirect()->back()->with('message', 'Card Upgraded Successfully!');
    }
    public function cardReject(Request $request)
    {
        $card = PurchaseCard::find($request->id);

        $card->action_by = Auth::user()->username;
        ;
        $card->action_date = Carbon::now();
        $card->status = 'cancel';
        $card->update();
        return redirect()->back()->with('message', 'Card Request Cancel!');
    }

    public function testing()
    {
        dd('testing');

        // Step 1: Build base totals per user
        $baseQuery = User::select(
            'users.id',
            'users.username',

            // 🔹 Investment from investments table (approved)
            DB::raw('COALESCE(invest.total_investment, 0) as total_investment'),

            // 🔹 Withdraws that count as earning
            DB::raw('COALESCE(withdraw_data.total_withdraw_earning, 0) as total_withdraw_earning'),

            // 🔹 Profits
            DB::raw('COALESCE(profit.total_profit, 0) as total_profit'),

            // 🔹 Level income
            DB::raw('COALESCE(level.total_level_income, 0) as total_level_income'),

            // 🔹 Total earning = profit + level + withdraws
            DB::raw('
                    (COALESCE(profit.total_profit, 0)
                    + COALESCE(level.total_level_income, 0)
                    + COALESCE(withdraw_data.total_withdraw_earning, 0))
                    as total_earning
                ')
        )

            // ✅ 1. Total investment (approved)
            ->leftJoinSub(
                Investment::select('user_id', DB::raw('SUM(amount) as total_investment'))
                    ->where('status', 'approved')
                    ->groupBy('user_id'),
                'invest',
                'invest.user_id',
                '=',
                'users.id'
            )

            // ✅ 2. Withdrawals that count as *earning* (exclude internal types)
            ->leftJoinSub(
                Withdraw::select('user_id', DB::raw('SUM(amount) as total_withdraw_earning'))
                    ->whereNotIn('withdraw_method', [
                        'profit-balance',
                        'level-income',
                        'task-earning',
                        'return',
                        'eid-reward',
                        'card-cashback'
                    ])
                    ->groupBy('user_id'),
                'withdraw_data',
                'withdraw_data.user_id',
                '=',
                'users.id'
            )

            // ✅ 3. Profits
            ->leftJoinSub(
                Profit::select('user_id', DB::raw('SUM(profit) as total_profit'))
                    ->groupBy('user_id'),
                'profit',
                'profit.user_id',
                '=',
                'users.id'
            )

            // ✅ 4. Level income
            ->leftJoinSub(
                LevelBonus::select('user_id', DB::raw('SUM(amount) as total_level_income'))
                    ->groupBy('user_id'),
                'level',
                'level.user_id',
                '=',
                'users.id'
            );

        // Step 2: Filter only those users who reached ≥ 3×
        $users = DB::query()
            ->fromSub($baseQuery, 'summary')
            ->whereRaw('summary.total_investment > 0')
            ->whereRaw('summary.total_earning >= 3 * summary.total_investment')
            ->get();

        dd($users);
        $fileName = 'users_' . now()->format('Y-m-d_H-i-s') . '.csv';

        $response = new StreamedResponse(function () use ($fileName) {
            $handle = fopen('php://output', 'w');

            // Write CSV headers
            fputcsv($handle, [
                'User ID',
                'Username',
                // 'Deposit Cards',
                // 'Balance Cards',
                // 'Wallet Cards',
                // 'TP Cards',
                // 'Active Cards',
                // 'Withdrawals',
                // 'Task Earnings',
                // 'Referral Earnings',
                // 'Referral Bonus',
                // 'Total Earning',
                // 'Earning Limit',
                'Investment',
                'Profit',
                'Level Bonus',
                'Withdrawals',
            ]);

            // Process users in chunks
            User::orderBy('id')->chunk(1000, function ($users) use ($handle) {
                $ids = $users->pluck('id')->toArray();

                // --- Earnings ---
                $reffEarning = ReffEarning::whereIn('user_id', $ids)
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $totalTaskEarning = TaskView::whereIn('user_id', $ids)
                    ->where('status', 'approved')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $reffBonus = Reward::whereIn('user_id', $ids)
                    ->where('remarks', 'referral_reward')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                // --- Purchase Cards ---
                $totalDeposit = DB::table('purchase_cards')
                    ->whereIn('user_id', $ids)
                    ->whereIn('payment_method', ['deposit', 'balance', 'wallet-balance'])
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $depositCards = DB::table('purchase_cards')
                    ->whereIn('user_id', $ids)
                    ->where('payment_method', 'deposit')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $balanceCards = DB::table('purchase_cards')
                    ->whereIn('user_id', $ids)
                    ->where('payment_method', 'balance')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $walletCards = DB::table('purchase_cards')
                    ->whereIn('user_id', $ids)
                    ->where('payment_method', 'wallet-balance')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $tpCards = DB::table('purchase_cards')
                    ->whereIn('user_id', $ids)
                    ->where('payment_method', 'tpbalance')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $activeCards = DB::table('purchase_cards')
                    ->where('status', 'approved')
                    ->count();
                $investment = Investment::whereIn('user_id', $ids)
                    ->where('status', 'approved')
                    ->where('invest_type', 'real')
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $profit = Profit::whereIn('user_id', $ids)
                    ->select('user_id', DB::raw('SUM(profit) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                $bonus = LevelBonus::whereIn('user_id', $ids)
                    ->select('user_id', DB::raw('SUM(amount) as total'))
                    ->groupBy('user_id')
                    ->pluck('total', 'user_id');

                // --- Withdrawals ---
                // $withdrawals = DB::table('withdraws')
                //     ->whereIn('user_id', $ids)
                //     ->whereIn('status', ['approved', 'paid'])
                //     ->whereIn('withdraw_method', ['task-earning', 'card-cashback'])
                //     ->select('user_id', DB::raw('SUM(amount + charges) as total'))
                //     ->groupBy('user_id')
                //     ->pluck('total', 'user_id');

                $withdrawals = DB::table('withdraws')
                    ->whereIn('user_id', $ids)
                    ->whereIn('status', ['approved', 'paid'])
                    ->whereNotIn('withdraw_method', ['task-earning', 'card-cashback'])
                    ->select('user_id', DB::raw('SUM(amount + charges) as total'))
                    ->groupBy('user_id')

                    ->pluck('total', 'user_id');

                // Write CSV rows for this chunk
                foreach ($users as $user) {
                    // $taskEarn = $totalTaskEarning[$user->id] ?? 0;
                    // $refEarn = $reffEarning[$user->id] ?? 0;
                    // $refBonus = $reffBonus[$user->id] ?? 0;
                    // $totalCardDeposit = $totalDeposit[$user->id] ?? 0;
                    // $depositCard = $depositCards[$user->id] ?? 0;
                    // $balanceCard = $balanceCards[$user->id] ?? 0;
                    // $walletCard = $walletCards[$user->id] ?? 0;
                    // $tpCard = $tpCards[$user->id] ?? 0;
                    // $withdrawal = $withdrawals[$user->id] ?? 0;

                    // $totalEarning = $taskEarn + $refEarn + $refBonus;
                    // $earningLimit = $totalCardDeposit * 1.1;

                    $investments = $investment[$user->id] ?? 0;
                    $profits = $profit[$user->id] ?? 0;
                    $levelBonus = $bonus[$user->id] ?? 0;
                    $withdrawal = $withdrawals[$user->id] ?? 0;
                    // ✅ Only export if task earning > earning limit
                    if ($investments > 0) {
                        fputcsv($handle, [
                            $user->id,
                            $user->username,
                            // $depositCard,
                            // $balanceCard,
                            // $walletCard,
                            // $tpCard,
                            // $activeCards,
                            // $withdrawal,
                            // $taskEarn,
                            // $refEarn,
                            // $refBonus,
                            // $totalEarning,
                            // $earningLimit
                            $investments,
                            $profits,
                            $levelBonus,
                            $withdrawal
                        ]);
                    }
                }

                flush(); // push chunk output to browser immediately
            });

            fclose($handle);
        });

        // Headers for CSV download
        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        $response->headers->set('Cache-Control', 'no-store, no-cache');

        return $response;

        dd('ddd');
        $from = '2025-02-01 00:00:00';
        $to = '2025-02-15 23:59:59';
        $get_withdraw_report = Excel::queueExport(new ReferralExport($from, $to), 'referral_report.xlsx');
        return $get_withdraw_report;
        dd($users);
        $usersWithoutRoles = User::doesntHave('roles')->get();
        foreach ($usersWithoutRoles as $user) {
            $user->assignRole('User');
        }
        dd('done');

        $id = 157246;
        $user = User::find($id);

        // Calculate total earnings
        $reffEarning = ReffEarning::where('user_id', $user->id)->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $reffBonus = Reward::where('user_id', $user->id)->where('remarks', 'referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;

        // Calculate total spending
        $totalWithdraw = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'task-earning')
            ->whereIn('status', ['approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        $pendingWithdraw = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'task-earning')
            ->whereIn('status', ['pending', 'proccess'])
            ->sum(\DB::raw('amount + charges'));

        $cardPurchase = PurchaseCard::where('payment_method', 'balance')
            ->where('user_id', $user->id)
            ->sum('amount');

        $totalSpend = $totalWithdraw + $pendingWithdraw + $cardPurchase;

        // Expected remaining balance
        $expectedBalance = $totalEarning - $totalSpend;

        // Check for balance mismatch
        if (round($expectedBalance, 2) != round($user->balance, 2)) {
            $adjustmentAmount = $expectedBalance - $user->balance;

            // Avoid double correction
            $checkTaskViews = TaskView::where('user_id', $user->id)
                ->where('ip_address', 'balance_correction')
                ->first();

            if (!$checkTaskViews) {
                $now = now()->toDateTimeString();
                $adView = new TaskView();
                $adView->user_id = $user->id;
                $adView->task_id = 125; // dummy/correction task
                $adView->amount = $adjustmentAmount;
                $adView->status = 'approved';
                $adView->vdt = '2025-05-23 14:53:27';
                ;
                $adView->ip_address = 'balance_correction';
                $adView->created_at = '2025-05-23 14:53:27';
                ;
                $adView->updated_at = '2025-05-23 14:53:27';
                ;
                $adView->save();
            }
        }


        dd('done');
        $merchant = Merchant::find(1);
        $user = User::find($merchant->user_id);

        $data = [
            'name' => $user->name,
            'username' => $user->username,
            'planTitle' => $merchant->merchantPlan->title,
            'monthlyReffTarget' => $merchant->merchantPlan->reff_target,
            'monthlyCardTarget' => $merchant->merchantPlan->card_target,
            'basicSalary' => $merchant->merchantPlan->basic_salary,
            'incentive' => $merchant->merchantPlan->incentive,
            'total' => $merchant->merchantPlan->total_salary,
            'date' => now()->format('Y-m-d'),
        ];

        $pdf = Pdf::loadView('mail.pdf.letter', $data);
        $pdfContent = $pdf->output();

        Mail::to('tajalmadenakitchen@gmail.com')->send(new AppointmentLetterMail($pdfContent));
        dd('ddone');
        return view('mail.letter');
        $user = User::find(Auth::Id());
        sendMail([

            'view' => 'mail.letter',
            'to' => 'jasonwall960@gmail.com',
            'name' => 'dndjed',
            'subject' => 'Congratulation your account has been created at ' . env('APP_NAME'),
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,

            ]
        ]);
        dd('done');
        dd('wdwd');
        $investment = Investment::find(189);
        $userId = $investment->user_id;
        $user = User::find($userId);
        $dprofit = Profit::where('user_id', $userId)->get();
        $dprofit->each->delete();
        $user->profit = 0;
        $user->update();


        $amount = $investment->amount;
        $startDate = Carbon::parse('2025-02-16');
        $endDate = Carbon::today();
        $date = $startDate->copy();
        while ($date->lte($endDate)) {
            $exists = Profit::where('user_id', $userId)
                ->whereDate('created_at', $date)
                ->exists();
            if (!$exists) {
                $calDailyProfit = round($investment->amount * (0.83 / 100), 2);
                $profit = new Profit();
                if (isset($user) && $user->status == 'active') {
                    $profit->user_id = $userId;
                    $profit->invest_id = $investment->id;
                    $profit->amount = $investment->amount;
                    $profit->percentage = 0.83;
                    $profit->profit = $calDailyProfit;
                    $profit->created_at = $date->toDateString();
                    $profit->updated_at = $date->toDateString();
                    $profit->save();

                    $user->profit += $calDailyProfit;
                    $user->update();
                }
            }
            $date->addDay();
        }

        dd('profit done');
        $users = User::all(['id', 'referral_id']);
        $investments = Investment::where('status', 'approved')
            ->whereBetween('created_at', [
                Carbon::parse('2025-04-01')->startOfDay(),
                Carbon::parse('2025-04-15')->endOfDay()
            ])
            ->select('user_id')->distinct()->pluck('user_id');
        $users = User::whereIn('id', $investments)->get();


        $qualifiedUsers = [];

        foreach ($users as $user) {
            $personal = Investment::where('user_id', $user->id)->where('status', 'approved')
                ->where('invest_type', 'real')
                ->whereBetween('created_at', [
                    Carbon::parse('2025-04-01')->startOfDay(),
                    Carbon::parse('2025-04-15')->endOfDay()
                ])->sum('amount');
            $level1 = Referral::where('parent_id', $user->id)->where('level', 'level1')->pluck('child_id');
            $level1Investment = Investment::whereIn('user_id', $level1)->where('status', 'approved')
                ->where('invest_type', 'real')
                ->whereBetween('created_at', [
                    Carbon::parse('2025-04-01')->startOfDay(),
                    Carbon::parse('2025-04-15')->endOfDay()
                ])->sum('amount');
            $team = Referral::where('parent_id', $user->id)->pluck('child_id');
            $teamInvestment = Investment::whereIn('user_id', $team)->where('status', 'approved')
                ->where('invest_type', 'real')
                ->whereBetween('created_at', [
                    Carbon::parse('2025-04-01')->startOfDay(),
                    Carbon::parse('2025-04-15')->endOfDay()

                ])->sum('amount');
            // Check condition
            if (
                $personal >= 185 &&
                $level1Investment >= 1111 &&
                $teamInvestment >= 1481
            ) {
                $qualifiedUsers[] = [
                    'username' => $user->username,
                    'user_id' => $user->id,
                    'personal_investment' => $personal,
                    'level1_investment' => $level1Investment,
                    'team_investment' => $teamInvestment,
                ];
            }
        }


        dd($qualifiedUsers);
        dd('done');

        $user = User::find(Auth::Id());


        $user = User::find(9789); // Get the user

        $startDate = Carbon::create(2025, 5, 1);  // Setting the start date
        $taskCount = 0;  // To keep track of how many tasks we have added
        $currentDate = $startDate;
        $totalTasks = 240;
        // Retrieve tasks that match the social media and task type
        $tasks = Task::where('social_media', 'youtube')
            ->where('task_type', 'video')
            ->get();

        // Iterate through the tasks, adding 20 per day
        foreach ($tasks as $task) {
            if ($taskCount >= $totalTasks) {
                break;  // Stop once we reach the total task limit
            }

            $adView = new TaskView();
            $adView->user_id = $user->id;
            $adView->task_id = $task->id;
            $adView->amount = $task->amount;
            $adView->status = 'approved';
            $adView->vdt = $currentDate->toDateString();
            $adView->created_at = $currentDate->toDateString();
            $adView->updated_at = $currentDate->toDateString();
            $adView->save();
            $user->balance += $task->amount;
            $user->total_earning += $task->amount;
            $user->update();

            $taskCount++;

            // If we've added 20 tasks for the current date, move to the next day
            if ($taskCount % 20 == 0) {
                $currentDate->addDay();  // Move to the next day after 20 tasks
            }
        }
        dd('done');
        $users = User::where('check_balance', '!=', 4)->where('balance', '>', 2)->get();
        foreach ($users as $user) {
            echo $user->id . ' ' . $user->username . ' ===' . $user->balance . '<br>';
        }
        dd('done');
        $tasks = TaskView::whereNotExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('users')
                ->whereColumn('task_views.user_id', 'users.id');
        })->get();
        dd($tasks);

        dd('account done');
        $tasks = Task::where('social_media', 'youtube')->where('task_type', 'video')->get();
        foreach ($tasks as $data) {
            $data->amount = '0.031';
            $data->duration = '50';
            $data->update();
        }
        dd('task done');
        $user = User::create([
            'name' => 'Mohsin raza',
            'email' => 'vusquad134@gmail.com',
            'referral_id' => 844,
            'username' => 'mohsin-raz7498',
            'password' => Hash::make(1234567890),
            'role' => 'user',
        ]);

        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        $user->assignRole('User');


        dd('done');
        $investments = Investment::where('status', 'approved')->get();
        foreach ($investments as $data) {
            investPlan($data->user_id);
        }
        dd('invest done');

        // $tasks = Task::where('status','active')->where('social_media','youtube')->where('task_type','video')->orderBy('id','asc')->take(200)->get();
        // foreach($tasks as $data){
        //     $task = new Task();
        //     $task->title =  $data->title;
        //     $task->social_media =  $data->social_media;
        //     $task->task_type =  $data->task_type;
        //     $task->code =  $data->code;
        //     $task->amount =  0.031;
        //     $task->duration = 40;
        //     $task->link =  $data->link;
        //     $task->status =  'active';
        //     $task->save();
        // }


        $from = '2025-02-01 00:00:00';
        $to = '2025-02-15 23:59:59';
        $get_withdraw_report = Excel::download(new ReferralExport($from, $to), date('d-M-Y') . 'referrals.csv');
        return $get_withdraw_report;
        dd('done');

        //     User::chunk(500, function ($tokens) {
        //     foreach($users as $user){
        //         $taskAmt = TaskView::where('user_id',$user->id)->where('status','approved')->sum('amount');
        //         $withdraw = Withdraw::where('user_id',$user->id)->whereIn('status',['approved','pending'])->sum(\DB::raw('amount + charges'));
        //         $upgradePlan = Transaction::where('user_id',$user->id)->where('remarks','upgrade_plan')->sum('amount');

        //         $countRef = User::where('referral_id',$user->id)->count();
        //         $reff = floor($countRef  / 5);
        //         $totalEarn = $taskAmt + $reff;

        //         $remBalance = $totalEarn - $withdraw;

        //         $user->total_earning = $taskAmt + $reff;
        //         $user->referral_income = $reff;
        //         $user->balance = $remBalance - $upgradePlan;
        //         $user->reff_lvl1 = $countRef;
        //         $user->update();

        //         $trasnaction = Transaction::where('user_id',$user->id)->where('remarks','referral_reward')->get();
        //         $trasnaction->each->delete();

        //         for ($i = 1; $i <= $reff; $i++) {
        //             $transaction = new Transaction();
        //             $transaction->user_id = $user->id;
        //             $transaction->amount = 1;
        //             $transaction->charge = 0;
        //             $transaction->post_balance += 1;
        //             $transaction->trx_type = '+';
        //             $transaction->details = '1$ reward on 5 referrals';
        //             $transaction->trx = getTrx();
        //             $transaction->remarks = 'referral_reward';
        //             $transaction->save();
        //         }
        //     }
        // });  


    }


    public function pioneerAchievers()
    {
        $pioneerAchievers = PioneerForm::get();
        return view('admin.pioneer-achievers', get_defined_vars());
    }


    public function editRole($id)
    {
        $roles = Role::all();
        $user = User::find($id);
        return view('admin.edit-role', get_defined_vars());
    }

    public function updateRole(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',

        ]);

        DB::table('model_has_roles')->where('model_id', $id)->delete();

        $user = User::find($id);
        $user->name = $request->name;
        $user->assignRole($request->role);
        $user->role = $request->role;
        $user->update();
        return redirect()->route('admin.users')->with('message', 'Role Updated Successfully');
    }

    public function userBlock(Request $request)
    {
        $this->validate($request, [
            'id' => 'required',
            'remarks' => 'required',
        ]);

        $user = User::find($request->id);
        if ($user->status == 'blocked') {
            return redirect()->back()->with('error', 'This User Already Blocked');
        }
        $user->status = 'blocked';
        $user->remarks = $request->remarks;
        $user->update();
        return redirect()->route('admin.users')->with('message', 'User Blocked Successfully');
    }

    public function userActivate($id)
    {
        $user = User::find($id);
        if ($user->status == 'active') {
            return redirect()->back()->with('error', 'This User Already Active');
        }
        $user->status = 'active';
        $user->update();
        return redirect()->route('admin.users')->with('message', 'User Activate Successfully');
    }


    public function downloadBackup()
    {
        $filename = 'backup_' . Carbon::now()->format('Y-m-d_H-i-s') . '.sql';

        // Path where the backup will be stored temporarily
        $backupPath = storage_path('app/backups/' . $filename);

        // MySQL credentials
        $dbHost = 'db-mysql-sfo3-04483-do-user-19576139-0.j.db.ondigitalocean.com';
        $dbPort = 25060;
        $dbName = 'db_taskandearn';
        $dbUsername = 'doadmin';
        $dbPassword = 'AVNS_F5X66gPSGQa4_1qs44_';

        // Generate the backup command
        $command = "mysqldump --host={$dbHost} --port={$dbPort} --user={$dbUsername} --password={$dbPassword} {$dbName} > {$backupPath}";

        // Execute the command to back up the database
        $output = null;
        $resultCode = null;

        exec($command, $output, $resultCode);

        Log::error('Backup command executed with result code: ' . $resultCode);
        Log::error('Backup command output: ' . implode("\n", $output));

        // Check the result of the exec() command
        if ($resultCode !== 0) {
            // Capture and log the error message
            $errorMessage = implode("\n", $output);
            dd($errorMessage);
            return back()->with('error', 'Database backup failed: ' . $errorMessage);
        }

        // Return the backup file as a download
        return response()->download($backupPath)->deleteFileAfterSend(true);
    }

    public function updatePlan(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'plan' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],
        ]);
        $plan = Plan::find($request->plan);
        $user = User::where('username', $request->username)->first();
        if (!isset($user)) {
            return redirect()->back()->with('error', 'This Username not found!');
        }

        if ($request->payment_method == 'balance') {
            if ($plan->amount > $user->balance) {
                return redirect()->back()->with('error', 'Earning Balance is not enough!');
            }
            $user->balance -= $plan->amount;
        }

        if ($request->payment_method == 'deposit') {
            if ($plan->amount > $user->total_deposits) {
                return redirect()->back()->with('error', 'Deposit Balance is not enough!');
            }
            $user->total_deposits -= $plan->amount;
        }

        $transaction = new PurchaseCard();
        $transaction->user_id = $user->id;
        $transaction->payment_method = $request->payment_method;
        $transaction->trx = getTrx();
        $transaction->plan_id = $plan->id;
        $transaction->currency = 'USD';
        $transaction->amount = $plan->amount;
        $transaction->status = 'approved';
        $transaction->save();
        $user->plan = $plan->id;
        $user->update();
        return redirect()->back()->with("message", 'Plan Upgraded Successfully!');
    }

    public function giftCards()
    {
        $cards = PurchaseCard::where('payment_method', 'gift')->get();
        $plans = Plan::where('id', '>', 0)->get();
        return view('admin.cards.gift-cards', get_defined_vars());
    }

    public function giftCardStore(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'card' => ['required', 'string', 'max:255'],

        ]);
        $user = User::where('username', $request->username)->first();
        if (!isset($user)) {
            return redirect()->back()->with('error', 'This Username Not Found!');
        }
        $plan = Plan::find($request->card);
        if ($user->plan == $plan->id) {
            return redirect()->back()->with('error', 'This User Already On this Plan!');
        }


        $giftCard = new PurchaseCard();
        $giftCard->user_id = $user->id;
        $giftCard->payment_method = 'gift';
        $giftCard->trx = getTrx();
        $giftCard->plan_id = $plan->id;
        $giftCard->currency = 'USD';
        $giftCard->amount = $plan->amount;
        $giftCard->status = 'approved';
        $giftCard->save();
        $user->plan = $plan->id;
        $user->update();
        return redirect()->route('admin.gift.cards')->with('message', 'Gift Card Added Successfully!');
    }

    public function calculateProfit(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'investment_amount' => 'required',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);

        $totalProfit = DB::table('daily_profits')
            ->whereBetween('profit_date', [$startDate, $endDate])
            ->sum('profit_percentage');

        $investmentProfit = $request->investment_amount * ($totalProfit / 100);
        return response()->json([
            'success' => true,
            'profit_percentage' => number_format($totalProfit, 2),
            'profit' => number_format($investmentProfit, 2),
        ]);
    }

    public function networkerPlanActivate($id)
    {
        $user = User::find($id);
        $user->plan = 15;
        $user->update();
        return redirect()->back()->with('message', 'User plan has been successfully upgraded to the Networker plan!');
    }

    public function activateCardStatus($id)
    {
        $user = User::find($id);
        $user->card_status = '2X';
        $user->update();
        return redirect()->back()->with('message', 'User Card Status Change!');
    }

    public function disableCardStatus($id)
    {
        $user = User::find($id);
        $user->card_status = 'Normal';
        $user->update();
        return redirect()->back()->with('message', 'User Card Status Change!');
    }
}
