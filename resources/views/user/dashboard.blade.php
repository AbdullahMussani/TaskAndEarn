@extends('layouts.user')
@section('title','Dashboard')
@section('content')
<div class="main-section">
            <div class="tf-container">
            <div class="alert alert-success alert-dismissible fade show mb-10" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 2.25C10.0716 2.25 8.18657 2.82183 6.58319 3.89317C4.97982 4.96451 3.73013 6.48726 2.99218 8.26884C2.25422 10.0504 2.06114 12.0108 2.43735 13.9021C2.81355 15.7934 3.74215 17.5307 5.10571 18.8943C6.46928 20.2579 8.20656 21.1865 10.0979 21.5627C11.9892 21.9389 13.9496 21.7458 15.7312 21.0078C17.5127 20.2699 19.0355 19.0202 20.1068 17.4168C21.1782 15.8134 21.75 13.9284 21.75 12C21.7473 9.41498 20.7192 6.93661 18.8913 5.10872C17.0634 3.28084 14.585 2.25273 12 2.25ZM12 20.25C10.3683 20.25 8.77326 19.7661 7.41655 18.8596C6.05984 17.9531 5.00242 16.6646 4.378 15.1571C3.75358 13.6496 3.5902 11.9908 3.90853 10.3905C4.22685 8.79016 5.01259 7.32015 6.16637 6.16637C7.32016 5.01259 8.79017 4.22685 10.3905 3.90852C11.9909 3.59019 13.6497 3.75357 15.1571 4.37799C16.6646 5.00242 17.9531 6.05984 18.8596 7.41655C19.7661 8.77325 20.25 10.3683 20.25 12C20.2475 14.1873 19.3775 16.2843 17.8309 17.8309C16.2843 19.3775 14.1873 20.2475 12 20.25ZM13.5 16.5C13.5 16.6989 13.421 16.8897 13.2803 17.0303C13.1397 17.171 12.9489 17.25 12.75 17.25C12.3522 17.25 11.9706 17.092 11.6893 16.8107C11.408 16.5294 11.25 16.1478 11.25 15.75V12C11.0511 12 10.8603 11.921 10.7197 11.7803C10.579 11.6397 10.5 11.4489 10.5 11.25C10.5 11.0511 10.579 10.8603 10.7197 10.7197C10.8603 10.579 11.0511 10.5 11.25 10.5C11.6478 10.5 12.0294 10.658 12.3107 10.9393C12.592 11.2206 12.75 11.6022 12.75 12V15.75C12.9489 15.75 13.1397 15.829 13.2803 15.9697C13.421 16.1103 13.5 16.3011 13.5 16.5ZM10.5 7.875C10.5 7.6525 10.566 7.43499 10.6896 7.24998C10.8132 7.06498 10.9889 6.92078 11.1945 6.83564C11.4001 6.75049 11.6263 6.72821 11.8445 6.77162C12.0627 6.81502 12.2632 6.92217 12.4205 7.0795C12.5778 7.23684 12.685 7.43729 12.7284 7.65552C12.7718 7.87375 12.7495 8.09995 12.6644 8.30552C12.5792 8.51109 12.435 8.68679 12.25 8.8104C12.065 8.93402 11.8475 9 11.625 9C11.3266 9 11.0405 8.88147 10.8295 8.6705C10.6185 8.45952 10.5 8.17337 10.5 7.875Z" fill="white"/>
                                </svg>
                                <span>محترم ٹاسک اینڈ ارن کمیونٹی،  

جیسا کہ آپ جانتے ہیں کہ ہفتہ اور اتوار کو ویڈراول بند ہوتے ہیں اور ادائیگیاں نہیں کی جاتیں، تاہم جمعہ کے ویڈراول آج پروسیس کیے جا رہے ہیں تاکہ صارفین کو عید کی چھٹیوں کے اختتام کا انتظار نہ کرنا پڑے۔ تمام زیر التواء ادائیگیاں آج کلیئر کی جا رہی ہیں۔  

کمپنی عید کی تعطیلات کے باعث پیر سے بدھ تک بند رہے گی، اور ویڈراول کی درخواستیں جمعرات سے دوبارہ دی جا سکیں گی۔ تاہم، آپ عید کے دنوں میں بھی اپنے ٹاسک دیکھ اور مکمل کر سکتے ہیں، کیونکہ دیگر تمام سروسز معمول کے مطابق فعال رہیں گی۔  

