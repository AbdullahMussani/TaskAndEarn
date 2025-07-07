@extends('layouts.user')
@section('title','Dashboard')
@section('css')
<style>
     .popupcontent {
      font-family: 'Noto Nastaliq Urdu', 'Arial', sans-serif;
      text-align: right;
    }
</style>
@endsection
@section('content')
<div class="main-section">
            <div class="tf-container">
             @can('browse_merchant_account')  
             @if(isset($merchant) && $merchant->status == 'pending') 
             <div class="alert alert-secondary alert-dismissible fade show mb-10" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M21.9375 7.51125C21.7263 7.27193 21.4666 7.08028 21.1757 6.94903C20.8847 6.81778 20.5692 6.74994 20.25 6.75H15V5.25C15 4.25544 14.6049 3.30161 13.9017 2.59835C13.1984 1.89509 12.2446 1.5 11.25 1.5C11.1107 1.4999 10.9741 1.53862 10.8555 1.61181C10.7369 1.685 10.6411 1.78977 10.5787 1.91438L7.03687 9H3C2.60218 9 2.22064 9.15804 1.93934 9.43934C1.65804 9.72064 1.5 10.1022 1.5 10.5V18.75C1.5 19.1478 1.65804 19.5294 1.93934 19.8107C2.22064 20.092 2.60218 20.25 3 20.25H19.125C19.6732 20.2502 20.2025 20.0503 20.6137 19.6878C21.0249 19.3253 21.2896 18.8251 21.3581 18.2812L22.4831 9.28125C22.523 8.9644 22.495 8.64268 22.4009 8.3375C22.3068 8.03232 22.1488 7.75066 21.9375 7.51125ZM3 10.5H6.75V18.75H3V10.5ZM20.9944 9.09375L19.8694 18.0938C19.8465 18.275 19.7583 18.4418 19.6212 18.5626C19.4842 18.6834 19.3077 18.7501 19.125 18.75H8.25V9.92719L11.6916 3.04313C12.2016 3.14521 12.6606 3.4209 12.9903 3.82326C13.32 4.22562 13.5001 4.7298 13.5 5.25V7.5C13.5 7.69891 13.579 7.88968 13.7197 8.03033C13.8603 8.17098 14.0511 8.25 14.25 8.25H20.25C20.3564 8.24996 20.4616 8.27258 20.5587 8.31634C20.6557 8.36011 20.7423 8.42402 20.8127 8.50383C20.8831 8.58363 20.9357 8.67752 20.967 8.77923C20.9984 8.88094 21.0077 8.98816 20.9944 9.09375Z" fill="white"/>
                </svg>
                <span>Your request for a merchant account has been successfully submitted and is currently under review. Once your application is approved, your account will be upgraded to a merchant account. Thank you for your patience.</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i class="icon-close"></i>
                </button>
            </div>
            @elseif(isset($merchant) && $merchant->status == 'rejected') 
             <div class="alert alert-danger alert-dismissible fade show mb-10" role="alert">
             <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M11.25 12.75V7.50001C11.25 7.3011 11.329 7.11033 11.4697 6.96968C11.6103 6.82903 11.8011 6.75001 12 6.75001C12.1989 6.75001 12.3897 6.82903 12.5303 6.96968C12.671 7.11033 12.75 7.3011 12.75 7.50001V12.75C12.75 12.9489 12.671 13.1397 12.5303 13.2803C12.3897 13.421 12.1989 13.5 12 13.5C11.8011 13.5 11.6103 13.421 11.4697 13.2803C11.329 13.1397 11.25 12.9489 11.25 12.75ZM21.75 8.58282V15.4172C21.7506 15.6143 21.7121 15.8095 21.6366 15.9915C21.5611 16.1735 21.4502 16.3387 21.3103 16.4775L16.4775 21.3103C16.3387 21.4502 16.1735 21.5611 15.9915 21.6366C15.8095 21.7121 15.6143 21.7506 15.4172 21.75H8.58282C8.38577 21.7506 8.19055 21.7121 8.00852 21.6366C7.8265 21.5611 7.66129 21.4502 7.52251 21.3103L2.6897 16.4775C2.5498 16.3387 2.43889 16.1735 2.36341 15.9915C2.28792 15.8095 2.24938 15.6143 2.25001 15.4172V8.58282C2.24938 8.38577 2.28792 8.19055 2.36341 8.00852C2.43889 7.8265 2.5498 7.66129 2.6897 7.52251L7.52251 2.6897C7.66129 2.5498 7.8265 2.43889 8.00852 2.36341C8.19055 2.28792 8.38577 2.24938 8.58282 2.25001H15.4172C15.6143 2.24938 15.8095 2.28792 15.9915 2.36341C16.1735 2.43889 16.3387 2.5498 16.4775 2.6897L21.3103 7.52251C21.4502 7.66129 21.5611 7.8265 21.6366 8.00852C21.7121 8.19055 21.7506 8.38577 21.75 8.58282ZM20.25 8.58282L15.4172 3.75001H8.58282L3.75001 8.58282V15.4172L8.58282 20.25H15.4172L20.25 15.4172V8.58282ZM12 15C11.7775 15 11.56 15.066 11.375 15.1896C11.19 15.3132 11.0458 15.4889 10.9606 15.6945C10.8755 15.9001 10.8532 16.1263 10.8966 16.3445C10.94 16.5627 11.0472 16.7632 11.2045 16.9205C11.3618 17.0778 11.5623 17.185 11.7805 17.2284C11.9988 17.2718 12.225 17.2495 12.4305 17.1644C12.6361 17.0792 12.8118 16.935 12.9354 16.75C13.059 16.565 13.125 16.3475 13.125 16.125C13.125 15.8266 13.0065 15.5405 12.7955 15.3295C12.5845 15.1185 12.2984 15 12 15Z" fill="white"/>
                                </svg>
             
                <span>We regret to inform you that your merchant account request has been canceled. The reason for this decision is as follows:</span>
             
                <p>{{$merchant->remarks ?? ''}}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <i class="icon-close"></i>
                </button>
            </div>
             @else
             <a class="btn btn-danger btn-sm" href="{{route('user.convert.merchant')}}"><i class="fa fa-exchange" aria-hidden="true"></i>
             Convert To Merchant Account</a>
             @endif
             @endcan
             <div class="d-flex justify-content-end mb-2">
                <div class="btn-group" role="group" aria-label="Action buttons">
                    @can('user_browse_kyc')
                    <a href="{{route('user.kyc')}}" class="btn btn-sm btn-primary">KYC Detail</a>
                    @endcan
                    <a href="{{route('user.account')}}" class="btn btn-sm btn-success">Account Detail</a>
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
                        <h6 class="card-title text-white">Last Month Investment Profit</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id=""><span id="">12%</span></h6>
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
                        <a href="{{route('user.card.purchase')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">TP Points</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >{{Auth::user()->tp_points ?? '0'}}<span id=""> </span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.card.purchase')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">TP Balance ($)</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >$<span id="">{{Auth::user()->tp_balance ?? ''}}</span></h6>
                        </div>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.card.purchase')}}">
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

        <!-- @if($basicCardPromo)
            @php
                $expiryDate = \Carbon\Carbon::parse($basicCardPromo->card_expired_at)->addDays(7);
                $now = \Carbon\Carbon::now();
                $diff = $now->diffInSeconds($expiryDate, false);
            @endphp

            @if($diff > 0)
            <div class="alert d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mt-16 shadow-sm border-start border-4 border-primary bg-light">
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
            </div>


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
        @endif -->
	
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
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','basic')}}">Upgrade To Basic Card</a>
                @elseif($plan->id == 1)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','silver')}}">Upgrade To Silver Card</a>
                @elseif($plan->id == 2)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','gold')}}">Upgrade To Gold Card</a>
                @elseif($plan->id == 3)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','platinum')}}">Upgrade To Platinum Card</a>
                @elseif($plan->id == 4)
                <a class="btn btn-success btn-sm" href="{{route('user.plans.upgrade','diamond')}}">Upgrade To Diamond Card</a>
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
                    @endif
                </div>
                @endif
                 </div>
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

@endsection