<table>
    <thead >
        <tr>
        <th>Beneficiary First Name</th>
        <th>Beneficiary Account No</th>
        <th>Bank</th>
        <th>Transaction Amount</th>
        <th>Reference # 1</th>
        <th>Reference # 9</th>
        <th>Beneficiary Account Title</th>
        </tr>
    </thead>
    <tbody>
        @foreach($withdraw_data as $data)
        @if($data->accounts->bank_name != 'Faysal_Bank')
        @php
            if($data->account_type == 'bank'){
            $bankNames = \App\Models\Bank::where('bank',$data->accounts->bank_name)->first();
            }
            else{
            $bankNames = \App\Models\Bank::where('bank',$data->account_type)->first();
            }
          
        @endphp
        <tr>
            <td>{{$data->accounts->account_title ?? ''}}</td>
                 <td>{{ '="' . $data->accounts->account_number. '"' }}</td>
            <td>{{$bankNames->bank_code ?? ''}}</td>
            <td>{{number_format($data->amount * 270,2)}}</td>
            <td>{{$data->trx}}</td>
            <td>{{$data->user->username ?? ''}}</td>
            <td>{{$data->accounts->account_title ?? 'n/a'}}</td>
        </tr>
        @endif
        @endforeach
    </tbody>
</table>