@extends('layouts.admin')
@section('title','Task Verification')
@section('heading','Task Verification')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
<ol class="breadcrumb mb-0">
<li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
<li class="breadcrumb-item active">Task Verification</li>
</ol>
</nav>

<div class="row gx-6 gy-3 mb-4 align-items-center">
    <div class="col-auto">
    <h3 class="mb-0"> @yield('heading') </h3>
    </div>
</div>

<div class="card">
    <div class="card-body">
    <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Task Title</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->user->username}}</td>
                <td><a href="{{$data->link}}" target='_blank'>{{$data->Task->title}}</a></td>
                <td>{{$data->amount}}</td>
                <td>{{$data->created_at}}</td>
                <td><span class="badge bg-success">{{$data->status}}</span></td>
                <td>
                    <div class="btn-group">
                        <a href="{{route('admin.task.verification.approve',$data->id)}}" onclick="confirmation(event)"  class="btn btn-success">Approved</a>
                        <a class="btn btn-danger btn-sm " onclick="confirmation(event)"    href="{{route('admin.task.verification.reject',$data->id)}}" >  Reject</a>
                    </div>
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

