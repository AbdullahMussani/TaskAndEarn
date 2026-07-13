@extends('layouts.admin')
@section('title', 'Dashboard')


@section('css')
    <style>
        :root {
            --bg-dark: #0d0d0d;
            /* Keep dark background */
            --surface-dark: #1a1a1a;
            /* Keep surface dark */
            --primary: #017dc7;
            /* Blue */
            --secondary: #62BC40;
            /* Green */
            --text: #f5f5f5;
            /* Text color */
        }

        body {
            overflow-x: hidden;
            /* disable horizontal scroll */
            background: var(--bg-dark);
            color: var(--text);
        }

        .dashboard-card {
            background: var(--surface-dark);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            transition: all 0.3s ease;
            height: 100%;
        }

        .dashboard-card h6 {
            font-size: 14px;
            color: #aaa;
        }

        .dashboard-card h4 {
            font-size: 22px;
            color: var(--primary);
            /* Blue color for text */
        }

        /* Hover effect */
        .dashboard-card:hover {
            border-color: var(--secondary);
            /* Green border on hover */
            box-shadow: 0 0 8px rgba(98, 188, 64, 0.4);
            /* Green shadow */
            transform: translateY(-3px);
        }

        .dashboard-card:hover h4 {
            color: var(--secondary);
            /* Green text on hover */
        }

        .dashboard-card:hover h6 {
            color: var(--secondary);
            /* Green subheading text on hover */
        }

        .btn-primary,
        .btn-warning,
        .btn-success {
            background: var(--primary) !important;
            border: none;
            color: var(--bg-dark) !important;
            font-weight: 600;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        /* Modal */
        .modal-content {
            background: var(--surface-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .modal-header,
        .modal-footer {
            border-color: rgba(255, 255, 255, 0.1);
        }

        .form-control {
            background: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: none;
        }
    </style>
@endsection

@section('content')
    <div class=" px-4 py-4">
        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <h2 class="mb-3 fw-bold">Dashboard</h2>
            <button data-bs-toggle="modal" data-bs-target="#calculateProfit" class="btn btn-primary">
                <i class="fa-solid fa-calculator me-1"></i> Calculate Profit
            </button>
        </div>

        {{-- Stats Cards --}}
        <div class="row g-3">
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Users</h6>
                    <h4 id="total-users" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Deposits</h6>
                    <h4 id="total-deposit" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Investments</h6>
                    <h4 id="totalInvest" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Withdraw</h6>
                    <h4 id="total-withdraw" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Active Tasks</h6>
                    <h4 id="total-tasks" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Active Task Worth</h6>
                    <h4 id="task-amount" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Task Earning</h6>
                    <h4 id="task-earning" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Referral Earning</h6>
                    <h4 id="reff-earning" class="fw-bold">0</h4>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="dashboard-card p-3">
                    <h6>Total Card Purchase</h6>
                    <h4 id="card-purchase" class="fw-bold">0</h4>
                </div>
            </div>
        </div>
    </div>

    {{-- Profit Modal --}}
    {{-- <div class="modal fade" id="calculateProfit" tabindex="-1" aria-labelledby="calculateProfitLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calculateProfitLabel">Calculate Profit Percentage</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profitForm">
                        @csrf
                        <!-- Date Range -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="startDate" class="form-label">From</label>
                                <input type="date" class="form-control" id="startDate" name="start_date" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="endDate" class="form-label">To</label>
                                <input type="date" class="form-control" id="endDate" name="end_date" required>
                            </div>
                        </div>

                        <!-- Investment Amount -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Investment Amount</label>
                            <input list="amountOptions" type="number" class="form-control" id="amount" name="amount"
                                placeholder="Enter or select amount" required>
                            <datalist id="amountOptions">
                                @foreach ($investments as $data)
                                    <option value="{{ sprintf('%.2f', $data->amount) }}">
                                @endforeach
                            </datalist>
                        </div>

                        <!-- Profit Percentage & Total Profit -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="profitPercentage" class="form-label">Profit Percentage (%)</label>
                                <input type="text" class="form-control" id="profitPercentage" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="totalProfit" class="form-label">Total Profit ($)</label>
                                <input type="text" class="form-control" id="totalProfit" readonly>
                            </div>
                        </div>

                        <!-- Error Message -->
                        <div id="errorMessage" class="text-danger d-none"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="calculateBtn">Calculate</button>
                </div>
            </div>
        </div>
    </div> --}}
    <div class="modal fade" id="calculateProfit" tabindex="-1" aria-labelledby="calculateProfitLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calculateProfitLabel">Calculate Profit Percentage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="profitForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="startDate" class="form-label">From</label>
                                    <input type="date" class="form-control" id="startDate" name="start_date" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="endDate" class="form-label">To</label>
                                    <input type="date" class="form-control" id="endDate" name="end_date" required>
                                </div>
                            </div>
                        </div>



                        <div class="mb-3">
                            <label for="amount" class="form-label">Investment Amount</label>
                            <input list="amountOptions" type="number" class="form-control" id="amount" name="amount"
                                placeholder="Enter or select amount" required>

                            <datalist id="amountOptions">
                                @foreach ($investments as $data)
                                    <option value="{{ sprintf('%.2f', $data->amount) }}">
                                @endforeach
                            </datalist>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="profitPercentage" class="form-label">Profit Percentage <span
                                            class="text-danger">(%)</span></label>
                                    <input type="text" class="form-control" id="profitPercentage"
                                        name="profit_percentage" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="totalprofit" class="form-label">Total Profit <span
                                            class="text-danger">($)</span></label>
                                    <input type="text" class="form-control" id="totalProfit" name="total_profit"
                                        readonly>
                                </div>
                            </div>
                        </div>



                        <div id="errorMessage" class="text-danger d-none"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="calculateBtn">Calculate</button>
                </div>
            </div>
        </div>
    </div>


@endsection


@section('js')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('calculateBtn').addEventListener('click', function() {
                const startDate = document.getElementById('startDate').value;
                const endDate = document.getElementById('endDate').value;
                const investmentAmount = document.getElementById('amount').value;
                const errorMessage = document.getElementById('errorMessage');

                if (!startDate || !endDate || !investmentAmount) {
                    errorMessage.textContent = 'Both dates and investment amount field are required.';
                    errorMessage.classList.remove('d-none');
                    return;
                }

                errorMessage.classList.add('d-none');

                fetch("{{ route('admin.calculate.profit') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },
                        body: JSON.stringify({
                            start_date: startDate,
                            end_date: endDate,
                            investment_amount: investmentAmount
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('profitPercentage').value = data.profit_percentage;
                            document.getElementById('totalProfit').value = data.profit;
                        } else {
                            errorMessage.textContent = data.message;
                            errorMessage.classList.remove('d-none');
                        }
                    })
                    .catch(error => {
                        errorMessage.textContent = 'An error occurred. Please try again later.';
                        errorMessage.classList.remove('d-none');
                    });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $.ajax({
                type: 'GET',
                url: "{{ route('admin.dashboard.data') }}",
                success: function(data) {
                    $('#total-deposit').text(parseFloat(data.totalDeposit).toFixed(2));
                    $('#total-withdraw').text(parseFloat(data.totalWithdraw).toFixed(3));
                    $('#total-tasks').text(parseFloat(data.totalTasks).toFixed(2));
                    $('#total-users').text(data.totalUsers);
                    $('#totalInvest').text(parseFloat(data.totalInvest).toFixed(2));
                    $('#task-earning').text(parseFloat(data.totalTaskEarning).toFixed(4));
                    $('#task-amount').text(parseFloat(data.totalAmt).toFixed(4));
                    $('#card-purchase').text(parseFloat(data.cardPurchase).toFixed(2));
                    $('#reff-earning').text(parseFloat(data.totalReffEarning).toFixed(3));
                }
            });
        });
    </script>
@endsection
