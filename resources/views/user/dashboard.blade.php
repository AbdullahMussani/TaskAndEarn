@extends('layouts.user')
@section('title','Dashboard')
@section('content')
<div class="main-section">
     
            <div class="tf-container">
            <div class="row">
            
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
                        <div class="card-body">
                            <h6 class="card-title text-white">Profit Balance</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{Auth::user()->profit ?? 'N/A'}} </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Level Income</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->level_income,2)}}</h6>
                        </div>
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
                        <div class="card-body">
                            <h6 class="card-title text-white">Team Bonus</h6>
                            <h6 class="card-subtitle mb-2 text-muted" id="total-users">$<span id="reff-earning"></span> </h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3">
                    <div class="card bg-dark">
                        <div class="card-body">
                            <h6 class="card-title text-white">Card Purchase</h6>
                            <h6 class="card-subtitle mb-2 text-muted" >$<span id="cardPurchase"></span></h6>
                        </div>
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



                <div class="mt-32">
                    <div class="section-title d-flex justify-content-between align-items-center">
                        <h3>Today Tasks</h3>
                    </div>
                    @if($countTodayTasks >= $plan->watch_videos)
					<p class="text-danger fw-bold">Your task limit is completed. To Earn more upgrade your plan and watch more ads.</p>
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
                        @else
                            <p class="text-danger fw-bold">No more tasks available.</p>
                            
                    @endif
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






<!--promo model-->
@if(isset(Auth::user()->promo))
@if(Auth::user()->promo->status == 'active' )
@if(!isset($promoUsed))
<div id="promotion-popup" class="popup-container">
  <!-- Popup content -->
  <div class="popup-content">
  <div class="coupon-container active">
      
      <img class="bg" src="{{asset('front/images/bg.svg')}}" alt="" />

      <img class="gift" src="{{asset('front/images/gift.svg')}}" alt="" />

      <h2>Congratulations! Dear {{Auth::user()->username ?? ''}}</h2>
      <p>You can get on card upgrade</p>
      <div class="discount">{{Auth::user()->promo->discount ?? ''}}% off</div>
      <p>Here is your code</p>
      <div class="code">{{Auth::user()->promo->code ?? ''}}</div>
      <a href="{{route('user.cards')}}" class="btn">Redeem</a>
    </div>
    <button id="close-popup">Close</button>
  </div>
</div>

@endif
@endif
@endif

@if(!isset($pioneerForm) && isset($checkWithdraw))
<div class="modal fade" id="withdrawForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Pioneer Achiver</h4>
                </div>
                <div class="modal-body">
        <!-- Form content -->
		 <p>"Congratulations! 🎉 You are now part of our Pioneer Achiever Members.  

          The company is organizing an event in Lahore and is giving you the opportunity to participate. Join the event and receive your award!"</p>
        <form id="myForm" action="{{route('user.pioneer.achiver')}}" method="post">
		@csrf
          <div class="form-group mb-2">
            <label for="" class="form-label">Full Name:</label>
            <input type="text" class="form-control" id="" name="name" required> 
          </div>
		  <div class="form-group mb-2">
            <label for="" class="form-label">Contact Number:</label>
            <input type="text" class="form-control" id="" name="contact_number" required> 
          </div>
		  <div class="form-group mb-2">
            <label for="" class="form-label">Identity Card/CNIC#:</label>
            <input type="text" class="form-control" id="" name="identity_number" required> 
          </div>
		  <div class="form-group mb-2">
            <label for="" class="form-label">Country</label>
			@php
			$countries = DB::table('countries')->get();

			@endphp
		
            <select name="country" class="form-select" required id="">
				@foreach($countries as $data)
				<option value="{{$data->name ?? ''}}">{{$data->name ?? ''}}</option>
				@endforeach
			</select>
          </div>
		  <div class="form-group mb-2">
            <label for="" class="form-label">City:</label>
			<input type="text" class="form-control" id="" name="state" required> 

          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Address:</label>
            <textarea class="form-control" name="address" id="message-text" required></textarea>
          </div>
      
        <div class="d-flex gap-16 mt-20">
                    <button type="button" class="tf-btn danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="tf-btn primary">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>
@endif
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