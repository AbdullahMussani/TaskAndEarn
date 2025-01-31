@extends('front.front-layout')
@section('title','Cards')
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
							<li class="breadcrumbs__item"><a href="{{route('user.dashboard')}}">Dashboard</a></li>
							<li class="breadcrumbs__item breadcrumbs__item--active">Cards</li>
						</ul>
					</div>
					<!-- end breadcrumb -->

					<!-- section title -->
					<div class="col-12">
						<div class="section__title section__title--left section__title--page">
							<h1>Cards <small class="text-danger">({{Auth::user()->username}})</small></h1>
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
            <section class="section" id="plans">
				<!-- section title -->
				<div class="col-12 col-lg-8 offset-lg-2 col-xl-6 offset-xl-3">
					<div class="section__title">
						<h2>Our Cards</h2>
						<p>Earn more with our referral program! Refer friends and family to our platform and get rewarded with a referral balance. referral balance used to buy these exclusive cards. Start referring now and boost your earnings!</p>
					</div>
				</div>
				<!-- end section title -->
				<div class="row justify-content-center">
				@foreach($plans as $plan)
				<div class="col-12 col-lg-4 mt-3">
					<div class="card">
					<div class="thumbnail">
						<img class="img1" width="100%" src="{{asset($plan->img1)}}" alt="basic packages">
						<img class="img2" width="100%" src="{{asset($plan->img2)}}" alt="basic packages">
					</div>
					@if(Auth::user()->userPlan->id == $plan->id)
					<a class="btn btn-success  mb-4 fw-bold"><span> CURRENT PLAN</span></a>
					@elseif(Auth::user()->userPlan->id > $plan->id)
					<a class="btn btn-danger  mb-4 fw-bold"><span> Not Available</span></a>

					@else
					<a href="{{route('user.plans.upgrade',$plan->title)}}" class="btn btn-primary buy-btn mb-4 fw-bold"><span>UPGRADE NOW</span></a>
					@endif
					</div>
				</div>
				@endforeach
				
		    </div>
	    </section>
    </div>
</section>
@endsection