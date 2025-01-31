@extends('layouts.admin')
@section('title','Tasks')
@section('content')

<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item active">Tasks</li>
    </ol>
</nav>
<div class="mb-9">
<div class="row g-3 mb-4">
<div class="col-auto">
    <h2 class="mb-0">Disable Tasks</h2>
</div>
</div>
<a href="{{route('admin.task.create')}}" class="btn btn-sm btn-primary"><span class="fas fa-plus me-2"></span> ADD NEW</a>
<a href="{{route('admin.tasks')}}" class="btn btn-sm btn-success"><span class="fas fa-arrow-up me-2"></span> Active Tasks</a>
<a href="{{route('admin.tasks.disable')}}" class="btn btn-sm btn-danger"><span class="fas fa-arrow-up me-2"></span> Disable Tasks</a>

<div class="card mt-2">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Task Type</th>
                <th>Social Media</th>
                <th>Link</th>
                <th>Total Views</th>
                <th>View By</th>
                <th>Earning</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tasks as $data)
            <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{$data->title}}</td>
                <td>{{$data->task_type}}</td>
                <td>{{$data->social_media}}</td>
                <td>{{$data->link}}</td>
                <td><span class="badge bg-primary">{{$data->views->count() ?? ''}}</span> </td>
                <td>
                <button class="btn btn-sm btn-warning dropdown-toggle" id="activeLinkExample" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Show</button>
                <div class="dropdown-menu" aria-labelledby="activeLinkExample">
                @foreach($data->views as $users )
                <a class="dropdown-item" href="#">{{$users->User->username ?? ''}}</a>
                @endforeach
                </div>
                </td>
                <td>{{$data->amount}}</td>
                <td>{{$data->created_at}}</td>
                <td><span class="badge bg-success">{{$data->status}}</span></td>

                <td>
                   <div class="btn-group">
                <div class="btn-group me-1">
                    <button class="btn dropdown-toggle mb-1 btn-primary" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Primary</button>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{route('admin.task.edit',$data->id)}}">Edit</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.task.activate',$data->id)}}">Activate</a>
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.task.disable',$data->id)}}">Disable</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" onclick="confirmation(event)" href="{{route('admin.task.delete',$data->id)}}">Delete</a>
                       </div>
                    </div>
                 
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