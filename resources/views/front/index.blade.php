
@extends('front.front-layout')
@section('title','home')
@section('content')
    <div class="v2-index-live-cashout">
        <div>
          <p class="v2-index-live-cashout-title"><b></b><span>Live Cashout</span></p>
          <div class="v2-index-live-cashout-scroll">
            <ul style="left: -12240px;">
				
            </ul>
          </div>
        </div>
      </div>
	<!-- hero -->
	<section class="hero" id="hero">
		<div class="container">
			<div class="row">
				<div class="col-12">
					<!-- hero content -->
					<div class="hero__content text-center">
						
						<h2 class="hero__title ">Complete Daily Task & Earn</h2>
						<p class="hero__text">Task & Earn - Your Gateway to Earning Money Online!</p>
						<div class="hero__btns text-center justify-content-center">


							<a href="{{route('login')}}" class="hero__btn"><span>START EARNING</span></a>
							
						</div>

						<!-- bg animation -->
						<div id="canvas" class="hero__canvas"></div>
						<!-- end bg animation -->
					</div>
					<!-- end hero content -->
				</div>
			</div>
		</div>
	</section>
	<!-- end hero -->
	<section class="promotion-banner mt-4">
		<div class="container-fluid p-0">
		    <div class="row m-0">
			<div class="col-12 p-0">
			<div class="promotion-image">
				<img src="https://taskandearn.s3.us-east-1.amazonaws.com/uploads/promotions/promotioanlbanner.jpg" alt="Promotion Image" class="img-fluid w-100 mt-4">
			</div>
			</div>
		</div>
		</div>
	</section>

	<!-- features -->
	<section class="section">
		<div class="container">
			<div class="row">
				<div class="col-12 col-lg-4">
					<div class="features features--first">
						<h3 class="features__title">Flexible Work </h3>
						<p class="features__text">Work anytime, anywhere.</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--yellow">
						<h3 class="features__title">Easy Tasks</h3>
						<p class="features__text">No special skills required</p>
					</div>
				</div>

				<div class="col-12 col-lg-4">
					<div class="features features--nephrite">
						<h3 class="features__title">Safe & Secure</h3>
						<p class="features__text">Your information is safe with us</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<!-- end features -->
	<section class="section section--bt">
		<div class="container">
			<div class="row">
				<!-- chart -->
				<div class="col-12 col-lg-6 align-self-center">
					<div class="section__chart">
						<img width="100%"  src="{{asset('front/img/img4.jpg')}}" alt="">
					</div>
				</div>
				<!-- end chart -->
				<!-- section title -->
				<div class="col-12 col-md-10 offset-md-1 col-lg-6 offset-lg-0 align-self-center">
					<div class="section__title section__title--grid-right  text-center">
						<h2 class="animated wow fadeInUp animate-charcter" data-wow-duration="1s" data-wow-delay=".5s">Invite more users & <span>earn more income</span></h2>
						<h6 class="text-white">Refer 15 friends to Task & Earn and get rewarded with $1!</h6>
						<h6 class="text-white">Share the opportunity with your network and start earning today!</h6>
						<ul class="text-white">
						<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referral reward of $1 for every 15 successful referrals.</p></li>
							<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Referrals must sign up and complete tasks to qualify</p></li>
							<li class="d-flex align-items-center "><p class="fw-bold"><i class="fa fa-dot-circle-o" aria-hidden="true"></i> Reward will be credited to your account within 24 hours</p></li>
						</ul>
						<a href="{{route('register')}}" class="hero__btn mt-2"><span>Sign Up</span></a>
					</div>
				</div>
				<!-- end section title -->
			</div>
		</div>
	</section>
	<!-- tokenomics -->
	<section class="section section--bt" id="about">
		<div class="container">
			<div class="row">
				<!-- section title -->
				<div class="col-12 col-md-10 offset-md-1 col-lg-6 offset-lg-0 align-self-center">
					<div class="section__title section__title--grid-right">
						<h2 class="animated wow fadeInUp animate-charcter" data-wow-duration="1s" data-wow-delay=".5s">About Us</h2>
						<p>At Task & Earn, our mission is simple – to connect people like you with opportunities to earn money through easy online tasks. We understand the value of flexibility and convenience, so we’ve created a platform where anyone can earn extra income, regardless of experience or background.
                     Our platform is trusted by users worldwide, and we’re committed to providing a safe, transparent, and rewarding experience for everyone. From surveys and social media tasks to content creation and product testing, Task & Earn offers something for everyone.</p>	
					</div>
				</div>
				<!-- end section title -->

				<!-- chart -->
				<div class="col-12 col-lg-6 align-self-center">
					<div class="section__chart">
						<img width="100%"  src="{{asset('front/img/img4.png')}}" alt="">
					</div>
				</div>
				<!-- end chart -->
			</div>
		</div>
	</section>

	<!-- faq -->
	<section class="section" id="faq">
		<div class="container">
			<div class="row">
				<!-- section title -->
				<div class="col-12 col-lg-8 offset-lg-2 col-xl-6 offset-xl-3">
					<div class="section__title">
						<h2><a href="faq.html">Frequently Asked Questions</a></h2>
					</div>
				</div>
				<!-- end section title -->

				<!-- accordion -->
				<div class="col-12">
					<div class="accordion" id="accordion">
						<div class="row">
							<div class="col-12 col-lg-6">
								<div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                         Is Task & Earn free to join?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse1" class="collapse" data-bs-parent="#accordion">
										<p>Yes! Joining Task & Earn is absolutely free. You won’t need to pay anything to start earning.</p>
									</div>
								</div>

                                <div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11" aria-expanded="false" aria-controls="collapse1">
                                         How to join?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse11" class="collapse" data-bs-parent="#accordion">
										<p>Simply Signup your account with your email address and Login to your account.</p>
									</div>
								</div>

								<div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                     What kind of tasks are available?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse2" class="collapse" data-bs-parent="#accordion">
										<p>We offer a variety of social media tasks, including surveys, youtube channel subscribe, post likes, watch videos, product reviews, and more.</p>
									</div>
								</div>	
							</div>

							<div class="col-12 col-lg-6">
                            <div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    How much can I earn?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse3" class="collapse" data-bs-parent="#accordion">
										<p>Earnings vary by task. Some tasks may pay a few dollars, while others pay more depending on the complexity and time required. We always display the payment amount before you choose a task.</p>
									</div>
								</div>
                            <div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                       How do I get paid?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse4" class="collapse" data-bs-parent="#accordion">
										<p>You can withdraw your earnings once you reach the minimum balance. We offer usdt wallet option to withdraw your balance.</p>
									</div>
								</div>
								<div class="accordion__card">
									<button class="collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                                    How long does it take to approve my tasks?
										<span>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M19,11H5a1,1,0,0,0,0,2H19a1,1,0,0,0,0-2Z"/></svg>
										</span>
									</button>

									<div id="collapse5" class="collapse" data-bs-parent="#accordion">
										<p>Tasks are usually reviewed within 24–48 hours. Once approved, the earnings are credited to your account instantly.</p>
									</div>
								</div>								
							</div>
						</div>
					</div>
				</div>
				<!-- end accordion -->
			</div>
		</div>
	</section>
	<!-- end faq -->



