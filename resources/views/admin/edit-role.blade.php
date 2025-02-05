@extends('layouts.admin')
@section('title','Edit Role')
@section('content')

<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{route('admin.users')}}">Users</a></li>
    <li class="breadcrumb-item active">Edit Role</li>
    </ol>
</nav>

    <div class="row g-3 mb-4">
        <div class="col-auto">
            <h2 class="mb-0">{{$user->username}}</h2>
        </div>
    </div>

    <div class="row">
    <div class="col-sm-12">
        <div class="card min-height-500">
            <div class="card-body">
                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="form form-horizontal roles-form" action="{{ route('admin.update.role', $user->id) }}" method="POST">
                    @csrf
                 
                    <div class="form-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <label for="data-name">Name</label>
                                        <input type="text" readonly id="fname-icon" class="form-control" name="name" value="{{ $user->name }}" placeholder="Email" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="form-group row">
                                  <div class="col-md-12">
                                    <label for="data-name">Email</label>
                                    <input type="text" readonly id="fname-icon" class="form-control" name="email" value="{{ $user->email }}" placeholder="Email" autocomplete="off" required>
                                  </div>
                                </div>

                                <div class="form-group row">
                                  <div class="col-md-12">
                                    <label for="data-name">Select Role</label>
                                    <select class="form-control" name="role" required>
                                        <option value="" hidden>Select a role</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                  </div>
                                </div>

                                <div class="col-md-12 text-right mt-2">
                                  <div class="btn-group">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <a class="btn btn-danger" href="{{ url()->previous() }}">Cancel</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</div>

@endsection