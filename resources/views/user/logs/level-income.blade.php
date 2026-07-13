@extends('layouts.user')
@section('title', 'Level Income')
@section('content')

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="container-fluid px-3 px-md-4 py-4">

            <!-- Section Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="te-page-title mb-0">Level Income</h5>
            </div>

            <!-- Stat Cards Row -->
            <div class="row g-3 mb-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Total Level Income</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($levelIncome->sum('amount') ?? 0, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Remaining Level Income</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($remainingLevelIncome ?? 0, 2) }}
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="stat-card h-100 p-3">
                        <small>Withdraw Level Income</small>
                        <div class="stat-row">
                            <h6 class="card-subtitle mb-0 text-white">
                                ${{ number_format($withdrawProfit ?? 0, 2) }}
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
            <div class="te-table-wrap">
                <div class="table-responsive">
                    <table class="table te-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>From</th>
                                <th>Level</th>
                                <th>Invest Amount</th>
                                <th>Bonus</th>
                                <th>Percentage</th>
                                <th class="text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($levelIncome ->sortByDesc('created_at') as $data)
                                <tr>
                                    <td>{{ $loop->iteration ?? '' }}</td>
                                    <td>{{ $data->User->username ?? 'N/A' }}</td>
                                    <td>{{ $data->fromUser->username ?? 'N/A' }}</td>
                                     <td>Level {{ $data->level ?? '-' }}</td>
                                    <td>${{ number_format($data->invest->amount ?? 0, 2) }}</td>
                                    <td>
                                        ${{ number_format($data->amount ?? 0, 3) }}
                                        @if(!empty($data->remark) && $data->remark === 'Cashback Upline Reward')
                                            <br><small class="text-success">5% Bonus</small>
                                        @elseif(!empty($data->remark) && $data->remark === 'Eid Bonus')
                                            <br><small class="text-success">5% Bonus (Eid)</small>
                                        @endif
                                    </td>
                                    <td>{{ $data->percentage ?? '' }}%</td>
                                    <td class="text-end">
                                        {{ $data->created_at ? $data->created_at->format('d M Y H:i') : '' }}</td>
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
@endsection