<!-- promos -->
<div id="myModal" style="z-index:10000" class="modal fade">
   <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-body">
            <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-indicators">
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="3" aria-label="Slide 4"></button>
					<button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="4" aria-label="Slide 5"></button>

                </div>
                <div class="carousel-inner">
				<div class="carousel-item active">
                    <img src="{{asset('front/images/offers/reward.jpeg')}}" class="d-block w-100 h-100" alt="reward">
                    </div>
                    <div class="carousel-item">
                    <img src="{{asset('front/images/offers/promo1.jpg')}}" class="d-block w-100 h-100" alt="offer">
                    </div>
                    <div class="carousel-item">
                    <img src="{{asset('front/images/offers/promo2.jpg')}}" class="d-block w-100" alt="offer">
                    </div>
					<div class="carousel-item">
                    <img src="{{asset('front/images/offers/promo3.jpg')}}" class="d-block w-100" alt="offer">
                    </div>
					<div class="carousel-item">
                    <img src="{{asset('front/images/offers/promo4.jpg')}}" class="d-block w-100" alt="offer">
                    </div> 
                </div>
                <button class="carousel-control-prev " type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden ">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
                </div>
			</div>
		</div>
	</div>

<!-- end model -->
@endsection
@section('js')
<script>
    $(document).ready(function(){
        $("#myModal").modal('show');
    });
    
	</script>
<script>

    let onceCashoutDataLock = true
    function cashoutAnimation(length){
      let dom = $('.v2-index-live-cashout-scroll ul')
      let count = Math.floor(Math.random() * 5)
      if (length > count) {
        dom.stop().animate({left: -170 * (length-count) + 'px'} , 1000 * count , 'linear', () => {
          setTimeout(() => {
            cashoutAnimation(length-count)
          }, count * 2000)
        })
      } else {
        dom.stop().animate({left: 0} , 1000 * length, 'linear', () => {
          setTimeout(() => {
            getData()
          }, length * 1000)
        })
      }
    }
    function getData () {
      $.ajax({
        type: "get",
        url:"{{ route('get.data') }}",
        dataType: "json",
        success: function(res){

          if (res.status === true) {
			
            cashoutListCount = Math.floor($('.v2-index-live-cashout-scroll').width() / 170) - 1
            if (!onceCashoutDataLock) {
              $('.v2-index-live-cashout-scroll ul').html()
            } else {
              onceCashoutDataLock = false
            }
            res.data.forEach((val) => {
              cashoutAnimationRender(val, res.data.length)
            })
            cashoutAnimation(res.data.length)
          }
        }
      })
    }
    function cashoutAnimationRender(item, length) {
		
      let dom = '<li><p><span class="flag-icon flag-icon-pk" style="margin-right: 5px;"></span><b>'+item.user.username+'</b></p><span class="v2-index-live-cashout-reward">$'+parseFloat(item.amount).toFixed(2)+'</span></li>'
      $('.v2-index-live-cashout-scroll ul').prepend(dom).css({left: -170*length+'px'})
    }
    getData()
  </script>

@endsection