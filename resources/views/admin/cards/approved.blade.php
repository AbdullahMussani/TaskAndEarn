@extends('layouts.admin')
@section('title', 'Approved Card Requests')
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
                    <h2 class="mb-0">Approved Card Requests</h2>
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($deposits as $data)
                                    <tr>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->user->username }}</td>
                                        <td>{{ $data->plan->title }}</td>
                                        <td>{{ number_format($data->amount, 2) }}</td>
                                        <td>{{ $data->currency ?? '' }}</td>
                                        <td>{{ $data->rate ?? '270' }}</td>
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
        "order": [
            [10, 'desc']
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
