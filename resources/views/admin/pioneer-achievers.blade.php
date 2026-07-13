@extends('layouts.admin')
@section('title', 'Pioneer Achievers')
@section('content')
    <style>
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: #111;
            color: #fff;
            border: 1px solid #333;
            border-radius: 5px;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            border-radius: 5px !important;
            padding: 4px 8px !important;
            margin: 0 2px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #007bff !important;
            border-color: #007bff !important;
            color: #fff !important;
        }

        /* Search box RIGHT SIDE */
        .dataTables_wrapper .dataTables_filter {
            text-align: right !important;
        }

        .dataTables_wrapper .dataTables_filter label {
            width: 100%;
        }

        .dataTables_wrapper .dataTables_filter input {
            float: right;
            display: inline-block;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0 mt-2">Pioneer Achievers</h2>
                </div>
            </div>

            <div class="te-panel">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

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
                                @foreach ($pioneerAchievers as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->User->username ?? '' }}</td>
                                        <td>{{ $data->full_name }}</td>
                                        <td>{{ $data->identity_number }}</td>
                                        <td>{{ $data->contact_number }}</td>
                                        <td>{{ $data->country }}</td>
                                        <td>{{ $data->state }}</td>
                                        <td>{{ $data->address }}</td>
                                        <td>{{ $data->created_at }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('js')
        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Latest pioneer achievers first (Created At column)
                    "order": [
                        [8, 'desc']
                    ],
                    "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        "t" +
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                    "initComplete": function() {
                        $('.dataTables_wrapper').addClass('datatable-dark');
                    }
                });

            });
        </script>

    @endsection
