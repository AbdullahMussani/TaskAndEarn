@extends('layouts.admin')
@section('title','Manage Gift Cards')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Gift Cards</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Gift Cards</h2>
</div>
</div>
<button data-bs-toggle="modal" data-bs-target="#addBalance" type="button" class="btn btn-warning"><i class="fa fa-plus"></i> Add Gift Card</button>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>trx</th>
                <th>Username</th>
                <th>Card</th>
                <th>Amount</th>
                <th>Payment Method</th>
                <th>Status</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($cards as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->user->username ?? ''}}</td>
                <td>{{ ucfirst($data->plan->title ?? '')}} Card</td>
                <td>{{number_format($data->amount,3)}}</td>
                <td>{{$data->payment_method ?? ''}}</td>
        
               
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
              
              

                <td>{{$data->created_at}}</td>
               
            </tr>
             @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>



<!-- add Balance Model -->
<div class="modal fade" id="addBalance" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">add Gift Card</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.gift.card.store')}}" method="post">
       @csrf
  
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" name="username" id="username" class="form-control" placeholder=""  required>
        </div>

        <div class="form-group mt-2">
         <label for="">Select Card</label>
         <select name="card" id="" class="form-select">
                 <option hidden >Select...</option>
                 @foreach($plans as $data)
                 <option value="{{$data->id ?? ''}}">{{$data->title ?? ''}} - {{$data->amount ?? ''}}</option>
                 @endforeach
         </select>
        </div>
     
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>
</div>



@endsection
@section('js')

@endsection