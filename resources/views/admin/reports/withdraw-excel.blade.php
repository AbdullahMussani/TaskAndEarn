<table>
    <thead >
        <tr>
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
        @php
            $isEidReward = ($data->withdraw_method ?? null) === 'eid-reward';
            $exportAmount = $isEidReward ? ((float) $data->amount / 270) : (float) $data->amount;
            $exportCharges = $isEidReward ? ((float) ($data->charges ?? 0) / 270) : (float) ($data->charges ?? 0);
            $exportCurrency = $isEidReward ? 'USD' : ($data->currency ?? '');

            // Determine account type with fallback
            $accType = $data->account_type ?? optional($data->accounts)->account_type;
            
            // Determine bank name for lookup
            $bankNameLookup = null;
            if($accType == 'bank'){
                $bankNameLookup = optional($data->accounts)->bank_name;
            } else {
                $bankNameLookup = $accType;
            }

            // Get bank name to display
            $displayBankName = optional($data->accounts)->bank_name ?? $bankNameLookup ?? 'n/a';
            
            // Get account title
            $accountTitle = optional($data->accounts)->account_title ?? $data->account_title ?? 'n/a';
            
            // Get account number
            $accountNumber = optional($data->accounts)->account_number ?? $data->account_number ?? '';
            
            // Get profile account - try with and without account_type filter
            $account = null;
            if($data->account_type) {
                $account = DB::table('accounts')
                    ->where('user_id', $data->user_id)
                    ->where('account_type', $data->account_type)
                    ->where('status', 'active')
                    ->orderBy('id', 'desc') 
                    ->first();
            }
            
            // If no account found with account_type, try without it
            if(!$account) {
                $account = DB::table('accounts')
                    ->where('user_id', $data->user_id)
                    ->where('status', 'active')
                    ->orderBy('id', 'desc') 
                    ->first();
            }
            
            $kyc = DB::table('kycs')->where('user_id',$data->user_id)->where('status','approved')->first();
        @endphp
        <tr>
                <td>{{$data->trx}}</td>
                <td>{{optional($data->User)->username ?? ''}}</td>
                <td>{{$data->withdraw_method ?? ''}}</td>
                <td>{{number_format($exportAmount,4)}}</td>
                <td>{{number_format($exportCharges,4)}}</td>
                <td>{{$exportCurrency}}</td>
                <td>{{$accType ?? ''}}</td>
                <td>{{ str_replace('_', ' ', $displayBankName) }}</td>
                <td>{{$accountTitle}}</td>
                <td>{{"\t" . $accountNumber}}</td>
                <td>{{"\t" . ($account->account_number ?? '')}}</td>
                <td>{{$kyc->full_name ?? 'n/a'}}</td>
                <td>{{$data->status}}</td>
                <td>{{$data->created_at}}</td>
        </tr>
        @endforeach
    </tbody>
</table>