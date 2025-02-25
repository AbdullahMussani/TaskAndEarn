<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Withdrawals</th>
        </tr>
    </thead>
    <tbody>
      
    @foreach ($topUsers as $user) 
         
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$user->username}}</td>
           <td>{{$user->total_withdrawals}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>