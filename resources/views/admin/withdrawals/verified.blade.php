@extends('layouts.admin')
@section('title', 'Verified Withdrawals')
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
    {{-- <style>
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
    </style> --}}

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

        /* On medium and larger screens, keep buttons inline
        @media (min-width: 768px) {
            .btn-group .btn {
                flex: 0 1 auto;
                /* Allow buttons to resize normally on larger screens */
            }
        } */
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Verified Withdrawals</h2>
                </div>
            </div>

            @if (count($errors) > 0)
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- <div class="btn-group">
                <a href="{{ route('admin.withdraw') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.withdraw.verified') }}" class="btn btn-custom">Verified</a>
                <a href="{{ route('admin.withdraw.approved') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.withdraw.paid') }}" class="btn btn-custom">Paid</a>
                <a href="{{ route('admin.withdraw.rejected') }}" class="btn btn-custom">Rejected</a>
            </div>
            <div class="btn-group">
                <button data-bs-toggle="modal" data-bs-target="#downloadCsv" class=" btn-custom"><i
                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                <button data-bs-toggle="modal" data-bs-target="#uploadCsv" class=" btn-custom"><i
                        class="fa-solid fa-file-csv"></i> Upload CSV</button>

            </div> --}}
            <div class="btn-group mt-2">
                <a href="{{ route('admin.withdraw') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.withdraw.verified') }}" class="btn btn-custom">Verified</a>
                <a href="{{ route('admin.withdraw.approved') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.withdraw.paid') }}" class="btn btn-custom">Paid</a>
                <a href="{{ route('admin.withdraw.rejected') }}" class="btn btn-custom">Rejected</a>
            </div>
            <div class="btn-group mt-2">
                <button data-bs-toggle="modal" data-bs-target="#downloadCsv" class="btn btn-custom"><i
                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                <button data-bs-toggle="modal" data-bs-target="#addWithdraw" class="btn btn-custom"><i
                        class="fa-solid fa-dollar"></i> Add Withdraw</button>
                <button data-bs-toggle="modal" data-bs-target="#p2ptransfer" class="btn btn-custom"><i
                        class="fa-solid fa-dollar"></i> P2P Transfer</button>
            </div>
            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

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
                                    <th>Date</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($withdrawals as $data)
                                    @php
                                        $isPromoWinningWithdraw = $data->withdraw_method === 'eid-reward';
                                        $displayAmount = $isPromoWinningWithdraw ? ((float) $data->amount / 270) : (float) $data->amount;
                                        $displayCharges = $isPromoWinningWithdraw ? ((float) $data->charges / 270) : (float) $data->charges;
                                        $displayCurrency = $isPromoWinningWithdraw ? 'USD' : ($data->currency ?? 'USD');
                                        $grossAmount = (float) $data->amount + (float) $data->charges;
                                        $rejectModalAmountUsd = (($data->currency ?? 'USD') === 'PKR')
                                            ? ($grossAmount / 270)
                                            : $grossAmount;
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
                                        @if ($data->status == 'proccess')
                                            <td><span class="badge bg-info">Verified</span></td>
                                        @else
                                            <td><span class="badge bg-success">{{ $data->status }}</span></td>
                                        @endif
                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.approve.withdraw', $data->id) }}"
                                                    onclick="confirmation(event)" class="btn btn-success">Approved</a>
                                                <a class="btn btn-outline-danger btn-sm rejectBtn"
                                                    data-id="{{ $data->id }}"
                                                    data-amount="{{ number_format($rejectModalAmountUsd, 2) }}"
                                                    data-action="{{ route('admin.reject.withdraw') }}"> <i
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
                        <h5 class="modal-title" id="exampleModalLabel">Reject Withdraw Confirmation</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <p>@lang('Are you sure to') <span class="font-weight-bold">@lang('reject')</span> $<span
                                    class="font-weight-bold withdraw-amount text-success"></span> @lang('Withdraw') <span
                                    class="font-weight-bold withdraw-user"></span>?</p>

                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Reason for Rejection')</label>
                                <textarea name="message" id="message" placeholder="Reason for Rejection" class="form-control" rows="5"></textarea>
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
                        <form action="{{ route('admin.withdrawal.download') }}" method="POST" id="withdrawCsvForm">
                            @csrf
                            <input type="hidden" name="excluded_usernames" id="excludedUsernamesInput">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">From</label>
                                        <input type="date" class="form-control" name="from">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">To</label>
                                        <input type="date" class="form-control" name="to">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Status</label>
                                <select name="status" id="" class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="cancel">Rejected</option>
                                    <option value="proccess">Verified</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>
                            <div class="form-group mt-2">
                                <label>Excluded Usernames</label>
                                <div class="d-flex gap-2">
                                    <input type="text" class="form-control" id="excludedUsernamesPreview"
                                        placeholder="No usernames excluded" readonly>
                                    <button type="button" class="btn btn-outline-info btn-sm" id="manageExclusionsBtn">
                                        Manage
                                    </button>
                                </div>
                                <small class="text-muted">These usernames will be skipped in CSV export.</small>
                            </div>
                    </div>
                    <div class="modal-footer">
                        <div class="btn-group">
                            <input type="submit" value="Faysal To Faysal" name="faysal"
                                class="btn btn-success btn-sm">
                            <input type="submit" value="Other Banks" name="other" class="btn btn-danger btn-sm">
                            <input type="submit" value="All Data" name="all" class="btn btn-primary btn-sm">
                            <button class="btn btn-outline-warning" type="button"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Excluded usernames model -->
        <div class="modal fade" id="excludeUsersModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Exclude Usernames</h5>
                        <button class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label for="excludeUsernamesTextarea" class="form-label">
                            Enter usernames (comma or new line separated)
                        </label>
                        <textarea id="excludeUsernamesTextarea" class="form-control" rows="8"
                            placeholder="user1, user2&#10;user3"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary btn-sm" id="saveExcludedUsersBtn">Save</button>
                        <button class="btn btn-outline-warning btn-sm" type="button" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </div>
        </div>



        <!-- Upload Download Model -->
        <div class="modal fade" id="uploadCsv" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Upload Withdrawal CSV</h5><button
                            class="btn btn-close p-1" type="button" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('admin.withdrawal.upload.process') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="csv_file" class="form-label">Select CSV File</label>
                                <input type="file" name="csv_file" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label">Select Status to Apply</label>
                                <select name="status" class="form-control" required>
                                    <option value="">-- Select Status --</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                    <option value="proccess">Verified</option>
                                    <option value="pending">Pending</option>
                                </select>
                            </div>

                            <button class="btn btn-primary">Upload & Update Status</button>
                        </form>
                    </div>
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
                modal.find('.withdraw-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>
        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Default: show latest (highest ID) first
                    "order": [
                        [0, 'desc']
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
        <script>
            $(document).ready(function() {
                const storageKey = 'withdraw_csv_excluded_usernames';
                let excludeModalInstance = null;

                function normalizeUsernames(rawValue) {
                    const parts = (rawValue || '')
                        .split(/[\n,]+/)
                        .map(item => item.trim())
                        .filter(Boolean);
                    return [...new Set(parts)];
                }

                function updateExcludedFields(usernames) {
                    const csvValue = usernames.join(',');
                    const previewValue = usernames.length ? usernames.join(', ') : '';

                    $('#excludedUsernamesInput').val(csvValue);
                    $('#excludedUsernamesPreview').val(previewValue);
                }

                const savedExcludedRaw = localStorage.getItem(storageKey) || '';
                const savedExcluded = normalizeUsernames(savedExcludedRaw);
                updateExcludedFields(savedExcluded);

                $('#manageExclusionsBtn').on('click', function() {
                    $('#excludeUsernamesTextarea').val($('#excludedUsernamesInput').val());
                    if (!excludeModalInstance) {
                        excludeModalInstance = new bootstrap.Modal(document.getElementById('excludeUsersModal'));
                    }
                    excludeModalInstance.show();
                });

                $('#saveExcludedUsersBtn').on('click', function() {
                    const usernames = normalizeUsernames($('#excludeUsernamesTextarea').val());
                    const csvValue = usernames.join(',');

                    localStorage.setItem(storageKey, csvValue);
                    updateExcludedFields(usernames);

                    if (excludeModalInstance) {
                        excludeModalInstance.hide();
                    }
                });
            });
        </script>

    @endsection
