@extends('layouts.admin')
@section('title','Dashboard')
@section('content')

<div class="content">
<div class="mb-8">
    <h2 class="mb-2">Dashboard </h2>
</div>

    <div class="row">
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{$users ?? '0'}}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Deposits</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ number_format($totalDeposits,2 ?? '0.00') }}</h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Withdraw</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{number_format($withdraw,2)}}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Tasks</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $task ?? '0' }}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Task Worth</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ number_format($taskAmt,4 ?? '0.00')  }}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Task Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ number_format($totaltaskEarning,4 ?? '0.00')  }}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Referral Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ number_format($totalReffEarning,4 ?? '0.00')  }}</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Card Purchase</h5>
                    <h6 class="card-subtitle mb-2 text-muted">{{ $cardPurchase ?? '0' }}</h6>
                </div>
            </div>
        </div>

       
      </div>

  </div>

@endsection