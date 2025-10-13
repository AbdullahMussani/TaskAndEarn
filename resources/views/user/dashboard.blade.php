@extends('layouts.user')
@section('title','Dashboard')
@section('css')
<style>
     .popupcontent {
      font-family: 'Noto Nastaliq Urdu', 'Arial', sans-serif;
      text-align: right;
    }
/* Base Progress Styles */
.progress {
  background-color: #e9ecef;
  border-radius: 25px;
  overflow: visible !important;
  position: relative;
  height: 42px;
  transition: all 0.3s ease;
}

.progress-bar {
  height: 100%;
  border-radius: 25px;
  background: linear-gradient(90deg, #007bff, #00b894);
  transition: width 0.8s ease;
}

/* Earned text always visible inside the bar */
.earned-text {
  position: absolute;
  top: 50%;
  left: 15px;
  transform: translateY(-50%);
  font-size: 0.95rem;
  font-weight: 600;
  color: #fff;
  text-shadow: 0 1px 2px rgba(0, 0, 0, 0.35);
  white-space: nowrap;
  z-index: 3;
  pointer-events: none;
}

/* Remaining text stays aligned right side */
.remaining-text {
  font-size: 0.9rem;
  font-weight: 600;
  color: #2d3436;
  white-space: nowrap;
}

/* Card Styling */
.card {
  background: #ffffff;
  border: none;
  border-radius: 1rem;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-3px);
  box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
}

.text-dark {
  color: #2d3436 !important;
}

.text-secondary {
  color: #636e72 !important;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .progress {
    height: 36px;
  }

  .earned-text {
    font-size: 0.85rem;
    left: 10px;
  }

  .remaining-text {
    font-size: 0.85rem;
  }
}

@media (max-width: 576px) {
  .progress {
    height: 32px;
  }

  .earned-text {
    font-size: 0.8rem;
    left: 8px;
  }

  .remaining-text {
    font-size: 0.75rem;
  }
}


