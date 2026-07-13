<?php

namespace App\Export;

use Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdraw;
use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class WithdrawExport implements  FromView
{

    public $from;
    public $to;
    public $request;
    public function __construct($from , $to, $request)
    {
        $this->from= $from;
        $this->to= $to;
        $this->request = $request;
    }

    public function view(): View
    {
        // Common date range for all exports
        $from = $this->from;
        $to   = $this->to;
        $applyExcludedUsers = ($this->request->all == 'All Data' || $this->request->all == 'Download');
        $excludedUsernames = collect(explode(',', (string) ($this->request->excluded_usernames ?? '')))
            ->map(fn($name) => trim($name))
            ->filter()
            ->unique()
            ->values(); 
        $excludedUserIds = ($applyExcludedUsers && $excludedUsernames->isNotEmpty())
            ? User::whereIn('username', $excludedUsernames)->pluck('id')
            : collect();

        if ($this->request->all == 'All Data' || $this->request->all == 'Download') {
            if (isset($this->request->username)) {
                $user = User::where('username', $this->request->username)->first();
                if (!$user) {
                    $withdraw_data = collect([]);
                    return view('admin.reports.withdraw-excel', get_defined_vars());
                }

                $query = Withdraw::with(['accounts', 'User'])
                    ->where('user_id', $user->id)
                    ->where('status', $this->request->status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                if ($applyExcludedUsers && $excludedUserIds->isNotEmpty()) {
                    $query->whereNotIn('user_id', $excludedUserIds);
                }

                $withdraw_data = $query->get();
            } else {
                $query = Withdraw::with(['accounts', 'User'])
                    ->where('status', $this->request->status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                if ($applyExcludedUsers && $excludedUserIds->isNotEmpty()) {
                    $query->whereNotIn('user_id', $excludedUserIds);
                }

                $withdraw_data = $query->get();
            }

            return view('admin.reports.withdraw-excel', get_defined_vars());
        } elseif ($this->request->faysal == 'Faysal To Faysal') {
            $status = $this->request->status;

            if (isset($this->request->username)) {
                $user = User::where('username', $this->request->username)->first();
                if (!$user) {
                    $withdraw_data = collect([]);
                    return view('admin.reports.faysal-withdraw-excel', get_defined_vars());
                }

                $query = Withdraw::with(['accounts', 'User'])
                    ->where('user_id', $user->id)
                    ->where('status', $status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                $withdraw_data = $query->get();
            } else {
                $query = Withdraw::with(['accounts', 'User'])
                    ->where('status', $status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                $withdraw_data = $query->get();
            }

            return view('admin.reports.faysal-withdraw-excel', get_defined_vars());
        } elseif ($this->request->other == 'Other Banks') {
            $status = $this->request->status;

            if (isset($this->request->username)) {
                $user = User::where('username', $this->request->username)->first();
                if (!$user) {
                    $withdraw_data = collect([]);
                    return view('admin.reports.other-withdraw-excel', get_defined_vars());
                }

                $query = Withdraw::with(['accounts', 'User'])
                    ->where('user_id', $user->id)
                    ->where('status', $status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                $withdraw_data = $query->get();
            } else {
                $query = Withdraw::with(['accounts', 'User'])
                    ->where('status', $status)
                    ->whereDate('created_at', '>=', $from)
                    ->whereDate('created_at', '<=', $to);

                $withdraw_data = $query->get();
            }

            return view('admin.reports.other-withdraw-excel', get_defined_vars());
        }

        // 📊 Default path: used from Reports page (no "all/faysal/other" button)
        $query = Withdraw::with(['accounts', 'User'])
            ->where('status', $this->request->status)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if (!empty($this->request->username)) {
            $user = User::where('username', $this->request->username)->first();
            if ($user) {
                $query->where('user_id', $user->id);
            } else {
                // No user found for this username – return empty dataset with proper headers
                $withdraw_data = collect([]);
                return view('admin.reports.withdraw-excel', get_defined_vars());
            }
        }

        $withdraw_data = $query->get();

        return view('admin.reports.withdraw-excel', get_defined_vars());
    }
}