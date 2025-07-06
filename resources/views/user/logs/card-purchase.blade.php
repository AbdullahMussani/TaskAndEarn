@extends('layouts.user')
@section('title','Card Purchase')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Card Purchase</h3>
      </div>
    
        @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
    
         <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Balance Purchase</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($balancePurchase,2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Deposit Purchase</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($depositPurchase,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Wallet Purchase</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($walletPurchase,2)}}</h6>
                    </div>
                </div>
            </div>
        </div>
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Currency</th>
                <th>Payment Method</th>
                <th>Plan</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cardPurchase as $data)
            <tr>
                <td>{{$data->trx}}</td>
                <td>{{$data->User->username}}</td>
                <td>{{$data->currency}}</td>
                <td>{{ucfirst($data->payment_method)}}</td>
                <td>{{ucfirst($data->plan->title ?? '')}}</td>
                <td>${{number_format($data->amount,2 ?? '')}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'expire')
                <td><span class="badge bg-danger">Expire</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
                <td>{{$data->created_at }}</td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>

    </div>
</div>

@endsection

@section('js')

@endsection