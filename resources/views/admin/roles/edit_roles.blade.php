@extends('layouts.admin')
@section('title', 'Roles')
@section('heading', 'Update Roles')
@section('content')

    <style>
        /* Panel Styling */
        .te-panel {
            background: var(--surface-dark);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.5);
        }

        /* Form Styling */
        form {
            margin-top: 20px;
        }

        /* Form Label */
        .form-label {
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
        }

        /* Form Fields */
        .form-control,
        .form-select {
            background-color: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: none;
        }

        /* Form Validation */
        .needs-validation .form-control:invalid,
        .needs-validation .form-select:invalid {
            border-color: #dc3545;
        }

        .needs-validation .form-control:valid,
        .needs-validation .form-select:valid {
            border-color: #28a745;
        }

        /* Form Validation Feedback */
        .invalid-feedback,
        .valid-feedback {
            color: #dc3545;
            /* Red for invalid feedback */
        }

        .valid-feedback {
            color: #28a745;
            /* Green for valid feedback */
        }

        /* Button Styling */
        .btn-group .btn {
            font-weight: 600;
            border-radius: 5px;
            padding: 12px 20px;
        }

        /* Role Buttons Styling */
        .btn-group .btn-info {
            background-color: #017dc7;
            /* Blue */
            border: none;
            color: #fff;
        }

        .btn-group .btn-info:hover {
            background-color: rgba(1, 125, 199, 0.8);
        }

        .btn-group .btn-success {
            background-color: #62BC40;
            /* Green */
            border: none;
            color: #fff;
        }

        .btn-group .btn-success:hover {
            background-color: rgba(98, 188, 64, 0.8);
        }

        /* Accordion Button */
        .btn-phoenix-secondary {
            background-color: var(--bg-dark);
            color: var(--text);
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .btn-phoenix-secondary:hover {
            background-color: rgba(98, 188, 64, 0.8);
            /* Green Hover */
        }

        /* Permission Badge */
        .badge-phoenix {
            background-color: var(--primary);
            color: var(--text);
        }

        .badge-phoenix-success {
            background-color: #62BC40;
            color: var(--text);
        }

        .form-check-label {
            color: var(--text);
            font-size: 14px;
        }

        .form-check-input {
            background-color: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-check-input:checked {
            background-color: var(--primary);
        }

        .list-group-item {
            background-color: var(--bg-dark);
            color: var(--text);
        }
    </style>

    <div class="content">

        <h2 class="mb-4 mt-2"> @yield('heading') </h2>
        <div class="row">

            <div class=" te-panel col-sm-12">
                <div class=" min-height-500">
                    <div class="te-panel">

                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form class="form form-horizontal roles-form" action="{{ route('admin.roles.update', $role->id) }}"
                            method="POST">
                            @csrf
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="form-group row">
                                            <div class="col-md-12 mb-4">
                                                <div class="position-relative has-icon-left">
                                                    <input type="text" id="fname-icon" class="form-control"
                                                        name="name" value="{{ $role->name }}" placeholder="Role Name"
                                                        autocomplete="off" required>
                                                    <div class="form-control-position">
                                                        <i class="feather icon-zap"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>



                                    <div class="col-12">
                                        <div class="table-responsive border rounded px-1 ">
                                            <h6 class="border-bottom py-1 mx-1 mb-0 font-medium-2"><i
                                                    class="feather icon-lock mr-50"></i>Permission</h6>
                                            <ul class="list-group list-group-flush">

                                                @foreach ($permissions as $permission)
                                                    <li class="list-group-item">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="{{ $permission->id }}" value="{{ $permission->id }}"
                                                            name="permissions[]"
                                                            @if (in_array($permission->id, $role->permissions->pluck('id')->toArray())) checked @endif>
                                                        <label
                                                            class="form-check-label text-capitalize float-right font-weight-bold"
                                                            for="{{ $permission->id }}">{{ str_replace('_', ' ', $permission->name) }}</label>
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
        </div>
    </div>
@endsection
