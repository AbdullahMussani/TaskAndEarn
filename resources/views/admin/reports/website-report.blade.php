<table>
        <thead>
            <tr>
                <th>Total Users</th>
                <th>Total Card Deposit</th>
                <th>Total Investment</th>
                <th>Total Withdraw</th>
                <th>Total Task Views</th>
                <th>Total Task Earning</th>
                <th>Total Deposit Cards</th>
                <th>Total Balance Cards</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{$totalUsers ?? '0'}}</td>
                <td>{{number_format($totalDeposit,3)}}</td>
                <td>{{number_format($totalInvestment,3)}}</td>
                <td>{{number_format($totalWithdraw,3)}}</td>
                <td>{{$totalTaskViews ?? '0'}}</td>
                <td>{{number_format($totalTaskEarning,4)}}</td>
                <td>{{$depositCards ?? '0'}}</td>
                <td>{{$balanceCards ?? '0'}}</td>
            </tr>
            </tbody>
        </table>