<table>
    <thead >
        <tr>
        <th>id</th>
        <th>trx</th>
        <th>Username</th>
        <th>Method</th>
        <th>Amount</th>
        <th>Charges</th>
        <th>Currency</th>
        <th>Account Type</th>
        <th>Bank Name</th>
        <th>Account Name</th>
        <th>Account Number</th>
        <th>Profile Account Number</th>
        <th>KYC Name</th>
        <th>Status</th>
        <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($withdraw_data as $data)
        <tr>
                <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->withdraw_method ?? ''}}</td>
                <td>{{number_format($data->amount,4)}}</td>
                <td>{{number_format($data->charges,4)}}</td>
                <td>{{$data->currency}}</td>
                <td>{{$data->account_type ?? ''}}</td>
                <td>{{ str_replace('_', ' ', $data->accounts->bank_name ?? 'n/a') }}</td>
                <td>{{$data->accounts->account_title ?? 'n/a'}}</td>
                <td>{{"\t" . $data->account_number}}</td>
                @php
                $account = DB::table('accounts')
                ->where('user_id', $data->user_id)
                ->where('account_type', $data->account_type)
                ->where('status', 'active')
                ->orderBy('id', 'desc') 
                ->first();
                $kyc = DB::table('kycs')->where('user_id',$data->user_id)->where('status','approved')->first();
			    @endphp
                @if(isset($account))
                <td>{{"\t" . $account->account_number ?? ''}}</td>
                @else 
                <td></td>
                @endif
                <td>{{$kyc->full_name ?? 'n/a'}}</td>
                <td>{{$data->status}}</td>
                <td>{{$data->created_at}}</td>
        </tr>
        @endforeach
    </tbody>
</table>