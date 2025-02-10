<table>
    <thead >
        <tr>
        <th>#</th>
        <th>Username</th>
        <th>Card Purchase</th>
        </tr>
    </thead>
    <tbody>
      
    @foreach ($users as $user) 
         @php
           $downlineUpgradeCardPurchases = $user->userReferrals->flatMap(function ($userReferrals) {
               return $userReferrals->transactions->where('remarks', 'upgrade_plan');
           });
           @endphp
           <tr>
           <td>{{$loop->iteration}}</td>
           <td>{{$user->name}}</td>
           <td>{{$downlineUpgradeCardPurchases->count()}}</td>
           </tr>
      @endforeach
       
    </tbody>
</table>