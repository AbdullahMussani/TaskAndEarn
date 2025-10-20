@extends('layouts.user')
@section('title','Level Income')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Level Income</h3>
      </div>
      <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Level Income</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($levelIncome->sum('amount') ?? '',2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Remaining Level Income</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->level_income ?? '0',2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Withdraw Level Income</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($withdrawProfit ?? '0',2)}}</h6>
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
                <th>From</th>
                <th>Currency</th>
                <th>Invest Amount</th>
                <th>Bonus</th>
                <th>Percentage</th>
                <th>Date</th>
               
            </tr>
        </thead>
        <tbody>
            @foreach($levelIncome as $data)
            <tr>
                <td>{{$loop->iteration ?? ''}}</td>
                <td>{{$data->invest_id ?? ''}}</td>
                <td>{{$data->User->username ?? 'N/A'}}</td>
                <td>{{$data->From->username  ?? 'N/A'}}</td>
                <td>USD</td>
                <td>${{$data->invest->amount ?? '0' }}</td>
                <td>${{number_format($data->amount,3 ?? '')}}</td>
                <td>{{$data->percentage ?? ''}}%</td>
                <td>{{$data->created_at ?? ''}}</td>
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