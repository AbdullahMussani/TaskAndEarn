@extends('layouts.admin')
@section('title', 'Approved Investments')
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
            margin-top: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        #profitResumeListModal .modal-content,
        #profitResumeAddModal .modal-content,
        #profitResumePlanModal .modal-content {
            background: #111;
            color: #fff;
            border: 1px solid #333;
        }

        #profitResumeListModal .modal-header,
        #profitResumeAddModal .modal-header,
        #profitResumePlanModal .modal-header {
            border-bottom: 1px solid #333;
        }

        #profitResumeListModal .modal-footer,
        #profitResumeAddModal .modal-footer,
        #profitResumePlanModal .modal-footer {
            border-top: 1px solid #333;
        }

        #profitResumeListModal .form-control,
        #profitResumeAddModal .form-control,
        #profitResumePlanModal .form-control {
            background: #1a1a1a;
            color: #fff;
            border: 1px solid #333;
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0">Approved Investments</h2>
                </div>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.pending.investments') }}" class="btn btn-custom">Pending</a>
                <a href="{{ route('admin.approved.investments') }}" class="btn btn-custom">Approved</a>
                <a href="{{ route('admin.rejected.investments') }}" class="btn btn-custom">Rejected</a>
                <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#profitResumeAddModal">
                    Add Profit Resume User
                </button>
                <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#profitResumeListModal">
                    View Profit Resume List
                </button>
                <button type="button" class="btn btn-custom" data-bs-toggle="modal" data-bs-target="#profitResumePlanModal">
                    Plan Wise Profit Resume
                </button>
            </div>

            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="te-panel">
                <div class="card-body">
                    <div class="table-responsive">

                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">

                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Trx</th>
                                    <th>Username</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>Rate</th>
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
                                        <td>{{ $data->user->username ?? 'N/A' }}</td>
                                        <td>{{ $data->investPlan->name ?? '' }}</td>
                                        <td>{{ number_format($data->amount ?? '', 3) }}</td>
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
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal"
                                                    data-image="{{ route('attachment.investment', $data->id) }}"
                                                    style="cursor: pointer; font-size: 20px;"><i
                                                        class="fa fa-eye "></i></button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td><span class="badge bg-primary">{{ $data->invest_type ?? '' }}</span></td>
                                        <td>{{ $data->created_at }}</td>
                                        <td>
                                            <div class="btn-group me-1">
                                                <button class="btn dropdown-toggle mb-1 btn-primary" type="button"
                                                    data-bs-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">Action</button>
                                                <div class="dropdown-menu">
                                                    @if ($data->invest_type == 'real')
                                                        <a class="dropdown-item" onclick="confirmation(event)"
                                                            href="{{ route('admin.invest.gift', $data->id) }}">Make Gift
                                                            Investment</a>
                                                    @else
                                                        <a class="dropdown-item" onclick="confirmation(event)"
                                                            href="{{ route('admin.invest.real', $data->id) }}">Make Real
                                                            Investment</a>
                                                    @endif
                                                    @can('admin_revert_investment')
                                                        <a class="dropdown-item" onclick="confirmation(event)"
                                                            href="{{ route('admin.invest.revert', $data->id) }}">Revert
                                                            Investment</a>
                                                    @endcan
                                                </div>
                                                <a class="btn btn-danger btn-sm addProfit" data-id="{{ $data->id }}"
                                                    data-username="{{ $data->user->username }}"
                                                    data-amount="{{ number_format($data->amount, 2) }}"
                                                    data-action="{{ route('admin.add.profit') }}"> Add Profit</a>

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



        <!-- Profit Resume Whitelist: Add User -->
        <div class="modal fade" id="profitResumeAddModal" tabindex="-1" aria-labelledby="profitResumeAddModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profitResumeAddModalLabel">Add Profit Resume User</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('admin.profit.resume.whitelist.store') }}">
                        @csrf
                        <div class="modal-body">
                            <p class="text-white-50 small mb-3">
                                Plans created on or after <strong>15 April 2026</strong> receive daily profit automatically from 1 June 2026.
                                For users whose plans were created <strong>before 15 April 2026</strong>, add their username here to start daily profit.
                            </p>
                            <div class="form-group">
                                <label for="profitResumeUsername" class="form-label">Username</label>
                                <input type="text" name="username" id="profitResumeUsername" class="form-control" placeholder="Enter username" required autofocus>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-outline-primary">Save</button>
                            <button type="button" class="btn btn-outline-warning" data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profit Resume Whitelist: List -->
        <div class="modal fade" id="profitResumeListModal" tabindex="-1" aria-labelledby="profitResumeListModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profitResumeListModalLabel">Profit Resume Whitelist (Legacy Users)</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>User ID</th>
                                        <th>Added By</th>
                                        <th>Added At</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($profitResumeWhitelist as $entry)
                                        <tr>
                                            <td>{{ $entry->id }}</td>
                                            <td>{{ $entry->user->username ?? 'N/A' }}</td>
                                            <td>{{ $entry->user_id }}</td>
                                            <td>{{ $entry->addedByAdmin->username ?? 'N/A' }}</td>
                                            <td>{{ $entry->created_at?->format('Y-m-d H:i') }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.profit.resume.whitelist.destroy', $entry->id) }}" onsubmit="return confirm('Remove this user from profit resume whitelist?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-white-50">No legacy users whitelisted yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-warning" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Plan Wise Profit Resume -->
        <div class="modal fade" id="profitResumePlanModal" tabindex="-1" aria-labelledby="profitResumePlanModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profitResumePlanModalLabel">Plan Wise Profit Resume</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-white-50 small mb-3">
                            Select a plan and click <strong>Run Profit</strong>. All users with an <strong>approved</strong> and <strong>real</strong> investment on that plan will start receiving daily profit normally, and their profit-balance / spread-income withdraw will open.
                        </p>
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Plan</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($investPlans as $plan)
                                        @php
                                            $isEnabled = in_array((int) $plan->id, $whitelistedPlanIds ?? [], true);
                                        @endphp
                                        <tr>
                                            <td>{{ $plan->id }}</td>
                                            <td>{{ $plan->name }}</td>
                                            <td>{{ $plan->amount }}</td>
                                            <td>
                                                @if ($isEnabled)
                                                    <span class="badge bg-success">Profit Running</span>
                                                @else
                                                    <span class="badge bg-secondary">Not Enabled</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    @if (!$isEnabled)
                                                        <form method="POST" action="{{ route('admin.profit.resume.plan.whitelist.store') }}">
                                                            @csrf
                                                            <input type="hidden" name="invest_plan_id" value="{{ $plan->id }}">
                                                            <button type="submit" class="btn btn-outline-primary btn-sm">Enable</button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('admin.profit.resume.plan.whitelist.run') }}" onsubmit="return confirm('Run profit for {{ $plan->name }}? All approved real users on this plan will start earning and can withdraw.');">
                                                        @csrf
                                                        <input type="hidden" name="invest_plan_id" value="{{ $plan->id }}">
                                                        <button type="submit" class="btn btn-success btn-sm">Run Profit</button>
                                                    </form>
                                                    @if ($isEnabled)
                                                        @php
                                                            $planEntry = $profitResumePlanWhitelist->firstWhere('invest_plan_id', $plan->id);
                                                        @endphp
                                                        @if ($planEntry)
                                                            <form method="POST" action="{{ route('admin.profit.resume.plan.whitelist.destroy', $planEntry->id) }}" onsubmit="return confirm('Disable profit resume for {{ $plan->name }}?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger btn-sm">Disable</button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-white-50">No investment plans found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-warning" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rejected Model -->
        <div class="modal fade" id="rejectedModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Add Profit</h5><button class="btn btn-close p-1"
                            type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="" method="post">
                            @csrf
                            <input type="hidden" name="id" id="depositId">
                            <div class="form-group">
                                <label class="font-weight-bold mt-2">@lang('Percentage')</label>
                                <input type="text" name="percentage" id="" class="form-control" placeholder=""
                                    required>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">From</label>
                                        <input type="date" name="from" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">To</label>
                                        <input type="date" name="to" class="form-control" required>
                                    </div>
                                </div>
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
                @if (session('error'))
                    var addModal = new bootstrap.Modal(document.getElementById('profitResumeAddModal'));
                    addModal.show();
                @elseif (session('message') && str_contains(session('message'), 'whitelist'))
                    var listModal = new bootstrap.Modal(document.getElementById('profitResumeListModal'));
                    listModal.show();
                @endif
            });
        </script>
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
            $('.addProfit').on('click', function() {
                var modal = $('#rejectedModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#depositId').val($(this).data('id'));
                modal.find('.withdraw-amount').text($(this).data('amount'));
                modal.find('.deposit-user').text($(this).data('username'));
                modal.modal('show');
            });
        </script>

        <script>
            $(document).ready(function() {

                $('#pendingWithdrawTable').DataTable({
                    "pageLength": 10,
                    "lengthMenu": [10, 25, 50, 100],
                    "ordering": true,
                    // Default: show latest (newest date) first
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
