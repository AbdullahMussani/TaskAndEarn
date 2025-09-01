@extends('layouts.user')
@section('title','Upgrade Card')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Upgrade Card</h3>
      </div>
	  <div class="card mt-16">
		<div class="card-body">
		<h2>Our Cards</h2>
		<p>Earn more with our referral program! Refer friends and family to our platform and get rewarded with a referral balance. referral balance used to buy these exclusive cards. Start referring now and boost your earnings!</p>
		<div class="row justify-content-center mt-16">
			<div class="col-12 col-lg-4 mt-2">
				<div class="card">
				<div class="thumbnail">
					<img class="img1" width="100%" src="{{asset($networker->img1)}}" alt="basic packages">
					<img class="img2" width="100%" src="{{asset($networker->img2)}}" alt="basic packages">
				</div>
				</div>
			</div>

			<div class="col-12 col-lg-4 mt-2">
				<div class="card">
				<div class="thumbnail">
					<img class="img1" width="100%" src="{{asset($starter->img1)}}" alt="starter packages">
					<img class="img2" width="100%" src="{{asset($starter->img2)}}" alt="starter packages">
				</div>
				@if(isset($user->userPlan))
				@if($user->userPlan->amount < $starter->amount)
				<a href="{{ route('user.plans.upgrade', $starter->title) }}" class="btn btn-primary buy-btn mb-4 fw-bold">
						<span>UPGRADE NOW</span>
					</a>
					@endif
					@endif
				</div>
			
			</div>
				@foreach($plans as $plan)
				<div class="col-12 col-lg-4 mt-2">
					<div class="card">
					<div class="thumbnail">
						<img class="img1" width="100%" src="{{asset($plan->img1)}}" alt="basic packages">
						<img class="img2" width="100%" src="{{asset($plan->img2)}}" alt="basic packages">
					</div>
					@php
						$currentPlanId = Auth::user()->userPlan->id;
					@endphp

					@if(in_array($plan->id, [6, 7,5,10]))
					
					@if($currentPlanId == $plan->id)
					<a href="{{ route('user.plans.upgrade', $plan->title) }}" class="btn btn-primary buy-btn mb-4 fw-bold">
						<span>UPGRADE AGAIN</span>
					</a>
					
					@else 
					<a href="{{ route('user.plans.upgrade', $plan->title) }}" class="btn btn-primary buy-btn mb-4 fw-bold">
						<span>UPGRADE NOW</span>
					</a>
					
					@endif
					@elseif($currentPlanId == $plan->id)
						<a class="btn btn-success mb-4 fw-bold"><span> CURRENT PLAN</span></a>
					@elseif($currentPlanId > $plan->id)
						<a class="btn btn-danger mb-4 fw-bold"><span> Not Available</span></a>
					@else
						<a href="{{ route('user.plans.upgrade', $plan->title) }}" class="btn btn-primary buy-btn mb-4 fw-bold">
							<span>UPGRADE NOW</span>
						</a>
					@endif
					</div>
				</div>
				@endforeach
		    </div>
		</div>
	  </div>
    </div>
</div>

@endsection
