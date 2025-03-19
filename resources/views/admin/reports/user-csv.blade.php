<table>
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Current Card</th>
                <th>Total Task Earning</th>
                <th>Referral Reward</th>
                <th>Referral Bonus</th>
                <th>Total Card Deposit</th>
                <th>Total Withdrawal</th>
                <th>Total Investment</th>
                <th>Invest Plan</th>
                <th>Investment Profit</th>
                <th>Level Bonus</th>
                <th>Referrals Level1</th>
                <th>Created At</th>
               
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$user->id}}</td>
                <td>{{$user->username ?? 'N/A'}}</td>
                <td>{{$user->email ?? 'N/A'}}</td>
                <td>{{$user->kyc->phone_number ?? 'N/A'}}</td>
                <td>{{$user->userPlan->title ?? 'n/a'}}</td>
                <td>{{number_format($totalTaskEarning,3)}}</td>
                <td>{{number_format($reffBonus,2)}}</td>
                <td>{{number_format($reffEarning,3)}}</td>
                <td>{{number_format($totalDeposit,2)}}</td>
                <td>{{number_format($totalWithdraw,2)}}</td>
                <td>{{number_format($totalInvestment,2)}}</td>
                <td>{{$user->investPlan->name ?? 'n/a'}}</td>
                <td>{{number_format($profit,4)}}</td>
                <td>{{number_format($levelBonus,4)}}</td>
                <td>{{$referral1 ?? '0'}}</td>
                <td>{{$user->created_at}}</td>
            </tr>
            </tbody>
        </table>