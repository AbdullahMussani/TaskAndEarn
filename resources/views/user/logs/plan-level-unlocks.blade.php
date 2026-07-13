@extends('layouts.user')
@section('title', 'Plan levels & direct sales')

@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="container-fluid px-3 px-md-4 py-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <a href="{{ route('user.investment') }}" class="icon back-btn mb-2 mb-md-0">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="te-page-title mb-0">Plan levels &amp; direct sales</h5>
            </div>

            <p class="text-white-50 small mb-4">
                Direct sale counts approved <strong>real</strong> investments from your immediate referrals after your
                first approved activation on that plan. Each bracket needs <strong>new</strong> direct sale volume — sales
                already used to unlock earlier levels do not count toward the next bracket. The cumulative column shows the
                running total once all prior brackets are complete (e.g. $370 + $740 = $1,110).
            </p>

            @if (empty($summaries))
                <div class="alert alert-secondary border-secondary">
                    You do not have an approved Bronze, Silver, Gold, Platinum, or Diamond Plus plan yet. Activate one to
                    see per-level unlock tracking.
                </div>
            @endif

            @foreach ($summaries as $plan)
                @php
                    $showSpreadCol = isset($plan['footer']['spread_income_sum']);
                @endphp
                <div class="te-panel mb-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                        <div>
                            <h6 class="mb-1 text-white">{{ $plan['title'] }}</h6>
                            <small class="text-white-50">Plan: {{ $plan['plan_name'] }} · Monthly ROI tiers:
                                {{ $plan['monthly_roi_range'] }}</small>
                        </div>
                        <span class="badge bg-info text-dark mt-2 mt-md-0">
                            Highest unlocked:
                            {{ $plan['highest_unlocked_level'] ? 'Level ' . $plan['highest_unlocked_level'] : 'None' }}
                        </span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-4">
                            <div class="stat-card h-100 p-3">
                                <small>Direct sales tracked (USD)</small>
                                <div class="stat-row">
                                    <h6 class="card-subtitle mb-0 text-info">${{ number_format($plan['direct_sales'], 2) }}
                                    </h6>
                                </div>
                            </div>
                        </div>
                        @if ($plan['next_level'] !== null)
                            <div class="col-12 col-md-4">
                                <div class="stat-card h-100 p-3">
                                    <small>Next milestone</small>
                                    <div class="stat-row">
                                        <h6 class="card-subtitle mb-0 text-warning">
                                            L{{ $plan['next_level'] }}:
                                            ${{ number_format((float) ($plan['next_incremental_usd'] ?? $plan['next_target_usd']), 2) }}
                                            new direct sale</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4">
                                <div class="stat-card h-100 p-3">
                                    <small>Remaining to next milestone</small>
                                    <div class="stat-row">
                                        <h6 class="card-subtitle mb-0 text-light">
                                            ${{ number_format((float) $plan['remaining_for_next_usd'], 2) }}</h6>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-12 col-md-8">
                                <div class="stat-card h-100 p-3 border border-success-subtle">
                                    <small class="text-success">All levels unlocked</small>
                                    <div class="stat-row">
                                        <h6 class="card-subtitle mb-0 text-success">Target complete for this plan</h6>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="te-table-wrap">
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0 text-center" style="font-size:0.82rem;">
                                <thead>
                                    <tr>
                                        <th>Level</th>
                                        <th>Level income</th>
                                        @if ($showSpreadCol)
                                            <th>Spread income</th>
                                        @endif
                                        <th>ROI boost</th>
                                        <th>Unlock requirement</th>
                                        <th>New sale slot USD</th>
                                        <th>Cumulative total USD</th>
                                        <th>Progress %</th>
                                        <th>Status</th>
                                        <th>Remaining USD</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($plan['rows'] as $row)
                                        <tr>
                                            <td>L{{ $row['level'] }}</td>
                                            <td>{{ $row['level_income'] }}%</td>
                                            @if ($showSpreadCol)
                                                <td>{{ $row['spread_income'] !== null ? $row['spread_income'] . '%' : '—' }}</td>
                                            @endif
                                            <td>{{ $row['roi_boost_label'] }}</td>
                                            <td class="small text-start">{{ $row['unlock_label'] }}</td>
                                            <td>${{ number_format((float) ($row['incremental_target_usd'] ?? 0), 2) }}</td>
                                            <td>${{ number_format((float) $row['cumulative_target_usd'], 2) }}</td>
                                            <td>{{ number_format((float) $row['progress_percent'], 2) }}%</td>
                                            <td>
                                                @if ($row['unlocked'])
                                                    <span class="badge bg-success">Unlocked</span>
                                                @else
                                                    <span class="badge bg-secondary">Locked</span>
                                                @endif
                                            </td>
                                            <td>${{ number_format((float) $row['remaining_usd'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                    <tr class="fw-bold">
                                        <td>Total</td>
                                        <td>{{ $plan['footer']['level_income_sum'] }}%</td>
                                        @if ($showSpreadCol)
                                            <td>{{ $plan['footer']['spread_income_sum'] }}%</td>
                                        @endif
                                        <td>{{ $plan['footer']['roi_boost_range'] }}</td>
                                        <td class="small text-start">{{ $plan['footer']['unlock_note'] }}</td>
                                        <td>—</td>
                                        <td>${{ number_format((float) ($plan['sum_direct_sale_targets_usd'] ?? 0), 2) }}</td>
                                        <td>—</td>
                                        <td>—</td>
                                        <td>—</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
