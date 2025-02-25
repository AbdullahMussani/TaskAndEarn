<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>1'st Level Referrals</th>
        <th>Total Earning</th>
        <th>Withdrawals</th>
        </tr>
    </thead>
    <tbody>
      
    @foreach ($topUsers as $user) 
         
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$user->username}}</td>
           <td>{{$user->total_referrals ?? '0'}}</td>
           <td>{{number_format($user->total_earnings + $user->refferral_amt + $user->refferral_earn,3)}}</td>
           <td>{{$user->total_withdrawals}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>