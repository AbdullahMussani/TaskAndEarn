@extends('front.front-layout')
@section('content')
    <style>
        @media (max-width: 767.98px) {
            .floating-badge {
                display: inline-block !important;
            }

            .floating-badge .badge.pop-up {
                font-size: 10px !important;
                padding: 6px 10px !important;
            }

            .floating-badge .badge.pop-up img {
                height: 26px !important;
                /* was 40 */
                margin-right: 4px;
            }
        }
    </style>

    {{-- HERO --}}
    <section class="hero-section text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                {{-- Left --}}
                <div class="col-lg-6 text-center text-lg-start mb-4 mb-lg-0">
                    <p class="badge rounded-pill px-3 py-2 mb-3" style="background:#152334;color:#d3d3d3; ">
                        Stay productive and get rewarded!
                    </p>
                    <h1 class="display-5 fw-bold">
                        Complete Daily<br>
                        <span class="text-white">Task And</span> <span style="color:#7BC63A;">Earn</span>
                    </h1>
                    <p class="lead text-light mt-3">Task & Earn - Your Gateway to Infinite Earnings Online!</p>
                    <div class="d-flex flex-wrap gap-3 mt-4 justify-content-center justify-content-lg-start">
                        <!-- Register Now Button -->
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Register Now</a>

                        <!-- Button to trigger file selection and dropdown -->
                        <!-- <div class="dropdown">
                            <button class="btn btn-outline-light btn-lg px-4 dropdown-toggle" type="button"
                                id="downloadButton" data-bs-toggle="dropdown" aria-expanded="false" style="height: 50px;">
                                Download PDF
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="downloadButton">
                                <li><a class="dropdown-item" href="#" onclick="downloadFile('pakistani')">Pakistani
                                        Users</a></li>
                                <li><a class="dropdown-item" href="#" onclick="downloadFile('international')">International
                                        Users</a></li>
                            </ul>
                        </div> -->
                    </div>
                    <div class="mt-4 d-flex align-items-center justify-content-center justify-content-lg-start"">
                                            <span
                                                class=" me-2 bg-dark text-light rounded-circle d-inline-flex
                        align-items-center justify-content-center" style="width:30px;height:30px;">▶</span>
                        <a href="https://www.youtube.com/@taskandearninfo" class="text-light text-decoration-none">Watch
                            Video</a>
                    </div>

                    {{-- Spin Leaderboard
                    <div class="card bg-white shadow rounded p-3 mt-4 w-100" style="max-width:400px;">
                        <h5 class="text-center font-weight-bold mb-3">🔥 Spin Leaderboard</h5>
                        <div class="btn-group btn-group-sm d-flex mb-3" role="group">
                            <button type="button" class="btn btn-outline-primary w-100 active"
                                data-range="today">Today</button>
                            <button type="button" class="btn btn-outline-primary w-100" data-range="last_week">Last
                                Week</button>
                            <button type="button" class="btn btn-outline-primary w-100" data-range="last_month">Last
                                Month</button>
                        </div>
                        <ul class="list-group" id="spinnerList">
                            <li class="list-group-item text-center">Loading...</li>
                        </ul>
                    </div> --}}
                </div>

                {{-- Right --}}
                <div class="col-lg-6 d-flex align-items-center justify-content-center position-relative text-center">
                    <img src="{{ asset('front/images/773069cd3ce524646fb410dbce6398344670c141.png') }}"
                        class="img-fluid rounded pulse hero-image" alt="Hero">

                    <!-- LEFT BADGE -->
                    <span class="floating-badge" style="top:10%; left:1%; transform:rotate(-15deg); display:inline-block;">
                        <span class="badge pop-up"
                            style="background:#152334;color:#068acd;border:1px solid #363636;font-size:small;">
                            <img src="{{ asset('front/images/tasks.png') }}" height="40" alt=""> Complete Tasks
                        </span>
                    </span>

                    <!-- RIGHT BADGE -->
                    <span class="floating-badge" style="top:10%; right:1%; transform:rotate(15deg); display:inline-block;">
                        <span class="badge pop-up"
                            style="background:#152334;color:#74bb39;border:1px solid #363636;font-size:small;">
                            <img src="{{ asset('front/images/gift.png') }}" height="40" alt=""> Earn Money
                        </span>
                    </span>
                </div>

            </div>
        </div>
    </section>
    @php
        $payments = [
            ['jazzcash.png', 'JazzCash'],
            ['easypaisa.png', 'Easypaisa'],
            ['paypal.png', 'PayPal'],
            ['usdt.png', 'USDT'],
            ['bank.png', 'Banks'], // Online icon
        ];
    @endphp

    <section class="py-5 bg-transparent text-white">
        <div class="container text-center">
            <span class="badge mb-2 text-dark" style="font-size:medium;background:#0591D7;">Payment Methods</span>
            <h2 class="mb-4">
                This following <span class="text-white fw-bold">Payment</span><br>
                Method For <span style="color:#7BC63A;">Withdrawal.</span>
            </h2>

            {{-- Desktop --}}
            <div class="row g-3 justify-content-center d-none d-md-flex">
                @foreach ($payments as [$file, $label])
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="payment-card h-100 text-center p-3 bg-dark rounded shadow-sm">
                            <img src="{{ Str::startsWith($file, 'http') ? $file : asset('front/images/' . $file) }}"
                                class="img-fluid mb-2" alt="{{ $label }}" style="max-height:60px;">
                            <h6 class="small text-white mb-0">{{ $label }}</h6>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Mobile Carousel --}}
            <div id="pmCarouselMobile" class="d-md-none mt-3 carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @foreach (array_chunk($payments, 3) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                            <div class="d-flex justify-content-center gap-3 flex-wrap">
                                @foreach ($chunk as [$file, $label])
                                    <div class="pm-card bg-dark rounded p-2 text-center flex-fill" style="max-width:100px;">
                                        <img src="{{ Str::startsWith($file, 'http') ? $file : asset('front/images/' . $file) }}"
                                            class="img-fluid mb-1" alt="{{ $label }}" style="max-height:50px;">
                                        <div class="pm-label text-white small">{{ $label }}</div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#pmCarouselMobile" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#pmCarouselMobile" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <style>
        /* Optional: Smooth rounded cards for mobile */
        .pm-card img {
            object-fit: contain;
        }

        @media (max-width: 576px) {
            .pm-card {
                flex: 1 1 45%;
                /* Two items per row on very small devices */
            }
        }
    </style>


    {{-- About Section --}}
    <section data-aos="fade-up" id="about" class="about-section py-5 text-white bg-transparent">
        <div class="container">
            <span class="badge px-3 py-2 mb-3 text-dark" style="font-size:medium;background:#0591D7;">About Us</span>
            <h2 class="display-5 fw-bold mb-4">Turn tasks into <span style="color:#7BC63A;">cash</span></h2>

            <div class="row mb-5">
                <div class="col-md-6">
                    <p class="text-muted">At Task & Earn, our mission is simple – to connect people like you with
                        opportunities to earn money through easy online tasks…</p>
                </div>
                <div class="col-md-6">
                    <p class="text-muted">Our platform is trusted by users worldwide… Task & Earn offers something for
                        everyone.</p>
                </div>
            </div>

            <div class="about-image-container">
                <div class="glass-card refer-card">
                    <h5 class="text-white">
                        <img src="{{ asset('front/images/refer&earn.png') }}" alt=""> &nbsp;&nbsp;Refer & Earn!
                    </h5>
                    <p class="text-light small mb-0">Refer 10 friends to Task & Earn and get rewarded with $1! Share
                        the opportunity with your network and start earning today!</p>
                </div>

                <div class="earn-fast-wrapper">
                    <div class="glass-card">
                        <h5 class="text-white">
                            <img src="{{ asset('front/images/earnfast.png') }}" alt=""> &nbsp;&nbsp;Earn Fast!
                        </h5>
                        <p class="text-light small mb-0">Referral reward of $1 for every 10 successful referrals.
                            Referrals must sign up and complete tasks to qualify. Reward will be credited within 24 hours.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Roadmap --}}
    <section data-aos="fade-up" id="roadmap" class="roadmap-section text-white py-5">
        <div class="container text-center">
            <span class="badge px-3 py-2 mb-3 text-dark" style="font-size:medium;background:#0591D7;">Road Map</span>
            <h2 class="display-5 fw-bold mb-2">Empowering your <span style="color:#7BC63A">earnings</span></h2>
            <h4 class="mb-4">step by step.</h4>
            <p class="text-light mb-5">At Task & Earn, our vision is to empower individuals worldwide…</p>

            <div class="timeline-carousel-outer">
                <div class="timeline-carousel-view">
                    <div class="timeline-carousel-track">
                        @php
                            $road = [
                                ['May 2025', 'Global Networking'],
                                ['Jul 2025', 'Advance Platform Features'],
                                ['Sep 2025', 'Sustainable Growth'],
                                ['Dec 2025', 'Social Impact & Mentorship'],
                                ['Mar 2026', 'Interactive User Experience'],
                                ['May 2026', 'Corporate Task Partnership'],
                            ];
                        @endphp
                        @foreach (array_merge($road, $road) as $index => [$m, $t])
                            <div class="timeline-card {{ $index % 2 == 0 ? 'active' : 'alt' }}">
                                <div class="timeline-circle mb-2"></div>
                                <h5 class="mb-1" style="color:#7BC63A;">{{ $m }}</h5>
                                <div class="fw-bold mb-1">{{ $t }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Steps --}}
    @php
        $steps = [
            [
                'step 1.png',
                'STEP 1',
                'Sign Up',
                'Create an account and get access to hundreds of social media tasks that fit your preferences.',
            ],
            [
                'step 2.png',
                'STEP 2',
                'Complete Tasks',
                'Choose from social media tasks and more. Complete tasks and start earning!',
            ],
            [
                'step 3.png',
                'STEP 3',
                'Get Paid',
                'Once you\'ve finished tasks, your earnings are credited quickly. Multiple payment methods are available.',
            ],
            [
                'step 4.png',
                'STEP 4',
                'Referral Bonus',
                'Invite friends and receive rewards for every successful referral.',
            ],
            [
                'step 5.png',
                'STEP 5',
                'Track Your Progress',
                'Track tasks and earnings through your dashboard, monitor your success, and set goals!',
            ],
        ];
    @endphp

    <section data-aos="fade-up" class="py-5 text-white">
        <div class="container text-center">
            <span class="badge text-dark px-3 py-2 mb-3" style="font-size:medium;background:#0591D7;">Steps</span>
            <h2 class="display-5 fw-bold mb-4">How <span style="color:#7BC63A;">Task & Earn</span> Works</h2>

            {{-- Desktop --}}
            <div class="d-none d-md-block">
                @foreach ($steps as $i => [$img, $num, $title, $desc])
                    <div class="row align-items-center step-box mb-4 {{ $i % 2 ? 'flex-md-row-reverse' : '' }}">
                        <div class="col-md-6 mb-3 mb-md-0 text-center">
                            <img src="{{ asset('front/images/' . $img) }}" alt="{{ $title }}" class="img-fluid step-box-img">
                        </div>
                        <div class="col-md-6 text-md-start">
                            <h5 class="step-number" style="color:#7BC63A;">{{ $num }}</h5>
                            <h3>{{ $title }}</h3>
                            <p>{{ $desc }}</p>
                            <a href="{{ route('register') }}"><button class="btn btn-custom">Register Now</button></a>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Mobile Carousel --}}
            <div class="d-md-none">
                <div id="stepsCarousel" class="carousel slide carousel-fade" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach ($steps as $idx => [$img, $num, $title, $desc])
                            <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                <div class="step-slide card bg-transparent border-0">
                                    <img src="{{ asset('front/images/' . $img) }}" class="img-fluid step-slide-img"
                                        alt="{{ $title }}">
                                    <div class="step-number mb-1" style="color:#7BC63A;font-weight:700;">
                                        {{ $num }}
                                    </div>
                                    <h4 class="fw-semibold mb-2">{{ $title }}</h4>
                                    <p class="mb-4 px-2">{{ $desc }}</p>
                                    <a href="{{ route('register') }}" class="btn btn-step">Register Now</a>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button class="carousel-control-prev" type="button" data-bs-target="#stepsCarousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#stepsCarousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}
    <section data-aos="fade-up" id="faq" class="text-white py-5">
        <div class="container">
            <div class="row g-5 align-items-start">
                <div class="col-md-6">
                    <span class="badge text-dark fw-bold px-3 py-2 mb-2"
                        style="font-size:medium;background:#0591D7;">FAQs</span>
                    <h2 class="fw-bold display-6">Answers to Common <br> Questions about Our <br> <span
                            class="text-white-50">Services</span></h2>
                    <p class="text-white-50 mt-3">If you’re new to Scaler or looking to optimize team workflows, these
                        answers will help you get the most out of our platform.</p>
                    <img src="{{ asset('front/images/faq image.jpg') }}" alt="FAQ" class="img-fluid rounded mt-4 shadow">
                </div>

                <div class="col-md-6">
                    <div class="accordion" id="faqAccordion">
                        @php
                            $faqs = [
                                'Is Task & Earn free to join?',
                                'How to join?',
                                'What kind of tasks are available?',
                                'How much can I earn?',
                                'How do I get paid?',
                                'How long does it take to approve my tasks?',
                            ];
                        @endphp
                        @foreach ($faqs as $i => $q)
                            <div class="accordion-item border rounded mb-2"
                                style="background-color: {{ $i === 0 ? '#0591D7' : '#212529' }};">
                                <h2 class="accordion-header">
                                    <button
                                        class="accordion-button {{ $i === 0 ? '' : 'collapsed' }} text-white fw-semibold rounded"
                                        style="background-color: inherit;" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#faq{{ $i + 1 }}" aria-expanded="{{ $i === 0 ? 'true' : 'false' }}">
                                        {{ $q }}
                                    </button>
                                </h2>
                                <div id="faq{{ $i + 1 }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}"
                                    data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-white">
                                        @if ($i == 0)
                                            Yes! Joining Task & Earn is absolutely free. You won’t need to pay anything to start
                                            earning.
                                        @elseif ($i == 1)
                                            Simply Signup your account with your email address and Login to your account.
                                        @elseif ($i == 2)
                                            We offer a variety of social media tasks, including surveys, youtube channel subscribe,
                                            post likes, watch videos, product reviews, and more.
                                        @elseif ($i == 3)
                                            Earnings vary by task. Some tasks may pay a few dollars, while others pay more depending
                                            on the complexity and time required. We always display the payment amount before you
                                            choose a task.
                                        @elseif ($i == 4)
                                            You can withdraw your earnings once you reach the minimum balance. We offer usdt wallet
                                            option to withdraw your balance.
                                        @elseif ($i == 5)
                                            Tasks are usually reviewed within 24–48 hours. Once approved, the earnings are credited
                                            to your account instantly.
                                        @else
                                            Lorem ipsum dolor sit amet consectetur.
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        $(document).ready(function () {
            function loadLeaderboard(range = 'today') {
                $('#spinnerList').html('<li class="list-group-item text-center">Loading...</li>');

                $.ajax({
                    url: '/leaderboard',
                    method: 'GET',
                    data: {
                        range: range
                    },
                    success: function (data) {
                        let html = '';
                        if (data.length === 0) {
                            html = '<li class="list-group-item text-center">No data found</li>';
                        } else {
                            $.each(data, function (i, user) {
                                html += `<li class="list-group-item d-flex justify-content-between">
                                                <span>${i + 1}. ${user.username}</span>
                                                <span>${user.total_tp} TP</span>
                                            </li>`;
                            });
                        }
                        $('#spinnerList').html(html);
                    }
                });
            }

            loadLeaderboard('today');

            $('.btn-group button').click(function () {
                $('.btn-group button').removeClass('active');
                $(this).addClass('active');
                loadLeaderboard($(this).data('range'));
            });
        });
    </script>
    <script>
        // Function to handle file download based on selected region
        function downloadFile(region) {
            var filePath = "";

            if (region === "pakistani") {
                filePath = "{{ asset('uploads/pdf/PAKISTAN TASKNEARN PDF.pdf') }}"; // PDF for Pakistani users
            } else if (region === "international") {
                filePath = "{{ asset('uploads/pdf/INTERNATIONAL TASKNEARN PDF.pdf') }}"; // PDF for International users
            }

            // Trigger the file download
            var link = document.createElement('a');
            link.href = filePath;
            link.download = region === "pakistani" ? "task-and-earn-pakistani.pdf" : "task-and-earn-international.pdf";
            link.click();
        }
    </script>
@endsection