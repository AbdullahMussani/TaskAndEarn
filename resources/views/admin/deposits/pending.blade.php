@extends('layouts.admin')
@section('title', 'Pending Deposits')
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

    <style>
        /* Custom button color class */
        .btn-custom {
            background-color: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            padding: 6px 15px !important;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.25s ease;
        }

        .btn-custom:hover {
            background-color: #555 !important;
            border-color: #555 !important;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            /* Adds a gap between the buttons */
            margin-top: 20px;
            margin-bottom: 20px;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Pending Deposits</h2>
                </div>
            </div>
            <div class="btn-group me-2">
                <a href="{{ route('admin.pending.deposits') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.deposits') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.deposits') }}" class="btn btn-custom">Rejected</a>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>trx</th>
                                    <th>Username</th>
                                    <th>Type</th>
                                    <th>Currency</th>
                                    <th>Rate</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Transaction Id</th>
                                    <th>Status</th>
                                    <th>Attachment</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deposits->sortByDesc('created_at') as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->user->username ?? '' }}</td>
                                        <td>{{ $data->detail ?? 'n/a' }}</td>
                                        <td>{{ $data->currency ?? '' }}</td>
                                        <td>{{ $data->rate ?? '' }}</td>
                                        <td>${{ number_format($data->amount, 3) }}</td>
                                        <td>{{ $data->payment_method ?? '' }}</td>
                                        <td>{{ $data->trans_id ?? '' }}</td>
                                        @if ($data->status == 'pending')
                                            <td><span class="badge bg-primary">Pending</span></td>
                                        @elseif($data->status == 'cancel')
                                            <td><span class="badge bg-danger">Cancel</span></td>
                                        @elseif($data->status == 'approved')
                                            <td><span class="badge bg-success">Approved</span></td>
                                        @else
                                            <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        @endif

                                        @if ($data->attachment_data)
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal"
                                                    data-image="{{ route('attachment.deposit', $data->id) }}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td><span class="badge bg-primary">{{ $data->deposit_type }}</span></td>

                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.deposit.approve', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success"><i
                                                        class="fa-solid fa-check-circle"></i> Approved</a>
                                                <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                    data-id="{{ $data->id }}"
                                                    data-username="{{ $data->user->username }}"
                                                    data-amount="{{ number_format($data->amount, 2) }}"
                                                    data-action="{{ route('admin.deposit.reject') }}"> <i
                                                        class="fas fa-ban"></i> Reject</a>
                                                <a class="btn btn-outline-primary btn-sm editBtn"
                                                    data-id="{{ $data->id }}" data-transid="{{ $data->trans_id }}"
                                                    data-user="{{ $data->user->username }}"
                                                    data-amt="{{ number_format($data->amount, 2) }}"
                                                    data-route="{{ route('admin.deposit.update', $data->id) }}"> <i
                                                        class="fas fa-pencil"></i> Edit</a>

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



        <!-- Rejected Model -->
        <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Reject Deposit Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Deposit of') <span
                                    class="font-weight-bold deposit-user"></span>?</p>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                                <textarea name="admin_feedback" required id="message" placeholder="Reason for Rejection" class="form-control"
                                    rows="5"></textarea>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- edit deposit -->
        <!-- Rejected Model -->
        <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Edit Deposit</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Username')</label>
                                <input type="text" readonly class="form-control deposit-user" name="username"
                                    value="" required>

                            </div>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Amount') <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control deposit-amt" name="amount" value=""
                                    required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Transaction Id') <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control deposit-transid" name="trans_id"
                                    value="" required>
                            </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>



        <!-- CSV Download Model -->
        <div class="modal fade" id="downloadCsv" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Download CSV</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.withdrawal.download') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="from" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="to" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Status</label>
                                <select name="status" id="" required class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="cancel">Rejected</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-primary" type="submit">Submit</button>
                        <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- image Model -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="imageModalLabel">Attachmant Preview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @section('js')
        <script>
            $(document).ready(function() {
                $(document).on("click", ".view-image", function(e) {
                    e.preventDefault();
                    var imageUrl = $(this).data("image");
                    $("#modalImage").attr("src", imageUrl);
                    $("#imageModal").modal("show");
                });
            });
        </script>
        <script>
            "use strict";
            $(document).on("click", ".rejectBtn", function(e) {

                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#depositId').val($(this).data('id'));
                modal.find('.withdraw-amount').text($(this).data('amount'));
                modal.find('.deposit-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            "use strict";
            $(document).on("click", ".editBtn", function(e) {

                var modal = $('#editModal');
                modal.find('form').attr('action', $(this).data('route'));
                $('#depositId').val($(this).data('id'));
                modal.find('.deposit-amt').val($(this).data('amt'));
                modal.find('.deposit-user').val($(this).data('user'));
                modal.find('.deposit-transid').val($(this).data('transid'));
                modal.modal('show');
            });
        </script>
        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Latest pending deposits first (Date column)
                    "order": [
                        [12, 'desc']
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