</span>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                    <i class="icon-close"></i>
                                </button>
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
                    <div class="card-body">
                        <h6 class="card-title text-white">Eid Reward</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="">$<span id="">{{$eidiReward->amount ?? '0'}}</span></h6>
                    </div>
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
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{ number_format(Auth::user()->balance,2 ?? '0.00')}} </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <a href="{{route('user.daily.profit')}}">
                        <div class="card-body">
                            <h6 class="card-title text-white">Profit Balance</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{Auth::user()->profit ?? 'N/A'}} </h6>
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
                        <div class="card-body">
                            <h6 class="card-title text-white">Referral Reward</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">$<span id="reffReward"></span></h6>
                        </div>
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
            </div>
           
        @if(Auth::user()->email_verified == null && Auth::user()->auth_provider != 'google' )
		<div class="alert alert-primary alert-dismissible fade show mt-16" role="alert">
		<p class="text-warning">Note!</p>
		<p>Please verify your Email address. Otherwise you are unabe to apply for withdrawal. Thanks!</p>
		<a class="btn  btn-warning mt-3" href="{{route('verify.email')}}">Verify Email Address</a>
		
		<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@endif
		@if($countTodayTasks >= $plan->watch_videos)
		<div class="alert alert-info alert-dismissible fade show mt-16" role="alert">

                    السّلام و علیکم

            جیسا کہ آپ جانتے ہیں، ٹاسک اینڈ ارن ایک ایسا پلیٹ فارم ہے جہاں آپ بغیر کسی انویسٹمنٹ کے بھی ارننگ کر سکتے ہیں۔ اگر آپ نے آج کے دن اپنے فری کارڈ کے ذریعے ارننگ مکمل کر لی ہے اور مزید ارننگ کے مواقع تلاش کر رہے ہیں تو آپ کے لیے ایک شاندار آپشن موجود ہے۔

            آپ اپنے ریفرل کی ارننگ سے صرف $5 جنریٹ کر کے اضافی ارننگ کا آغاز کر سکتے ہیں۔ اس طرح نہ صرف آپ اپنی آمدنی میں اضافہ کر سکیں گے بلکہ اپنی ٹیم کو مضبوط کر کے مزید فوائد بھی حاصل کریں گے۔

            آج ہی ایک قدم آگے بڑھائیں اور اپنی کامیابی کی کہانی کو مزید روشن کریں!
                        <button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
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
                    <p class="body-2">{{$countTodayTasks ?? '0'}} /{{$plan->watch_videos ?? '0'}} Tasks Completed</p>
                        
                </div>
                <a href="#" class="icon-more vertical">                       
                </a>
            </div>

            <!-- section 1 -->
             <!-- section 2 -->
           
            <div class="grid-layout-1 mt-32 gap-10">
                <div class="item1 box-card-project style-2 bg-1">
                    <div class="d-flex align-items-center justify-content-between">
                        <h6 class="text-white">Investment Plans</h6>
                       
                    </div>
                        <div class="row">
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Investment</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{ number_format(Auth::user()->total_investment,2 ?? '0.00')}} </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Current Plan</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">{{Auth::user()->investPlan->name ?? 'N/A'}} </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Profit</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="totalProfit"></span></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Level Income</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="totalLevelIncome"></span></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <div class=" item2 box-card-project style-2 bg-2">
                <div class="d-flex align-items-center justify-content-between">
                        <h6 class="text-white">Free Earnings </h6>
                       
                    </div>
                    <div class="row">
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Task Earning</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="totalTaskEarning"></span></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Today Task Earning</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="">$ <span id="todayTaskEarning"></span></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Total Views</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="totalViews"></h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mt-3">
                                <div class="card bg-dark">
                                    <div class="card-body">
                                        <h6 class="card-title text-white">Current Card</h6>
                                        <h6 class="card-subtitle mb-2 text-muted" id="">{{Auth::user()->userPlan->title ?? 'N/A'}}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- section 3 -->
         
                @if($totalEarning >= $threeX && $plan->id > 0)
                <p class="text-danger fw-bold mt-32">YOUR 3X EARNING LIMIT IS COMPLETE. PLEASE UPGRADE TO THE NEXT CARD TO CONTINUE WATCH MORE VIDEOS. THANKS!</p>
                @if($plan->id == 0)
                <a class="btn btn-success" href="{{route('user.plans.upgrade','basic')}}">Upgrade To Basic Card</a>
                @elseif($plan->id == 1)
                <a class="btn btn-success" href="{{route('user.plans.upgrade','silver')}}">Upgrade To Silver Card</a>
                @elseif($plan->id == 2)
                <a class="btn btn-success" href="{{route('user.plans.upgrade','gold')}}">Upgrade To Gold Card</a>
                @elseif($plan->id >= 3)
                <center class="mt-32">
                <a  href="{{route('user.investment')}}">
                    <div class="thumbnail">
                    <img class="img1" style="width:120px !important" src="{{asset('uploads/plans/life-time-card1.gif')}}" alt="basic packages">
                    <img class="img2" style="width:120px !important" src="{{asset('uploads/plans/life-time-card2.gif')}}" alt="basic packages">
                    </div>
                </a>
               </center>
                @endif
                @elseif($plan->id == 0 && $totalEarning >= 5 )
                <a class="btn btn-success mt-16" href="{{route('user.plans.upgrade','basic')}}">Upgrade To Basic Card</a>
                @else
                <div class="mt-32">
                    <div class="section-title d-flex justify-content-between align-items-center">
                        <h3>Today Tasks </h3>
                    </div>
                    @if($countTodayTasks >= $plan->watch_videos)
					<p class="text-danger fw-bold">Your task limit is completed. To Earn more upgrade your plan and watch more ads.</p>
					@else
                   
					@if ($nextTask)
                    @if($recentWatches >=8)
                    <p class="text-success">Remainig Time: <span class="text-danger">{{$hours}}:{{$minutes}}</span></p>
                    @else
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
                                    $ + {{$nextTask->amount }}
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
                        @endif
                        @else
                            <p class="text-danger fw-bold">No more tasks available.</p>
                            
                  
                    @endif
                    @endif
                </div>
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
                                    $ + {{$data->amount }}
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
                $('#total-earning').text(parseFloat(data.totalEarning).toFixed(4));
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

@endsection