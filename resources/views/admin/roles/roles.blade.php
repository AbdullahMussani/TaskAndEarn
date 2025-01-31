@extends('layouts.admin')
@section('title','Roles')
@section('heading','Roles')
@section('content')
<div class="content">
<nav class="mb-3" aria-label="breadcrumb">
<ol class="breadcrumb mb-0">
<li class="breadcrumb-item"><a href="{{route('admin.dashboard')}}">Dashboard</a></li>
<li class="breadcrumb-item active">Roles</li>
</ol>
</nav>
<h2 class="mb-2"> @yield('heading') </h2>
      
<div class="row">
    <!-- col-md-6 -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
        <p>
        @foreach($roles as $role)
        <button class="btn btn-phoenix-secondary ms-sm-2 mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $role->id }}" aria-expanded="false" aria-controls="collapse{{ $role->id }}">   {{ $role->name }}</button>
        </p>
            <div class="collapse" id="collapse{{ $role->id }}">
            <div class="border border-translucent p-3 rounded"> 
                @foreach($role->permissions as $permission)
                <span class="badge badge-phoenix fs-10 badge-phoenix-success text-capitalize ">{{ str_replace('_', ' ', $permission->name) }}<span class="ms-1" data-feather="check" style="height:12.8px;width:12.8px;"></span></span>
                @endforeach
                <div class="text-right mt-4">
                    <a href="{{ route('admin.roles.edit', $role->id) }}" class="btn btn-primary me-1 mb-1">Update {{ $role->name }} role</a>
                </div>
                   </div>
            </div>
        @endforeach
    </div>
    </div>
    </div>
    <!-- col-md-6 -->
     <div class="col-md-6">
     <div class="card min-height-500">
            <div class="card-body">
                <h4 class="pb-1">Add new Role</h4>

                @if (count($errors) > 0)
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                   <form class="form form-horizontal roles-form" action="{{ route('admin.roles.store') }}" method="POST">
                    @csrf
                    <div class="form-body">
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group row">
                                    <div class="col-md-12 mb-4">
                                        <div class="position-relative has-icon-left">
                                            <input type="text" id="fname-icon" class="form-control" name="name" placeholder="Role Name" autocomplete="off" required>
                                            <div class="form-control-position">
                                          
            
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="table-responsive border rounded px-1 ">
                                    <h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2 mb-2"><i class="feather icon-lock mr-50"></i>Permission</h6>
                                    <ul class="list-group list-group-flush mb-2">
                                        @foreach($permissions as $permission)
                                        <li class="list-group-item">
                                            <input class="form-check-input" type="checkbox" id="{{ $permission->id }}" value="{{ $permission->id }}" name="permissions[]" checked>
                                            <label class="form-check-label text-capitalize float-right font-weight-bold" for="{{ $permission->id }}">{{ str_replace('_', ' ', $permission->name) }}</label>
                                        </li>
                                        @endforeach

                                    </ul>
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
     <!-- end col -->
</div>
</div>
@endsection

