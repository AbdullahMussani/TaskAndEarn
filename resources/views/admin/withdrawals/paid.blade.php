@extends('layouts.admin')
@section('title','Paid Withdrawals')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Paid Withdrawals</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Paid Withdrawals</h2>
</div>
</div>
<div class="btn-group">
    <a href="{{route('admin.withdraw')}}" class="btn btn-primary">Pending</a>
    <a href="{{route('admin.withdraw.verified')}}" class="btn btn-info">Verified</a>
    <a href="{{route('admin.withdraw.approved')}}" class="btn btn-success">Approved</a>
    <a href="{{route('admin.withdraw.paid')}}" class="btn btn-warning">Paid</a>
    <a href="{{route('admin.withdraw.rejected')}}" class="btn btn-danger">Rejected</a> 
</div>
<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Trx</th>
                <th>Username</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Charges</th>
                <th>Currency</th>
                <th>Account Type</th>
                <th>Bank Name</th>
                <th>Account title</th>
                <th>Account Number</th>
                <th>Status</th>
                <th>Attachment</th>
                <th>Date</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach($withdrawals as $data)
            <tr>
                <td>{{$data->id}}</td>
                <td>{{$data->trx}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->withdraw_method ?? 'N/A'}}</td>
                <td>{{number_format($data->amount,4)}}</td>
                <td>{{number_format($data->charges,4)}}</td>
                <td>{{$data->currency}}</td>
                <td>{{$data->account_type}}</td>
                <td>{{ str_replace('_', ' ', $data->accounts->bank_name ?? 'n/a') }}</td>
                <td>{{$data->accounts->account_title ?? 'n/a'}}</td>
                <td>{{$data->account_number}}</td>
                <td><span class="badge bg-warning">{{$data->status}}</span></td>
                <td><a target="_blank" href="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}"><img width="80" height="80" src="https://taskandearn.s3.us-east-1.amazonaws.com/{{$data->attachment ?? ''}}" alt=""></a></td>
                <td>{{$data->created_at}}</td>
                
                </td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>


@endsection
