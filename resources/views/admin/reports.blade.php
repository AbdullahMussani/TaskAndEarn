@extends('layouts.admin')
@section('title', 'Reports')
@section('heading', 'Reports')
@section('content')

    <style>
        .te-panel {
            background: var(--surface-dark);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.5);
        }


        /* Form Styling */
        form {
            margin-top: 20px;
        }

        /* Form Label */
        .form-label {
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
        }

        /* Form Fields */
        .form-control,
        .form-select {
            background-color: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: none;
        }

        /* Form Validation */
        .needs-validation .form-control:invalid,
        .needs-validation .form-select:invalid {
            border-color: #dc3545;
        }

        .needs-validation .form-control:valid,
        .needs-validation .form-select:valid {
            border-color: #28a745;
        }

        /* Form Validation Feedback */
        .invalid-feedback,
        .valid-feedback {
            color: #dc3545;
            /* Red for invalid feedback */
        }

        .valid-feedback {
            color: #28a745;
            /* Green for valid feedback */
        }
    </style>
    <div class="content">


        <div class="row gx-6 gy-3 mb-4 align-items-center">
            <div class="col-auto">
                <h3 class="mb-0"> @yield('heading') </h3>
            </div>
        </div>
        <div class="row">
            <div class="col-6">
                <div class="te-panel">
                    <div class="card-body">
                        User Report
                        <form action="{{ route('admin.user.report.download') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="">Username <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="username" required>
                            </div>

                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit"><i
                                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="te-panel">
                    <div class="card-body">
                        Website Report
                        <form action="{{ route('admin.website.report.download') }}" method="POST">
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

                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit"><i
                                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- col -->
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Investment Report
                        <form action="{{ route('admin.investment.download') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="">Username <span class="text-danger">(optional)</span></label>
                                <input type="text" class="form-control" name="username">
                            </div>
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
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Type</label>
                                <select name="invest_type" id="" required class="form-select">
                                    <option value="real">Real</option>
                                    <option value="gift">Gift</option>
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit"><i
                                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- col-2 -->
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Withdrawal Report
                        <form action="{{ route('admin.withdrawal.download') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label for="">Username <span class="text-danger">(optional)</span></label>
                                <input type="text" class="form-control" name="username">
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">From <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="from" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">To <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="to" required>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="">Status <span class="text-danger">*</span></label>
                                <select name="status" id="" required class="form-select">
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="cancel">Rejected</option>
                                    <option value="proccess">Verified</option>
                                    <option value="paid">Paid</option>
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit"><i
                                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- col-3 -->
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Card Deposits Report
                        <form action="{{ route('admin.deposits.download') }}" method="POST">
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
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Type</label>
                                <select name="deposit_type" id="" required class="form-select">
                                    <option value="real">Real</option>
                                    <option value="gift">Gift</option>
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit"><i
                                        class="fa-solid fa-file-csv"></i> Download CSV</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- col-4 -->
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Real Investment Profit &amp; Withdraw Report
                        <p class="text-muted small mb-3">
                            Approved <strong>real</strong> investment users grouped by Profit ON/OFF and Withdraw ON/OFF
                            (admin whitelist / plan rules), with total real investment, card deposits, and withdrawals.
                        </p>
                        <form action="{{ route('admin.real.profit.withdraw.report.download') }}" method="POST">
                            @csrf
                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit">
                                    <i class="fa-solid fa-file-excel"></i> Download Excel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Real Investment Recovery Report
                        <p class="text-muted small mb-3">
                            Real investment users: Profit ON/OFF, total invested vs total profit earned,
                            and whether investment amount is fully recovered or how much is remaining.
                        </p>
                        <form action="{{ route('admin.real.investment.recovery.report.download') }}" method="POST">
                            @csrf
                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit">
                                    <i class="fa-solid fa-file-excel"></i> Download Excel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-6 mt-4">
                <div class="te-panel">
                    <div class="card-body">
                        Real Investment Deposit vs Withdrawal
                        <p class="text-muted small mb-3">
                            Real investment deposit (not card) vs total withdrawal from all earnings.
                            Example: invested $35, withdrew $40 from any earning source.
                        </p>
                        <form action="{{ route('admin.real.deposit.withdraw.report.download') }}" method="POST">
                            @csrf
                            <div class="form-group mt-4">
                                <button class="btn btn-sm btn-danger mb-2" type="submit">
                                    <i class="fa-solid fa-file-excel"></i> Download Excel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection
