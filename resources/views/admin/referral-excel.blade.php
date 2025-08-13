<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Total deposit</th>
        <th>Total Investment</th>
        <th>Approved Withdrawals</th>
        </tr>
    </thead>
    <tbody>
          @foreach ($users as $data) 
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$data->username}}</td>
           <td>{{$data->total_deposits  ?? ''}}</td>
           <td>{{$data->total_investments ?? '0'}}</td>
           <td>{{$data->total_withdrawals ?? '0'}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>