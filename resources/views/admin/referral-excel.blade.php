<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Referrals</th>
        <th>Withdrawals</th>
        </tr>
    </thead>
    <tbody>
      
    @foreach ($topReferrers as $user) 
         
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$user->username}}</td>
           <td>{{$user->referral_count ?? ''}}</td>
           <td>{{$user->withdrawals->whereIn('status',['approved','paid'])->sum('amount') ?? ''}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>