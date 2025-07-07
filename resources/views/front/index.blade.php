
@extends('front.front-layout')
@section('title','home')
@section('content')
    
<!--banner start-->
<div class="hero-banner creative-banner" id="home">
    <div class="bubble-set">
        <div class="bubble-lg"></div>
        <div class="bubble-md"></div>
        <div class="bubble-sm"></div>
    </div>

    <div id="particles-js"></div>

    <div class="hero-text ">
        <div class="container">
            <div class="row ">
                <div class="col-lg-7 col-md-12">
                    <h1 class="hero-title  text-light" >Complete Daily Task & Earn</h1>
                    <p class="here-sub-title  text-light" >
					Task & Earn - Your Gateway to Infinite Earnings Online!
                    </p>
                    <div class="mb-3 mb-lg-3">
                        <a href="{{asset('uploads/pdf/task-and-earn.pdf')}}" download="task-and-earn.pdf" onmouseover="this.title='task and earn';" class="btn btn-gradient btn-pill text-uppercase mr-3 mb-3 " >Download PDF</a>
                        <a href="{{route('register')}}" class="btn btn-white btn-pill mb-3 text-uppercase " >Register Now</a>
                    </div>
                    <div>
                        <a href="https://www.youtube.com/watch?v=Q-9EwXLepws" class="text-light popup-youtube " > Watch Video <i class="fa fa-play-circle pl-2"></i></a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-12" >
                    <img class="banner-img" src="{{asset('front/assets/img/banner.png')}}" alt=""/>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-footer" style="background-image: url('{{asset('front/assets/img/banner-curve.png')}}')"></div>
</div>
<!--banner end-->
<!--section start-->
<div id="">
    <section class="section-gap section-gray-bg">
        <div class="container">
            <!--section title-->
            <div class="row text-center">
                <div class="col-12">
                    <div class="section-title">
                        <h2 class="" >Boost Your Social Media With Us!</h2>

                    </div>
                </div>
            </div><!--section title-->

            <div class="row justify-content-md-center">
                <div class="col-md-10 mb-md-5 mb-3">
                    <div class="card text-center " >
                        <div class="card-body">
						<img src="{{asset('front/assets/img/banner1.gif')}}" alt="Promotion Image" class="img-fluid w-100 mt-4">
                        
                        <!-- spin -->
                        @auth
                            @if(auth()->user()->spin_chances > 0)
                            <div class="text-center mt-2">
                            <button id="openSpinPopup" class="btn btn-success btn-lg">
                                🎯 Spin & Win (<span id="totalSpins">{{ auth()->user()->spin_chances }}</span> left)
                            </button>
                            </div>
                            @endif



                            <div class="modal fade" id="spinModal" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content text-center p-4">
                                <h4 class="modal-title mb-3">Spin & Win</h4>

                                <div id="wheelContainer" class="position-relative mx-auto mb-4" style="width: 300px; height: 300px;">
                                <img src="{{ asset('front/images/spin.png') }}" id="wheel" class="img-fluid" style="transition: transform 5s ease-out; ">
                                <div id="pointer" style="position:absolute; top: -10px; left: 47%; transform: translateX(-50%); z-index: 2;">
                                    <img src="{{ asset('front/images/pointer.png') }}" width="50">
                                </div>
                                </div>

                                <button id="spinBtn" class="btn btn-primary btn-lg">SPIN</button>
                                <div id="result" class="mt-3 h5 text-success"></div>
                                <div class="mt-2">Remaining Spins: <span id="remainingSpins">{{ auth()->user()->spin_chances }}</span></div>
                                <button class="btn btn-secondary mt-3" data-bs-dismiss="modal">Close</button>
                            </div>
                            </div>
                            </div>
                            @endauth

                       </div>
                    </div>
                </div>
            </div>

            <!--currency icons-->
            <div class="row justify-content-md-center text-center accept-card">
                <div class="col-md-10">
                    <div class="row">
                        <div class="col-12">
                            <h3 class="" >We Accept</h3>
                            <p class=" " > This following Payment Method For Withdrawal.</p>
                        </div>
                        <div class="col">
                            <div class="card " >
                                <div class="card-body py-md-4"><img src="{{asset('uploads/cms/jazzcash.png')}}" width="70" alt=""/></div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card " >
                                <div class="card-body py-md-4"><img src="{{asset('uploads/cms/easypaisa.png')}}" width="70" alt=""/></div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card " >
                                <div class="card-body py-md-4"><img src="{{asset('uploads/cms/paypal.png')}}" width="70" alt=""/></div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card " >
                                <div class="card-body py-md-4"><img src="{{asset('uploads/cms/usdt.png')}}" width="70" alt=""/></div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="card " >
                                <div class="card-body py-md-4"><img src="{{asset('uploads/cms/banks.png')}}" width="70" alt=""/></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--currency icons-->
        </div>
    </section>

