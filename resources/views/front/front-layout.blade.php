<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <meta name="description" content="Task & Earn - Your Gateway to Infinite Earnings Online!">
    <meta name="author" content="task and earn">
    <title>@yield('title') - {{ setting()['title_name'] ?? ''  }}</title>

    <link rel="icon" type="image/png"
        href="{{asset(setting()['favicon'] ?? '') }}">

    <!-- CSS libs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <!-- Your CSS -->
    <link href="{{ asset('front/css/style.css') }}" rel="stylesheet">
    @yield('css')
</head>

<body class="bg-dark" id="top">

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-dark custom-bg sticky-top shadow-sm py-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{asset(setting()['logo'] ?? '') }}" alt="Logo" class="logo"
                    style="max-height:79px">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navlinks"
                aria-controls="navlinks" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navlinks">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0" style="font-size:1.1rem;">
                    <li class="nav-item px-3"><a class="nav-link active" href="#top">Home</a></li>
                    <li class="nav-item px-3"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item px-3"><a class="nav-link" href="#roadmap">Road Map</a></li>
                    <li class="nav-item px-3"><a class="nav-link" href="#faq">FAQ</a></li>
                </ul>

                <div class="auth-switch">
                    <div class="switch-track">
                        <a href="{{ route('login') }}" class="switch-option active">Sign In</a>
                        <a href="{{ route('register') }}" class="switch-option">Register Now</a>
                        <span class="switch-slider"></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>
