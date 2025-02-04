<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Referrals</th>
        <th>Withdraw</th>
        </tr>
    </thead>
    <tbody>
        @foreach($topReferrers as $data)
        <tr>
              <td>{{$loop->iteration}}</td>
                <td>{{$data->username ?? ''}}</td>
                <td>{{$data->referral_count}}</td>
                @php
                $approvedWithdrawalsSum = $data->withdrawals->where('status', 'approved')->sum('amount');
                @endphp
                @if($approvedWithdrawalsSum > 0)
                <td>      {{ $approvedWithdrawalsSum ?? '0' }}</td>
                @endif
        </tr>
        @endforeach
    </tbody>
</table>