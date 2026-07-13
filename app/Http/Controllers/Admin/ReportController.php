<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Export\UserExport;
use App\Models\Account;
use App\Models\Investment;
use App\Models\Task;
use App\Export\WebsiteExport;
use App\Export\DepositExport;
use App\Export\WithdrawExport;
use App\Export\InvestmentExport;
use App\Export\RealInvestmentProfitWithdrawReportExport;
use App\Export\RealInvestmentRecoveryReportExport;
use App\Export\RealInvestmentDepositWithdrawReportExport;
use App\Services\RealInvestmentProfitWithdrawReportService;
use App\Services\RealInvestmentRecoveryReportService;
use App\Services\RealInvestmentDepositWithdrawReportService;
use Validator;
use Excel;
use Image;
use Illuminate\Support\Facades\Storage;
class ReportController extends Controller
{
    public function reports(){
        return view('admin.reports',get_defined_vars());
    }

    public function downloadUserReport(Request $request){
        if(isset($request->username)){
            $checkusername = User::where('username',$request->username)->first();
            if(!isset($checkusername)){
                return redirect()->back()->with('error','This Username not found');
            }
        }
        $get_withdraw_report = Excel::download(new UserExport($request ), date('d-M-Y').'_user.csv');
        return  $get_withdraw_report;
    }

    public function downloadWebsiteReport(Request $request){
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new WebsiteExport($from, $to ), date('d-M-Y').'_website-report.csv');
        return  $get_withdraw_report;
    }

    public function downloadWithdrawal(Request $request){
  
        if($request->all == 'All Data' || $request->all == 'Download'){
        $request->validate([
            'from' => ['required', 'string', 'max:255'],
            'to' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:255'],
          
        ]);
    }
        if(isset($request->username)){
            $checkusername = User::where('username',$request->username)->first();
            if(!isset($checkusername)){
                return redirect()->back()->with('error','This Username not found');
            }
        }
       
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new WithdrawExport($from, $to, $request ), date('d-M-Y').'_withdraw.csv');
        return  $get_withdraw_report;

    }

    public function downloadInvestment(Request $request){
        if(isset($request->username)){
            $checkusername = User::where('username',$request->username)->first();
            if(!isset($checkusername)){
                return redirect()->back()->with('error','This Username not found');
            }
        }
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new InvestmentExport($from, $to, $request ), date('d-M-Y').'investment.csv');
        return  $get_withdraw_report;
    }

    public function downloadDeposits(Request $request){
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new DepositExport($from, $to, $request ), date('d-M-Y').'card-deposits.csv');
        return  $get_withdraw_report;
    }

    public function downloadRealProfitWithdrawReport(RealInvestmentProfitWithdrawReportService $reportService)
    {
        $report = $reportService->build();

        return Excel::download(
            new RealInvestmentProfitWithdrawReportExport($report),
            date('d-M-Y') . '_real-profit-withdraw-report.xlsx'
        );
    }

    public function downloadRealInvestmentRecoveryReport(RealInvestmentRecoveryReportService $reportService)
    {
        $report = $reportService->build();

        return Excel::download(
            new RealInvestmentRecoveryReportExport($report),
            date('d-M-Y') . '_real-investment-recovery-report.xlsx'
        );
    }

    public function downloadRealDepositWithdrawReport(RealInvestmentDepositWithdrawReportService $reportService)
    {
        $report = $reportService->build();

        return Excel::download(
            new RealInvestmentDepositWithdrawReportExport($report),
            date('d-M-Y') . '_real-deposit-withdraw-report.xlsx'
        );
    }
}
