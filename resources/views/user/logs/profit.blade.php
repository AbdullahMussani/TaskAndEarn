@extends('layouts.user')
@section('title','Profit')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Profit</h3>
      </div>
      <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Profit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($profits->sum('profit'),2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Remaining Profit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->profit,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Withdraw Profit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($withdrawProfit,2)}}</h6>
                    </div>
                </div>
            </div>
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
    
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Invest ID</th>
                <th>Username</th>
                <th>Currency</th>
                <th>Invest Amount</th>
                <th>Profit</th>
                <th>Percentage</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($profits as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->invest_id}}</td>
                <td>{{$data->User->username}}</td>
                <td>USD</td>
                <td>${{number_format($data->amount,2 ?? '')}}</td>
                <td>${{number_format($data->profit,3 ?? '')}}</td>
                <td>{{$data->percentage}}%</td>
                <td>{{$data->created_at}}</td>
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