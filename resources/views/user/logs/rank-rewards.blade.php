@extends('layouts.user')
@section('title', 'Rank Rewards')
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

    .badge-rank {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
    }

    .badge-bronze {
        background: linear-gradient(135deg, #cd7f32 0%, #8b4513 100%);
    }

    .badge-silver {
        background: linear-gradient(135deg, #c0c0c0 0%, #808080 100%);
    }

    .badge-gold {
        background: linear-gradient(135deg, #ffd700 0%, #daa520 100%);
        color: #000;
    }

    .badge-platinum {
        background: linear-gradient(135deg, #e5e4e2 0%, #a8a8a8 100%);
        color: #000;
    }

    .badge-diamond {
        background: linear-gradient(135deg, #b9f2ff 0%, #0891b2 100%);
        color: #000;
    }

    .badge-crown {
        background: linear-gradient(135deg, #8b5cf6 0%, #6366f1 100%);
    }

    .badge-status-paid {
        background: #28a745;
        color: #fff;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
    }

    .badge-status-pending {
        background: #ffc107;
        color: #000;
        padding: 4px 10px;
        border-radius: 4px;
        font-size: 11px;
    }

    .text-muted-light {
        color: #6c757d !important;
        font-size: 0.85rem;
    }

    .reward-amount {
        font-size: 1.1rem;
        font-weight: 700;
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
                <h5 class="te-page-title mb-0">Rank Rewards</h5>
            </div>

            <!-- Stat Cards Row -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Total Rank Rewards</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($totalRankRewards ?? 0, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Remaining Rank Rewards</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($remainingRankRewards ?? 0, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Withdraw Rank Rewards</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($withdrawnRankRewards ?? 0, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="te-panel">
                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table id="rankRewardsTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Rank Achieved</th>
                                    <th>Direct Business</th>
                                    <th>Instant Reward</th>
                                    <th>Reward Amount</th>
                                    <th>Status</th>
                                    <th>Achieved At</th>
                                    <th class="text-end">Paid At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rankAchievements as $achievement)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <span
                                                class="badge-rank badge-{{ strtolower($achievement->rank_id ?? 'bronze') }}">
                                                {{ $achievement->rank_id ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="fw-bold">${{ number_format($achievement->direct_business_at_achievement ?? 0, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                ${{ number_format($achievement->instant_reward_amount ?? 0, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-success reward-amount">
                                                ${{ number_format($achievement->reward_amount ?? 0, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($achievement->instant_reward_paid)
                                                <span class="badge-status-paid">
                                                    <i class="bi bi-check-circle"></i> Paid
                                                </span>
                                            @else
                                                <span class="badge-status-pending">
                                                    <i class="bi bi-clock"></i> Pending
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $achievement->achieved_at ? \Carbon\Carbon::parse($achievement->achieved_at)->format('M d, Y H:i') : 'N/A' }}
                                        </td>
                                        <td class="text-end">
                                            {{ $achievement->reward_paid_at ? \Carbon\Carbon::parse($achievement->reward_paid_at)->format('M d, Y H:i') : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="bi bi-inbox" style="font-size: 3rem; color: #6c757d;"></i>
                                            <p class="text-muted mt-2">No rank rewards found</p>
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
            $('#rankRewardsTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "order": [
                    [6, 'desc']
                ], // Sort by achieved_at column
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
