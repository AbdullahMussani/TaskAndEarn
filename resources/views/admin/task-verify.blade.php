@extends('layouts.admin')
@section('title', 'Task Verification')
@section('heading', 'Task Verification')
@section('content')

    <div class="content">
        <div class="row gx-6 gy-3 mb-4 mt-2 align-items-center">
            <div class="col-auto">
                <h3 class="mb-0"> @yield('heading') </h3>
            </div>
        </div>

        <div class="te-panel">
            <div class="">
                <div class="table-responsive">
                    <table class="table te-table align-middle mb-0">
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
                            @foreach ($tasks as $data)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $data->user->username }}</td>
                                    <td><a href="{{ $data->link }}" target='_blank'>{{ $data->Task->title }}</a></td>
                                    <td>{{ $data->amount }}</td>
                                    <td>{{ $data->created_at }}</td>
                                    <td><span class="badge bg-success">{{ $data->status }}</span></td>
                                    <td>
                                        <div class="btn-group me-2">
                                            <a href="{{ route('admin.task.verification.approve', $data->id) }}"
                                                onclick="confirmation(event)" class="btn btn-success me-2">Approved</a>
                                            <a class="btn btn-danger btn-sm " onclick="confirmation(event)"
                                                href="{{ route('admin.task.verification.reject', $data->id) }}"> Reject</a>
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