</div>
<!--section end-->

<div id="about">
    <!--section start-->
    <section class="section-gap">
        <div class="container">
            <div class="row d-flex align-items-center">
                <div class="col-lg-5 col-md-12 col-gap mb-md-0 mb-3">
                    <div class="row text-center mb-lg-0 mb-5">
                        <div class="col-6 mt-lg-5 pt-lg-5 mt-0 pt-0">
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="card box-show py-md-5 " >
									<p class="mb-0" id="">Withdrawal</p>
                                        <div class="card-body">
									
                                            <h3 class="text-paste-color withdrawal-amount" id="withdrawal-1"></h3>
                                            <p class="mb-0" id="withdrawal-1-user"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card box-show py-md-5 " >
									<p class="mb-0" id="">Withdrawal</p>
                                        <div class="card-body">
                                            <h3 class="text-paste-color withdrawal-amount" id="withdrawal-2"></h3>
                                            <p class="mb-0" id="withdrawal-2-user"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="card box-show py-md-5 " >
									<p class="mb-0" id="">Withdrawal</p>
                                        <div class="card-body">
                                            <h3 class="text-paste-color withdrawal-amount" id="withdrawal-3"></h3>
                                            <p class="mb-0" id="withdrawal-3-user"></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card box-show py-md-5 " >
									<p class="mb-0" id="">Withdrawal</p>
                                        <div class="card-body">
                                            <h3 class="text-paste-color withdrawal-amount" id="withdrawal-4"></h3>
                                            <p class="mb-0" id="withdrawal-4-user"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-md-12 col-gap">
                    <h2 class="mb-md-5 " >ABOUT US</h2>

                    <p class="" >At Task & Earn, our mission is simple – to connect people like you with opportunities to earn money through easy online tasks. We understand the value of flexibility and convenience, so we’ve created a platform where anyone can earn extra income, regardless of experience or background. Our platform is trusted by users worldwide, and we’re committed to providing a safe, transparent, and rewarding experience for everyone. From surveys and social media tasks to content creation and product testing, Task & Earn offers something for everyone.</p>
					
                    <div class="row">
                        <div class="col-md-6 " >
                        
                            <p class="mb-3">Refer 10 friends to Task & Earn and get rewarded with $1!
							Share the opportunity with your network and start earning today!</p>
                            
                        </div>
                        <div class="col-md-6 " >
                           
                            <p class="mb-3">Referral reward of $1 for every 10 successful referrals.

Referrals must sign up and complete tasks to qualify

Reward will be credited to your account within 24 hours</p>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--section end-->
</div>


<div id="roadmap">
    <!--section start-->
    <section class="section-gap road-map-bg">
        <div class="container">
            <!--section title-->
            <div class="row text-center">
                <div class="col-12">
                    <div class="section-title">
                        <h3 class="" >Roadmap</h3>
                        <p class="" >At Task & Earn, our vision is to empower individuals worldwide by providing flexible opportunities to earn money online. As we continue to grow, we are dedicated to creating a better user experience, expanding task opportunities, and building a thriving community</p>
                    </div>
                </div>
            </div><!--section title-->
            <div class="row text-center">
                <div class="owl-carousel owl-theme js_road_map " >
                     <div class="roadmap-timeline-list">
                         <div class="rm-info">Global Networking</div>
                         <div class="rm-date"><span>May 2025</span></div>
                     </div>
                    <div class="roadmap-timeline-list alt">
                        <div class="rm-date"><span>July 2025</span></div>
                        <div class="rm-info">Advanced Platform Features</div>
                    </div>
                    <div class="roadmap-timeline-list active">
                        <div class="rm-info">Sustainable Growth</div>
                        <div class="rm-date"><span>September 2025</span></div>
                    </div>
                    <div class="roadmap-timeline-list alt ">
                        <div class="rm-date"><span>December 2025</span></div>
                        <div class="rm-info">Social Impact and Mentorship</div>
                    </div>
                    <div class="roadmap-timeline-list">
                        <div class="rm-info"> Interactive User Experience</div>
                        <div class="rm-date"><span>March 2026</span></div>
                    </div>

                    <div class="roadmap-timeline-list alt">
                        <div class="rm-date"><span>May 2026</span></div>
                        <div class="rm-info">Corporate Task Partnerships</div>
                    </div>
                    <div class="roadmap-timeline-list">
                        <div class="rm-info">Advanced Task & Earning Ecosystem</div>
                        <div class="rm-date"><span>June 2026</span></div>
                    </div>
                    <div class="roadmap-timeline-list alt">
                        <div class="rm-date"><span>August 2026</span></div>
                        <div class="rm-info">Community-Driven Features</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--section end-->
