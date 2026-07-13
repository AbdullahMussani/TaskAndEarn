@extends('layouts.admin')
@section('title', 'Paid Withdrawals')
@section('content')

    <style>
        /* Prevent Title Column from breaking into multiple lines */
        table td:nth-child(14),
        table th:nth-child(14) {
            white-space: nowrap !important;
            max-width: 300px;
            /* Adjust as needed */
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }


        /* ====== DATATABLE DARK THEME + LAYOUT ====== */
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

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #222 !important;
        }

        /* Search box ko right side pe le jane ke liye */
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
        /* Update the button group for alignment */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
            /* Allows buttons to wrap on smaller screens */
        }

        .btn-group .btn {
            flex: 1 1 auto;
            display: inline-block;
            white-space: nowrap;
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

        /* .btn-custom:active {
                background-color: #444 !important;
                border-color: #444 !important;
            } */
    </style>


    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Paid Withdrawals</h2>
                </div>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.withdraw') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.withdraw.verified') }}" class="btn btn-custom">Verified</a>
                <a href="{{ route('admin.withdraw.approved') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.withdraw.paid') }}" class="btn btn-custom">Paid</a>
                <a href="{{ route('admin.withdraw.rejected') }}" class="btn btn-custom">Rejected</a>
            </div>
            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        {{-- IMPORTANT: id add kiya --}}
                        <table id="withdrawTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Trx</th>
                                    <th>Username</th>
                                    <th>Method</th>
                                    <th>Amount</th>
                                    <th>Charges</th>
                                    <th>Currency</th>
                                    <th>Account Type</th>
                                    <th>Bank Name</th>
                                    <th>Account title</th>
                                    <th>Account Number</th>
                                    <th>Status</th>
                                    <th>Attachment</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($withdrawals as $data)
                                    @php
                                        $isPromoWinningWithdraw = $data->withdraw_method === 'eid-reward';
                                        $displayAmount = $isPromoWinningWithdraw ? ((float) $data->amount / 270) : (float) $data->amount;
                                        $displayCharges = $isPromoWinningWithdraw ? ((float) $data->charges / 270) : (float) $data->charges;
                                        $displayCurrency = $isPromoWinningWithdraw ? 'USD' : ($data->currency ?? 'USD');
                                    @endphp
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->User->username ?? '' }}</td>
                                        <td>{{ $data->withdraw_method ?? 'N/A' }}</td>
                                        <td>{{ number_format($displayAmount, 4) }}</td>
                                        <td>{{ number_format($displayCharges, 4) }}</td>
                                        <td>{{ $displayCurrency }}</td>
                                        <td>{{ $data->account_type ?? optional($data->accounts)->account_type ?? 'N/A' }}</td>
                                        <td>{{ str_replace('_', ' ', optional($data->accounts)->bank_name ?? 'n/a') }}</td>
                                        <td>{{ optional($data->accounts)->account_title ?? 'n/a' }}</td>
                                        <td>{{ $data->account_number ?? optional($data->accounts)->account_number ?? 'N/A' }}</td>
                                        <td><span class="badge bg-warning">{{ $data->status }}</span></td>
                                        <td>
                                            @if ($data->attachment_data)
                                                <a target="_blank"
                                                    href="{{ route('attachment.withdraw', $data->id) }}">
                                                    <img width="80" height="80"
                                                        src="{{ route('attachment.withdraw', $data->id) }}" alt="">
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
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

                $('#withdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Latest paid withdrawals first (Date column)
                    "order": [
                        [13, 'desc']
                    ],
                    "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        // TOP (entries + search)
                        "t" + // TABLE
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>", // BOTTOM (info + pagination)

                    "initComplete": function() {
                        $('.dataTables_wrapper').addClass('datatable-dark');
                    }
                });

            });
        </script>
    @endsection
