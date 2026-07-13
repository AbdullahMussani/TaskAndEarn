@extends('layouts.user')
@section('title', 'Spread Income')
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

    /*.export-btn {*/
    /*    background: #28a745;*/
    /*    color: #fff;*/
    /*    border: none;*/
    /*    padding: 8px 16px;*/
    /*    border-radius: 5px;*/
    /*    cursor: pointer;*/
    /*    font-size: 14px;*/
    /*    transition: background 0.3s;*/
    /*}*/

    /*.export-btn:hover {*/
    /*    background: #218838;*/
    /*}*/

    /*.export-btn i {*/
    /*    margin-right: 5px;*/
    /*}*/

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
                <h5 class="te-page-title mb-0">Spread Income (Diamond Plus Plan)</h5>
            </div>

            <!-- Stat Cards Row -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Total Spread Income</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-success">
                                ${{ number_format($totalSpreadIncome, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Remaining Balance</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($remainingSpread, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Withdrawn</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($withdrawSpread, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Section -->
            <div class="te-panel">
                <!-- Export Button Above Table -->
                <!--<div class="d-flex justify-content-end mb-3 px-3 pt-3">-->
                <!--    <button id="exportExcel" class="export-btn">-->
                <!--        <i class="bi bi-file-earmark-excel"></i>-->
                <!--        Export to Excel-->
                <!--    </button>-->
                <!--</div>-->

                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table id="spreadIncomeTable" class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>From User</th>
                                    <th>Level</th>
                                    <th>Investment TRX</th>
                                    <th>Investment Amount</th>
                                    <th>Daily Profit</th>
                                    <th>Level %</th>
                                    <th>Spread Income</th>
                                    <th class="text-end">Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($spreadData as $data)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $data['from_user'] }}</td>
                                        <td>
                                            <span class="badge-level badge-level-{{ $data['level'] }}">
                                                {{ $data['level'] }}
                                            </span>
                                        </td>
                                        <td>{{ $data['trx'] }}</td>
                                        <td>${{ number_format($data['invest_amount'], 2) }}</td>
                                        <td>
                                            <span class="fw-bold">${{ number_format($data['daily_profit'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $data['percentage'] }}%
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-success fw-bold">
                                                ${{ number_format($data['amount'], 3) }}
                                            </span>
                                            <br>
                                            <small class="text-muted-light">
                                                {{ $data['percentage'] }}% of Daily Profit
                                            </small>
                                        </td>
                                        <td class="text-end" data-order="{{ $data['date_ts'] ?? 0 }}">{{ $data['date'] }}</td>
                                    </tr>
                                @empty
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
    <!-- SheetJS CDN for Excel Export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#spreadIncomeTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [10, 25, 50, 100],
                "ordering": true,
                "order": [
                    [8, 'desc']
                ], // Sort by date column (now index 8)
                "dom": "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                    "t" +
                    "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",

                "initComplete": function() {
                    $('.dataTables_wrapper').addClass('datatable-dark');
                }
            });

            // Excel Export Functionality
            $('#exportExcel').on('click', function() {
                var table = $('#spreadIncomeTable').DataTable();
                var data = [];

                // Add headers
                var headers = ['#', 'From User', 'Level', 'Investment TRX', 'Investment Amount',
                    'Daily Profit', 'Level %', 'Spread Income', 'Spread % of Profit', 'Date'
                ];
                data.push(headers);

                // Add all rows (including filtered ones)
                table.rows({
                    search: 'applied'
                }).every(function() {
                    var rowNode = this.node();
                    var cells = $(rowNode).find('td');

                    var rowData = [
                        $(cells[0]).text().trim(), // #
                        $(cells[1]).text().trim(), // From User
                        $(cells[2]).text().trim(), // Level
                        $(cells[3]).text().trim(), // TRX
                        $(cells[4]).text().trim(), // Investment Amount
                        $(cells[5]).text().trim(), // Daily Profit
                        $(cells[6]).text().trim(), // Level %
                        $(cells[7]).find('span').first().text()
                        .trim(), // Spread Income (only amount)
                        $(cells[7]).find('small').text().trim(), // Spread % of Profit
                        $(cells[8]).text().trim() // Date
                    ];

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
                    }, // From User
                    {
                        wch: 10
                    }, // Level
                    {
                        wch: 18
                    }, // Investment TRX
                    {
                        wch: 18
                    }, // Investment Amount
                    {
                        wch: 15
                    }, // Daily Profit
                    {
                        wch: 10
                    }, // Level %
                    {
                        wch: 15
                    }, // Spread Income
                    {
                        wch: 25
                    }, // Spread % of Profit
                    {
                        wch: 18
                    } // Date
                ];

                // Add worksheet to workbook
                XLSX.utils.book_append_sheet(wb, ws, "Spread Income");

                // Generate filename with current date
                var today = new Date();
                var filename = 'Spread_Income_' + today.getFullYear() + '-' +
                    (today.getMonth() + 1).toString().padStart(2, '0') + '-' +
                    today.getDate().toString().padStart(2, '0') + '.xlsx';

                // Save file
                XLSX.writeFile(wb, filename);
            });

        });
    </script>
@endsection
