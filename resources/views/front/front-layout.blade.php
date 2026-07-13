<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ setting()['title_name'] ?? 'Task & Earn' }}</title>

    <link rel="icon" type="image/png"
        href="https://taskandearn.com/{{ setting()['favicon'] ?? '' }}">

    <!-- CSS libs -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <!-- Your CSS -->
    <link href="{{ asset('front/css/style.css') }}" rel="stylesheet">
    <link rel="manifest" href="/pwa_manifest.json">
    <meta name="theme-color" content="#0a1528">
    <!-- :white_check_mark: iOS support -->
    <link rel="apple-touch-icon" href="/icons/app_icon_192x192.png">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <!-- :white_check_mark: iOS Icons -->
    <link rel="apple-touch-icon" href="/icons/app_icon_192x192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/icons/app_icon_512x512.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/icons/app_icon_192x192.png">
    <link rel="apple-touch-icon" sizes="167x167" href="/icons/app_icon_512x512.png">
</head>
<style>
    /* MOBILE NAV OVERLAY */
    @media(max-width: 991px) {
        #navlinks {
            position: fixed;
            top: 66px;
            /* height of navbar */
            left: 0;
            width: 100%;
            background: #0A1528;
            /* your dark theme */
            padding: 20px;
            z-index: 9999;
            height: calc(40vh - 56px);
            overflow-y: auto;
            transition: all 0.3s ease-in-out;
        }
        /* When collapsed (hidden) */
        #navlinks.collapsing,
        #navlinks.collapse:not(.show) {
            height: 0 !important;
            padding: 0 !important;
            overflow: hidden !important;
        }
    }
