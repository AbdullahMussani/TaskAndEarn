@extends('layouts.user')
@section('title', 'Rank Salary')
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

    .badge-level {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 600;
        color: #fff;
    }

    .badge-level-1 {
        background: #dc3545;
    }

    .badge-level-2 {
        background: #fd7e14;
    }

    .badge-level-3 {
        background: #ffc107;
    }

    .badge-level-4 {
        background: #28a745;
    }

    .badge-level-5 {
        background: #20c997;
    }

    .badge-level-6 {
        background: #17a2b8;
    }

    .badge-level-7 {
        background: #007bff;
    }

    .badge-level-8 {
        background: #6610f2;
    }

    .badge-level-9 {
        background: #6f42c1;
    }

    .badge-level-10 {
        background: #e83e8c;
    }

    .badge-status-paid {
        background: #28a745;
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
    }

    .badge-status-unpaid {
        background: #dc3545;
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
    }

    .period-badge {
        background: #6c757d;
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
    }

    .salary-amount {
        font-size: 1.1rem;
        font-weight: 700;
    }

    .text-muted-light {
        color: #6c757d !important;
        font-size: 0.85rem;
    }
</style>
@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="container-fluid px-3 px-md-4 py-4">
            <!-- Section Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="te-page-title mb-0">Rank Salary</h5>
            </div>

            <!-- Table Section -->
            <div class="te-panel">
                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table id="rankSalaryTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Parent User</th>
                                    <th>Parent Level</th>
                                    <th>Period</th>
                                    <th>Month/Year</th>
                                    <th>Parent Total Earning</th>
                                    <th>Salary %</th>
                                    <th>Salary Amount</th>
                                    <th>Status</th>
                                    <th class="text-end">Paid At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rankSalaries as $salary)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span class="fw-bold">{{ $salary->parent_user_id ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge-level badge-level-{{ $salary->parent_level ?? 1 }}">
                                                Level {{ $salary->parent_level ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="period-badge">
                                                {{ ucfirst($salary->period ?? 'Monthly') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-white">
                                                {{ $salary->month ? date('F', mktime(0, 0, 0, $salary->month, 1)) : 'N/A' }}
                                                {{ $salary->year ?? '' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="fw-bold">${{ number_format($salary->parent_total_earning ?? 0, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ number_format($salary->salary_percentage ?? 0, 2) }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-success salary-amount">
                                                ${{ number_format($salary->salary_amount ?? 0, 2) }}
                                            </span>
                                            <br>
                                            <small class="text-muted-light">
                                                {{ number_format($salary->salary_percentage ?? 0, 2) }}% of Parent Earning
                                            </small>
                                        </td>
                                        <td>
                                            @if ($salary->is_paid)
                                                <span class="badge-status-paid">
                                                    <i class="bi bi-check-circle"></i> Paid
                                                </span>
                                            @else
                                                <span class="badge-status-unpaid">
                                                    <i class="bi bi-x-circle"></i> Unpaid
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            {{ $salary->paid_at ? \Carbon\Carbon::parse($salary->paid_at)->format('M d, Y H:i') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                                            <p class="text-muted mt-2">No salary records found</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            $('#rankSalaryTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "order": [
                    [4, 'desc']
                ], // Sort by month/year column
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