</div>

<div id="ico">
    <!--section start-->
    <section class="section-gap">
        <div class="container">
            <!--section title-->
            <div class="row text-center">
                <div class="col-12">
                    <div class="section-title">
                        <h2 class="" >Why Task and Earn? </h2>
                        <p class=" " >Task and Earn is a unique platform designed to help users earn money by completing simple tasks. Whether you are looking to make some extra cash or explore online earning opportunities, Task and Earn provides a hassle-free way to achieve your financial goals.</p>
                    </div>
                </div>
            </div><!--section title-->
            <div class="row text-md-left text-center">
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-money f-icon text-paste-color"></i>
                    <h5 class="my-4">Complete Simple Tasks</h5>
                    <p>Earn money by completing easy tasks such as subscribing to YouTube channels, following Instagram pages, liking TikTok videos, and engaging with Facebook content. No special skills are required!</p>
                </div>
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-money-bag f-icon text-paste-color"></i>
                    <h5 class="my-4">Instant Earnings</h5>
                    <p>Get rewarded instantly after completing tasks. Your efforts are recognized in real time, ensuring you receive your earnings without unnecessary delays.</p>
                </div>
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-office-bag f-icon text-paste-color"></i>
                    <h5 class="my-4">Low-Cost & Free Participation</h5>
                    <p>Task and Earn allows users to start without any investment. Just sign up, complete tasks, and start earning without spending a single penny.</p>
                </div>
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-refresh-time f-icon text-paste-color"></i>
                    <h5 class="my-4">24/7 Access & Convenience</h5>
                    <p>Work at your own pace, anytime and anywhere. Task and Earn is accessible 24/7, so you can complete tasks whenever it suits you.</p>
                </div>
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-bond f-icon text-paste-color"></i>
                    <h5 class="my-4">Stability & Reliability</h5>
                    <p>With a secure system and a transparent payout process, Task and Earn is a reliable platform that ensures users get paid for their efforts.</p>
                </div>
                <div class="col-md-4 col-sm-6 " >
                    <i class="bi bi-shield f-icon text-paste-color"></i>
                    <h5 class="my-4">Security</h5>
                    <p>Your safety is our priority. Task and Earn employs robust security measures to protect your personal information and transactions. We ensure that your data is encrypted and handled with the utmost care.</p>
                </div>
            </div>
        </div>
    </section>
    <!--section end-->
</div>

