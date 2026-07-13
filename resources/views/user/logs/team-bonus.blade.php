@extends('layouts.user')
@section('title', 'Team Bonus')
@section('content')

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h5 class="te-page-title mb-0">Team Bonus</h5>
        </div>

        <!-- Error Messages -->
        @if (count($errors) > 0)
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Team Bonus Table -->
        <div class="te-table-wrap">
            <div class="">
                <div class="table-responsive">
                    <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>From</th>
                                <th>Currency</th>
                                <th>Bonus</th>
                                <th>Percentage</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        $(document).ready(function() {
            getAjaxDataTable();

            function getAjaxDataTable() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $('#pendingWithdrawTable').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    pageLength: 10,
                    scrollX: false,
                    order: [
                        [0, "desc"]
                    ],
                    destroy: true,

                    ajax: "{{ route('user.team.bonus.ajax') }}",

                    columns: [{
                            data: 'DT_RowIndex',
                            name: 'DT_RowIndex',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'username',
                            name: 'u.username',
                            orderable: true,
                            searchable: true
                        },
                        {
                            data: 'from',
                            name: 'from',
                            orderable: false,
                            searchable: false
                        },
                        {
                            data: 'currency',
                            name: 'currency',
                            defaultContent: 'n/a',
                            searchable: true
                        },
                        {
                            data: 'amount',
                            name: 'amount'
                        },
                        {
                            data: 'percentage',
                            name: 'percentage',
                            searchable: false
                        },
                        {
                            data: 'created_at',
                            name: 'reff_earnings.created_at',
                            title: "Created At",
                            orderable: true,
                            searchable: true,
                            render: function(data, type, row) {
                                var created_date = new Date(row.created_at);
                                return created_date.toISOString().slice(0, 10);
                            }
                        }
                    ],
                    
                    "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        "t" +
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                    "initComplete": function() {
                        $('.dataTables_wrapper').addClass('datatable-dark');
                    }
                });
            }
        });
    </script>

@endsection

@section('css')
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
@endsection
