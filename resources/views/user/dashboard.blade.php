@extends('layouts.user')
@section('title', 'Dashboard')

@php
    use App\Services\IphonePromoCampaignService;

    // Popup + dashboard link: 1–17 Apr 2026 (flyer period 3–17; sales counted 3–17 in service)
    $iphonePromoUiStart = \Carbon\Carbon::create(2026, 4, 1)->startOfDay();
    $iphonePromoUiEnd = \Carbon\Carbon::create(2026, 4, 17)->endOfDay();
    $iphoneCampaignActive = now()->between($iphonePromoUiStart, $iphonePromoUiEnd);
    $iphonePromoStats = $iphoneCampaignActive
        ? app(IphonePromoCampaignService::class)->summarizeForUser(auth()->user())
        : null;
    $showPromoLoginPopup = $showPromoLoginPopup ?? false;
    $promoLoginBanners = $promoLoginBanners ?? collect();
@endphp

@section('content')
    <style>
        .progress-circle {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: conic-gradient(#3fb6f4 calc(var(--percent) * 1%), #333 0);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            position: relative;
            --percent: 0;
            box-shadow: 0 0 15px rgba(63, 182, 244, 0.5);
        }

        .progress-circle::before {
            content: '';
            position: absolute;
            width: 90px;
            height: 90px;
            background: #121212;
            border-radius: 50%;
        }

        .progress-text {
            position: relative;
            font-size: 1.2rem;
            font-weight: bold;
            color: #fff;
        }

        /* ====== Dark Theme Modals ====== */
        .modal-content {
            background-color: #121212 !important;
            color: #f5f5f5 !important;
            border: 1px solid #2a2a2a;
            border-radius: 10px;
        }

        .modal-header {
            border-bottom: 1px solid #2a2a2a;
            background-color: #1a1a1a;
            color: var(--text);
        }

        .modal-title {
            font-weight: 600;
            color: var(--primary);
        }

        .modal-body {
            background-color: #121212;
            color: #f5f5f5;
        }

        .modal-content .form-control {
            background-color: #1a1a1a;
            border: 1px solid #333;
            color: #f5f5f5;
        }

        .modal-content .form-control:focus {
            background-color: #1a1a1a;
            border-color: var(--primary);
            color: #fff;
            box-shadow: none;
        }

        .modal-content .btn-success {
            background-color: var(--primary);
            border: none;
            color: #0d0d0d;
            font-weight: 600;
        }

        .modal-content .btn-success:hover {
            background-color: #34a5e0;
            color: #fff;
        }

        .modal-content .btn-secondary {
            background-color: #2a2a2a;
            border: none;
            color: #f5f5f5;
        }

        .modal-content .btn-secondary:hover {
            background-color: #3a3a3a;
        }
    </style>


    <div class="col-lg-10 col-md-9 px-4 py-4">

        @if ($iphoneCampaignActive)
            <div class="modal fade" id="iphonePromoPopupModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content p-2 p-md-3" style="background:#121212; color:#fff; border:1px solid #333;">
                        <div class="modal-header border-secondary py-2">
                            <h5 class="modal-title fw-bold mb-0">iPhone 17 Mega Reward</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body pt-2">
                            <img src="{{ asset('user/images/iphone-17-mega-reward-campaign.png') }}"
                                class="img-fluid rounded w-100 mb-3" alt="iPhone 17 Mega Reward"
                                style="max-height: 380px; object-fit: contain; background: #0a0a0a;"
                                loading="lazy"
                                onerror="this.style.display='none'">
                            @if (!empty($iphonePromoStats))
                                <div class="rounded-3 p-3 mb-2" style="background:#1a1a1a;">
                                    <p class="mb-1 small">
                                        <strong class="text-info">Personal (PKR):</strong>
                                        {{ number_format($iphonePromoStats['personal']['current'], 0) }}
                                        /
                                        {{ number_format($iphonePromoStats['personal']['target'], 0) }}
                                    </p>
                                    <p class="mb-0 small">
                                        <strong class="text-info">Team (PKR):</strong>
                                        {{ number_format($iphonePromoStats['team_raw_total'], 0) }}
                                    </p>
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer border-secondary">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <a href="{{ route('user.iphone.promo.campaign') }}" class="btn btn-success">View detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($showPromoLoginPopup && $promoLoginBanners->isNotEmpty())
            <div class="modal fade" id="promoLoginBannerModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
                    <div class="modal-content p-2 p-md-3" style="background:#121212; color:#fff; border:1px solid #333;">
                        <div class="modal-header border-secondary py-2">
                            <h5 class="modal-title fw-bold mb-0">Promo announcement</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body pt-2">
                            @foreach ($promoLoginBanners as $banner)
                                <div class="mb-4 pb-3 border-bottom border-secondary @if ($loop->last) border-0 mb-0 pb-0 @endif">
                                    <p class="fw-semibold text-info mb-2">{{ $banner->name }}</p>
                                    <img src="{{ $banner->loginBannerPublicUrl() }}" class="img-fluid rounded w-100"
                                        alt="{{ $banner->name }}"
                                        style="max-height: 420px; object-fit: contain; background: #0a0a0a;"
                                        loading="eager">
                                </div>
                            @endforeach
                        </div>
                        <div class="modal-footer border-secondary flex-wrap gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            @if (!empty($eidPromoUiActive) && $eidPromoUiActive)
                                <a href="{{ route('user.eid.qurban.promos') }}" class="btn btn-success">Promo progress</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Redeem TP Modal (enabled like first code) -->
        <div class="modal fade" id="redeemModal">
            <div class="modal-dialog" role="document">
                <div class="modal-content p-3">
                    <div class="modal-header justify-content-center">
                        <h4 class="modal-title fw-6">Redeem TP Points</h4>
                    </div>
                    <div class="modal-body">
                        <form method="POST" action="{{ route('user.redeem.spin') }}" id="redeemForm">
                            @csrf

                            <p>Your TP Points: <strong id="userTpPoints">{{ Auth::user()->tp_points ?? 0 }}</strong></p>

                            <!-- Redeem Options -->
                            <div class="form-group mt-3">
                                <label>Choose Redeem Option:</label>
                                <div>
                                    <label><input type="radio" name="redeem_type" value="spin" checked> Redeem for
                                        Spins</label>
                                </div>
                                {{-- <div>
                                    <label><input type="radio" name="redeem_type" value="dollar"> Convert to Dollars</label>
                                </div> --}}
                            </div>

                            <!-- Spin Section -->
                            <div id="spinSection">
                                <p>Spin Price: <strong>1500 TP</strong> per spin</p>
                                <div class="form-group mt-2">
                                    <label for="spinCount">Enter number of spins</label>
                                    <input type="number" min="1" name="spin_count" id="spinCount" class="form-control">
                                </div>
                            </div>

                            <!-- Dollar Section -->
                            <div id="dollarSection" style="display: none;">
                                <p>Conversion Rate: <strong>2700 TP = $1</strong></p>
                                <div class="form-group mt-2">
                                    <label for="convertTp">Enter TP to convert</label>
                                    <input type="number" min="2700" step="100" name="convert_tp" id="convertTp"
                                        class="form-control">
                                </div>
                                <p class="mt-2">You will get: <strong id="convertedDollar">$0.00</strong></p>
                            </div>

                            <div class="text-danger mt-2" id="tpWarning" style="display: none;"></div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-success">Redeem</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spin Modal (enabled like first code) -->
        <div class="modal fade" id="spinModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content text-center p-4">
                    <h4 class="modal-title mb-3">Spin & Win</h4>

                    <div id="wheelContainer" class="position-relative mx-auto mb-4" style="width: 300px; height: 300px;">
                        <img src="{{ asset('front/images/spin.png') }}" id="wheel" class="img-fluid"
                            style="transition: transform 5s ease-out; ">
                        <div id="pointer"
                            style="position:absolute; top: -5px; left: 47%; transform: translateX(-50%); z-index: 2;">
                            <img src="{{ asset('front/images/pointer.png') }}" width="50">
                        </div>
                    </div>

                    <button id="spinBtn" class="btn btn-primary btn-lg">SPIN</button>
                    <div id="result" class="mt-3 h5 text-success"></div>
                    <div class="mt-2">Remaining Spins:
                        <span id="remainingSpins">{{ auth()->user()->spin_chances }}</span>
                    </div>
                    <div class="d-flex justify-content-between gap-2 mt-3">
                        <a class="btn btn-success w-50" href="{{ route('user.spin.purchase.form') }}">Purchase Spins</a>
                        <button class="btn btn-secondary w-50" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Investment Header -->
        <div class="card-glow p-3 rounded-3 mb-3" style="background-color:#121212; color:#fff;">

            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                <h6 class="mb-1 fw-semibold text-center text-md-start">
                    Total Investment:
                    <span class="text-info">${{ number_format($totalInvested, 2) }}</span>
                </h6>

                <h6 class="mb-0 fw-semibold text-center text-md-end mt-2 mt-md-0">
                    Earning Limit ({{ $multiplier }}x):
                    <span class="text-success">${{ number_format($totalEarningLimit, 2) }}</span>
                </h6>
            </div>

            <!-- Progress Bar Section -->
            <div class="position-relative" style="height: 42px;">
                <div class="progress position-relative"
                    style="height: 42px; border-radius: 25px; overflow: visible; background-color: #1f1f1f;">

                    <!-- Filled Bar -->
                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;
                                border-radius: 25px;
                                background: linear-gradient(90deg, #3fb6f4, #62BC40);
                                box-shadow: 0 0 10px rgba(63,182,244,0.6);
                                transition: width 0.8s ease;">
                    </div>

                    <!-- Earned Text -->
                    <span class="earned-text fw-semibold text-white"
                        style="position:absolute; left:15px; top:50%; transform:translateY(-50%); z-index:5;">
                        Earned: ${{ number_format($totalEarned, 2) }}
                    </span>
                </div>

                <!-- Remaining Text -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-end align-items-center pe-3">
                    <span class="fw-semibold small text-white-50">
                        Remaining: ${{ number_format($remainingEarning, 2) }}
                    </span>
                </div>
            </div>

        </div>



        <!-- Stats Row -->
        <div class="row g-3">
            @php

                if (!function_exists('exact2')) {
                    function exact2($n)
                    {
                        return floor($n * 100) / 100;
                    }
                }

                if (!function_exists('exact3')) {
                    function exact3($n)
                    {
                        return floor($n * 1000) / 1000;
                    }
                }

                if (!function_exists('exact4')) {
                    function exact4($n)
                    {
                        return floor($n * 10000) / 10000;
                    }
                }

                $stats = [
                    ['label' => 'Parent-ID', 'value' => Auth::user()->Parent->username ?? 'N/A'],

                    ['label' => 'Total Referrals', 'value' => $referrals ?? '0'],

                    [
                        'label' => 'Current Month Profit',
                        'value' => ($currentMonthProfit ?? '0') . '%',
                        'link' => route('user.last.profit'),
                    ],

                    ['label' => 'Total Earning', 'value' => '$ <span id="total-earning"></span>'],

                    ['label' => 'Total Withdrawals', 'value' => '$ <span id="total-withdraw"></span>'],

                    ['label' => 'Pending Withdrawals', 'value' => '$ <span id="pendingWithdraw"></span>'],

                    // [
                    //     'label' => 'Current Balance',
                    //     'value' => '$' . number_format(exact3(Auth::user()->balance), 3),
                    // ],

                    [
                        'label' => 'Profit Balance',
                        'value' =>
                            '$' .
                            number_format(
                                (function () {
                                    $total = App\Models\Profit::where('user_id', Auth::id())->sum('profit');
                                    $withdrawn = App\Models\Withdraw::where('user_id', Auth::id())
                                        ->where('withdraw_method', 'profit-balance')
                                        ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                                        ->sum(\DB::raw('amount + charges'));
                                    return $total - $withdrawn;
                                })(),
                                2,
                            ),
                        'link' => route('user.daily.profit'),
                    ],
                    [
                        'label' => 'Spread Income',
                        'value' =>
                            '$' .
                            (function () {
                                $total = App\Models\SpreadIncome::where('user_id', Auth::id())->sum('amount');
                                $withdrawn = App\Models\Withdraw::where('user_id', Auth::id())
                                    ->where('withdraw_method', 'spread-income')
                                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                                    ->sum(\DB::raw('amount + charges'));
                                return floor(($total - $withdrawn) * 100) / 100;
                            })(),
                        'link' => route('user.spread.income'),
                    ],
                    [
                        'label' => 'Level Income',
                        'value' => '$' . number_format(exact2($totalLevelIncome ?? 0), 2),
                        'link' => route('user.levelincome'),
                    ],


                    [
                        'label' => 'Team Bonus',
                        'value' => '$<span id="reff-earning"></span>',
                        'link' => route('user.team.bonus'),
                    ],

                    [
                        'label' => 'Card Purchase',
                        'value' => '$<span id="cardPurchase"></span>',
                        'link' => route('user.card.purchase'),
                    ],

                    [
                        'label' =>
                            'Current Card ' .
                            (isset($currentCard) && $currentCard->status == 'expire'
                                ? '<span class="text-danger">(Expired)</span>'
                                : ''),
                        'value' => ucfirst(Auth::user()->userPlan->title ?? 'N/A'),
                    ],

                    [
                        'label' => 'Rewards',
                        'value' => '$<span id="reffReward"></span>',
                        'link' => route('user.reward'),
                    ],

                    [
                        'label' => 'Rank Rewards',
                        'value' => '$' . number_format($rankRewardBalance ?? 0, 2),
                        'link' => route('user.rankRewards'),
                    ],

                    [
                        'label' => 'Rank Salary',
                        'value' => '$' . number_format($totalRankSalary ?? 0, 2),
                        'link' => route('user.ranksSalary'),
                    ],

                    [
                        'label' => 'Current Rank',
                        'value' => $currentRankName ?? 'No Rank',
                        'link' => route('user.ranks'),
                    ],
                ];
            @endphp


            @foreach ($stats as $stat)
                <div class="col-6 col-md-3">
                    <div class="stat-card h-100 d-flex flex-column justify-content-between p-3 text-center">
                        @if (isset($stat['link']))
                            <a href="{{ $stat['link'] }}" class="text-decoration-none text-white">
                                <small>{!! $stat['label'] !!}</small>
                                <h6 class="card-subtitle mb-2 text-white">{!! $stat['value'] !!}</h6>
                            </a>
                        @else
                            <small>{!! $stat['label'] !!}</small>
                            <h6 class="card-subtitle mb-2 text-white">{!! $stat['value'] !!}</h6>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!--{{-- Email verification OTP card (from first code, needed for JS) --}}-->
        <!--@if (Auth::user()->email_verified != 'verified' && Auth::user()->auth_provider == null)-->
        <!--    <div class="card shadow-lg p-4 mb-4 border-left-primary">-->
        <!--        <form action="{{ route('user.email.verify.otp') }}" method="post" id="verify-account-form">-->
        <!--            @csrf-->
        <!--            <h4 class="mb-3">Email Verification Required</h4>-->
        <!--            <p>Verify your email to unlock all features.</p>-->
        <!--            <div class="form-group mt-3">-->
        <!--                <button type="button" id="send-otp-btn" class="btn btn-success">-->
        <!--                    <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status"-->
        <!--                        aria-hidden="true"></span>-->
        <!--                    Send OTP Code-->
        <!--                </button>-->
        <!--            </div>-->

        <!-- OTP Input Field (hidden initially) -->
        <!--            <div class="form-group mt-3" id="otp-input-group" style="display: none;">-->
        <!--                <label for="otp_code">Enter OTP</label>-->
        <!--                <input type="text" id="otp_code" name="otp_code" class="form-control"-->
        <!--                    placeholder="Enter the OTP" required>-->
        <!--                <div class="mt-16">-->
        <!--                    <button class="btn btn-primary" type="submit">Submit</button>-->
        <!--                </div>-->
        <!--            </div>-->

        <!--        </form>-->
        <!--    </div>-->
        <!--@endif-->

        <!--@if (Auth::user()->email_verified == null && Auth::user()->auth_provider != 'google')-->
        <!--    <div class="alert alert-primary alert-dismissible fade show mt-16" role="alert">-->
        <!--        <p class="text-warning">Note!</p>-->
        <!--        <p>Please verify your Email address. Otherwise you are unabe to apply for withdrawal. Thanks!</p>-->
        <!--        <a class="btn  btn-warning mt-3" href="{{ route('verify.email') }}">Verify Email Address</a>-->

        <!--        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>-->
        <!--    </div>-->
        <!--@endif-->

        @isset($basicCardPromo)
            @php
                $expiryDate = \Carbon\Carbon::parse($basicCardPromo->card_expired_at)->addDays(7);
                $diff = now()->diffInSeconds($expiryDate, false);
            @endphp
            @if ($diff > 0)
                <div
                    class="alert d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mt-16 shadow-sm border-start border-4 border-primary bg-light">
                    <div>
                        <h5 class="mb-1 text-primary fw-semibold">🎁 Limited-Time Reward</h5>
                        <p class="mb-0 text-secondary">
                            Your basic card recently expired. Upgrade gold card or above within
                            <span id="rewardCountdown" class="fw-bold text-danger">7d 00h 00m</span>
                            to earn <strong class="text-success">+100 TP and 5 extra tasks</strong>.
                            <br class="d-none d-md-block" />
                            After this, the bonus reward offer will no longer be available.
                        </p>
                    </div>
                    <a href="{{ route('user.cards') }}" class="btn btn-primary fw-semibold px-4">
                        Upgrade Now
                    </a>
                </div>


                <script>
                    const countDownDate = new Date("{{ $expiryDate }}").getTime();
                    const x = setInterval(function () {
                        const now = new Date().getTime();
                        const distance = countDownDate - now;

                        if (distance < 0) {
                            clearInterval(x);
                            document.getElementById("rewardCountdown").innerHTML = "Offer expired";
                        } else {
                            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                            document.getElementById("rewardCountdown").innerHTML =
                                `${days}d ${hours}h ${minutes}m ${seconds}s`;
                        }
                    }, 1000);
                </script>
            @endif
        @endisset

        <!-- Chart & Progress -->
        <div class="container-fluid">
            <!-- 🔹 Top 4 Cards Row -->
            <div class="row g-3 mt-2">
                <!-- Total Task Earning -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card-glow p-3 rounded-3 h-100" style="background-color:#121212; color:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>Total Task Earning</small>
                            <span class="text-success fw-semibold" style="font-size:0.75rem;">
                                {{ $dailyWithdrawalPercentage ?? '0' }}%
                            </span>
                        </div>
                        <h6 class="card-subtitle mb-2 text-white">
                            $<span id="totalTaskEarning">0.00</span>
                        </h6>
                        <canvas id="barChart" height="100"></canvas>
                    </div>
                </div>

                <!-- Today Task Earning -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card-glow p-3 rounded-3 h-100" style="background-color:#121212; color:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>Today Task Earning</small>
                            <span class="text-success fw-semibold" style="font-size:0.75rem;">
                                {{ $todayTaskEarningPercentage ?? 0 }}%
                            </span>
                        </div>
                        <h6 class="card-subtitle mb-2 text-white">
                            $<span id="todayTaskEarning">0.00</span>
                        </h6>
                        <canvas id="lineChart" height="100"></canvas>
                    </div>
                </div>

                <!-- Progress Tasks Today -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card-glow p-3 rounded-3 h-100 text-center" style="background-color:#121212; color:#fff;">
                        <h6 class="fw-semibold mb-0" style="font-size:0.95rem;">Progress Tasks Today</h6>

                        @php
                            $totalTasks = $plan->watch_videos + Auth::user()->reward_tasks;
                        @endphp

                        <small class="text-white mb-2 d-block" style="font-size:0.75rem;">
                            {{ $countTodayTasks ?? '0' }}/{{ $totalTasks ?? '0' }} Tasks Completed Today
                        </small>

                        <div class="progress-circle mx-auto" data-percent="{{ $percentage }}">
                            <span class="progress-text">{{ $percentage }}%</span>
                        </div>
                    </div>
                </div>

                <!-- Total Views -->
                <div class="col-12 col-sm-6 col-md-3">
                    <div class="card-glow p-3 rounded-3 h-100" style="background-color:#121212; color:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small>Total Views</small>
                            <span class="fw-semibold" style="font-size:0.75rem; opacity:0.7;">
                                All Time
                            </span>
                        </div>
                        <h6 class="card-subtitle mb-2 text-white">
                            <span id="totalViews">0</span>
                        </h6>
                    </div>
                </div>
            </div>


            <!-- 🔹 Bottom 2 Sections -->
            <div class="row g-3 mt-4">
                <!-- Investment Plans -->
                <div class="col-12 col-md-6 d-flex flex-column">
                    <div class="card-glow p-3 rounded-3 h-100" style="background-color:#121212; color:#fff;">
                        <h5 class="fw-bold mb-3">Investment Plans</h5>
                        <div class="row g-3">
                            @php $cardHeight = '120px'; @endphp

                            <div class="col-12 col-sm-6">
                                <div class="card bg-dark h-100" style="height:{{ $cardHeight }};">
                                    <div class="card-body d-flex flex-column justify-content-center text-center">
                                        <h6 class="card-title text-white mb-1">Total Investment</h6>
                                        <h6 class="card-subtitle text-white">
                                            ${{ number_format($totalInvested, 2) }}
                                        </h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="card bg-dark h-100" style="height:{{ $cardHeight }};">
                                    <div class="card-body d-flex flex-column justify-content-center text-center">
                                        <h6 class="card-title text-white mb-1">Current Plan</h6>
                                        <h6 class="card-subtitle text-white">
                                            {{ $currentPlanName ?? 'N/A' }}
                                        </h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="card bg-dark h-100" style="height:{{ $cardHeight }};">
                                    <div class="card-body d-flex flex-column justify-content-center text-center">
                                        <h6 class="card-title text-white mb-1">Profit</h6>
                                        <h6 class="card-subtitle text-white">
                                            $<span id="totalProfit">{{ number_format($totalProfit ?? 0, 2) }}</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-sm-6">
                                <div class="card bg-dark h-100" style="height:{{ $cardHeight }};">
                                    <div class="card-body d-flex flex-column justify-content-center text-center">
                                        <h6 class="card-title text-white mb-1">Level Income</h6>
                                        <h6 class="card-subtitle text-white">
                                            $<span
                                                id="totalLevelIncome">{{ number_format($totalLevelIncome ?? 0, 2) }}</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>

                            @if ($iphoneCampaignActive ?? false)
                                <div class="col-12">
                                    <a href="{{ route('user.iphone.promo.campaign') }}"
                                        class="btn btn-outline-theme w-100 mt-1">
                                        iPhone 17 Mega Reward — view campaign detail
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- KYC Alert -->
                    @if (!isset($userKyc))
                        <div class="alert alert-info alert-dismissible fade show shadow-sm border border-primary mt-3"
                            role="alert" style="border-left:5px solid #0d6efd; background-color:#1a1a1a; color:#fff;">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-badge-fill text-primary fs-4 me-3"></i>
                                <div>
                                    <h5 class="mb-1 fw-bold text-warning">Complete Your KYC Verification</h5>
                                    <p class="mb-2">For your security and to unlock full access, please complete your
                                        <strong>KYC</strong> verification.
                                    </p>
                                    <a href="{{ route('user.kyc') }}" class="btn btn-sm btn-primary">Complete KYC Now</a>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>

                <!-- Task Section -->
                <div class="col-12 col-md-6 d-flex flex-column">
                    @php
                        use Carbon\Carbon;
                        $today = Carbon::now()->dayOfWeek;
                        // :white_tick: Pending card request check (adjust status values if needed)
                        $pendingCard = \App\Models\PurchaseCard::where('user_id', auth()->id())
                            ->whereIn('status', ['pending', 'proccess']) // add more if your DB uses different names
                            ->orderByDesc('created_at')
                            ->first();
                    @endphp
                    {{-- :white_tick: If user has NO approved card --}}
                    @if (!isset($checkActiveCard))
                        {{-- :white_tick: If user has a pending request --}}
                        @if ($pendingCard)
                            <div class="card-glow p-3 rounded-3 mb-3" style="background-color:#121212; color:#fff;">
                                <h5 class="fw-bold mb-3">Today Tasks</h5>
                                <div class="alert alert-warning">
                                    <h6 class="text-warning fw-bold">warning Card Approval Pending</h6>
                                    <p class="mb-0">
                                        Your card purchase request is under review. Tasks will be available once your card
                                        is approved by admin.
                                    </p>
                                </div>
                            </div>
                        @else
                            {{-- :white_tick: No approved card + no pending request --}}
                            <div class="card-glow p-3 rounded-3 mb-3" style="background-color:#121212; color:#fff;">
                                <h5 class="fw-bold mb-3">Today Tasks</h5>
                                <div class="alert alert-danger">
                                    <h6 class="text-danger fw-bold">x No Active Card</h6>
                                    <p class="mb-0">
                                        You don’t have any active card. Please purchase a plan to start tasks.
                                    </p>
                                </div>
                            </div>
                        @endif
                    @else
                        {{-- :white_tick: Existing task logic (only if card approved) --}}
                        @if (!isset($returnDeposit))
                            @if ($totalEarning < $setLimit || Auth::user()->card_status == '2X')
                                @if ($plan->id == 0 || $plan->id > 0)
                                    <!-- Cooldown Timer -->
                                    <div id="task-timer-container" style="display: none; text-align:center; margin:20px; font-weight:bold;">
                                        :hourglass_flowing_sand: You can watch more tasks in:
                                        <span id="task-timer" class="text-danger">Loading...</span>
                                    </div>
                                    <!-- Today Tasks -->
                                    <div id="task-section" style="display: none;">
                                        <div class="card-glow p-3 rounded-3 mb-3" style="background-color:#121212; color:#fff;">
                                            <h5 class="fw-bold mb-3">Today Tasks</h5>
                                            @if ($countTodayTasks >= $totalTasks)
                                                <p class="text-success fw-bold">
                                                    Congratulation! Your today task limit is completed.
                                                </p>
                                            @else
                                                @if ($nextTask)
                                                    <div class="task-item d-flex justify-content-between align-items-center mb-2 p-2 rounded"
                                                        style="background:#1a1a1a;">
                                                        <span>
                                                            @if ($nextTask->task_type == 'review')
                                                                <i class="fa fa-link text-info me-2"></i>
                                                            @else
                                                                <i class="fa-brands fa-{{ $nextTask->social_media ?? '' }} text-info me-2"></i>
                                                            @endif
                                                            {{ $nextTask->title }}
                                                        </span>
                                                        <a href="{{ route('user.task.watch', Crypt::encryptString($nextTask->id . '|' . auth()->user()->id)) }}"
                                                            class="btn btn-sm btn-primary-custom">
                                                            @if (Session::has('message'))
                                                                Next Task
                                                            @else
                                                                Watch Now
                                                            @endif
                                                        </a>
                                                    </div>
                                                @else
                                                    <p class="text-danger fw-bold">No more tasks available.</p>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @else
                            <p class="text-danger fw-bold">Your 1.1x earning limit is complete.</p>
                        @endif
                    @endif
                    <!-- Completed Tasks (always visible) -->
                    <div class="card-glow p-3 rounded-3" style="background-color:#121212; color:#fff;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold">Today Completed Tasks</h5>
                            <a href="/" class="font-title-btn text-primary">View All</a>
                        </div>
                        @forelse($viewTask as $data)
                            <div class="task-item d-flex justify-content-between align-items-center p-2 rounded mb-2"
                                style="background:#1a1a1a;">
                                <div class="d-flex flex-column">
                                    <div class="d-flex align-items-center mb-1">
                                        @if ($data->task_type == 'review')
                                            <i class="fa fa-link text-info me-2"></i>
                                        @else
                                            <i class="fa-brands fa-{{ $data->social_media ?? '' }} text-info me-2"></i>
                                        @endif
                                        <span class="text-white">{{ $data->title }}</span>
                                    </div>
                                    @php
                                        $planId = (int) ($plan->id ?? 0);
                                        if ($planId >= 1 && $planId <= 24) {
                                            $fallbackEarning = (float) ($plan->daily_income ?? 0);
                                        } elseif ($planId >= 25 && $planId <= 29) {
                                            $fallbackEarning = ((int) ($plan->watch_videos ?? 0) > 0)
                                                ? ((float) ($plan->daily_income ?? 0) / (int) $plan->watch_videos)
                                                : 0;
                                        } else {
                                            // fallback for other plans
                                            $fallbackEarning = ((int) ($plan->watch_videos ?? 0) > 0)
                                                ? ((float) ($plan->daily_income ?? 0) / (int) $plan->watch_videos)
                                                : (float) ($plan->daily_income ?? 0);
                                        }
                                        $showEarning = $data->earning ?? $fallbackEarning;
                                    @endphp
                                    <span class="text-success fw-bold ms-4">
                                        +${{ number_format($showEarning, 4) }}
                                    </span>
                                </div>
                                <div class="text-success fs-4">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                            </div>
                        @empty
                            <p class="text-danger fw-bold">You have not watched any task today.</p>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

    </div>

@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function showIphonePromoPopup() {
                @if ($iphoneCampaignActive ?? false)
                var el = document.getElementById('iphonePromoPopupModal');
                if (!el) {
                    return;
                }
                if (el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(el).show();
                        return;
                    }
                } catch (e) {}
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery(el).modal('show');
                }
                @endif
            }

            function showPromoLoginBannerModal(onHidden) {
                var el = document.getElementById('promoLoginBannerModal');
                if (!el) {
                    if (typeof onHidden === 'function') {
                        onHidden();
                    }
                    return;
                }
                if (el.parentElement !== document.body) {
                    document.body.appendChild(el);
                }
                var done = function () {
                    if (typeof onHidden === 'function') {
                        onHidden();
                    }
                };
                el.addEventListener('hidden.bs.modal', function handler() {
                    el.removeEventListener('hidden.bs.modal', handler);
                    done();
                });
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        bootstrap.Modal.getOrCreateInstance(el).show();
                        return;
                    }
                } catch (e) {}
                if (window.jQuery && typeof jQuery.fn.modal === 'function') {
                    jQuery(el).on('hidden.bs.modal', function () {
                        jQuery(el).off('hidden.bs.modal');
                        done();
                    });
                    jQuery(el).modal('show');
                    return;
                }
                done();
            }

            @if ($showPromoLoginPopup && $promoLoginBanners->isNotEmpty())
                setTimeout(function () {
                    showPromoLoginBannerModal(function () {
                        @if ($iphoneCampaignActive ?? false)
                        setTimeout(showIphonePromoPopup, 300);
                        @endif
                    });
                }, 200);
            @elseif ($iphoneCampaignActive ?? false)
                setTimeout(showIphonePromoPopup, 250);
            @endif
        });
    </script>
    <script>
        // SweetAlert notice for Eid holiday hold (20–23 March 2026)
        document.addEventListener("DOMContentLoaded", function () {
            try {
                const now = new Date();
                const year = now.getFullYear();
                const month = now.getMonth() + 1; // JS months are 0-based
                const day = now.getDate();

                if (year === 2026 && month === 3 && day >= 20 && day <= 23) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'info',
                            title: 'Eid Holidays Notice',
                            text: 'Due to Eid holidays, profit distribution and withdrawals are temporarily stopped from 20 to 23 March 2026. Services will resume on Tuesday, 24 March 2026.',
                            confirmButtonText: 'OK'
                        });
                    } else if (typeof swal !== 'undefined') {
                        swal(
                            'Eid Holidays Notice',
                            'Due to Eid holidays, profit distribution and withdrawals are temporarily stopped from 20 to 23 March 2026. Services will resume on Tuesday, 24 March 2026.',
                            'info'
                        );
                    }
                }
            } catch (e) {
                // fail silently if SweetAlert or JS error
            }
        });
    </script>

    <script>
        $(document).ready(function () {
            $.ajax({
                type: 'GET',
                url: "{{ route('user.ajax.data') }}",
                success: function (res) {
                    console.log("AJAX Response:", res);

                    $('#balance').text(parseFloat(res.userBalance).toFixed(4));
                    $('#total-earning').text(parseFloat(res.totalEarning).toFixed(3));
                    $('#cardPurchase').text(parseFloat(res.cardPurchase).toFixed(2));
                    $('#pendingWithdraw').text(parseFloat(res.pendingWithdraw).toFixed(2));
                    $('#total-deposit').text(parseFloat(res.totalDeposit).toFixed(2));
                    $('#total-withdraw').text(parseFloat(res.totalWithdraw).toFixed(2));
                    $('#totalTaskEarning').text(parseFloat(res.totalTaskEarning).toFixed(4));
                    $('#todayTaskEarning').text(parseFloat(res.todayEarning).toFixed(4));
                    $('#totalProfit').text(parseFloat(res.totalProfit).toFixed(2));
                    $('#totalLevelIncome').text(parseFloat(res.totalLevelIncome).toFixed(2));
                    $('#reffReward').text(parseFloat(res.reffReward).toFixed(2));
                    $('#lvl1Reff').text(res.lvl1Reff);
                    $('#reff-earning').text(parseFloat(res.reffEarning).toFixed(3));
                    $('#totalViews').text(res.totalViews);
                    $('#todayViews').text(res.todayViews);

                    updateBarChart(res.totalTaskEarning);
                    updateLineChart(res.todayEarning);
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        let barChart;
        let lineChart;

        function initBarChart() {
            const ctx = document.getElementById('barChart').getContext('2d');

            const gradient = ctx.createLinearGradient(0, 0, 0, 400);
            gradient.addColorStop(0, '#017dc7');
            gradient.addColorStop(1, 'rgba(1, 125, 199, 0.2)');

            barChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Total'],
                    datasets: [{
                        label: 'Total Earnings',
                        data: [0],
                        backgroundColor: gradient,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#fff'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#aaa'
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.1)'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#aaa'
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.1)'
                            }
                        }
                    }
                }
            });
        }

        function updateBarChart(totalEarning) {
            if (barChart) {
                const val = Number(totalEarning) || 0;
                barChart.data.datasets[0].data = [val];
                barChart.options.scales.y.suggestedMax = val > 0 ? val * 1.5 : 10;
                barChart.update();
            }
        }

        function initLineChart() {
            const ctx = document.getElementById('lineChart').getContext('2d');

            lineChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Today'],
                    datasets: [{
                        label: 'Today Earnings',
                        data: [0],
                        borderColor: '#62BC40',
                        backgroundColor: 'rgba(98, 188, 64, 0.2)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#fff'
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                color: '#aaa'
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.1)'
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                color: '#aaa'
                            },
                            grid: {
                                color: 'rgba(255,255,255,0.1)'
                            }
                        }
                    }
                }
            });
        }

        function updateLineChart(todayEarning) {
            if (lineChart) {
                const val = Number(todayEarning) || 0;
                lineChart.data.datasets[0].data = [val];
                barChart && (lineChart.options.scales.y.suggestedMax = val > 0 ? val * 1.5 : 10);
                lineChart.update();
            }
        }

        function loadUserData() {
            $.ajax({
                url: "{{ route('user.ajax.data') }}",
                type: "GET",
                success: function (res) {
                    $("#todayTaskEarning").text(parseFloat(res.todayEarning).toFixed(4));
                    $("#totalTaskEarning").text(parseFloat(res.totalTaskEarning).toFixed(4));

                    updateBarChart(res.totalTaskEarning);
                    updateLineChart(res.todayEarning);
                },
                error: function (err) {
                    console.error("Error loading data:", err);
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            initBarChart();
            initLineChart();
            loadUserData();
            setInterval(loadUserData, 30000);
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#withdrawForm').modal({
                backdrop: 'static',
                keyboard: false
            });
        });
    </script>
    <script>
        $(document).ready(function () {
            $("#withdrawForm").modal('show');
        });
    </script>
    <script>
        $(document).ready(function () {
            $("#modalLong").modal('show');
        });
    </script>
    <script>
        function startTaskCooldownTimer(remainingSeconds) {
            const timerContainer = document.getElementById('task-timer-container');
            const timerElement = document.getElementById('task-timer');
            const taskSection = document.getElementById('task-section');

            timerContainer.style.display = 'block';
            taskSection.style.display = 'none';

            function updateTimer() {
                if (remainingSeconds <= 0) {
                    clearInterval(interval);
                    timerContainer.style.display = 'none';
                    taskSection.style.display = 'block';
                    return;
                }

                const hours = Math.floor(remainingSeconds / 3600);
                const minutes = Math.floor((remainingSeconds % 3600) / 60);
                const seconds = remainingSeconds % 60;

                timerElement.innerText =
                    `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
                remainingSeconds--;
            }

            updateTimer();
            const interval = setInterval(updateTimer, 1000);
        }

        window.addEventListener('DOMContentLoaded', function () {
            fetch('/can-watch-task')
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'blocked') {
                        startTaskCooldownTimer(data.remaining_seconds);
                    } else {
                        document.getElementById('task-section').style.display = 'block';
                        document.getElementById('task-timer-container').style.display = 'none';
                    }
                })
                .catch(err => {
                    console.error("Cooldown check failed:", err);
                    document.getElementById('task-section').style.display = 'block';
                });
        });
    </script>

    <script>
        const rewards = [
            "JACKPOT", "1 TASK EXTRA", "TRY AGAIN", "DIAMOND CARD",
            "BASIC CARD", "5 TASK SKIP", "50 TP", "100 TP",
            "1000 TP", "PRIME LEGEND", "SILVER CARD", "PRIMEX",
            "500 TP", "GOLD CARD", "3 TASK SKIP", "IPHONE 16"
        ];

        const segmentAngle = 360 / rewards.length;
        let spinning = false;

        $('#openSpinPopup').on('click', function () {
            $('#result').html('');
            $('#spinBtn').prop('disabled', false);
            let spinModal = new bootstrap.Modal(document.getElementById('spinModal'));
            spinModal.show();

            $('#wheel').css({
                'transition': 'none',
                'transform': 'rotate(0deg)'
            });
        });

        $('#spinBtn').on('click', function () {
            if (spinning) return;
            spinning = true;
            $('#spinBtn').prop('disabled', true);
            $('#result').html("Spinning...");

            $.ajax({
                url: "{{ route('spin') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (!response.success) {
                        $('#result').html(response.message);
                        resetSpin();
                        return;
                    }

                    let rewardIndex = rewards.indexOf(response.reward);
                    if (rewardIndex === -1) {
                        $('#result').html("Invalid reward.");
                        resetSpin();
                        return;
                    }

                    const spins = 5;
                    const stopAngle = rewardIndex * segmentAngle + (segmentAngle / 2);
                    const totalRotation = (spins * 360) + (360 - stopAngle);

                    $('#wheel').css({
                        'transition': 'transform 5s ease-out',
                        'transform': `rotate(${totalRotation}deg)`
                    });

                    setTimeout(() => {
                        const msg = response.reward === "TRY AGAIN" ?
                            "😕 No luck this time. Try again!" :
                            `🎉 You won: <strong>${response.reward}</strong>`;
                        $('#result').html(msg);
                        $('#remainingSpins').text(response.remaining_spins);
                        $('#totalSpins').text(response.remaining_spins);

                        if (response.remaining_spins <= 0) {
                            $('#openSpinPopup').hide();
                        }

                        const finalRotation = (360 - stopAngle) % 360;
                        setTimeout(() => {
                            $('#wheel').css({
                                'transition': 'none',
                                'transform': `rotate(${finalRotation}deg)`
                            });
                        }, 200);

                        resetSpin();
                    }, 5200);
                },
                error: function () {
                    $('#result').html("Something went wrong. Try again.");
                    resetSpin();
                }
            });
        });

        function resetSpin() {
            spinning = false;
            $('#spinBtn').prop('disabled', false);
        }
    </script>
    <script>
        $(document).ready(function () {
            const spinPrice = 1500;
            const conversionRate = 2700;

            $('input[name="redeem_type"]').change(function () {
                if ($(this).val() === 'spin') {
                    $('#spinSection').show();
                    $('#dollarSection').hide();
                    $('#tpWarning').hide();
                } else {
                    $('#spinSection').hide();
                    $('#dollarSection').show();
                    $('#tpWarning').hide();
                }
            });

            $('#spinCount').on('input', function () {
                const spinCount = parseInt($(this).val()) || 0;
                const userTp = parseInt($('#userTpPoints').text()) || 0;
                const requiredTP = spinCount * spinPrice;

                if (requiredTP > userTp) {
                    $('#tpWarning').text(`You need ${requiredTP} TP points, but only have ${userTp}.`)
                        .show();
                } else {
                    $('#tpWarning').hide();
                }
            });

            $('#convertTp').on('input', function () {
                const tp = parseInt($(this).val()) || 0;
                const userTp = parseInt($('#userTpPoints').text()) || 0;

                if (tp > userTp) {
                    $('#tpWarning').text(`You only have ${userTp} TP points.`).show();
                } else {
                    $('#tpWarning').hide();
                }

                const dollar = (tp / conversionRate).toFixed(2);
                $('#convertedDollar').text(`$${dollar}`);
            });

            $('#redeemForm').on('submit', function (e) {
                const type = $('input[name="redeem_type"]:checked').val();
                const userTp = parseInt($('#userTpPoints').text()) || 0;

                if (type === 'spin') {
                    const spinCount = parseInt($('#spinCount').val()) || 0;
                    const requiredTP = spinCount * spinPrice;

                    if (spinCount < 1 || requiredTP > userTp) {
                        e.preventDefault();
                        $('#tpWarning').text(`You need ${requiredTP} TP points, but only have ${userTp}.`)
                            .show();
                    }
                } else if (type === 'dollar') {
                    const convertTp = parseInt($('#convertTp').val()) || 0;

                    if (convertTp < conversionRate || convertTp > userTp) {
                        e.preventDefault();
                        $('#tpWarning').text(
                            `Enter at least ${conversionRate} TP and make sure you have enough TP.`)
                            .show();
                    }
                }
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            $('#send-otp-btn').click(function () {
                $('#send-otp-btn').attr('disabled', true);
                $('#otp-spinner').removeClass('d-none');

                $.ajax({
                    url: '{{ route('user.sendOtp') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        type: 'change_account'
                    },
                    success: function (response) {
                        $('#otp-input-group').slideDown();
                        showToast('OTP sent successfully. Please check your email.', 'success');
                        startOtpCooldown();
                    },
                    error: function (xhr) {
                        showToast('Failed to send OTP. Try again.', 'error');
                        $('#send-otp-btn').attr('disabled', false);
                    },
                    complete: function () {
                        $('#otp-spinner').addClass('d-none');
                    }
                });
            });

            $('#verify-account-form').submit(function (e) {
                e.preventDefault();

                const otp = $('#otp_code').val();
                const form = this;

                if (!otp) {
                    showToast('Please enter the OTP before submitting.', 'error');
                    return;
                }

                $.ajax({
                    url: '{{ route('user.verifyOtp') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        otp: otp,
                        type: 'change_account'
                    },
                    success: function (response) {
                        showToast('OTP verified successfully!', 'success');
                        form.submit();
                    },
                    error: function (xhr) {
                        showToast('OTP verification failed. Please check your code.', 'error');
                    }
                });
            });

            function startOtpCooldown() {
                let timer = 60;
                const btn = $('#send-otp-btn');
                const originalText = 'Send OTP Code';

                btn.prop('disabled', true);

                const interval = setInterval(() => {
                    btn.text(`Wait (${timer}s)`);
                    timer--;

                    if (timer < 0) {
                        clearInterval(interval);
                        btn.text(originalText);
                        btn.prop('disabled', false);
                    }
                }, 1000);
            }

            function showToast(message, type = 'success') {
                const color = type === 'success' ? '#4caf50' : '#f44336';
                const toast = $('<div></div>')
                    .text(message)
                    .css({
                        position: 'fixed',
                        bottom: '30px',
                        right: '30px',
                        background: color,
                        color: 'white',
                        padding: '12px 20px',
                        borderRadius: '5px',
                        boxShadow: '0 2px 10px rgba(0,0,0,0.2)',
                        zIndex: 9999,
                        opacity: 0,
                    }).appendTo('body').animate({
                        opacity: 1
                    }, 300);

                setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
            }
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            document.querySelectorAll(".progress-circle").forEach(circle => {
                let targetPercent = parseInt(circle.getAttribute("data-percent")) || 0;
                let text = circle.querySelector(".progress-text");
                let current = 0;

                let interval = setInterval(() => {
                    if (current >= targetPercent) {
                        clearInterval(interval);
                    } else {
                        current++;
                        circle.style.background = `conic-gradient(#3fb6f4 ${current}%, #333 0)`;
                        text.textContent = current + "%";
                    }
                }, 20); // smooth animation
            });
        });
    </script>
@endsection