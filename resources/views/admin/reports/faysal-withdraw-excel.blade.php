<table>
    <thead >
        <tr>
        <th>Beneficiary First Name</th>
        <th>Beneficiary Account No</th>
        <th>Transaction Amount</th>
        <th>Reference # 1</th>
        <th>Beneficiary Account Title</th>
        </tr>
    </thead>
    <tbody>
        @foreach($withdraw_data as $data)
        @if(optional($data->accounts)->bank_name == 'Faysal_Bank')
        @php
            $isEidReward = ($data->withdraw_method ?? null) === 'eid-reward';
            $bankPayoutPkr = $isEidReward ? (float) $data->amount : (float) $data->amount * 270;
        @endphp
        <tr>
            <td>{{optional($data->accounts)->account_title ?? ''}}</td>
            <td>{{ '="' . (optional($data->accounts)->account_number ?? $data->account_number ?? '') . '"' }}</td>
            <td>{{number_format($bankPayoutPkr,2)}}</td>
            <td>{{$data->trx}}</td>
            <td>{{optional($data->accounts)->account_title ?? 'n/a'}}</td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>