@extends('layouts.user')

@section('content')
    @php
        // ✅ Get direct business from controller
        $directBusiness = $directBusiness ?? 0;

        // ✅ Build ranks array from database
        $ranks = [];
        if (isset($ranksFromDB)) {
            foreach ($ranksFromDB as $dbRank) {
                $ranks[] = [
                    'level' => $dbRank->level,
                    'title' => $dbRank->name,
                    'required' => $dbRank->level * 5000,
                    'reward' => $dbRank->instant_reward,
                    'icon' => match($dbRank->level) {
                        1 => 'bi-star',
                        2 => 'bi-star-fill',
                        3 => 'bi-lightning-charge',
                        4 => 'bi-trophy',
                        5 => 'bi-gem',
                        6 => 'bi-shield-check',
                        7 => 'fas fa-crown',
                        default => 'bi-circle'
                    },
                    'color' => $dbRank->level == 7 ? '#ffd700' : '#00ff88',
                    'terms' => [
                        'Total direct business of $' . number_format($dbRank->level * 5000, 0) . ' required from Level 1 referrals',
                        'Reward will be credited instantly upon achievement',
                        'Business count is cumulative from Level 1 only',
                        $dbRank->level == 7 ? 'Highest rank in the Leadership Milestone Ladder' : '',
                        'If you achieve a rank, you must achieve the next rank within 6 months; otherwise, the cycle will restart.',
                    ],
                ];
            }
        }

        // ✅ Helpers
        $fmt = fn($n) => '$' . number_format((float) $n, 0);

        // ✅ Achieved ranks count (directBusiness >= required)
        $achievedCount = 0;
        $totalRewards = 0;

        foreach ($ranks as $rk) {
            if ($directBusiness >= $rk['required']) {
                $achievedCount++;
                $totalRewards += $rk['reward'];
            }
        }

        // ✅ Next rank
        $nextRank = null;
        foreach ($ranks as $rk) {
            if ($directBusiness < $rk['required']) {
                $nextRank = $rk['title'];
                break;
            }
        }
        $nextRank = $nextRank ?? 'All Ranks Completed';
    @endphp

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <div class="container-fluid px-3 px-md-4 py-4">
            <!-- Section Header -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <a href="javascript:history.back();" class="icon back-btn mb-2 mb-md-0">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h5 class="te-page-title mb-0">Leadership Milestone Ranks</h5>
            </div>

            <!-- Ranks Container -->
            <div class="row g-4">
                @foreach ($ranks as $rank)
                    @php
                        $required = (float) $rank['required'];
                        $current = min((float) $directBusiness, $required);
                        $percent = $required > 0 ? (int) round(($current / $required) * 100) : 0;
                        $remaining = max($required - (float) $directBusiness, 0);

                        $isAchieved = $directBusiness >= $required; // ✅ unlock only when requirement met
                        $cardClass = $isAchieved ? 'achieved' : 'locked';
                        $statusClass = $isAchieved ? 'achieved-status' : 'locked-status';

                        $statusText = $isAchieved ? 'Achieved' : 'Locked - ' . $fmt($remaining) . ' remaining';
                        $statusIcon = $isAchieved ? 'bi-check-circle-fill' : 'bi-lock-fill';

                        $termsId = 'terms' . $rank['level'];
                    @endphp

                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="rank-card {{ $cardClass }}">
                            <div class="rank-header">
                                <div class="rank-level-badge">
                                    <span class="level-number">{{ $rank['level'] }}</span>
                                </div>

                                <div class="rank-icon" style="color: {{ $rank['color'] }}">
                                    @if (str_starts_with($rank['icon'], 'fas') || str_starts_with($rank['icon'], 'fa-'))
                                        <i class="{{ $rank['icon'] }}"></i>
                                    @else
                                        <i class="bi {{ $rank['icon'] }}"></i>
                                    @endif

                                    @if (!$isAchieved)
                                        <i class="bi bi-lock-fill lock-overlay"></i>
                                    @else
                                        <i class="bi bi-check-circle-fill achievement-badge"></i>
                                    @endif
                                </div>
                            </div>

                            <div class="rank-body">
                                <h5 class="rank-title" style="color: {{ $rank['color'] }}">
                                    {{ $rank['title'] }}
                                </h5>

                                <div class="progress-container mb-3">
                                    <div class="progress-info">
                                        <span class="progress-text">{{ $fmt($current) }} / {{ $fmt($required) }}</span>
                                        <span class="progress-percentage" style="color: {{ $rank['color'] }}">
                                            {{ $percent }}%
                                        </span>
                                    </div>

                                    <div class="progress-bar-wrapper">
                                        <div class="progress-bar-fill"
                                            style="width: {{ $percent }}%; background: {{ $rank['color'] }}"></div>
                                    </div>
                                </div>

                                <div class="rank-requirements">
                                    <div class="requirement-item">
                                        <i class="bi bi-cash-coin" style="color: {{ $rank['color'] }}"></i>
                                        <div>
                                            <span class="req-label">Direct Business Required</span>
                                            <span class="req-value">{{ $fmt($required) }}</span>
                                        </div>
                                    </div>

                                    <div class="requirement-item">
                                        <i class="bi bi-gift" style="color: {{ $rank['color'] }}"></i>
                                        <div>
                                            <span class="req-label">Instant Reward</span>
                                            <span class="req-value reward-amount" style="color: {{ $rank['color'] }}">
                                                {{ $fmt($rank['reward']) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="terms-section">
                                    <button class="btn-terms" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#{{ $termsId }}">
                                        <i class="bi bi-info-circle"></i>
                                        Terms & Conditions
                                        <i class="bi bi-chevron-down"></i>
                                    </button>

                                    <div class="collapse terms-content" id="{{ $termsId }}">
                                        <ul>
                                            @foreach ($rank['terms'] as $t)
                                                @if($t)
                                                <li>{{ $t }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="rank-status {{ $statusClass }}">
                                    <i class="bi {{ $statusIcon }}"></i>
                                    {{ $statusText }}
                                </div>

                                {{-- ✅ Always show remaining line (like your screenshot) --}}
                                @if (!$isAchieved)
                                    <div class="rank-remaining-note">
                                        <i class="bi bi-hourglass-split"></i>
                                        Remaining: <b>{{ $fmt($remaining) }}</b>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>


        </div>
    </div>

    <style>
        :root {
            --primary-green: #00ff88;
            --dark-bg: #0a0e27;
            --card-bg: #1a1f3a;
            --border-color: rgba(0, 255, 136, 0.3);
            --text-muted: #8b92b0;
            --gold: #ffd700;
        }

        .rank-card {
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .rank-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-green), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .rank-card.achieved::before {
            opacity: 1;
        }

        .rank-card.achieved {
            border-color: rgba(0, 255, 136, 0.55);
            box-shadow: 0 0 20px rgba(0, 255, 136, 0.25);
        }

        .rank-card.locked {
            opacity: 0.7;
            filter: grayscale(0.45);
        }

        .rank-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 24px rgba(0, 255, 136, 0.2);
        }

        .rank-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .rank-level-badge {
            background: linear-gradient(135deg, var(--primary-green), #00cc6a);
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 24px;
            color: var(--dark-bg);
        }

        .rank-icon {
            position: relative;
            font-size: 48px;
        }

        .rank-icon .lock-overlay {
            position: absolute;
            top: 52%;
            left: 55%;
            transform: translate(-50%, -50%);
            font-size: 32px;
            color: var(--text-muted);
            opacity: 0.95;
        }

        .rank-icon .achievement-badge {
            position: absolute;
            bottom: -6px;
            right: -6px;
            font-size: 22px;
            color: var(--primary-green);
            background: var(--card-bg);
            border-radius: 50%;
            padding: 2px;
        }

        .rank-title {
            font-weight: 600;
            margin-bottom: 16px;
            font-size: 20px;
        }

        .progress-container {
            background: rgba(0, 0, 0, 0.3);
            padding: 12px;
            border-radius: 8px;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .progress-text {
            color: #fff;
            font-weight: 500;
        }

        .progress-percentage {
            font-weight: 600;
        }

        .progress-bar-wrapper {
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s ease;
            box-shadow: 0 0 10px currentColor;
        }

        .rank-requirements {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-bottom: 16px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }

        .requirement-item i {
            font-size: 24px;
        }

        .requirement-item>div {
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .req-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        .req-value {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }

        .terms-section {
            margin-top: 16px;
        }

        .btn-terms {
            width: 100%;
            background: rgba(0, 255, 136, 0.1);
            border: 1px solid var(--border-color);
            color: var(--primary-green);
            padding: 10px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-terms:hover {
            background: rgba(0, 255, 136, 0.2);
        }

        .terms-content {
            margin-top: 12px;
            padding: 12px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
        }

        .terms-content ul {
            margin: 0;
            padding-left: 20px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .terms-content li {
            margin-bottom: 8px;
        }

        .rank-status {
            margin-top: 16px;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .achieved-status {
            background: rgba(0, 255, 136, 0.18);
            color: var(--primary-green);
            border: 1px solid rgba(0, 255, 136, 0.5);
        }

        .locked-status {
            background: rgba(139, 146, 176, 0.2);
            color: var(--text-muted);
            border: 1px solid rgba(139, 146, 176, 0.3);
        }

        /* ✅ extra remaining line (like screenshot feel) */
        .rank-remaining-note {
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.18);
            border: 1px solid rgba(255, 193, 7, 0.35);
            color: #ffc107;
            display: flex;
            gap: 8px;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
        }

        .overall-summary {
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 16px;
            padding: 24px;
        }

        .summary-title {
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 0;
        }

        .summary-stat {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .summary-stat i {
            font-size: 32px;
            color: var(--primary-green);
        }

        .summary-stat>div {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            font-size: 12px;
            color: var(--text-muted);
        }

        .stat-value {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
        }

        .te-page-title {
            color: var(--primary-green);
            font-weight: 600;
        }

        .back-btn {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--primary-green);
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(0, 255, 136, 0.1);
        }

        @media (max-width: 768px) {
            .rank-card {
                padding: 20px;
            }

            .rank-icon {
                font-size: 36px;
            }

            .rank-title {
                font-size: 18px;
            }

            .summary-stat {
                padding: 16px;
            }

            .stat-value {
                font-size: 18px;
            }
        }
    </style>
@endsection
