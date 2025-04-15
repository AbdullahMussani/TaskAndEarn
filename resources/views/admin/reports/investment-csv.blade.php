<table>
        <thead>
            <tr>
                <th>#</th>
                <th>trx</th>
                <th>Username</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Currency</th>
                <th>Rate</th>
                <th>Payment Method</th>
                <th>Transaction Id</th>
                <th>Status</th>
                <th>Type</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($investments as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->trx ?? ''}}</td>
                <td>{{$data->user->username ?? 'N/A'}}</td>
                <td>{{$data->investPlan->name ?? ''}}</td>
                <td>{{number_format($data->amount,3)}}</td>
                <td>{{$data->currency ?? ''}}</td>
                <td>{{$data->rate ?? ''}}</td>
                <td>{{$data->payment_method ?? ''}}</td>
                <td>{{$data->trans_id ?? ''}}</td>
                @if($data->status == 'pending')
                <td>Pending</td>
                @elseif($data->status == 'cancel')
                <td>Cancel</td>
                @elseif($data->status == 'approved')
                <td>Approved</td>
                @else
                  <td>{{$data->status}}</td>
                @endif
                <td>{{$data->invest_type ?? ''}}</td>
                <td>{{$data->created_at}}</td>
            </tr>
             @endforeach
           
            </tbody>
        </table>