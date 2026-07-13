@extends('layouts.admin')
@section('title', 'Pending Card Requests')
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
        margin-top: 20px;
        margin-bottom: 20px;
    }

    .btn-custom:active {
        background-color: #444 !important;
        border-color: #444 !important;
    }

    /* Active button state */
    .btn-custom.active {
        background-color: #555 !important;
        border-color: #555 !important;
        color: #fff !important;
    }
</style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Pending Card Requests</h2>
                </div>
            </div>
            
            <div class="btn-group">
                <a href="{{ route('admin.pending.cards') }}"
                    class="{{ request()->routeIs('admin.pending.cards') ? 'active' : '' }} btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.cards') }}"
                    class="{{ request()->routeIs('admin.approved.cards') ? 'active' : '' }} btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.cards') }}"
                    class="{{ request()->routeIs('admin.rejected.cards') ? 'active' : '' }} btn btn-custom">Rejected</a>
            </div>

            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>Rate</th>
                                    <th>Payment Method</th>
                                    <th>Transaction Id</th>
                                    <th>Status</th>
                                    <th>Attachment</th>

                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cards as $data)
                                    <tr>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->user->username }}</td>
                                        <td>{{ $data->plan->title }}</td>
                                        <td>{{ number_format($data->amount, 2) }}</td>
                                        <td>{{ $data->currency ?? '' }}</td>
                                        <td>{{ $data->rate ?? '' }}</td>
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
                                            <td><a target="_blank"
                                                    href="{{ route('attachment.purchase-card', $data->id) }}"><img
                                                        width="80" height="80"
                                                        src="{{ route('attachment.purchase-card', $data->id) }}"
                                                        alt=""></a></td>
                                        @else
                                            <td>N/A</td>
                                        @endif


                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.card.approve', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success"><i
                                                        class="fa-solid fa-check-circle"></i> Approved</a>
                                                <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                    data-id="{{ $data->id }}"
                                                    data-username="{{ $data->user->username }}"
                                                    data-amount="{{ number_format($data->amount, 2) }}"
                                                    data-action="{{ route('admin.card.reject') }}"> <i
                                                        class="fas fa-ban"></i> Reject</a>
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
                        <h5 class="modal-title" id="exampleModalLabel">Reject Card Upgrade Request</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Card Upgrade Request of') <span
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


    @endsection
    @section('js')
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
        // Latest pending card requests first (Date column)
        "order": [
            [11, "desc"]
        ],
        "dom":
            "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" + 
            "t" +
            "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

        "initComplete": function() {
            $('.dataTables_wrapper').addClass('datatable-dark');
        }
    });

});
</script>

    @endsection
