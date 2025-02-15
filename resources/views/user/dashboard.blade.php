@extends('front.front-layout')
@section('title','Dashboard')
@section('content')


<!-- leaderboard -->
<section class="section section--first">
		<!-- section head -->
		<div class="section__head">
			<div class="container">
				<div class="row">
					<!-- breadcrumb -->
					<div class="col-12">
						<ul class="breadcrumbs">
							<li class="breadcrumbs__item"><a href="/">Home</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Dashboard </li>
						</ul>
					</div>
					<!-- end breadcrumb -->
					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Dashboard </h1>
						</div>
					</div>
					<!-- end section title -->
				</div>
			</div>

			<!-- bg animation -->
			<div id="canvas2" class="section__canvas"></div>
			<!-- end bg animation -->
		</div>
		<!-- end section head -->

		<div class="container">
		@if(Session::has('message'))
		<div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
			<strong>Message!</strong> {{ Session::get('message') }}
			
			</div>
			
		@endif
		@if(Auth::user()->email_verified == null && Auth::user()->auth_provider != 'google' )
		<div class="alert alert-danger alert-dismissible fade show mt-4" role="alert">
		<p class="text-danger">Note!</p>
		<p>Please verify your Email address. Otherwise you are unabe to apply for withdrawal. Thanks!</p>
		<a class="btn btn-sm btn-danger mt-3" href="{{route('verify.email')}}">Verify Email Address</a>
		
		<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		@endif
		@if($countTodayTasks >= $plan->watch_videos)
		<div class="alert alert-info alert-dismissible fade show mt-4" role="alert">

		السّلام و علیکم

جیسا کہ آپ جانتے ہیں، ٹاسک اینڈ ارن ایک ایسا پلیٹ فارم ہے جہاں آپ بغیر کسی انویسٹمنٹ کے بھی ارننگ کر سکتے ہیں۔ اگر آپ نے آج کے دن اپنے فری کارڈ کے ذریعے ارننگ مکمل کر لی ہے اور مزید ارننگ کے مواقع تلاش کر رہے ہیں تو آپ کے لیے ایک شاندار آپشن موجود ہے۔

آپ اپنے ریفرل کی ارننگ سے صرف $5 جنریٹ کر کے اضافی ارننگ کا آغاز کر سکتے ہیں۔ اس طرح نہ صرف آپ اپنی آمدنی میں اضافہ کر سکیں گے بلکہ اپنی ٹیم کو مضبوط کر کے مزید فوائد بھی حاصل کریں گے۔

