@extends('layouts.admin')
@section('title','Pioneer Achievers')
@section('content')

<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pioneer Achievers</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Pioneer Achievers</h2>
</div>
</div>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Identity Number</th>
                <th>Contact Number</th>
                <th>Country</th>
                <th>State</th>
                <th>Address</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pioneerAchievers as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->User->username ?? ''}}</td>
                <td>{{$data->full_name}}</td>
                <td>{{$data->identity_number}}</td>
                <td>{{$data->contact_number}}</td>
                <td>{{$data->country}}</td>
                <td>{{$data->state}}</td>
                <td>{{$data->address}}</td>
                <td>{{$data->created_at}}</td>
            </tr>
            @endforeach
            </tbody>
        </table>
        </div>
    </div>
</div>
</div>

@endsection