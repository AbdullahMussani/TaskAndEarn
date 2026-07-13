@extends('layouts.user')
@section('title', 'iPhone 17 Mega Reward')

@section('content')
    @php
        /** @var \App\Services\IphonePromoCampaignService $promo */
        $pkr = fn($n) => 'PKR ' . number_format((float) $n, 0);
        $personal = $stats['personal'];
        $levels = $stats['levels'];
    @endphp

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-outline-light"><i
                    class="bi bi-arrow-left"></i> Dashboard</a>
        </div>

        <div class="card-glow p-3 p-md-4 rounded-3 mb-4" style="background-color:#121212; color:#fff;">
            <h4 class="fw-bold mb-1" style="color: var(--primary);">iPhone 17 Mega Reward</h4>
            <p class="text-white-50 small mb-4">
                3–17 Apr 2026 · real, approved · PKR (cashback-claimed lines excluded)
            </p>

            <h6 class="fw-semibold text-info mb-2">Personal deposit</h6>
            <p class="small text-white-50 mb-2">Target {{ $pkr($personal['target']) }}</p>
            <div class="progress mb-1" style="height: 28px; background: #1f1f1f; border-radius: 12px;">
                <div class="progress-bar fw-semibold" role="progressbar"
                    style="width: {{ $personal['percent'] }}%; min-width: 2.5rem; border-radius: 12px; background: linear-gradient(90deg, #3fb6f4, #62BC40);">
                    {{ $personal['percent'] }}%
                </div>
            </div>
            <p class="small mb-4 text-white">
                {{ $pkr($personal['current']) }} / {{ $pkr($personal['target']) }}
            </p>

            <h6 class="fw-semibold text-info mb-2">Team by level</h6>
            <p class="small text-white-50 mb-3">
                Total <strong class="text-white">{{ $pkr($stats['team_raw_total']) }}</strong>
                · Capped <strong class="text-white">{{ $pkr($stats['team_capped_total']) }}</strong>
                / {{ $pkr($stats['team_structure_target']) }}
            </p>

            <div class="row g-3">
                @foreach ($levels as $row)
                    <div class="col-12 col-md-6">
                        <div class="rounded-3 p-3 h-100" style="background:#1a1a1a; border: 1px solid #2a2a2a;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-bold" style="color: var(--primary);">Level {{ $row['level'] }}</span>
                                <span class="small text-white-50">Cap {{ $pkr($row['cap']) }}</span>
                            </div>
                            <div class="progress mb-2" style="height: 22px; background: #111; border-radius: 10px;">
                                <div class="progress-bar" role="progressbar"
                                    style="width: {{ $row['percent'] }}%; border-radius: 10px; background: linear-gradient(90deg, #017dc7, #34a5e0);">
                                </div>
                            </div>
                            <p class="small mb-0 text-white">
                                {{ $pkr($row['current']) }} / {{ $pkr($row['cap']) }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <h6 class="fw-semibold text-info mb-2 mt-4">Rules</h6>
            <ul class="text-white-50 small">
                <li>Personal minimum {{ $pkr($promo->personalTargetPkr()) }}.</li>
                <li>Levels: L1 {{ $pkr(900000) }}, L2–L5 {{ $pkr(150000) }} each.</li>
                <li>Cashback-claimed investments do not count.</li>
                <li>Subject to verification. Terms apply.</li>
            </ul>

            <div class="mt-4">
                <a href="{{ route('user.investment') }}" class="btn btn-primary">Invest Now</a>
            </div>
        </div>
    </div>
@endsection