</style>
@endsection
@section('content')
<div class="main-section">
            <div class="tf-container">
            
            <div class="d-flex justify-content-between align-items-center mb-2">
                <!-- Spin Button on Left -->
                <!-- <div>
                    <div class="btn-group">
                    <button id="openSpinPopup" class="btn btn-sm btn-success btn-lg">
                        🎯 Spin & Win (<span id="totalSpins">{{ auth()->user()->spin_chances }}</span> left)
                    </button>
                    <button class="btn btn-danger btn-sm"  data-bs-toggle="modal" data-bs-target="#redeemModal">
                        Redeem TP Points
                    </button>
                    </div>
                </div> -->

                

                <!-- Modal -->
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
                                            <label><input type="radio" name="redeem_type" value="spin" checked> Redeem for Spins</label>
                                        </div>
                                        <!-- <div>
                                            <label><input type="radio" name="redeem_type" value="dollar"> Convert to Dollars</label>
                                        </div> -->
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
                                            <input type="number" min="2700" step="100" name="convert_tp" id="convertTp" class="form-control">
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
                    
                <!-- KYC + Account Buttons on Right -->
                <div class="btn-group" role="group" aria-label="Action buttons">
                    @can('user_browse_kyc')
                    <a href="{{route('user.kyc')}}" class="btn btn-sm btn-primary">KYC Detail</a>
                    @endcan
                    <a href="{{route('user.account')}}" class="btn btn-sm btn-success">Account Detail</a>
                </div>
            </div>

            <!-- spin model -->
            <div class="modal fade" id="spinModal" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content text-center p-4">
                    <h4 class="modal-title mb-3">Spin & Win</h4>

                    <div id="wheelContainer" class="position-relative mx-auto mb-4" style="width: 300px; height: 300px;">
                        <img src="{{ asset('front/images/spin.png') }}" id="wheel" class="img-fluid" style="transition: transform 5s ease-out; ">
                        <div id="pointer" style="position:absolute; top: -5px; left: 47%; transform: translateX(-50%); z-index: 2;">
                        <img src="{{ asset('front/images/pointer.png') }}" width="50">
                        </div>
                    </div>

                    <button id="spinBtn" class="btn btn-primary btn-lg">SPIN</button>
                    <div id="result" class="mt-3 h5 text-success"></div>
                    <div class="mt-2">Remaining Spins: <span id="remainingSpins">{{ auth()->user()->spin_chances }}</span></div>
                    <div class="d-flex justify-content-between gap-2 mt-3">
                        <a class="btn btn-success w-50" href="{{ route('user.spin.purchase.form') }}">Purchase Spins</a>
                        <button class="btn btn-secondary w-50" data-bs-dismiss="modal">Close</button>
                    </div>
                    </div>
                </div>
                </div>
                <!-- end spin model -->
    @if($user->email_verified != 'verified' && $user->auth_provider == null)
    <div class="card shadow-lg p-4 mb-4 border-left-primary">
    <form action="{{route('user.email.verify.otp')}}" method="post" id="verify-account-form">
        @csrf
    <h4 class="mb-3">Email Verification Required</h4>
    <p class="">Verify your email to unlock all features.</p>
        <div class="form-group mt-3">
            <button type="button" id="send-otp-btn" class="btn btn-success">
                <span class="spinner-border spinner-border-sm d-none" id="otp-spinner" role="status" aria-hidden="true"></span>
                Send OTP Code
            </button>
        </div>

        <!-- OTP Input Field (hidden initially) -->
        <div class="form-group mt-3" id="otp-input-group" style="display: none;">
            <label for="otp_code">Enter OTP</label>
            <input type="text" id="otp_code" name="otp_code" class="form-control" placeholder="Enter the OTP" required>
            <div class="mt-16">
            <button class="btn btn-primary " type="submit">Submit</button>
            </div>
        </div>
       
        </form> 
        </div> 
        @endif

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-body py-3 px-3 px-md-4">

                <!-- Header -->
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
                <h6 class="mb-1 text-secondary fw-semibold text-center text-md-start">
                    Total Investment: <span class="text-dark">${{ number_format($totalInvested, 2) }}</span>
                </h6>
                <h6 class="mb-0 text-secondary fw-semibold text-center text-md-end">
                    Earning Limit ({{ $multiplier }}x): <span class="text-dark">${{ number_format($totalEarningLimit, 2) }}</span>
                </h6>
                </div>

                <!-- Progress bar section -->
                <div class="position-relative" style="height: 42px;">
                <div class="progress position-relative" 
                    style="height: 42px; border-radius: 25px; overflow: visible; background-color: #f1f3f5;">
                    
                    <!-- Filled Bar -->
                    <div class="progress-bar"
                        role="progressbar"
                        style="width: {{ $progress }}%;
                                border-radius: 25px;
                                background: linear-gradient(90deg, #007bff, #00b894);
                                transition: width 0.8s ease;">
                    </div>

                    <!-- Earned Text -->
                    <span class="earned-text fw-semibold text-white">
                    Earned: ${{ number_format($totalEarned, 2) }}
                    </span>
                </div>

                <!-- Remaining Text -->
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex justify-content-end align-items-center pe-3">
                    <span class="fw-semibold small text-dark remaining-text">
                    Remaining: ${{ number_format($remainingEarning, 2) }}
                    </span>
                </div>
                </div>
            </div>
            </div>




        <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Parent ID</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{Auth::user()->Parent->username ?? 'N/A'}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Referrals</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{ $referrals ?? '0'}}</span></h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                <a href="{{route('user.last.profit')}}">
                    <div class="card-body">
                        <h6 class="card-title text-white">Current Month Profit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">{{$currentMonthProfit ??  '0'}}%</span></h6>
                    </div>
                </a>
                </div>
            </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Total Earnings</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="total-earning"></span> </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Total Withdrawals</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="total-withdraw"></span> </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Pending Withdrawals</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="pendingWithdraw"></span> </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Current Balance</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{ number_format(Auth::user()->balance,3 ?? '0.00')}} </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.daily.profit')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Profit Balance</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->profit ?? 'N/A',4)}} </h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.levelincome')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Level Income</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->level_income,2)}}</h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.reward')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Rewards</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">$<span id="reffReward"></span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.team.bonus')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Team Bonus</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">$<span id="reff-earning"></span> </h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.card.purchase')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Card Purchase</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >$<span id="cardPurchase"></span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <!-- <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="">
                        <div class="card-body">
                            <h6 class="card-title text-white">TP Points</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >{{Auth::user()->tp_points ?? '0'}}<span id=""> </span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="">
                        <div class="card-body">
                            <h6 class="card-title text-white">TP Balance ($)</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >$<span id="">{{Auth::user()->tp_balance ?? ''}}</span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="">
                        <div class="card-body">
                            <h6 class="card-title text-white">Extra Tasks</h6>
                            <h6 class="card-subtitle mb-2 text-muted" ><span id="">{{Auth::user()->reward_tasks ?? ''}}</span></h6>
                        </div>
                        </a>
                    </div>
                </div> -->
            </div>
           
        @if(Auth::user()->email_verified == null && Auth::user()->auth_provider != 'google' )
		<div class="alert alert-primary alert-dismissible fade show mt-16" role="alert">
		<p class="text-warning">Note!</p>
		<p>Please verify your Email address. Otherwise you are unabe to apply for withdrawal. Thanks!</p>
		<a class="btn  btn-warning mt-3" href="{{route('verify.email')}}">Verify Email Address</a>
		
		<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@endif

        @if($basicCardPromo)
            @php
                $expiryDate = \Carbon\Carbon::parse($basicCardPromo->card_expired_at)->addDays(7);
                $now = \Carbon\Carbon::now();
                $diff = $now->diffInSeconds($expiryDate, false);
            @endphp

            @if($diff > 0)
            <!-- <div class="alert d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mt-16 shadow-sm border-start border-4 border-primary bg-light">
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
                <a href="{{route('user.cards')}}" class="btn btn-primary fw-semibold px-4">
                    Upgrade Now
                </a>
            </div> -->


            <script>
                const countDownDate = new Date("{{ $expiryDate }}").getTime();
                const x = setInterval(function() {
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
                        document.getElementById("rewardCountdown").innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
                    }
                }, 1000);
            </script>
            @endif
        @endif
	
                <div class="box-progress-task mt-32" style="background-image: url({{asset('user/images/background/bg-task.jpg')}})">
                <div class="circle_percent" data-percent="{{$percentage}}">
                    <div class="circle_inner">
                        <div class="round_per"></div>
                    </div>
                </div>
                <div class="content">
                    <h5 class="text-white">Progress Today Task</h5>
                    <div>
                        <svg width="137" height="5" viewBox="0 0 137 5" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.1235 1.92482C0.455851 1.9718 3.08526 1.8518 3.30778 1.84526C5.07159 1.79331 6.78022 1.73626 8.49498 1.67905C13.3096 1.51837 19.5593 1.25082 27.9891 1.72617C32.2453 1.96614 35.509 2.25885 38.4288 2.61327C41.0808 2.9352 44.0132 3.38209 48.2657 3.60392C52.9207 3.84677 55.7408 3.4481 57.2944 3.29737C62.15 2.82622 66.2372 2.22878 76.6146 2.32283C80.8177 2.36091 85.4771 2.565 90.1076 2.88214C92.6707 3.05768 96.8525 3.44186 99.3936 3.43219C102.109 3.42186 103.132 3.13947 104.692 3.01522C109.638 2.6215 115.32 2.19284 124.994 2.32998C127.577 2.36659 132.441 2.46947 135.435 2.68583" stroke="#F9F9FA" stroke-opacity="0.4" stroke-width="1.5" stroke-miterlimit="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    @php
                    $totalTasks = $plan->watch_videos + Auth::user()->reward_tasks;
                    @endphp
                    <p class="body-2">{{$countTodayTasks ?? '0'}} /{{$totalTasks ?? '0' }}Tasks Completed</p>
                    <!-- <p class="body-2 mt-2 text-warning">{{$expire ?? ''}}</p> -->
                </div>
              
            </div>

            
            <div class="row mt-16 g-4">
                <!-- Investment Plans Section -->
                <div class="col-md-6 d-flex">
                    <div class="w-100 box-card-project style-2 bg-1 p-3 rounded d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="text-white">📈 Investment Plans</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Investment</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            ${{ number_format(Auth::user()->total_investment ?? 0, 2) }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Current Plan</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            {{ Auth::user()->investPlan->name ?? 'N/A' }}
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Profit</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            $<span id="totalProfit">0.00</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Level Income</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            $<span id="totalLevelIncome">0.00</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Free Earnings Section -->
                <div class="col-md-6 d-flex">
                    <div class="w-100 box-card-project style-2 bg-2 p-3 rounded d-flex flex-column justify-content-between">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="text-white">💰 Free Earnings</h6>
                        </div>

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Task Earning</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            $<span id="totalTaskEarning">0.00</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Today Task Earning</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            $<span id="todayTaskEarning">0.00</span>
                                        </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Views</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="totalViews">0</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card bg-dark h-100">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Current Card 
                                            @if(isset($currentCard) && $currentCard->status == 'expire')
                                                <span class="text-danger">(Expired)</span>
                                            @endif</h6>
                                        <h6 class="card-subtitle mb-2 text-muted">
                                            {{ ucfirst(Auth::user()->userPlan->title ?? 'N/A') }}
                                            
                                        </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                </div>

            <!-- section 3 -->

            @if(!isset($userKyc))
                <div class="alert alert-info alert-dismissible fade show mb-4 mt-4 shadow-sm border border-primary" role="alert" style="border-left: 5px solid #0d6efd;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-badge-fill text-primary fs-4 me-3"></i>
                        <div>
                            <h5 class="mb-1 fw-bold text-warning">Complete Your KYC Verification</h5>
                            <p class="mb-2">
                                For your security and to unlock full access, please complete your 
                                <strong>KYC (Know Your Customer)</strong> verification.
                            </p>
                            <a href="{{ route('user.kyc') }}" class="btn btn-sm btn-primary">
                                Complete KYC Now
                            </a>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                
                @php
                    use Carbon\Carbon;
                    $today = Carbon::now()->dayOfWeek;
                @endphp
                @if(!isset($returnDeposit))
                @if($totalEarning < $setLimit || $user->card_status == '2X')
                @if($plan->id == 0 || ($plan->id > 0 && !in_array($today, [Carbon::SATURDAY, Carbon::SUNDAY])))
                <div id="task-timer-container" style="display: none; text-align:center; margin:20px; font-weight:bold;">
                    ⏳ You can watch more tasks in: <span id="task-timer" class="text-danger">Loading...</span>
                </div>

                <!-- Main Task Section -->
                <div id="task-section" style="display: none;">
                @if(!isset($checkActiveCard) && $plan->id > 0)
                <p class="text-danger fw-bold mt-32">
                 Your earning limit has been reached. Please upgrade to the next card to unlock more tasks. Thank you!
                </p>
                @if($plan->id == 0)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','viewer')}}">Upgrade To Viewer Card</a>
                @elseif($plan->id == 16)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','creator')}}">Upgrade To Creator Card</a>
                @elseif($plan->id == 17)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','influencer')}}">Upgrade To Influencer Card</a>
                @elseif($plan->id == 18)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','monetizer')}}">Upgrade To Monetizer Card</a>
                @elseif($plan->id == 19)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','publisher')}}">Upgrade To Publisher Card</a>
                @elseif($plan->id == 20)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','viral')}}">Upgrade To Viral Card</a>
                @elseif($plan->id == 21)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','star')}}">Upgrade To Star Card</a>
                @else
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','viewer')}}">Upgrade To Viewer Card</a>
                @endif
                @elseif($plan->id == 0 && $totalEarning >= 5 )
                <a class="btn btn-success btn-sm mt-16" href="{{route('user.plans.upgrade','basic')}}">Upgrade To Basic Card</a>
                @else
                <div class="mt-32">
                    <div class="section-title d-flex justify-content-between align-items-center">
                        <h3>Today Tasks </h3>
                    </div>
                    @if($countTodayTasks >= $totalTasks)
					<p class="text-success fw-bold">Congratulation! Your today task limit is completed.</p>
					@else
                   
					@if ($nextTask)
                  
                    <a href="{{route('user.task.watch',Crypt::encryptString($nextTask->id.'|'.auth()->user()->id)) }}" class="mt-20 box-task style-2">
                        <div class="box-icon w-52 radius-8">
                        @if($nextTask->task_type == 'review') 
                        <i class="fa fa-link"></i>
                         @else 
                         <i class="fa-brands fa-{{$nextTask->social_media ?? ''}}"></i>
                         @endif
                        </div>
                        <div class="content">
                            <div class="font-title-btn text-black-2">{{$nextTask->title}}</div>
                            <div class="mt-10 d-flex align-items-center gap-16">
                                <ul class="list-stacked">
                                    <li class="avt-list">
                                    $ + {{$plan->daily_income ?? '' }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="watchbtn" >
                        @if(Session::has('message'))
                        <button class="btn btn-success float-end">Next Task</button>
                        @else	
                        <button class="btn btn-success float-end">Watch Now</button>
                        @endif
                        </div>
                        </a>
                      
                        @else
                            <p class="text-danger fw-bold">No more tasks available.</p>
                    @endif
                
                </div>
                @endif
                 </div>
                 @endif
                 @endif
                 @else 
                 <p class="text-danger fw-bold">Your 1.1x earning limit is complete..</p>
                 
               
                 @endif
                 @endif
                <div class="mt-32">
                    <div class="section-title d-flex justify-content-between align-items-center">
                        <h3>Today Completed Tasks</h3>
                        <a href="/" class="font-title-btn text-black-5">View All</a>
                    </div>
                   
                    @forelse($viewTask as $data)
                    <div  class="mt-20 box-task style-2">
                        <div class="box-icon w-52 radius-8">
                        @if($data->task_type == 'review') 
                        <i class="fa fa-link"></i>
                         @else 
                         <i class="fa-brands fa-{{$data->social_media ?? ''}}"></i>
                         @endif
                        </div>
                        <div class="content">
                            <div class="font-title-btn text-black-2">{{$data->title}}</div>
                            <div class="mt-10 d-flex align-items-center gap-16">
                                <ul class="list-stacked">
                                    <li class="avt-list">
                                    $ + {{$plan->daily_income ?? '' }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="circle_percent" data-percent="100">
                            <div class="circle_inner">
                                <div class="round_per"></div>
                            </div>
                        </div>
                    </div>
                        @empty
                        <p class="text-danger fw-bold">You have not watched any task today.</p>
                        @endforelse
                </div>
            </div>
        </div>



@endsection
@section('js')
<script>
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: "{{ route('user.ajax.data') }}",
            success: function(data) {
				
                $('#balance').text(parseFloat(data.userBalance).toFixed(4));
                $('#total-earning').text(parseFloat(data.totalEarning).toFixed(3));
                $('#cardPurchase').text(parseFloat(data.cardPurchase).toFixed(2));
                $('#pendingWithdraw').text(parseFloat(data.pendingWithdraw).toFixed(2));
                $('#total-deposit').text(parseFloat(data.totalDeposit).toFixed(2));
                $('#total-withdraw').text(parseFloat(data.totalWithdraw).toFixed(2));
                $('#totalTaskEarning').text(parseFloat(data.totalTaskEarning).toFixed(4));
                $('#todayTaskEarning').text(parseFloat(data.todayEarning).toFixed(4));
                $('#totalProfit').text(parseFloat(data.totalProfit).toFixed(2));
                $('#totalLevelIncome').text(parseFloat(data.totalLevelIncome).toFixed(2));
                $('#reffReward').text(parseFloat(data.reffReward).toFixed(2));
                $('#lvl1Reff').text(data.lvl1Reff);
                $('#reff-earning').text(parseFloat(data.reffEarning).toFixed(3));
				$('#totalViews').text(data.totalViews);
				$('#todayViews').text(data.todayViews);
            }
        });
    });
