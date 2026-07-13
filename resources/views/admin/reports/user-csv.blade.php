<table>
    <tbody>
        <tr>
            <th>#</th>
            <td>{{ $user->id }}</td>
        </tr>
        <tr>
            <th>Username</th>
            <td>{{ $user->username ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $user->email ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Phone Number</th>
            <td>{{ $user->kyc->phone_number ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Current Card</th>
            <td>{{ $user->userPlan->title ?? 'n/a' }}</td>
        </tr>
        <tr>
            <th>Total Task Earning</th>
            <td>{{ number_format($totalTaskEarning, 3) }}</td>
        </tr>
        <tr>
            <th>Referral Reward</th>
            <td>{{ number_format($reffBonus, 2) }}</td>
        </tr>
        <tr>
            <th>Referral Bonus</th>
            <td>{{ number_format($reffEarning, 3) }}</td>
        </tr>
        <tr>
            <th>Total Card Deposit</th>
            <td>{{ number_format($totalDeposit, 2) }}</td>
        </tr>
        <tr>
            <th>Total Withdrawal</th>
            <td>{{ number_format($totalWithdraw, 2) }}</td>
        </tr>
        <tr>
            <th>Total Investment</th>
            <td>{{ number_format($totalInvestment, 2) }}</td>
        </tr>
        <tr>
            <th>Invest Plan</th>
            <td>{{ $user->investPlan->name ?? 'n/a' }}</td>
        </tr>
        <tr>
            <th>Investment Profit</th>
            <td>{{ number_format($profit, 4) }}</td>
        </tr>
        <tr>
            <th>Level Bonus</th>
            <td>{{ number_format($levelBonus, 4) }}</td>
        </tr>

        @for ($i = 1; $i <= 10; $i++)
            <tr>
                <th>Referrals Level {{ $i }}</th>
                <td>{{ $referralCounts[$i] ?? 0 }}</td>
            </tr>
        @endfor

        @for ($i = 1; $i <= 10; $i++)
            <tr>
                <th>Investment Level {{ $i }}</th>
                <td>${{ number_format($levelInvestments[$i] ?? 0, 2) }}</td>
            </tr>
        @endfor

        @for ($i = 1; $i <= 3; $i++)
            <tr>
                <th>Level {{ $i }} Cards</th>
                <td>${{ number_format($levelCards[$i] ?? 0, 2) }}</td>
            </tr>
        @endfor

        @for ($i = 1; $i <= 10; $i++)
            <tr>
                <th>Level {{ $i }} KYC</th>
                <td>{{ $levelKycs[$i] ?? 0 }}</td>
            </tr>
        @endfor

        <tr>
            <th>Created At</th>
            <td>{{ $user->created_at }}</td>
        </tr>
    </tbody>
</table>