<div id="how_works">
    <!--section start-->
    <section class="section-gap section-gray-bg">
        <div class="container">
            <!--section title-->
            <div class="row text-center">
                <div class="col-12">
                    <div class="section-title">
                        <h2 class=" " >How Task & Earn Works</h2>
                      
                    </div>
                </div>
            </div><!--section title-->
            <div class="row d-flex align-items-center " >
                <div class="col-md-12 col-gap">
                    <div class="owl-carousel owl-theme js_steps_carousel steps-shadow">
                        <div class="row" >
                            <div class="col-md-12" data-dot="<i class='bi bi-bond'></i> ">
                                <div class="steps-content text-dark">
                                    <h3 class="mb-md-3">Sign Up</h3>
                                    <p>Create an account with Task & Earn and get access to hundreds of social media tasks that fit your preferences.</p>
                                </div>
                            </div>
                        </div>
                        <div class="row" >
                            <div class="col-md-12" data-dot="<i class='bi bi-server'></i>">
                                <div class="steps-content text-dark">
                                    <h3 class="mb-md-3">Complete Tasks</h3>
                                    <p>Choose from social media tasks and more. Complete tasks and start earning!.</p>
                                </div>
                            </div>
                        </div>
                        <div class="row" >
                            <div class="col-md-12" data-dot=" <i class='bi bi-target-arrow'></i> ">
                                <div class="steps-content text-dark">
                                    <h3 class="mb-md-3">Get Paid</h3>
                                    <p>Once you’ve finished tasks, your earnings are credited to your account quickly. We offer multiple payment methods to ensure you can access your funds easily.</p>
                                </div>
                            </div>
                        </div>
                        <div class="row" >
                            <div class="col-md-12" data-dot="<i class='bi bi-finger-print'></i> ">
                                <div class="steps-content text-dark">
                                    <h3 class="mb-md-3">Track Your Progress</h3>
                                    <p>Stay motivated by tracking your task completions and earnings through your personal dashboard. Monitor your success and set goals to maximize your income!</p>
                                </div>
                            </div>
                        </div>
                        <div class="row" >
                            <div class="col-md-12" data-dot="<i class='bi bi-hand'></i>">
                                <div class="steps-content text-dark">
                                    <h3 class="mb-md-3">Referral Bonus</h3>
                                    <p>Earn even more by inviting friends to join Task & Earn. For every successful referral, you’ll receive a reward, helping you boost your income with minimal effort.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--section end-->
</div>



<!--faq section start-->
<section class="section-gap pb-0" id="faq">
    <div class="container">
        <!--section title-->
        <div class="row text-center">
            <div class="col-12">
                <div class="section-title">
                    <h2 class="" >Frequently Asked Question</h2>
                   
                </div>
            </div>
        </div><!--section title-->
        <div class="row">
            <div class="col-md-6 col-gap">
                <div class="accordion "  id="accordion-1">
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse" data-target="#collapse-1-1">
								Is Task & Earn free to join?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-1-1" class="collapse" data-parent="#accordion-1">
                            <div class="card-body pt-0">
                                <p>Yes! Joining Task & Earn is absolutely free. You won’t need to pay anything to start earning.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse"  data-target="#collapse-1-2">
								How to join?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-1-2" class="collapse" data-parent="#accordion-1">
                            <div class="card-body pt-0">
                                <p>Simply Signup your account with your email address and Login to your account.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse" data-target="#collapse-1-3">
								What kind of tasks are available?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-1-3" class="collapse" data-parent="#accordion-1">
                            <div class="card-body pt-0">
                                <p>We offer a variety of social media tasks, including surveys, youtube channel subscribe, post likes, watch videos, product reviews, and more.</p>
                            </div>
                        </div>
                    </div>
            
                </div>
            </div>
            <div class="col-md-6 col-gap">

                <div class="accordion "  id="accordion-2">
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse" data-target="#collapse-2-1">
								How much can I earn?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-2-1" class="collapse" data-parent="#accordion-2">
                            <div class="card-body pt-0">
                                <p>Earnings vary by task. Some tasks may pay a few dollars, while others pay more depending on the complexity and time required. We always display the payment amount before you choose a task.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse"  data-target="#collapse-2-2">
								How do I get paid?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-2-2" class="collapse" data-parent="#accordion-2">
                            <div class="card-body pt-0">
                                <p>You can withdraw your earnings once you reach the minimum balance. We offer usdt wallet option to withdraw your balance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h5>
                                <a class="collapsed" data-toggle="collapse" data-target="#collapse-2-3">
								How long does it take to approve my tasks?
                                </a>
                            </h5>
                        </div>
                        <div id="collapse-2-3" class="collapse" data-parent="#accordion-2">
                            <div class="card-body pt-0">
                                <p>Tasks are usually reviewed within 24–48 hours. Once approved, the earnings are credited to your account instantly.</p>
                            </div>
                        </div>
                    </div>
              
                </div>

            </div>

           
        </div>
    </div>
</section>
<!--faq section end-->

</div>


@endsection
@section('js')
<!-- <script>
    $(document).ready(function(){
        $("#myModal").modal('show');
    });
    
	</script> -->
    <script>
const rewards = [
    "JACKPOT", "1 TASK EXTRA", "TRY AGAIN", "DIAMOND CARD",
    "500 TP", "5 TASK SKIP", "50 TP", "100 TP",
    "1000 TP", "PRIME LEGEND", "SILVER CARD", "PRIMEX",
    "TRY AGAIN", "GOLD CARD", "3 TASK SKIP", "IPHONE 16"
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


@endsection