</script>

<script>
$(document).ready(function() {
  $('#withdrawForm').modal({
    backdrop: 'static',
    keyboard: false
  });
});

		</script>
		<script>
    $(document).ready(function(){
        $("#withdrawForm").modal('show');
    });
    </script>
<script>
    $(document).ready(function(){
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

            timerElement.innerText = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            remainingSeconds--;
        }

        updateTimer();
        const interval = setInterval(updateTimer, 1000);
    }

    // Fetch cooldown status when page loads
    window.addEventListener('DOMContentLoaded', function () {
        fetch('/can-watch-task')
            .then(res => res.json())
            .then(data => {
                if (data.status === 'blocked') {
                    startTaskCooldownTimer(data.remaining_seconds);
                } else {
                    // Show the task section if allowed
                    document.getElementById('task-section').style.display = 'block';
                    document.getElementById('task-timer-container').style.display = 'none';
                }
            })
            .catch(err => {
                console.error("Cooldown check failed:", err);
                // Fallback to show task section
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

    // Reset wheel position instantly (no animation)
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
        data: { _token: "{{ csrf_token() }}" },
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

            // Spin the wheel clockwise
            $('#wheel').css({
                'transition': 'transform 5s ease-out',
                'transform': `rotate(${totalRotation}deg)`
            });

            setTimeout(() => {
                const msg = response.reward === "TRY AGAIN"
                    ? "😕 No luck this time. Try again!"
                    : `🎉 You won: <strong>${response.reward}</strong>`;
                $('#result').html(msg);
                $('#remainingSpins').text(response.remaining_spins);
                $('#totalSpins').text(response.remaining_spins);

                if (response.remaining_spins <= 0) {
                    $('#openSpinPopup').hide();
                }

                // Reset wheel visually to new position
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

        // Toggle between sections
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

        // Live spin validation
        $('#spinCount').on('input', function () {
            const spinCount = parseInt($(this).val()) || 0;
            const userTp = parseInt($('#userTpPoints').text()) || 0;
            const requiredTP = spinCount * spinPrice;

            if (requiredTP > userTp) {
                $('#tpWarning').text(`You need ${requiredTP} TP points, but only have ${userTp}.`).show();
            } else {
                $('#tpWarning').hide();
            }
        });

        // Live dollar conversion calculation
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

        // Form submission validation
        $('#redeemForm').on('submit', function (e) {
            const type = $('input[name="redeem_type"]:checked').val();
            const userTp = parseInt($('#userTpPoints').text()) || 0;

            if (type === 'spin') {
                const spinCount = parseInt($('#spinCount').val()) || 0;
                const requiredTP = spinCount * spinPrice;

                if (spinCount < 1 || requiredTP > userTp) {
                    e.preventDefault();
                    $('#tpWarning').text(`You need ${requiredTP} TP points, but only have ${userTp}.`).show();
                }
            } else if (type === 'dollar') {
                const convertTp = parseInt($('#convertTp').val()) || 0;

                if (convertTp < conversionRate || convertTp > userTp) {
                    e.preventDefault();
                    $('#tpWarning').text(`Enter at least ${conversionRate} TP and make sure you have enough TP.`).show();
                }
            }
        });
    });
</script>

<script>
$(document).ready(function() {
    $('#send-otp-btn').click(function() {
        $('#send-otp-btn').attr('disabled', true);
        $('#otp-spinner').removeClass('d-none');

        $.ajax({
            url: '{{ route("user.sendOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                type: 'change_account'
            },
            success: function(response) {
                $('#otp-input-group').slideDown();
                showToast('OTP sent successfully. Please check your email.', 'success');
                startOtpCooldown(); // 🔁 Start cooldown here
            },
            error: function(xhr) {
                showToast('Failed to send OTP. Try again.', 'error');
                $('#send-otp-btn').attr('disabled', false); // Re-enable on failure
            },
            complete: function() {
                $('#otp-spinner').addClass('d-none');
            }
        });
    });

    // Form submission with OTP validation
    $('#verify-account-form').submit(function(e) {
        e.preventDefault();

        const otp = $('#otp_code').val();
        const form = this;

        if (!otp) {
            showToast('Please enter the OTP before submitting.', 'error');
            return;
        }

        $.ajax({
            url: '{{ route("user.verifyOtp") }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                otp: otp,
                type: 'change_account'
            },
            success: function(response) {
                showToast('OTP verified successfully!', 'success');
                form.submit(); // Native submit after success
            },
            error: function(xhr) {
                showToast('OTP verification failed. Please check your code.', 'error');
            }
        });
    });

    // 🔁 Cooldown logic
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

    // ✅ Toast alert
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
            }).appendTo('body').animate({opacity: 1}, 300);

        setTimeout(() => toast.fadeOut(300, () => toast.remove()), 3000);
    }
});
</script>

@endsection