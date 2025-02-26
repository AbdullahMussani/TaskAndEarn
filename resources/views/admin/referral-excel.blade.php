<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Email</th>
        <th>Approved Withdrawals</th>
        </tr>
    </thead>
    <tbody>
          @foreach ($users as $data) 
          @php
          $approvedWithdraw = App\Models\Withdraw::where('user_id',$data->id)->whereIn('status',['paid','approved'])->sum(\DB::raw('amount + charges'));
          @endphp
         
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$data->username}}</td>
           <td>{{$data->email}}</td>
           <td>{{$approvedWithdraw ?? '0'}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>