آج ہی ایک قدم آگے بڑھائیں اور اپنی کامیابی کی کہانی کو مزید روشن کریں!
			<button class="btn-close" type="button" data-bs-dismiss="alert" aria-label="Close"></button>
		</div>
		   @endif
		   <div class="btn-group mt-4 mb-0">
			@can('user_browse_deposits')
		   <a class="btn btn-success" href="{{route('user.deposits')}}"> <i class="fa-solid fa-landmark"></i> Card Deposits</a>
		    @endcan  
			@can('user_browse_investment')
			<a class="btn btn-warning" href="{{route('user.investment')}}"><i class="fa-solid fa-dollar"></i> Invest Now</a>
			@endcan
			@can('user_browse_withdrawals')
		   <a class="btn btn-danger" href="{{route('user.withdrawals')}}"><i class="fa-solid fa-wallet"></i> Withdrawals</a>
		   @endcan 
		   </div>
		     
			  <!-- section 4  -->
			  <h6 class="text-warning mt-3">Investment Earnings</h6>
			  <div class="row ">
			 
				<!-- col-1 -->
				<div class="col-12 col-xl-6">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">
							<div class="d-flex justify-content-sm-between justify-content-flex-start align-items-sm-center align-items-start flex-sm-row flex-column flex-wrap">
								<div class="mb-4 mb-sm-0">
									<div class="text-success">
							        <span class=" font-size-h3">$ <span id=""></span>{{ number_format(Auth::user()->total_investment,2 ?? '0.00')}} <i class="fa-solid fa-arrow-up"></i></span>
									</div>
									<div class="font-size-sm">Total Investment</div>
								</div>
								<div class="d-flex align-items-center">
								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class="fs-h3"><span id=""></span>{{Auth::user()->investPlan->name ?? 'N/A'}} </span></span>
									</div>
									<div class=" fs-sm">
										Investment Plan                     
									</div>
								</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- col-2 -->
				<div class="col-12 col-xl-6 mt-xl-0">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">

							<div class="d-flex flex-column flex-md-row justify-content-between">

								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class=" fs-h3"> <span id="">{{number_format(Auth::user()->profit,2)}}</span></span></span>
									</div>
									<div class=" fs-sm">
										Profit                 
									</div>
								</div>

								<div>
									<div class="text-inverse-white text-success">
										<span class=" font-size-h3">$ <span id="">{{number_format(Auth::user()->level_income,2)}}</span></span>
									</div>
									<div class=" font-size-sm">
										Level Income                    
									</div>
								</div>

							</div>

						</div>
					</div>
				</div>
			</div>

			<h6 class="text-warning mt-3">Tasks Earnings</h6>
			<div class="row">
				<!-- col-1 -->
				<div class="col-12 col-xl-6">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">
							<div class="d-flex justify-content-sm-between justify-content-flex-start align-items-sm-center align-items-start flex-sm-row flex-column flex-wrap">
								<div class="mb-4 mb-sm-0">
									<div class="text-danger">
							        <span class="font-size-h3">$ {{ number_format(Auth::user()->balance ?? '0.00',4)}} <i class="fa-solid fa-arrow-down"></i></span>
									</div>
									<div class="font-weight-bold  font-size-sm">Balance</div>
								</div>
								<div class="d-flex align-items-center">
								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class="fs-h3">$ <span id="total-earning"></span> <i class="fa-solid fa-arrow-up"></i></span></span>
									</div>
									<div class=" fs-sm">
										Total Earning                     
									</div>
								</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- col-2 -->
				<div class="col-12 col-xl-6 mt-xl-0">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">

							<div class="d-flex flex-column flex-md-row justify-content-between">

								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class="fs-h3">$ <span id="total-deposit"></span> <i class="fa-solid fa-arrow-up"></i></span></span>
									</div>
									<div class="fs-sm">
									   Card Deposits                   
									</div>
								</div>

								<div>
									<div class="text-inverse-white text-danger">
										<span class="font-size-h3">$ <span id="total-withdraw"></span> <i class="fa-solid fa-arrow-down"></i></span>
									</div>
									<div class="font-size-sm">
										 Total Withdrawal                   
									</div>
								</div>

							</div>

						</div>
					</div>
				</div>
			</div>

          <!-- section 2  -->
		  <div class="row">
				<!-- col-1 -->
				<div class="col-12 col-xl-6">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">
							<div class="d-flex justify-content-sm-between justify-content-flex-start align-items-sm-center align-items-start flex-sm-row flex-column flex-wrap">
								<div class="mb-4 mb-sm-0">
									<div class="text-success">
							        <span class="font-size-h3">$ <span id="totalTaskEarning"></span> <i class="fa-solid fa-arrow-up"></i></span>
									</div>
									<div class="font-size-sm">Total Task Earning</div>
								</div>
								<div class="d-flex align-items-center">
								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class="fs-h3">$ <span id="todayTaskEarning"></span> <i class="fa-solid fa-arrow-up"></i></span></span>
									</div>
									<div class=" fs-sm">
										Today Task Earning                     
									</div>
								</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- col-2 -->
				<div class="col-12 col-xl-6 mt-xl-0">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body">

							<div class="d-flex flex-column flex-md-row justify-content-between">

								<div class="mb-4 mb-md-0">
									<div class="text-inverse-white text-success">
										<span class="fs-h3"> <span id="lvl1Reff"></span></span></span>
									</div>
									<div class="fs-sm">
										Lvl1 Referrals                 
									</div>
								</div>

								<div>
									<div class="text-inverse-white">
										<span class=" font-size-h3">$ <span id="reff-earning"></span></span>
									</div>
									<div class="font-size-sm">
										Reff Earning                    
									</div>
								</div>

							</div>

						</div>
					</div>
				</div>
			</div>
		
			<!-- section 3 -->
			<div class="row mt-4">
				<div class="col-12 col-lg-6">
					<div class="card card-custom text-white accordion__card text-white">
						<!--begin::Header-->
						<div class="card-body">
							<div class="d-flex align-items-center">
								<span class="svg-icon svg-icon-2x svg-icon-info mr-4 text-success">
									<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
										<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
											<rect x="0" y="0" width="24" height="24"></rect>
											<rect fill="#000000" opacity="0.3" x="13" y="4" width="3" height="16" rx="1.5"></rect>
											<rect fill="#000000" x="8" y="9" width="3" height="11" rx="1.5"></rect>
											<rect fill="#000000" x="18" y="11" width="3" height="9" rx="1.5"></rect>
											<rect fill="#000000" x="3" y="13" width="3" height="7" rx="1.5"></rect>
										</g>
									</svg>
								</span>
								<div class="font-size-h5 "> Statistics</div>
							</div>

							<div class="row mt-8">
								<div class="col-7">
									<span class="card-title font-weight-bolder text-dark-75 font-size-h4 mb-0 mt-6 d-block" id="totalViews"></span>
									<span class=" font-size-sm">Total views</span>
								</div>
								<div class="col-5">
									<span class="card-titletext-dark-75 font-size-h4 mb-0 mt-6 d-block" id="todayViews"></span>
									<span class="  font-size-sm">Today</span>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-12 col-lg-6 mb-8 mb-lg-0">
					<div class="card card-custom text-white accordion__card">
						<div class="card-body d-flex flex-column justify-content-between">
							<div>
								<div class="mb-8">
									<h5 class="card-label ">Card <span class="text-success fw-bold">({{ Auth::user()->userPlan->title ?? ''}})</span></h5>
								
								</div>

								<div class="d-flex align-items-center justify-content-between mb-3">
									<div class=" fs-lg">{{$plan->id ?? '0'}} level</div>
									
							        <div>
										@if(Auth::user()->plan == 0)
										<a class="btn btn-sm btn-danger" href="{{route('user.plans.upgrade','basic')}}">Upgrade</a>
										@elseif(Auth::user()->plan == 1)
										<a class="btn btn-sm btn-danger" href="{{route('user.plans.upgrade','silver')}}">Upgrade</a>
										@elseif(Auth::user()->plan == 2)
										<a class="btn btn-sm btn-danger" href="{{route('user.plans.upgrade','gold')}}">Upgrade</a>
										@elseif(Auth::user()->plan == 3)
										<a class="btn btn-sm btn-danger" href="{{route('user.plans.upgrade','platinum')}}">Upgrade</a>
										@elseif(Auth::user()->plan == 3)
										<a class="btn btn-sm btn-danger" href="{{route('user.plans.upgrade','diamond')}}">Upgrade</a>
										@endif
									</div>
									</div>
									<div class="progress">
										<div class="progress-bar progress-bar-striped" role="progressbar" style="width: {{$progress}}%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
									</div>
							</div>
						</div>
					</div>
				</div>
			</div>

		
		

			<!-- leaderboard -->
			<div class="row">
				<div class="col-12">
					<div class="">
                       <h4 class="text-white">Today Remaning Tasks <span class="text-danger fw-bold">({{$remainingTasks ?? '0'}})</span></h4>
					
					   <div class="row">
					@if($countTodayTasks >= $plan->watch_videos)
					<p class="text-danger fw-bold">Your task limit is completed. To Earn more upgrade your plan and watch more ads.</p>
					@else
					   @if ($nextTask)
					 
					   <div class="col-xxl-12 col-lg-12 col-12">
							<div class="box pull-up">
								<div class="box-body d-flex">
									<div class="d-flex  align-items-center">
										<div class="w-60 h-60 bg-primary-light rounded text-center fs-24 l-h-60 me-10 task-icon">@if($nextTask->task_type == 'review') <i class="fa fa-link"></i> @else <i class="fa-brands fa-{{$nextTask->social_media ?? ''}}"></i>@endif</div>
										<div class="text-white">
											<a href="{{route('user.task.watch',Crypt::encryptString($nextTask->id.'|'.auth()->user()->id)) }}">
											<h6 class="fs-16 text-white  m-0"><span class="text-success fw-bold">#{{$nextTask->id}}</span>  {{$nextTask->title}}</h6>
											<p class="my-0 text-white fw-600">$ + {{$nextTask->amount }} </p>
											@if(Session::has('message'))
											<button class="btn btn-success float-end">Next Task</button>
											@else	
											<button class="btn btn-success float-end">Watch Now</button>
											@endif
										</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<p class="text-danger"><strong>Note!</strong> Tasks will be show one by one. if one task complete show another task.</p>
						@else
						<p class="text-danger fw-bold">No more tasks available.</p>
						
						@endif
						@endif
						
						

					 
						</div>						
                        <h4  class="text-white mt-3">Today Completed Tasks</h4>
                            @forelse($viewTask as $data)
								<div class="col-xxl-12 col-lg-12 col-12">
									<div class="box pull-up">
										<div class="box-body">
											<div class="d-flex align-items-center">
												<div class="w-60 h-60 bg-primary-light rounded text-center fs-24 l-h-60 me-10 task-icon">@if($data->task_type == 'review') <i class="fa fa-link"></i> @else <i class="fa-brands fa-{{$data->social_media ?? ''}}"></i>@endif</div>
												<div class="text-white">
													
													<h6 class="fs-16 text-white  m-0">{{$data->title}}</h6>
													<p class="my-0 text-white fw-600">$ + {{$data->amount }} <i class="mx-4 fa-solid fa-check-circle text-success"></i></p>
													
												</div>
											</div>
										</div>
									</div>
								</div>
								
								@empty
								<p class="text-danger fw-bold">You have not watched any task today.</p>
                                @endforelse
							</div>
						</div>
					</div>
					<!-- end leaderboard -->
		</div>
	</section>
	<!-- end leaderboard -->

	<div id="dashboard-content" style="display:none;">

	<div id="popup-form-container dashboard-container" style="display:none;">
  <div class="popup-form">
    <h2>Please fill out this form</h2>
    <form id="popup-form">
      <!-- Form fields here -->
      <input type="text" name="field1" required>
      <input type="email" name="field2" required>
      <button id="submit-popup-form">Submit</button>
    </form>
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
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="myModalLabel">Pioneer Achiever Form</h5>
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
        </form>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary" form="myForm">Submit</button>
      </div>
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
                $('#total-deposit').text(parseFloat(data.totalDeposit).toFixed(2));
                $('#total-withdraw').text(parseFloat(data.totalWithdraw).toFixed(2));
                $('#totalTaskEarning').text(parseFloat(data.totalTaskEarning).toFixed(4));
                $('#todayTaskEarning').text(parseFloat(data.todayEarning).toFixed(4));
                $('#lvl1Reff').text(parseFloat(data.lvl1Reff).toFixed(2));
                $('#reff-earning').text(parseFloat(data.reffEarning).toFixed(3));
				$('#totalViews').text(data.totalViews);
				$('#todayViews').text(data.todayViews);
            }
        });
    });
</script>

<script type="text/javascript">
	let $lastTime = $('#lastTime');
	let $bar = $('#progress-bar');
	let start = 0;
	let end = 1;

	let timer = setInterval(() => {
		if(!$lastTime.length){
			clearInterval(timer);
			return;
		}

		let locTime = Date.now() / 1000 | 0;
		$lastTime.text(utils.unixtimeToTime(end - locTime, 'en'));
		$bar.css('width', `${(locTime - start) / (end - start) * 100}%`);
		if(locTime < 0){
			clearInterval(timer);
		}
	}, 1000);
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