@yield('content')

    {{-- FOOTER --}}
    <footer class="footer text-white py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="mb-4">
                        <img src="{{asset(setting()['logo'] ?? '') }}" alt="Logo" class="logo"
                            style="max-height:56px">
                    </div>
                    <p class="mb-3 text-muted">Task & Earn - Your Gateway to <br>Infinite Earnings Online!</p>
                    <div class="contact-info">
                        
                        <a href="mailto:info@example.com" class="text-muted text-decoration-none">info@taskandearn.com</a>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="row">
                        <div class="col-4 mb-4">
                            <h4 class="mb-3 text-light">Links</h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="#top" class="text-muted text-decoration-none">Home</a>
                                </li>
                                <li class="mb-2"><a href="#about" class="text-muted text-decoration-none">About
                                        Us</a></li>
                                <li class="mb-2"><a href="#roadmap" class="text-muted text-decoration-none">Road
                                        Map</a></li>
                                <li><a href="#" class="text-muted text-decoration-none">Contact Us</a></li>
                            </ul>
                        </div>

                        <div class="col-4 mb-4">
                            <h4 class="mb-3 text-light">Policies</h4>
                            <ul class="list-unstyled">
                                <li class="mb-2"><a href="{{ route('tos') }}"
                                        class="text-muted text-decoration-none">Terms & Conditions</a></li>
                                <li class="mb-2"><a href="{{ route('privacy') }}"
                                        class="text-muted text-decoration-none">Privacy Policy</a></li>
                                <li><a href="#" class="text-muted text-decoration-none">Help Center</a></li>
                            </ul>
                        </div>

                        <div class="col-4 mb-4 align-center responsive-align">
                            <h4 class="mb-3 text-light">Contact Us</h4><br>
                            <a href="{{ route('register') }}"><button class="register-btn-custom">Register
                                    Now</button></a>
                            <br><br><br>
                            <div class="d-flex gap-3">
                                <a class="text-success vector1" href="{{ setting()['facebook'] ?? ''  }}"><img
                                        src="{{ asset('front/images/facebookicon.png') }}" class="icons"
                                        alt="fb"></a>
                                <a class="text-success vector1" href="{{ setting()['youtube'] ?? '#' }}"><img
                                        src="{{ asset('front/images/youtubeicon.png') }}" class="icons"
                                        alt="yt"></a>
                                <a class="text-success vector1" href="{{ setting()['instagram'] ?? '#' }}"><img
                                        src="{{ asset('front/images/instagramicon.png') }}" class="icons"
                                        alt="ig"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center pt-4 mt-4 border-top border-secondary">
                <p class="mb-0 text-muted">
                    {{ setting()['copyright'] ?? 'Copyright © ' . date('Y') . '. All Rights Reserved' }}
                </p>
            </div>
        </div>
    </footer>

    <!-- JS libs (once only) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <!-- Inline fixes -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isMobile = window.matchMedia('(max-width: 767.98px)').matches;
            const container = document.getElementById('pmAutoScroll');
            if (!isMobile || !container) return;

            const track = container.querySelector('.pm-track');
            let x = 0;
            let playing = true;

            // adjust speed to taste (px per frame)
            const SPEED = 0.9;

            // continuous loop using duplicated items (track width is ~2x)
            function tick() {
                if (playing) {
                    x -= SPEED;
                    const half = track.scrollWidth / 2;
                    if (-x >= half) x = 0; // reset seamlessly
                    track.style.transform = `translateX(${x}px)`;
                }
                requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);

            // Pause on hover/touch; resume on leave
            const pause = () => playing = false;
            const play = () => playing = true;

            container.addEventListener('mouseenter', pause);
            container.addEventListener('mouseleave', play);
            container.addEventListener('touchstart', pause, {
                passive: true
            });
            container.addEventListener('touchend', play, {
                passive: true
            });

            // Pause when tab is hidden (battery-friendly)
            document.addEventListener('visibilitychange', () => {
                playing = document.visibilityState === 'visible';
            });
        });
        document.addEventListener('DOMContentLoaded', () => {
            AOS.init();

            // Auth toggle
            const authSwitch = document.querySelector('.auth-switch');
            const options = document.querySelectorAll('.switch-option');
            if (authSwitch && options.length) {
                const isRegister = location.pathname.toLowerCase().includes('/register');
                authSwitch.classList.toggle('register-active', isRegister);
                options[0].classList.toggle('active', !isRegister);
                options[1].classList.toggle('active', isRegister);
                options.forEach(o => o.addEventListener('click', function() {
                    options.forEach(x => x.classList.remove('active'));
                    this.classList.add('active');
                    authSwitch.classList.toggle('register-active', this.textContent.trim().toLowerCase()
                        .includes('register'));
                }));
            }

            // FAQ accent color toggle
            document.querySelectorAll('.accordion-button').forEach(btn => {
                btn.addEventListener('click', () => {
                    document.querySelectorAll('.accordion-item').forEach(item => {
                        item.style.backgroundColor = '#212529';
                        item.querySelector('.accordion-button').style.backgroundColor =
                            '#212529';
                    });
                    const parent = btn.closest('.accordion-item');
                    parent.style.backgroundColor = '#0591D7';
                    parent.querySelector('.accordion-button').style.backgroundColor = '#0591D7';
                });
            });

            // Rotate arrow start/stop on viewport
            document.querySelectorAll('.rotate-arrow').forEach(arrow => {
                const io = new IntersectionObserver(entries => {
                    entries.forEach(e => arrow.classList.toggle('in-view', e.isIntersecting));
                }, {
                    threshold: 0.2
                });
                io.observe(arrow);
            });

            // Timeline auto-scroll
            (function() {
                const wrapper = document.querySelector('.timeline-carousel-outer');
                if (!wrapper) return;
                const track = wrapper.querySelector('.timeline-carousel-track');
                const cards = [...track.children];
                cards.forEach(c => track.appendChild(c.cloneNode(true)));
                let i = 0,
                    total = track.children.length;

                function w() {
                    const c = track.querySelector('.timeline-card');
                    return c ? (c.offsetWidth + 24) : 0;
                }

                function update() {
                    track.style.transition = 'transform .5s cubic-bezier(.7,0,.3,1)';
                    track.style.transform = `translateX(-${i*w()}px)`;
                }

                function next() {
                    i++;
                    if (i >= total / 2) {
                        i = 0;
                        track.style.transition = 'none';
                        track.style.transform = 'translateX(0)';
                        requestAnimationFrame(() => requestAnimationFrame(update));
                    } else {
                        update();
                    }
                }
                setTimeout(update, 400);
                setInterval(next, 3200);
                addEventListener('resize', update);
            })();
        });
    </script>
</body>

</html>