</style>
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
        {{-- ===== TOP ROW ===== --}}
        <div class="row">
            {{-- ========== COLUMN 1: Logo + Info ========== --}}
            <div class="col-md-4 mb-4 mb-md-0">
                <div class="mb-4">
                    <img src="{{ asset('front/images/task&earn.png') }}" alt="Logo" class="logo" style="max-height:56px">
                </div>
                <p class="mb-3 text-muted">
                    Task & Earn - Your Gateway to <br>Infinite Earnings Online!
                </p>
                <div class="contact-info">
                    <a href="#" class="d-block text-muted text-decoration-none mb-1">+00 000 000 000</a>
                    <a href="mailto:info@example.com" class="d-block text-muted text-decoration-none">info@example.com</a>
                </div>
            </div>
            {{-- ========== COLUMN 2: Links ========== --}}
            <div class="col-6 col-md-2 mb-4">
                <h4 class="mb-3 text-light">Links</h4>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><a href="#top" class="text-muted text-decoration-none">Home</a></li>
                    <li class="mb-2"><a href="#about" class="text-muted text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="#roadmap" class="text-muted text-decoration-none">Road Map</a></li>
                    <li><a href="#" class="text-muted text-decoration-none">Contact Us</a></li>
                </ul>
            </div>
            {{-- ========== COLUMN 3: Policies ========== --}}
            <div class="col-6 col-md-3 mb-4">
                <h4 class="mb-3 text-light">Policies</h4>
                <ul class="list-unstyled mb-0">
                    <li class="mb-2">
                        <a href="{{ route('tos') }}" class="text-muted text-decoration-none">Terms & Conditions</a>
                    </li>
                    <li class="mb-2">
                        <a href="{{ route('privacy') }}" class="text-muted text-decoration-none">Privacy Policy</a>
                    </li>
                    <li>
                        <a href="#" class="text-muted text-decoration-none">Help Center</a>
                    </li>
                </ul>
            </div>
            {{-- ========== COLUMN 4: Contact Us / Register + Icons ========== --}}
            <div class="col-12 col-md-3 mb-4">
                <h4 class="mb-3 text-light text-center text-md-start">Contact Us</h4>
                {{-- DESKTOP VERSION --}}
                <div class="d-none d-md-flex align-items-center justify-content-between">
                    {{-- Register Button --}}
                    <a href="{{ route('register') }}" class="register-btn-custom d-inline-block">
                        Register Now
                    </a>
                    {{-- Social Icons --}}
                    <div class="d-flex align-items-center gap-2">
                        <a class="vector1" href="{{ setting()['facebook'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector3.png') }}" class="icons" alt="fb">
                        </a>
                        <a class="vector1" href="{{ setting()['youtube'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector2.png') }}" class="icons" alt="yt">
                        </a>
                        <a class="vector1" href="{{ setting()['instagram'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector1.png') }}" class="icons" alt="ig">
                        </a>
                    </div>
                </div>
                {{-- MOBILE VERSION --}}
                <div class="d-flex d-md-none flex-column align-items-center gap-3 mt-3">
                    <a href="{{ route('register') }}" class="register-btn-custom w-100 text-center">
                        Register Now
                    </a>
                    <div class="d-flex gap-3 justify-content-center">
                        <a class="vector1" href="{{ setting()['facebook'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector3.png') }}" class="icons" alt="fb">
                        </a>
                        <a class="vector1" href="{{ setting()['youtube'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector2.png') }}" class="icons" alt="yt">
                        </a>
                        <a class="vector1" href="{{ setting()['instagram'] ?? '#' }}">
                            <img src="{{ asset('front/images/Vector1.png') }}" class="icons" alt="ig">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        {{-- ===== COPYRIGHT ===== --}}
        <div class="text-center pt-4 mt-4 border-top border-secondary">
            <p class="mb-0 text-muted">
                {{ setting()['copyright'] ?? 'Copyright © ' . date('Y') . ' Task & Earn. All rights reserved' }}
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
   <script>
    // Service Worker Registration
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/service-worker.js')
                .then(reg => console.log('Service Worker registered'))
                .catch(err => console.error('Service Worker registration failed:', err));
        });
    }

    // PWA Install Prompt
    let deferredPrompt;
    
    // Function to create and show the install button
    function showInstallButton(isRealPrompt = true) {
        const existing = document.getElementById('installPrompt');
        if (existing) existing.remove();
        
        const installDiv = document.createElement('div');
        installDiv.innerHTML = `
            <div id="installPrompt" style="
                position: fixed; 
                bottom: 24px; 
                left: 50%;
                transform: translateX(-50%);
                background: linear-gradient(135deg, #0591D7 0%, #0470a8 100%);
                color: #ffffff;
                padding: 12px 24px;
                border-radius: 50px;
                display: flex;
                align-items: center;
                gap: 12px;
                cursor: pointer; 
                z-index: 9998;
                box-shadow: 0 8px 24px rgba(5, 145, 215, 0.4);
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
                transition: all 0.3s ease;
                border: 2px solid rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(10px);
                min-width: 280px;
                justify-content: center;">
                
                <div style="
                    width: 48px;
                    height: 48px;
                    background: rgba(255, 255, 255, 0.15);
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    flex-shrink: 0;
                    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="7 10 12 15 17 10"></polyline>
                        <line x1="12" y1="15" x2="12" y2="3"></line>
                    </svg>
                </div>
                
                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                    <span style="font-weight: 700; font-size: 15px; line-height: 1.2; letter-spacing: 0.3px;">
                        Install Task & Earn
                    </span>
                    <span style="font-size: 12px; opacity: 0.9; font-weight: 400;">
                        Quick access anytime
                    </span>
                </div>
                
                <button id="closeInstall" style="
                    background: transparent;
                    border: none;
                    color: white;
                    cursor: pointer;
                    padding: 4px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border-radius: 50%;
                    transition: background 0.2s;
                    margin-left: 8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
            
            <style>
                #installPrompt:hover {
                    transform: translateX(-50%) translateY(-4px);
                    box-shadow: 0 12px 32px rgba(5, 145, 215, 0.5);
                    background: linear-gradient(135deg, #0470a8 0%, #0591D7 100%);
                }
                
                #installPrompt:active {
                    transform: translateX(-50%) translateY(-2px);
                }
                
                #closeInstall:hover {
                    background: rgba(255, 255, 255, 0.2);
                }
                
                @media (max-width: 768px) {
                    #installPrompt {
                        bottom: 20px !important;
                        left: 16px !important;
                        right: 16px !important;
                        transform: none !important;
                        min-width: auto !important;
                        padding: 10px 16px !important;
                    }
                    
                    #installPrompt:hover {
                        transform: translateY(-4px) !important;
                    }
                    
                    #installPrompt > div:first-of-type {
                        width: 42px !important;
                        height: 42px !important;
                    }
                    
                    #installPrompt > div:first-of-type svg {
                        width: 20px !important;
                        height: 20px !important;
                    }
                    
                    #installPrompt > div:nth-of-type(2) span:first-child {
                        font-size: 14px !important;
                    }
                    
                    #installPrompt > div:nth-of-type(2) span:last-child {
                        font-size: 11px !important;
                    }
                }
                
                @keyframes slideUp {
                    from {
                        opacity: 0;
                        transform: translateX(-50%) translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateX(-50%) translateY(0);
                    }
                }
                
                @media (max-width: 768px) {
                    @keyframes slideUp {
                        from {
                            opacity: 0;
                            transform: translateY(20px);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0);
                        }
                    }
                }
                
                #installPrompt {
                    animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1);
                }
            </style>
        `;
        
        document.body.appendChild(installDiv);
        
        document.getElementById('installPrompt').addEventListener('click', async (event) => {
            if (event.target.closest('#closeInstall')) return;
            
            if (isRealPrompt && deferredPrompt) {
                installDiv.remove();
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                deferredPrompt = null;
            } else {
                alert('To install:\n\n• Chrome: Menu → Install Task & Earn\n• Safari: Share → Add to Home Screen\n• Firefox: Menu → Install');
            }
        });
        
        document.getElementById('closeInstall').addEventListener('click', (e) => {
            e.stopPropagation();
            installDiv.remove();
            sessionStorage.setItem('installPromptDismissed', 'true');
        });
    }
    
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        
        if (!sessionStorage.getItem('installPromptDismissed')) {
            setTimeout(() => showInstallButton(true), 3000);
        }
    });

    window.addEventListener('appinstalled', () => {
        deferredPrompt = null;
        const installPrompt = document.getElementById('installPrompt');
        if (installPrompt) installPrompt.remove();
    });

    // Fallback: Show button even if beforeinstallprompt doesn't fire
    // This helps on browsers with limited PWA support
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.ready.then(() => {
            setTimeout(() => {
                // Only show if beforeinstallprompt hasn't fired and not dismissed
                if (!deferredPrompt && !sessionStorage.getItem('installPromptDismissed')) {
                    showInstallButton(false); // false = show manual instructions
                }
            }, 5000); // Wait 5 seconds to see if beforeinstallprompt fires
        });
    }
</script>
@yield('js')
    <script type="text/javascript">
        window.$crisp = [];
        window.CRISP_WEBSITE_ID = "2d2c2209-5d57-4994-920e-c4fe25a7dcdd";
        (function() {
            d = document;
            s = d.createElement("script");
            s.src = "https://client.crisp.chat/l.js";
            s.async = 1;
            d.getElementsByTagName("head")[0].appendChild(s);
        })();
    </script>
</body>

</html>
