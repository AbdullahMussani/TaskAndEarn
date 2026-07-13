@extends('layouts.user')
@section('title', 'Investments')

@section('head')
<!-- Mark this as investment page for JS initialization -->
<div data-investment-page></div>
@endsection


<style>
    /* ========================================
   INVESTMENT PLANS CARD STYLING
   ======================================== */
    /* Left label with icon */
    .invest-plan-card .plan-label {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .invest-plan-card .plan-check-circle {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 1px solid #3bd17a;
        /* neon green */
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #3bd17a;
        background: rgba(59, 209, 122, 0.1);
        box-shadow: 0 0 8px rgba(59, 209, 122, 0.6);
    }

    /* Only inside invest plan cards */
    .invest-plan-card .te-table th,
    .invest-plan-card .te-table td {
        background: #071521;
        /* your blue/dark card color */
        color: #ffffff;
        /* white text */
        border-color: rgba(255, 255, 255, 0.08);
    }

    /* Optional: remove default table hover/striping if any */
    .invest-plan-card .te-table tr:hover th,
    .invest-plan-card .te-table tr:hover td {
        background: #0b1c2b;
        /* slightly lighter on hover */
    }

    /* Plan card shell with gradient border effect */
    .invest-plan-card {
        padding: 0;
        background: linear-gradient(135deg, #0a0a0f 0%, #15151d 100%);
        border-radius: 20px;
        border: 1px solid rgba(63, 182, 244, 0.15);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .invest-plan-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #3fb6f4, #62bc40);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .invest-plan-card:hover {
        transform: translateY(-5px);
        border-color: rgba(63, 182, 244, 0.35);
        box-shadow: 0 12px 48px rgba(63, 182, 244, 0.2);
    }

    .invest-plan-card:hover::before {
        opacity: 1;
    }

    .invest-plan-body {
        padding: 24px 20px;
    }

    /* Plan Title */
    .invest-plan-title {
        color: #3fb6f4;
        font-weight: 700;
        font-size: 1.5rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 20px;
        text-shadow: 0 0 20px rgba(63, 182, 244, 0.3);
    }

    /* Investment Amount Box */
    .invest-amount-box {
        background: linear-gradient(135deg, rgba(63, 182, 244, 0.08) 0%, rgba(98, 188, 64, 0.08) 100%);
        border-radius: 14px;
        border: 1px solid rgba(63, 182, 244, 0.2);
        padding: 16px 14px;
        margin-bottom: 20px;
        backdrop-filter: blur(10px);
    }

    .invest-amount-box .label {
        margin: 0 0 8px;
        font-size: 0.85rem;
        color: #8F96A0;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-pkr {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        font-weight: 700;
        border-radius: 999px;
        padding: 0.4rem 1rem;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(34, 197, 94, 0.3);
    }

    .badge-usd {
        background: linear-gradient(135deg, #3fb6f4, #2196f3);
        color: #fff;
        font-weight: 700;
        border-radius: 999px;
        padding: 0.4rem 1rem;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(63, 182, 244, 0.3);
    }

    .invest-amount-box .slash {
        color: #8F96A0;
        font-weight: 700;
        font-size: 1.1rem;
        margin: 0 4px;
    }

    /* Invest Button */
    .btn-buy-package {
        background: linear-gradient(135deg, #3fb6f4, #62bc40) !important;
        border: none;
        border-radius: 12px;
        padding: 14px 24px !important;
        font-weight: 700;
        font-size: 1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        box-shadow: 0 6px 20px rgba(63, 182, 244, 0.4);
        transition: all 0.3s ease;
        margin-bottom: 20px;
        margin-top: 8px;
    }

    .btn-buy-package:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 28px rgba(63, 182, 244, 0.5);
    }

    /* Investment Details Table */
    .invest-details {
        background: linear-gradient(135deg, rgba(20, 21, 27, 0.6) 0%, rgba(16, 16, 21, 0.8) 100%);
        border-radius: 14px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 12px 14px;
        backdrop-filter: blur(10px);
    }

    .invest-meta-table {
        background: transparent;
        margin-bottom: 0 !important;
    }

    .invest-meta-table tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .invest-meta-table tbody tr:last-child {
        border-bottom: none;
    }

    .invest-meta-table th,
    .invest-meta-table td {
        border: 0 !important;
        padding: 0.6rem 0.3rem;
        font-size: 0.88rem;
        vertical-align: middle;
    }

    .invest-meta-table th {
        color: #8F96A0;
        font-weight: 600;
        width: 58%;
        text-transform: capitalize;
    }

    .invest-meta-table td {
        color: #fff;
        font-weight: 600;
        text-align: right;
    }

    /* Highlight specific rows */
    .invest-meta-table tbody tr:nth-child(1) td,
    .invest-meta-table tbody tr:nth-child(4) td {
        color: #62bc40;
        font-weight: 700;
    }

    .invest-meta-table tbody tr:nth-child(2) td,
    .invest-meta-table tbody tr:nth-child(3) td {
        color: #3fb6f4;
        font-weight: 700;
    }


    /* ========================================
   TABLE STYLING & ALIGNMENT FIXES
   ======================================== */

    /* Table wrapper with proper spacing */
    .te-panel {
        background: linear-gradient(135deg, #0a0a0f 0%, #15151d 100%);
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        padding: 20px;
        margin-top: 32px;
    }

    .te-table-wrap {
        background: transparent;
        border-radius: 12px;
        overflow: hidden;
    }

    /* DataTable wrapper fixes */
    .dataTables_wrapper {
        padding: 0;
    }

    .dataTables_wrapper .dataTables_length {
        margin-bottom: 20px;
        padding: 0;
    }

    .dataTables_wrapper .dataTables_length select {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: #fff;
        padding: 6px 32px 6px 12px;
        margin: 0 8px;
    }

    .dataTables_wrapper .dataTables_length label {
        color: #8F96A0;
        font-weight: 500;
        display: flex;
        align-items: center;
        margin: 0;
    }

    /* Search box styling and spacing */
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 20px;
        padding: 0;
    }

    .dataTables_wrapper .dataTables_filter label {
        color: #8F96A0;
        font-weight: 500;
        display: flex;
        align-items: center;
        margin: 0;
    }

    .dataTables_wrapper .dataTables_filter input {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        color: #fff;
        padding: 8px 16px;
        margin-left: 12px;
        min-width: 250px;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        outline: none;
        border-color: rgba(63, 182, 244, 0.5);
        box-shadow: 0 0 0 3px rgba(63, 182, 244, 0.1);
    }

    /* Table styling */
    .te-table {
        width: 100% !important;
        margin: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
    }

    .te-table thead th {
        background: rgba(18, 18, 18, 0.8);
        color: #8F96A0;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid rgba(63, 182, 244, 0.2);
        padding: 14px 12px;
        white-space: nowrap;
        text-align: left;
    }

    .te-table thead th:first-child {
        border-top-left-radius: 8px;
    }

    .te-table thead th:last-child {
        border-top-right-radius: 8px;
    }

    .te-table tbody td {
        background: transparent;
        color: #E0E0E0;
        border-top: 1px solid rgba(255, 255, 255, 0.04);
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 0.88rem;
    }

    .te-table tbody tr {
        transition: background 0.2s ease;
    }

    .te-table tbody tr:hover {
        background: rgba(63, 182, 244, 0.05);
    }

    /* Pagination styling and spacing */
    .dataTables_wrapper .dataTables_info {
        color: #8F96A0;
        font-size: 0.88rem;
        padding: 20px 0 0 0;
        margin: 0;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding: 20px 0 0 0;
        margin: 0;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 6px;
        color: #fff !important;
        padding: 6px 12px;
        margin: 0 4px;
        transition: all 0.2s ease;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: rgba(63, 182, 244, 0.2);
        border-color: rgba(63, 182, 244, 0.4);
        color: #3fb6f4 !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #3fb6f4, #62bc40);
        border-color: transparent;
        color: #fff !important;
        font-weight: 600;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    /* Fix for bottom controls spacing */
    .dataTables_wrapper .row:last-child {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
    }


    /* ========================================
   STATUS PILLS
   ======================================== */

    .te-pill {
        display: inline-block;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.3rem 0.85rem;
        border: 1px solid transparent;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .te-pill-blue {
        color: #3fb6f4;
        background: rgba(63, 182, 244, 0.15);
        border-color: rgba(63, 182, 244, 0.4);
    }

    .te-pill-green {
        color: #62bc40;
        background: rgba(98, 188, 64, 0.15);
        border-color: rgba(98, 188, 64, 0.4);
    }

    .te-pill-red {
        color: #F05C52;
        background: rgba(240, 92, 82, 0.15);
        border-color: rgba(240, 92, 82, 0.4);
    }


    /* ========================================
   RESPONSIVE ADJUSTMENTS
   ======================================== */

    @media (max-width: 768px) {
        .invest-plan-title {
            font-size: 1.3rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 180px;
        }

        .te-panel {
            padding: 16px;
        }

        .te-table thead th,
        .te-table tbody td {
            padding: 10px 8px;
            font-size: 0.82rem;
        }
    }

    @media (max-width: 576px) {
        .invest-plan-body {
            padding: 20px 16px;
        }

        .badge-pkr,
        .badge-usd {
            font-size: 0.85rem;
            padding: 0.35rem 0.85rem;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 16px;
        }
    }
</style>
@section('content')
    @php
        $diamondPlusPlanId = app(\App\Services\DiamondPlusQualificationService::class)->diamondPlusPlanId();
    @endphp

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="tf-container">

            @if (session('error'))
                <div class="alert alert-danger mt-2">{{ session('error') }}</div>
            @endif
            @if (session('message'))
                <div class="alert alert-success mt-2">{{ session('message') }}</div>
            @endif

            {{-- Page Header --}}
            <div class="section-title d-flex justify-content-between align-items-center mt-16">
                <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>
                <h3>Investments</h3>
            </div>
            @if (!empty($eidPromoUiActive) && $eidPromoUiActive)
                <div class="mt-2 rounded-3 p-3" style="background:#1a1a1a; border:1px solid #2a2a2a;">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                        <span class="fw-semibold text-info small mb-0">Active promos</span>
                        <a href="{{ route('user.eid.qurban.promos') }}" class="btn btn-sm btn-outline-primary">
                            Promo Progress
                        </a>
                    </div>
                    @if (!empty($eidPromoStats))
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($eidPromoStats as $promo)
                                <a href="{{ route('user.eid.qurban.promos') }}#promo-{{ $promo['code'] }}"
                                   class="text-decoration-none">
                                    <span class="badge rounded-pill px-3 py-2"
                                          style="background:#0d2d4d; border:1px solid #3fb6f4; font-size:.8rem;">
                                        {{ $promo['title'] }}
                                        @if (!empty($promo['promo_window']))
                                            <span class="opacity-75">· {{ $promo['promo_window'] }}</span>
                                        @endif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        <p class="small text-white-50 mb-0 mt-2">Ended promos are removed automatically.</p>
                    @endif
                </div>
            @endif
            <div class="d-flex justify-content-end mt-2">
                <a href="{{ route('user.plan.level.unlocks') }}" class="btn btn-sm btn-primary">
                    Plan levels &amp; direct sales
                </a>
            </div>

            {{-- Top KPI Cards (Option A styling using .te-kpi) --}}
            <div class="row g-3 mt-2">
                <div class="col-md-4 col-12">
                    <div class="te-kpi">
                        <div class="te-kpi-label">Total Investments</div>
                        <div class="stat-row">
                            <div class="te-kpi-value">
                                ${{ number_format($investments->sum('amount'), 2) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="te-kpi">
                        <div class="te-kpi-label">Approved Investments</div>
                        <div class="stat-row">
                            <div class="te-kpi-value">
                                {{ number_format($approvedInvest, 2) }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-12">
                    <div class="te-kpi">
                        <div class="te-kpi-label">Current Plan</div>
                        <div class="stat-row">
                            <div class="te-kpi-value">
                                {{ Auth::user()->investPlan->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Progress Bar: Total Investment vs Earning Limit --}}
            @isset($totalInvested, $totalEarningLimit, $totalEarned, $remainingEarning, $multiplier)
                @php
                    $progress = $totalEarningLimit > 0 ? ($totalEarned / $totalEarningLimit) * 100 : 0;
                    $progress = $progress > 100 ? 100 : $progress;
                @endphp
                <div class="te-panel mt-4">
                    <div class="card-body p-0">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                            <h6 class="mb-1 fw-semibold text-white-50 text-center text-md-start">
                                Total Investment:
                                <span class="text-info">${{ number_format($totalInvested, 2) }}</span>
                            </h6>
                            <h6 class="mb-0 fw-semibold text-white-50 text-center text-md-end">
                                Earning Limit ({{ $multiplier }}x):
                                <span class="text-success">${{ number_format($totalEarningLimit, 2) }}</span>
                            </h6>
                        </div>

                        <div class="position-relative" style="height:42px;">
                            <div class="progress position-relative"
                                style="
                                height:42px;
                                border-radius:25px;
                                overflow:visible;
                                background:rgba(255,255,255,0.05);
                                border:1px solid rgba(255,255,255,0.1);
                             ">
                                <div class="progress-bar" role="progressbar"
                                    style="
                                    width:{{ number_format($progress, 2) }}%;
                                    border-radius:25px;
                                    background:linear-gradient(90deg,#3fb6f4,#62bc40);
                                    box-shadow:0 0 12px rgba(63,182,244,0.7);
                                    transition:width 0.8s ease;
                                 ">
                                </div>

                                <span class="fw-semibold text-white small position-absolute"
                                    style="left:16px;top:50%;transform:translateY(-50%);z-index:2;">
                                    Earned: ${{ number_format($totalEarned, 2) }}
                                </span>
                            </div>

                            <div
                                class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-end align-items-center pe-3">
                                <span class="fw-semibold small text-white-50">
                                    Remaining: ${{ number_format($remainingEarning, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            @endisset

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert alert-danger mt-16">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Investment Plans Grid (Option B – premium neon cards using .swap-card) --}}
            <div class="row mt-3">
                @foreach ($investPlans as $plan)
                    @if ($plan->id == 6)
                        @continue
                    @endif
                    @if ($plan->id == 5)     
                        @continue
                    @endif
                    @php
                        $displayPlanName = (int) $plan->id === $diamondPlusPlanId ? 'Diamond Plus' : $plan->name;
                    @endphp
                    <div class="col-lg-4 col-md-6 col-12 mt-16 mb-4">
                        <div class="swap-card invest-plan-card h-100">
                            <div class="invest-plan-body d-flex flex-column h-100">

                                {{-- Plan Title --}}
                                <h3 class="invest-plan-title mb-3 text-center">
                                    {{ $displayPlanName }}
                                </h3>

                                {{-- Amount Box --}}
                                <div class="invest-amount-box mb-3">
                                    <p class="label">Investment Amount</p>
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <span class="badge badge-pkr">
                                            {{ number_format($plan->amount, 2) }} PKR
                                        </span>
                                        <span class="slash">/</span>
                                        <span class="badge badge-usd">
                                            ${{ number_format($plan->amount / 270, 2) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Invest Button --}}
                                <button type="button" class="btn-action wallet-btn btn-big w-100 mt-1 mb-2 btn-buy-package"
                                    data-plan-id="{{ $plan->id }}" data-plan-name="{{ $displayPlanName }}"
                                    data-plan-amount="{{ $plan->amount }}">
                                    + Invest Now
                                </button>

                                {{-- Details --}}
                                <div class="table-responsive">
                                    <table class="table te-table align-middle mb-0">
                                        <tbody>
                                            <tr>
                                                <th>
                                                    <div class="plan-label">
                                                        <span class="plan-check-circle">
                                                            <i class="bi bi-check-lg"></i>
                                                        </span>
                                                        <span>Earning Limit</span>
                                                    </div>
                                                </th>
                                                <td>{{ $plan->limit }}</td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <div class="plan-label">
                                                        <span class="plan-check-circle">
                                                            <i class="bi bi-check-lg"></i>
                                                        </span>
                                                        <span>Monthly Min Earn</span>
                                                    </div>
                                                </th>
                                                <td>${{ number_format($plan->monthly_earning, 2) }}</td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <div class="plan-label">
                                                        <span class="plan-check-circle">
                                                            <i class="bi bi-check-lg"></i>
                                                        </span>
                                                        <span>Monthly Max Earn</span>
                                                    </div>
                                                </th>
                                                <td>${{ number_format($plan->monthly_max_earn, 2) }}</td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    <div class="plan-label">
                                                        <span class="plan-check-circle">
                                                            <i class="bi bi-check-lg"></i>
                                                        </span>
                                                        <span>Return Amount</span>
                                                    </div>
                                                </th>
                                                <td>${{ number_format($plan->total_profit, 2) }}</td>
                                            </tr>

                                            @isset($planTierDefinitions[$plan->id])
                                                @php
                                                    $tierDef = $planTierDefinitions[$plan->id];
                                                    $showSpreadCol = isset($tierDef['footer']['spread_income_sum']);
                                                @endphp
                                                <tr>
                                                    <th colspan="2" class="text-center small text-white-50 py-2">
                                                        Monthly ROI (tiered): {{ $tierDef['monthly_roi_range'] }}
                                                    </th>
                                                </tr>
                                                <tr>
                                                    <td colspan="2" class="p-0 border-0">
                                                        <div class="table-responsive">
                                                            <table
                                                                class="table table-sm te-table mb-0 align-middle text-center"
                                                                style="font-size:0.76rem;">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Lvl</th>
                                                                        <th>Level income</th>
                                                                        @if ($showSpreadCol)
                                                                            <th>Spread</th>
                                                                        @endif
                                                                        <th>ROI Boost</th>
                                                                        <th>Unlock</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($tierDef['levels'] as $lvl => $lv)
                                                                        <tr>
                                                                            <td>L{{ $lvl }}</td>
                                                                            <td>{{ rtrim(rtrim(number_format((float) $lv['level_income'], 2, '.', ''), '0'), '.') }}%</td>
                                                                            @if ($showSpreadCol)
                                                                                <td>{{ $lv['spread_income'] !== null ? rtrim(rtrim(number_format((float) $lv['spread_income'], 2, '.', ''), '0'), '.') . '%' : '—' }}
                                                                                </td>
                                                                            @endif
                                                                            <td>{{ $lv['roi_boost_label'] }}</td>
                                                                            <td class="small">{{ $lv['unlock_label'] }}</td>
                                                                        </tr>
                                                                    @endforeach
                                                                    <tr class="fw-bold">
                                                                        <td>Total</td>
                                                                        <td>{{ $tierDef['footer']['level_income_sum'] }}%</td>
                                                                        @if ($showSpreadCol)
                                                                            <td>{{ $tierDef['footer']['spread_income_sum'] }}%</td>
                                                                        @endif
                                                                        <td>{{ $tierDef['footer']['roi_boost_range'] }}</td>
                                                                        <td class="small">{{ $tierDef['footer']['unlock_note'] }}</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <th colspan="2" class="text-center small text-muted">Level details —
                                                        configure plan tiers</th>
                                                </tr>
                                            @endisset
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Investments Table --}}
            <div class="te-panel">
                <div class="te-table-wrap">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Trx</th>
                                    <th>Plan</th>
                                    <th>Amount</th>
                                    <th>Currency</th>
                                    <th>Payment Method</th>
                                    <th>Transaction Id</th>
                                    <th>Status / Cashback</th>
                                    <th>Remarks</th>
                                    <th>Attachment</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($investments->sortByDesc('created_at') as $data)
                                    <tr>
                                        <td>{{ $data->id }}</td>
                                        <td>{{ $data->trx }}</td>
                                        <td>{{ $data->investPlan->name ?? 'N/A' }}</td>
                                        <td>{{ number_format($data->amount, 2) }}</td>
                                        <td>{{ $data->currency }}</td>
                                        <td>{{ $data->payment_method ?? '' }}</td>
                                        <td>{{ $data->trans_id ?? '' }}</td>

                                        {{-- Status + Cashback button (inside same cell) --}}
                                        <td>
                                            @if ($data->status == 'pending')
                                                <span class="te-pill te-pill-blue d-inline-block mb-1">Pending</span>
                                            @elseif($data->status == 'cancel')
                                                <span class="te-pill te-pill-red d-inline-block mb-1">Cancel</span>
                                            @elseif($data->status == 'approved')
                                                <span class="te-pill te-pill-green d-inline-block mb-1">Approved</span>
                                            @else
                                                <span class="te-pill d-inline-block mb-1">{{ $data->status }}</span>
                                            @endif

                                            @php
                                                $investAmount = (float) $data->amount;
                                                $defaultPkrRate = 270;
                                                $investRateRaw = $data->rate !== null ? (float) $data->rate : $defaultPkrRate;
                                                $investRate = $investRateRaw > 1 ? $investRateRaw : $defaultPkrRate;
                                                $pkrAmount = $investAmount * $investRate;
                                                $pkrAmountRounded = round($pkrAmount, 0);
                                                $cashbackMinAmount = $cashbackMinAmount ?? 100000;
                                                $cashbackMaxAmount = $cashbackMaxAmount ?? 500000;
                                                $cashbackStartDate = $cashbackStartDate ?? \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
                                                $cashbackEndDate = $cashbackEndDate ?? \Carbon\Carbon::create(2026, 4, 30)->endOfDay();
                                                $cashbackBelowOneLacTiers = $cashbackBelowOneLacTiers ?? [10000 => 5, 25000 => 6, 50000 => 7, 75000 => 8];
                                                $cashbackBelowOneLacStartDate = $cashbackBelowOneLacStartDate ?? \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
                                                $cashbackBelowOneLacEndDate = $cashbackBelowOneLacEndDate ?? \Carbon\Carbon::create(2026, 4, 25)->endOfDay();
                                                $tierTolerancePkr = 2;
                                                $iphonePromoStartDate = \Carbon\Carbon::create(2026, 4, 1)->startOfDay();
                                                $iphonePromoEndDate = \Carbon\Carbon::create(2026, 4, 17)->endOfDay();
                                                $investDate = $data->created_at ? \Carbon\Carbon::parse($data->created_at) : \Carbon\Carbon::parse($data->action_date);
                                                $withinCashbackPeriod = $investDate->between($cashbackStartDate, $cashbackEndDate);
                                                $withinBelowOneLacCashbackPeriod = $investDate->between($cashbackBelowOneLacStartDate, $cashbackBelowOneLacEndDate);
                                                $withinIphonePromoPeriod = $investDate->between($iphonePromoStartDate, $iphonePromoEndDate);
                                                $isRealInvestment = strtolower(trim((string) ($data->invest_type ?? 'real'))) === 'real';
                                                $isMainTierAmount = $pkrAmountRounded >= $cashbackMinAmount && $pkrAmountRounded <= $cashbackMaxAmount;
                                                $matchedBelowOneLacTier = collect($cashbackBelowOneLacTiers)->keys()->first(function ($tier) use ($pkrAmount, $tierTolerancePkr) {
                                                    return abs(((float) $tier) - ((float) $pkrAmount)) <= $tierTolerancePkr;
                                                });
                                                $isBelowOneLacTierAmount = $matchedBelowOneLacTier !== null;
                                                $cashbackPercent = null;
                                                if ($isMainTierAmount && $withinCashbackPeriod) {
                                                    $cashbackPercent = 5;
                                                } elseif ($isBelowOneLacTierAmount && $withinBelowOneLacCashbackPeriod) {
                                                    $cashbackPercent = $cashbackBelowOneLacTiers[(int) $matchedBelowOneLacTier];
                                                }
                                                $hasExistingCashbackRequest = \App\Models\Withdraw::where('user_id', auth()->id())
                                                    ->where('withdraw_method', 'cashback')
                                                    ->where('detail', (string) $data->id)
                                                    ->exists();
                                                $iphonePromoEligible = $withinIphonePromoPeriod && $data->detail === 'iphone_promo';
                                                $cashbackEligible = $cashbackPercent !== null && !$hasExistingCashbackRequest && $data->detail != 'iphone_promo';
                                                $promoSummary = null;
                                                if (
                                                    !empty($eidPromoUiActive)
                                                    && $eidPromoUiActive
                                                    && !empty($data->promo_code)
                                                    && isset($eidPromoStats[$data->promo_code])
                                                ) {
                                                    $promoSummary = $eidPromoStats[$data->promo_code];
                                                }
                                            @endphp

                                            @if ($promoSummary)
                                                <div class="mb-1">
                                                    <span class="btn btn-theme btn-xs"
                                                        style="font-size:11px;padding:2px 8px;border-radius:999px;cursor:default;">
                                                        {{ $promoSummary['title'] }} Active
                                                    </span>
                                                    <div class="small text-white-50 mt-1">
                                                        Personal: PKR {{ number_format($promoSummary['personal']['current'], 0) }}
                                                        / {{ number_format($promoSummary['personal']['target'], 0) }}
                                                    </div>
                                                </div>
                                            @endif

                                            @if (
                                                $iphonePromoEligible &&
                                                    $isRealInvestment &&
                                                    $data->status == 'approved')
                                                <div>
                                                    <span class="btn btn-theme btn-xs mt-1"
                                                        style="font-size:11px;padding:2px 8px;border-radius:999px;cursor:default;">
                                                        Iphone Promo Active
                                                    </span>
                                                </div>
                                            @elseif (
                                                $cashbackEligible &&
                                                    $isRealInvestment &&
                                                    $data->status == 'approved')
                                                <div>
                                                    <button class="btn btn-success btn-xs modalWithdraw mt-1"
                                                        data-id="{{ $data->id }}"
                                                        style="font-size:11px;padding:2px 8px;border-radius:999px;">
                                                        Claim {{ $cashbackPercent }}% Cashback
                                                    </button>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Remarks button --}}
                                        <td>
                                            <button class="btn btn-sm btn-outline-info border-0 detailBtn"
                                                data-admin_feedback="{{ $data->admin_feedback }}">
                                                <i class="fas fa-info"></i>
                                            </button>
                                        </td>

                                        {{-- Attachment --}}
                                        @php
                                            $attachmentUrl = null;
                                            if (!empty($data->attachment_data)) {
                                                // New system: image stored in DB
                                                $attachmentUrl = route('attachment.investment', $data->id);
                                            } elseif (!empty($data->attachment)) {
                                                // Fallback for old records using file path
                                                $attachmentUrl = asset($data->attachment);
                                            }
                                        @endphp

                                        @if ($attachmentUrl)
                                            <td>
                                                <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal"
                                                    data-bs-target="#imageModal" data-image="{{ $attachmentUrl }}">
                                                    <i class="fa fa-eye"></i>
                                                </button>
                                            </td>
                                        @else
                                            <td>N/A</td>
                                        @endif
                                        <td class="text-end">{{ $data->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div> {{-- /.tf-container --}}
    </div> {{-- /.main-section --}}

    {{-- Drawer Overlay + Modal  --}}
    <div id="investmentOverlay" class="te-modal-overlay"></div>

    <div id="investmentModal" class="te-modal">
        <div class="te-modal-header">
            <h5 class="mb-0">Add Investment</h5>
            <button type="button" class="te-modal-close js-close-investment">&times;</button>
        </div>
        <div class="te-modal-body">
            <form action="{{ route('user.add.investment') }}" method="post" enctype="multipart/form-data">
                @csrf

                {{-- Plan (auto-filled) --}}
                <fieldset class="input-fill">
                    <label>Investment Plan <span class="req">*</span></label>
                    <input type="text" id="plan_name_display" class="form-control text-success" readonly>
                    <input type="hidden" name="plan_id" id="plan_id_hidden" required>
                </fieldset>

                {{-- Currency --}}
                <fieldset class="input-fill">
                    <label>Currency <span class="req">*</span></label>
                    <select name="currency" class="form-select text-success" id="currency" required style="pointer-events: none; background-color: #1a1b21;">
                        <option value="USD" selected>USD</option>
                    </select>
                </fieldset>

                {{-- Amount --}}
                <fieldset class="input-fill">
                    <label>Amount <span class="text-danger currAmt"></span></label>
                    <input type="number" step="0.01" class="form-control" id="display-amount" name="amount" required>
                    <small class="text-white-50" id="amount-hint"></small>
                </fieldset>
                <p class="text-danger" id="result"></p>

                {{-- Payment Method --}}
                <fieldset class="input-fill">
                    <label>Payment Method <span class="req">*</span></label>
                    <input type="text" class="form-control text-success" value="USDT Wallet" readonly>
                    <input type="hidden" name="payment_method" value="usdt-wallet" required>
                </fieldset>

                {{-- Wallet Connection Status --}}
                <div class="mt-3 mb-3">
                    @if(Auth::user()->wallet_address)
                        {{-- Wallet Connected - Show Status --}}
                        <div class="wallet-connected-status" style="
                            background: linear-gradient(135deg, rgba(98, 188, 64, 0.15), rgba(63, 182, 244, 0.15));
                            border: 2px solid #62bc40;
                            border-radius: 12px;
                            padding: 16px 20px;
                        ">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2" style="font-size: 1.2rem;"></i>
                                        <span class="fw-bold text-white" style="font-size: 1rem;">Wallet Connected</span>
                                    </div>
                                    <div class="text-white-50" style="font-size: 0.85rem;">
                                        <i class="bi bi-wallet2 me-1"></i>
                                        <span class="wallet-address-display">{{ substr(Auth::user()->wallet_address, 0, 6) }}...{{ substr(Auth::user()->wallet_address, -4) }}</span>
                                    </div>
                                </div>
                                <div>
                                    <a href="{{ route('user.connect.wallet') }}" class="btn btn-sm btn-outline-light" style="
                                        border-radius: 8px;
                                        padding: 6px 16px;
                                        font-size: 0.85rem;
                                    ">
                                        <i class="bi bi-arrow-repeat me-1"></i>Change
                                    </a>
                                </div>
                            </div>
                        </div>
                    @else
                        {{-- No Wallet Connected - Show Connect Button --}}
                        <a href="{{ route('user.connect.wallet') }}" class="btn btn-primary w-100" style="
                            background: linear-gradient(135deg, #3fb6f4, #62bc40);
                            border: none;
                            border-radius: 12px;
                            padding: 12px 24px;
                            font-weight: 700;
                            font-size: 1rem;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            box-shadow: 0 6px 20px rgba(63, 182, 244, 0.4);
                            transition: all 0.3s ease;
                        ">
                            <i class="bi bi-wallet2 me-2"></i>Connect Wallet
                        </a>
                    @endif
                </div>



                {{-- Hidden fields for Web3 payment --}}
                <input type="hidden" name="trans_id" id="trans_id" value="">
                <input type="hidden" name="tx_hash" id="tx_hash" value="">
                <input type="hidden" name="wallet_address_used" id="wallet_address_used" value="">

                <div class="te-modal-footer">
                    <button type="button" class="btn btn-danger js-close-investment">Close</button>
                    <button type="button" id="payBtn" class="btn btn-primary" onclick="handlePayment()">
                        <i class="bi bi-currency-dollar me-1"></i>Pay
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Cashback Modal --}}
    <div class="modal modal--auto fade" id="addWithdraw" tabindex="-1" aria-labelledby="modal-wallet"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Cashback</h4>
                </div>
                <div class="modal-body">
                    <form action="{{ route('user.investment.cashback') }}" method="post">
                        @csrf
                        <input type="hidden" value="" id="investId" name="investid">

                        <fieldset class="mt-20 input-fill">
                            <label class="form-label">Payment Method</label>
                            <select name="account_type" class="form-select text-danger" id="method" required>
                                <option selected disabled value="">Choose...</option>
                                @foreach ($paymentMethods as $data)
                                    <option value="{{ $data->id }}">{{ ucfirst($data->account_type) }}</option>
                                @endforeach
                            </select>
                        </fieldset>

                        <div class="table-responsive">
                            <table class="table table-dark mt-3" id="payment-method-details">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>Type</th>
                                        <th>Account Title</th>
                                        <th>Account Number</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>

                        <div class="d-flex gap-16 mt-20">
                            <div class="btn-group">
                                <button type="button" class="tf-btn danger" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="tf-btn primary">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Remarks Modal --}}
    <div class="modal fade" id="detailModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Remarks</h4>
                </div>
                <div class="modal-body">
                    <div class="feedback text-body-tertiary lh-lg mb-0"></div>
                </div>
                <div class="d-flex gap-16 mt-20">

                    <button type="button"class="btn btn-danger mb-3" style="margin-left: 20px"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Image Preview Modal --}}
    <div class="modal fade" id="imageModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Attachment Preview</h4>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="Preview">
                </div>
                <div class="d-flex gap-16 mt-20">
                    <button type="button" class="btn btn-danger mb-3" style="margin-left: 20px"
                        data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('css')
    <style>
        /* Extra polish for investment page */

        /* Plan card shell (on top of your .swap-card) */
        .invest-plan-card {
            padding: 16px;
            background: #101015;
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, .08);
        }

        .invest-plan-title {
            color: var(--primary);
            font-weight: 700;
            letter-spacing: .3px;
        }

        .invest-amount-box {
            background: #14151b;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .08);
            padding: 10px 12px;
        }

        .invest-amount-box .label {
            margin: 0 0 4px;
            font-size: .82rem;
            color: #9AA0A6;
            font-weight: 600;
        }

        .badge-pkr {
            background: #22c55e;
            color: #000;
            font-weight: 600;
            border-radius: 999px;
            padding: .25rem .75rem;
        }

        .badge-usd {
            background: #3fb6f4;
            color: #000;
            font-weight: 600;
            border-radius: 999px;
            padding: .25rem .75rem;
        }

        .invest-amount-box .slash {
            color: #9AA0A6;
            font-weight: 600;
        }

        .invest-details {
            background: #101015;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, .05);
            padding: 6px 10px 8px;
        }

        .invest-meta-table {
            background: transparent;
        }

        .invest-meta-table th,
        .invest-meta-table td {
            border: 0 !important;
            padding: .32rem .15rem;
            font-size: .84rem;
        }

        .invest-meta-table th {
            color: #9AA0A6;
            font-weight: 600;
            width: 55%;
        }

        /* Status pills */
        .te-pill {
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 700;
            padding: .16rem .55rem;
            border: 1px solid transparent;
        }

        .te-pill-blue {
            color: #3fb6f4;
            background: rgba(63, 182, 244, .12);
            border-color: rgba(63, 182, 244, .35);
        }

        .te-pill-green {
            color: #28C677;
            background: rgba(40, 198, 119, .12);
            border-color: rgba(40, 198, 119, .25);
        }

        .te-pill-red {
            color: #F05C52;
            background: rgba(240, 92, 82, .12);
            border-color: rgba(240, 92, 82, .25);
        }

        /* Table dark override */
        .te-table-wrap {
            background: #101015;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .06);
        }

        .te-table thead th {
            background: #121212;
            color: #8F96A0;
            font-size: .76rem;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            padding: .78rem .8rem;
            white-space: nowrap;
        }

        .te-table tbody td {
            background: transparent;
            color: var(--text);
            border-top: 1px solid rgba(255, 255, 255, .04);
            padding: .75rem .8rem;
            vertical-align: middle;
        }

        .te-table tbody tr:hover {
            background: rgba(255, 255, 255, .02);
        }
    </style>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            const drawer = $('#investmentModal');
            const overlay = $('#investmentOverlay');
            const rate = 270;

            function openDrawer() {
                drawer.addClass('show');
                overlay.addClass('show');
                $('body').addClass('overflow-hidden');
            }

            function closeDrawer() {
                drawer.removeClass('show');
                overlay.removeClass('show');
                $('body').removeClass('overflow-hidden');
                resetDrawerForm();
            }

            function resetDrawerForm() {
                $('#plan_name_display').val('');
                $('#plan_id_hidden').val('');
                $('#currency').val('USD');
                $('#display-amount').val('');
                $('.currAmt').text('');
                $('#payment-method').val('');
                $('#bank-details,#usdt-wallet-details,#usdt-bep').hide();
                $('#result').text('');
                $('input[name="attachment"]').val('');
            }

            // Open drawer on plan click
            $(document).on('click', '.btn-buy-package', function() {
                const id = $(this).data('plan-id');
                const name = $(this).data('plan-name');
                const amount = $(this).data('plan-amount');

                resetDrawerForm();

                $('#plan_name_display').val(name);
                $('#plan_id_hidden').val(id);
                
                // Check if this is Diamond Plus plan
                const isDiamondPlan = (parseInt(id, 10) === {{ (int) $diamondPlusPlanId }});
                
                if (isDiamondPlan) {
                    // Diamond Plus plan: editable amount with minimum
                    const minUSD = 370.37; // 100,000 PKR / 270
                    $('#display-amount').prop('readonly', false);
                    $('#display-amount').val(minUSD.toFixed(2));
                    $('#amount-hint').text('Minimum: $370.37 USD (100,000 PKR)');
                    $('#amount-hint').addClass('text-warning');
                    $('.currAmt').text('( USD - Customizable )');
                } else {
                    // Other plans: fixed amount
                    const usdVal = amount / rate;
                    $('#display-amount').prop('readonly', true);
                    $('#display-amount').val(usdVal.toFixed(2));
                    $('#amount-hint').text('');
                    $('#amount-hint').removeClass('text-warning');
                    $('.currAmt').text('( USD )');
                }

                openDrawer();
            });

            // Close drawer
            $(document).on('click', '.js-close-investment, #investmentOverlay', function() {
                closeDrawer();
            });

            // Currency convert
            $('#currency').on('change', function() {
                const planId = $('#plan_id_hidden').val();
                if (!planId) return;

                $.ajax({
                    type: 'GET',
                    url: "{{ route('user.plan.amount') }}",
                    data: {
                        plan_id: planId
                    },
                    success: function(data) {
                        const selected = $('#currency').val();
                        
                        // Update Web3 button amount
                        const usdForWeb3 = data.amount / rate;
                        $('#web3PaymentAmount').text(usdForWeb3.toFixed(2));
                        $('#payWithWalletBtn').data('usdt-amount', usdForWeb3.toFixed(2));

                        if (selected == 'USD') {
                            const usd = data.amount / rate;
                            $('#display-amount').val(usd.toFixed(2));
                            $('.currAmt').text('( USD )');
                        } else {
                            $('#display-amount').val(data.amount);
                            $('.currAmt').text('( PKR )');
                        }
                    }
                });
            });

            // Payment method is now locked to USDT Wallet, no toggle needed
        });
    </script>

    <script>
        // Image preview
        $(document).ready(function() {
            $(document).on("click", ".view-image", function(e) {
                e.preventDefault();
                const imageUrl = $(this).data("image");
                $("#modalImage").attr("src", imageUrl);
                $("#imageModal").modal("show");
            });
        });
    </script>

    <script>
        "use strict";
        // Remarks modal
        $(document).on('click', '.detailBtn', function() {
            const modal = $('#detailModal');
            const feedback = $(this).data('admin_feedback') || 'No remarks available';
            modal.find('.feedback').html(`<p>${feedback}</p>`);
            modal.modal('show');
        });
    </script>

    <script>
        "use strict";
        // Cashback modal open
        $(document).on('click', '.modalWithdraw', function() {
            const modal = $('#addWithdraw');
            $('#investId').val($(this).data('id'));
            modal.modal('show');
        });
    </script>

    <script>
        // Get payment method details for cashback
        $(document).ready(function() {
            $('#method').on('change', function() {
                const paymentMethodId = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/get-payment-method-details/' + paymentMethodId,
                    success: function(data) {
                        let html = '<tr>';
                        if (data.account_type == 'bank') {
                            html += '<td>' + data.bank_name + '</td>';
                        } else {
                            html += '<td>' + data.account_type + '</td>';
                        }
                        html += '<td>' + data.account_title + '</td>';
                        html += '<td>' + data.account_number + '</td>';
                        html += '</tr>';
                        $('#payment-method-details tbody').html(html);
                    }
                });
            });
        });
    </script>

    <script>
        // Handle Web3 wallet payment
        async function handleWeb3Payment() {
            const payBtn = document.getElementById('payWithWalletBtn');
            
            if (!window.investmentWalletPayment) {
                alert('Wallet payment system not initialized. Please refresh the page.');
                return;
            }

            // Get current plan data from modal
            const planAmount = parseFloat($('#payWithWalletBtn').data('usdt-amount'));
            const planId = parseInt($('#plan_id_hidden').val());

            if (!planAmount || !planId) {
                alert('Invalid plan data. Please try again.');
                return;
            }

            // Disable button and show processing
            const originalHTML = payBtn.innerHTML;
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            try {
                const investmentData = {
                    planId: planId,
                    planAmount: planAmount,
                    description: `Investment Plan $${planAmount}`
                };

                console.log('💳 Initiating Web3 payment:', investmentData);

                const result = await window.investmentWalletPayment.handleInvestmentPayment(investmentData);

                if (result) {
                    console.log('✅ Payment successful');
                    // Modal will close and page will reload automatically
                } else {
                    // Reset button
                    payBtn.disabled = false;
                    payBtn.innerHTML = originalHTML;
                }
            } catch (error) {
                console.error('❌ Payment error:', error);
                payBtn.disabled = false;
                payBtn.innerHTML = originalHTML;
            }
        }

        // Listen for wallet disconnection from other pages
        window.addEventListener('walletDisconnected', function() {
            console.log('📡 Received walletDisconnected event - updating investment page UI');
            
            // Hide wallet connected status, show connect button
            const connectedStatus = document.querySelector('.wallet-connected-status');
            if (connectedStatus && connectedStatus.closest('.mt-3')) {
                const container = connectedStatus.closest('.mt-3');
                container.innerHTML = `
                    <a href="{{ route('user.connect.wallet') }}" class="btn btn-primary w-100" style="
                        background: linear-gradient(135deg, #3fb6f4, #62bc40);
                        border: none;
                        border-radius: 12px;
                        padding: 12px 24px;
                        font-weight: 700;
                        font-size: 1rem;
                        text-transform: uppercase;
                        letter-spacing: 0.5px;
                        box-shadow: 0 6px 20px rgba(63, 182, 244, 0.4);
                        transition: all 0.3s ease;
                    ">
                        <i class="bi bi-wallet2 me-2"></i>Connect Wallet to Pay
                    </a>
                `;
            }
            
            // Show toast notification
            if (typeof Toastify !== 'undefined') {
                Toastify({
                    text: "Wallet disconnected. Please connect your wallet again to proceed.",
                    duration: 5000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "linear-gradient(to right, #f59e0b, #d97706)",
                    stopOnFocus: true,
                }).showToast();
            }
        });
    </script>


    <script>
        async function handlePayment() {
            const payBtn = document.getElementById('payBtn');
            
            if (!window.investmentWalletPayment) {
                alert('Wallet payment system not initialized.');
                return;
            }

            const walletAddress = '{{ Auth::user()->wallet_address ?? '' }}';
            if (!walletAddress) {
                alert('Please connect your wallet first.');
                window.location.href = '{{ route("user.connect.wallet") }}';
                return;
            }

            const planId = $('#plan_id_hidden').val();
            const planAmount = parseFloat($('#display-amount').val());

            if (!planAmount || !planId) {
                alert('Invalid plan data.');
                return;
            }

            // Validate Diamond Plus plan minimum amount
            if (parseInt(planId, 10) === {{ (int) $diamondPlusPlanId }} && planAmount < 370.37) {
                alert('Diamond Plus plan requires a minimum investment of $370.37 USD (100,000 PKR).');
                payBtn.disabled = false;
                payBtn.innerHTML = originalHTML;
                return;
            }

            const originalHTML = payBtn.innerHTML;
            payBtn.disabled = true;
            payBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            try {
                const result = await window.investmentWalletPayment.handleInvestmentPayment({
                    planId: planId,
                    planAmount: planAmount,
                    description: `Investment Plan $${planAmount}`
                });

                if (result && result.tx_hash) {
                    $('#trans_id').val(result.tx_hash);
                    $('#tx_hash').val(result.tx_hash);
                    $('#wallet_address_used').val(result.wallet_address || walletAddress);
                    
                    document.querySelector('form[action="{{ route("user.add.investment") }}"]').submit();
                } else {
                    throw new Error('Transaction failed');
                }
            } catch (error) {
                payBtn.disabled = false;
                payBtn.innerHTML = originalHTML;
                alert('Payment failed: ' + (error.message || 'Unknown error'));
            }
        }
    </script>
@endsection
