@extends('layouts.user')
@section('title', 'Profit')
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

    /* Export Button Styling */
    .export-btn {
        background: #28a745;
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        transition: background 0.3s;
    }

    .export-btn:hover {
        background: #218838;
    }

    .export-btn i {
        margin-right: 5px;
    }

    /* Investment Progress Card Styling */
    .investment-progress-section {
        margin-bottom: 24px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .section-title {
        color: #fff;
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        color: #4ade80;
        font-size: 20px;
    }

    .progress-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    @media (max-width: 768px) {
        .progress-grid {
            grid-template-columns: 1fr;
        }
    }

    .progress-item {
        background: linear-gradient(135deg, #1a1919 0%, #1a1919 100%);
        border: 1px solid #000000;
        border-radius: 12px;
        padding: 16px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .progress-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #06b6d4, #22c55e);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    /* Diamond plan special styling */
    .progress-item.diamond-plan::before {
        background: linear-gradient(90deg, #b9f2ff, #00bfff, #4169e1);
    }

    .progress-item:hover {
        border-color: #000000;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    }

    .progress-item:hover::before {
        opacity: 1;
    }

    .progress-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 8px;
    }

    .plan-info {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .plan-badge {
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .plan-bronze {
        background: linear-gradient(135deg, #cd7f32, #8b4513);
        color: #fff;
    }

    .plan-silver {
        background: linear-gradient(135deg, #c0c0c0, #808080);
        color: #000;
    }

    .plan-gold {
        background: linear-gradient(135deg, #ffd700, #daa520);
        color: #000;
    }

    .plan-platinum {
        background: linear-gradient(135deg, #e5e4e2, #a0a0a0);
        color: #000;
    }

    .plan-diamond {
        background: linear-gradient(135deg, #b9f2ff, #00bfff);
        color: #000;
        animation: diamondPulse 2s ease-in-out infinite;
    }

    /* @keyframes diamondPulse {

        0%,
        100% {
            box-shadow: 0 0 5px rgba(185, 242, 255, 0.5);
        }

        50% {
            box-shadow: 0 0 20px rgba(0, 191, 255, 0.8);
        }
    } */

    .plan-faster {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
    }

    .trx-info {
        color: #fcfcfc;
        font-size: 11px;
        font-weight: 500;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .status-approved {
        background: rgba(34, 197, 94, 0.15);
        color: #22c55e;
        border: 1px solid rgba(34, 197, 94, 0.3);
    }

    .status-expire {
        background: rgba(239, 68, 68, 0.15);
        color: #ef4444;
        border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .progress-stats {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .stat-item {
        flex: 1;
        min-width: 80px;
    }

    .stat-label {
        font-size: 10px;
        color: #64748b;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 14px;
        font-weight: 700;
        color: #fff;
    }

    .stat-value.earned {
        color: #22c55e;
    }

    .stat-value.remaining {
        color: #f59e0b;
    }


    /* Progress Bar - Gradient Style */
    .progress-bar-wrapper {
        position: relative;
        height: 28px;
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid #334155;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #06b6d4, #22c55e);
        border-radius: 14px;
        transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    /* Diamond 3x special progress bar */
    .progress-bar-fill.diamond-3x {
        background: linear-gradient(90deg, #b9f2ff, #00bfff, #4169e1);
    }

    .progress-bar-fill::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% {
            transform: translateX(-100%);
        }

        100% {
            transform: translateX(100%);
        }
    }

    .progress-percentage {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.8);
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .limit-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(0, 191, 255, 0.2);
        border: 1px solid #00bfff;
        color: #00bfff;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .no-investments {
        text-align: center;
        padding: 60px 20px;
        color: #64748b;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border: 1px solid #334155;
        border-radius: 12px;
    }

    .no-investments i {
        font-size: 56px;
        margin-bottom: 20px;
        opacity: 0.4;
    }

    .no-investments p {
        font-size: 16px;
        margin: 0;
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
                <h5 class="te-page-title mb-0">Profits</h5>
            </div>

            <!-- Investment Progress Section -->
            <div class="investment-progress-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <i class="bi bi-graph-up-arrow"></i>
                        Investment Progress
                    </h2>
                </div>

                @php
                    $diamondPlusPlanId = app(\App\Services\DiamondPlusQualificationService::class)->diamondPlusPlanId();
                    // Get all approved investments for current user
                    $userInvestments = \App\Models\Investment::where('user_id', Auth::id())
                        ->whereIn('status', ['approved', 'expire'])
                        ->orderBy('created_at', 'desc')
                        ->get();

                    // Get plan names (legacy fallback map)
                    $planNames = [
                        1 => 'Bronze',
                        2 => 'Silver',
                        3 => 'Gold',
                        4 => 'Platinum',
                        5 => 'Diamond',
                        $diamondPlusPlanId => 'Diamond Plus',
                        6 => 'Faster',
                        7 => 'Diamond Plus',
                    ];
                @endphp

                @if ($userInvestments->isEmpty())
                    <div class="no-investments">
                        <i class="bi bi-inbox"></i>
                        <p>No active investments found</p>
                    </div>
                @else
                    <div class="progress-grid">
                        @foreach ($userInvestments as $investment)
                            @php
                                // Calculate investment amount (handle string amounts)
                                $investAmount = (float) str_replace(',', '', $investment->amount);

                                // Calculate total profit earned for this investment
                                $earnedProfit = \App\Models\Profit::where('invest_id', $investment->id)->sum('profit');

                                $planId = (int) $investment->invest_plan;

                                // Check if Diamond Plus plan (supports both resolved id + legacy id 7)
                                $isDiamondPlan = $planId === (int) $diamondPlusPlanId || $planId === 7;

                                $profitLimit = $investAmount * 2;
                                $limitLabel = '2x Target';
                                $limitType = '2x';

                                // Calculate percentage
                                $percentage = $profitLimit > 0 ? min(100, ($earnedProfit / $profitLimit) * 100) : 0;

                                // Remaining amount
                                $remaining = max(0, $profitLimit - $earnedProfit);

                                // Plan badge class
                                $planBadgeClass = match ($planId) {
                                    1 => 'plan-bronze',
                                    2 => 'plan-silver',
                                    3 => 'plan-gold',
                                    4 => 'plan-platinum',
                                    5 => 'plan-diamond',
                                    7 => 'plan-diamond',
                                    6 => 'plan-faster',
                                    default => 'plan-bronze',
                                };

                                $planName = optional($investment->investPlan)->name
                                    ?? ($planNames[$planId] ?? 'Unknown');
                            @endphp

                            <div class="progress-item {{ $isDiamondPlan ? 'diamond-plan' : '' }}">
                              

                                <div class="progress-header">
                                    <div class="plan-info">
                                        <span class="plan-badge {{ $planBadgeClass }}">
                                            @if ($isDiamondPlan)
                                                💎 {{ $planName }}
                                            @else
                                                {{ $planName }}
                                            @endif
                                        </span>
                                        <span class="trx-info">
                                            TRX: {{ $investment->trx }}
                                        </span>
                                    </div>
                                    <span class="status-badge status-{{ $investment->status }}">
                                        {{ $investment->status }}
                                    </span>
                                </div>

                                <div class="progress-stats">
                                    <div class="stat-item">
                                        <div class="stat-label">Invested</div>
                                        <div class="stat-value">${{ number_format($investAmount, 2) }}</div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-label">Earned</div>
                                        <div class="stat-value earned">
                                            ${{ number_format($earnedProfit, 2) }}
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-label">{{ $limitLabel }}</div>
                                        <div class="stat-value {{ $isDiamondPlan ? 'diamond-3x' : '' }}">
                                            ${{ number_format($profitLimit, 2) }}
                                        </div>
                                    </div>
                                    <div class="stat-item">
                                        <div class="stat-label">Remaining</div>
                                        <div class="stat-value remaining">
                                            ${{ number_format($remaining, 2) }}
                                        </div>
                                    </div>
                                </div>

                                <div class="progress-bar-wrapper">
                                    <div class="progress-bar-fill {{ $isDiamondPlan ? 'diamond-3x' : '' }}"
                                        style="width: {{ $percentage }}%"></div>
                                    <div class="progress-percentage">
                                        {{ number_format($percentage, 1) }}%
                                      
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Stat Cards Row -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Total Profit</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($profits->sum('profit'), 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Remaining Profit</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                @php
                                    $totalProfit = $profits->sum('profit');
                                    $remainingProfit = $totalProfit - $withdrawProfit;
                                @endphp
                                ${{ number_format($remainingProfit, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Withdraw Profit</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($withdrawProfit, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-danger mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li class="small">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Table Section -->
            <div class="te-panel">
                <!-- Export Button Above Table -->
                <div class="d-flex justify-content-end mb-3 px-3 pt-3">
                    <button id="exportExcel" class="export-btn">
                        <i class="bi bi-file-earmark-excel"></i>
                        Export to Excel
                    </button>
                </div>

                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table id="pendingWithdrawTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Username</th>
                                    <th>Trx</th>
                                    <th>Invest Amount</th>
                                    <th>Profit</th>
                                    <th>Percentage</th>
                                    <th class="text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($profits->sortByDesc('created_at') as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data->User->username }}</td>
                                        <td>{{ optional($data->investment)->trx ?? '-' }}</td>
                                        <td>${{ number_format($data->amount, 2) }}</td>
                                        <td>${{ number_format($data->profit, 3) }}</td>
                                        <td>{{ $data->percentage }}%</td>
                                        <td class="text-end">{{ $data->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- SheetJS CDN for Excel Export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#pendingWithdrawTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                    "t" +
                    "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                "initComplete": function() {
                    $('.dataTables_wrapper').addClass('datatable-dark');
                }
            });

            // Excel Export Functionality
            $('#exportExcel').on('click', function() {
                // Get table data
                var table = $('#pendingWithdrawTable').DataTable();
                var data = [];

                // Add headers
                var headers = [];
                $('#pendingWithdrawTable thead th').each(function() {
                    headers.push($(this).text());
                });
                data.push(headers);

                // Add all rows (including filtered ones)
                table.rows({
                    search: 'applied'
                }).every(function() {
                    var rowData = [];
                    var rowNode = this.node();

                    $(rowNode).find('td').each(function() {
                        rowData.push($(this).text().trim());
                    });

                    data.push(rowData);
                });

                // Create workbook and worksheet
                var wb = XLSX.utils.book_new();
                var ws = XLSX.utils.aoa_to_sheet(data);

                // Set column widths
                ws['!cols'] = [{
                        wch: 5
                    }, // #
                    {
                        wch: 15
                    }, // Username
                    {
                        wch: 15
                    }, // Trx
                    {
                        wch: 15
                    }, // Invest Amount
                    {
                        wch: 12
                    }, // Profit
                    {
                        wch: 12
                    }, // Percentage
                    {
                        wch: 18
                    } // Date
                ];

                // Add worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, "Profits");

                // Generate filename with current date
                var today = new Date();
                var filename = 'Profits_' + today.getFullYear() + '-' +
                    (today.getMonth() + 1).toString().padStart(2, '0') + '-' +
                    today.getDate().toString().padStart(2, '0') + '.xlsx';

                // Save file
                XLSX.writeFile(wb, filename);
            });

        });
    </script>
@endsection
