@extends('layouts.user')
@section('title', 'Promo Progress')

@section('content')
    @php
        $pkr = fn($n) => 'PKR ' . number_format((float) $n, 0);
    @endphp

    <div class="col-lg-10 col-md-9 px-4 py-4">

        {{-- Top nav --}}
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <a href="{{ route('user.investment') }}" class="btn btn-sm btn-outline-light">
                <i class="bi bi-arrow-left"></i> Investments
            </a>
            <span class="small text-white-50">Active campaigns only · ended promos are hidden</span>
        </div>

        {{-- ── "Mubarak Ho" banner: promo won, waiting for admin to assign new promo ── --}}
        @if (!empty($userHasWon))
            <div class="alert border-0 mb-4 p-4 rounded-3 text-center"
                 style="background: linear-gradient(135deg,#1a4d1a,#0d3d0d); border:1px solid #2ecc71 !important;">
                <div style="font-size:2.5rem;">🏆</div>
                <h4 class="fw-bold text-success mt-2 mb-1">Congratulations! You have won the promo!</h4>
                <p class="text-white-50 mb-0 small">
                    Your promo has been completed successfully. Admin can now assign a new promo for you.
                </p>
            </div>
        @endif

        {{-- ── NEW ROUND: WIN history + fresh calculation ── --}}
        @if (!empty($newRoundSummary))
            @php $nr = $newRoundSummary; @endphp

            {{-- Won history card --}}
            <div class="p-3 p-md-4 rounded-3 mb-3"
                 style="background: linear-gradient(135deg,#1a4d1a,#0f2d0f); border:1px solid #2ecc71;">
                <div class="d-flex align-items-center gap-3">
                    <span style="font-size:2rem;">🏆</span>
                    <div>
                        <div class="fw-bold text-success" style="font-size:1.05rem;">
                            Round 1 WIN — {{ $nr['title'] }}
                        </div>
                        <div class="small text-white-50">
                            You won the first round! Reward: {{ $nr['reward'] }}
                        </div>
                    </div>
                    <span class="badge bg-success ms-auto px-3 py-2" style="font-size:.85rem;">COMPLETED ✓</span>
                </div>
            </div>

            {{-- New round fresh progress card --}}
            <div class="card-glow p-3 p-md-4 rounded-3 mb-4"
                 style="background-color:#121212; color:#fff; border:1px solid #3fb6f4;">

                {{-- New round header --}}
                <div class="d-flex align-items-center gap-2 mb-3 p-3 rounded-3"
                     style="background:linear-gradient(90deg,#0d2d4d,#0a1e33);">
                    <span style="font-size:1.4rem;">🔄</span>
                    <div>
                        <div class="fw-bold text-info" style="font-size:1rem;">New Round Active — {{ $nr['title'] }}</div>
                        <div class="small text-white-50">Fresh calculation from {{ $nr['new_round_start'] }}</div>
                    </div>
                    <span class="badge bg-success ms-auto">Selected Promo</span>
                </div>

                @if (!empty($nr['promo_window']))
                    <p class="small text-info mb-1">Promo window: {{ $nr['promo_window'] }}</p>
                @endif
                <p class="small text-white-50 mb-3">Reward: {{ $nr['reward'] }}</p>

                {{-- New round personal deposit --}}
                <h6 class="fw-semibold text-info mb-2">Personal Deposit Progress (New Round)</h6>
                <div class="progress mb-1" style="height:26px; background:#1f1f1f; border-radius:12px;">
                    <div class="progress-bar fw-semibold" role="progressbar"
                         style="width:{{ $nr['personal']['percent'] }}%; min-width:2.5rem; border-radius:12px;
                                background:linear-gradient(90deg,#3fb6f4,#62BC40);">
                        {{ $nr['personal']['percent'] }}%
                    </div>
                </div>
                <p class="small mb-3 text-white">
                    {{ $pkr($nr['personal']['current']) }} / {{ $pkr($nr['personal']['target']) }}
                    · Remaining {{ $pkr($nr['personal']['remaining']) }}
                </p>

                {{-- New round team sale --}}
                @php $nrLevelCount = count($nr['levels']); @endphp
                <h6 class="fw-semibold text-info mb-2">
                    Team sale — new round
                    @if ($nrLevelCount > 0)
                        ({{ $nrLevelCount }} level{{ $nrLevelCount === 1 ? '' : 's' }})
                    @endif
                </h6>
                <p class="small text-warning mb-2">
                    Each level's target must be completed separately — you cannot win based on team total alone.
                </p>
                <div class="row g-3">
                    @foreach ($nr['levels'] as $level)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="rounded-3 p-3 h-100" style="background:#1a1a1a; border:1px solid #2a2a2a;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Level {{ $level['level'] }}</span>
                                    <span class="small text-white-50">Target {{ $pkr($level['target']) }}</span>
                                </div>
                                <div class="progress mb-2" style="height:20px; background:#111; border-radius:10px;">
                                    <div class="progress-bar" role="progressbar"
                                         style="width:{{ $level['percent'] }}%; border-radius:10px;
                                                background:linear-gradient(90deg,#017dc7,#34a5e0);">
                                    </div>
                                </div>
                                <p class="small mb-0 text-white">
                                    {{ $pkr($level['current']) }} / {{ $pkr($level['target']) }}
                                </p>
                                <p class="small mb-0 text-white-50">Remaining: {{ $pkr($level['remaining']) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="small text-white mt-3 mb-0">
                    Team Total: {{ $pkr($nr['team_current_total']) }} / {{ $pkr($nr['team_target_total']) }}
                    · Remaining {{ $pkr($nr['team_remaining_total']) }}
                </p>
            </div>
        @endif

        {{-- ── Normal promo cards loop ── --}}
        @forelse ($stats as $item)

            {{-- Skip: already shown above as new-round card --}}
            @if (!empty($newRoundSummary) && $item['code'] === $newRoundSummary['code'])
                @continue
            @endif

            <div id="promo-{{ $item['code'] }}" class="card-glow p-3 p-md-4 rounded-3 mb-4"
                 style="background-color:#121212; color:#fff;
                        {{ !empty($item['is_won']) ? 'border:1px solid #2ecc71;' : '' }}">

                {{-- WIN Banner (normal won state, no new round yet) --}}
                @if (!empty($item['is_won']))
                    <div class="d-flex align-items-center gap-2 mb-3 p-3 rounded-3"
                         style="background:linear-gradient(90deg,#1a4d1a,#0f2d0f);">
                        <span style="font-size:1.6rem;">🏆</span>
                        <div>
                            <div class="fw-bold text-success" style="font-size:1.1rem;">WIN! Promo Completed!</div>
                            <div class="small text-white-50">You have successfully won this promo.</div>
                        </div>
                    </div>
                @endif

                <h4 class="fw-bold mb-1" style="color:var(--primary);">{{ $item['title'] }}</h4>
                @if (!empty($item['promo_window']))
                    <p class="small text-info mb-1">Promo window: {{ $item['promo_window'] }}</p>
                @endif
                <p class="small text-white-50 mb-3">Reward: {{ $item['reward'] }}</p>

                {{-- Selected / Locked badge --}}
                @if (!empty($lockedPromoCode))
                    @if ($item['code'] === $lockedPromoCode)
                        <span class="badge bg-success mb-3">Selected Promo</span>
                    @else
                        <span class="badge bg-secondary mb-3">Locked · Already selected: {{ $lockedPromoTitle }}</span>
                    @endif
                @endif

                @if (!empty($lockedPromoCode) && $item['code'] !== $lockedPromoCode)
                    <p class="small text-white-50 mb-3">
                        This promo is locked because you already selected
                        <strong class="text-white">{{ $lockedPromoTitle }}</strong>.
                        Progress is visible for reference only.
                    </p>
                @endif

                {{-- Personal deposit --}}
                <h6 class="fw-semibold text-info mb-2">Personal Deposit Progress</h6>
                <div class="progress mb-1" style="height:26px; background:#1f1f1f; border-radius:12px;">
                    <div class="progress-bar fw-semibold" role="progressbar"
                         style="width:{{ $item['personal']['percent'] }}%; min-width:2.5rem; border-radius:12px;
                                background:linear-gradient(90deg,#3fb6f4,#62BC40);">
                        {{ $item['personal']['percent'] }}%
                    </div>
                </div>
                <p class="small mb-3 text-white">
                    {{ $pkr($item['personal']['current']) }} / {{ $pkr($item['personal']['target']) }}
                    · Remaining {{ $pkr($item['personal']['remaining']) }}
                </p>

                {{-- Team sale --}}
                @php $itemLevelCount = count($item['levels']); @endphp
                <h6 class="fw-semibold text-info mb-2">
                    Team sale
                    @if ($itemLevelCount > 0)
                        ({{ $itemLevelCount }} level{{ $itemLevelCount === 1 ? '' : 's' }})
                    @endif
                </h6>
                <p class="small text-warning mb-2">
                    Each level's target must be completed separately — you cannot win based on team total alone.
                </p>
                <div class="row g-3">
                    @foreach ($item['levels'] as $level)
                        <div class="col-12 col-sm-6 col-lg-4">
                            <div class="rounded-3 p-3 h-100" style="background:#1a1a1a; border:1px solid #2a2a2a;">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Level {{ $level['level'] }}</span>
                                    <span class="small text-white-50">Target {{ $pkr($level['target']) }}</span>
                                </div>
                                <div class="progress mb-2" style="height:20px; background:#111; border-radius:10px;">
                                    <div class="progress-bar" role="progressbar"
                                         style="width:{{ $level['percent'] }}%; border-radius:10px;
                                                background:linear-gradient(90deg,#017dc7,#34a5e0);">
                                    </div>
                                </div>
                                <p class="small mb-0 text-white">
                                    {{ $pkr($level['current']) }} / {{ $pkr($level['target']) }}
                                </p>
                                <p class="small mb-0 text-white-50">Remaining: {{ $pkr($level['remaining']) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="small text-white mt-3 mb-0">
                    Team Total: {{ $pkr($item['team_current_total']) }} / {{ $pkr($item['team_target_total']) }}
                    · Remaining {{ $pkr($item['team_remaining_total']) }}
                </p>
            </div>
        @empty
            <div class="alert alert-secondary border-0">
                No active promo campaigns right now. Check back when admin starts a new campaign.
            </div>
        @endforelse

    </div>
@endsection
