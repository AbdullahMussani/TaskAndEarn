<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1, maximum-scale=1, minimum-scale=1, viewport-fit=cover" />
    <meta name="description" content="Your Gateway to Earning Money Online!">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Web3 Wallet Configuration - Available on all pages --}}
    <meta name="reown-project-id" content="{{ config('web3.reown_project_id') }}">
    <meta name="usdt-contract" content="{{ config('web3.usdt_contract_bsc') }}">
    <meta name="admin-wallet-address" content="{{ config('web3.receiver_address') }}">
    <meta name="payment-store-url" content="{{ route('user.investment.web3.payment') }}">
    <meta name="app-icon" content="{{ asset('uploads/users/default.png') }}">

    <meta name="author" content="Task & Earn">
    <title>@yield('title') - {{ setting()['title_name'] ?? '' }}</title>

    <!-- ====== Favicon ====== -->
    <link rel="shortcut icon" href="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['favicon'] ?? '' }}" />
    <link rel="apple-touch-icon-precomposed"
        href="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['favicon'] ?? '' }}" />

    <!-- ====== Fonts ====== -->
    <link rel="stylesheet" href="{{ asset('user/fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('user/fonts/font-icons.css') }}">

    <!-- ====== Bootstrap / Icons ====== -->
    <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- ====== Plugins CSS ====== -->
    <link rel="stylesheet" href="{{ asset('user/css/nouislider.min.css') }}">
    <link rel="stylesheet" href="{{ asset('user/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">

    <!-- ====== Toastr ====== -->
    <link rel="stylesheet" href="{{ asset('admin/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/ext-component-toastr.css') }}">

    <!-- ====== Custom CSS ====== -->
    <link rel="stylesheet" href="{{ asset('user/css/main.css') }}">

    <style>
        /* crisp fix */
        .crisp-client .cc-1brb6[data-full-view=true] .cc-1yy0g .cc-1m2mf .cc-157aw {
            margin-bottom: 50px !important;
        }

        /* Mobile + Chrome/iOS: prevent top blank space / bounce */
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overscroll-behavior: contain;
            overscroll-behavior-y: contain;
            -webkit-overflow-scrolling: touch;
            background-color: var(--bg-dark, #0d0d0d);
        }

        /* Navbar: no extra safe-area gap at top */
        .navbar.bg-black {
            padding-top: 0;
        }
    </style>

    @yield('css')
    @yield('head')

    {{-- Load wallet payment globally for logout wallet disconnect --}}
    @vite(['resources/js/wallet-payment.js', 'resources/css/toastify.css'])
</head>

<style>
    ins.adsbygoogle {
        display: none !important;
        /* puri tarah hide karne ke liye */
    }

    .btn-theme {
        background-color: var(--primary);
        color: var(--bg-dark);
        border: none;
        font-weight: 500;
        font-size: 0.75rem;
        /* smaller text */
        padding: 2px 8px;
        /* less padding */
        line-height: 1.2;
        /* tight height */
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .btn-theme:hover {
        background-color: #34a5e0;
        color: var(--text);
    }

    .btn-outline-theme {
        background: transparent;
        color: var(--primary);
        border: 1px solid var(--primary);
        font-weight: 500;
        font-size: 0.75rem;
        /* smaller text */
        padding: 2px 8px;
        line-height: 1.2;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .btn-outline-theme:hover {
        background-color: var(--primary);
        color: var(--bg-dark);
    }

    .avatar-wrapper {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        overflow: hidden;
        flex-shrink: 0;
        /* avatar resize na kare */
    }

    .avatar-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* Dropdown styling */
    .dropdown-menu {
        min-width: 160px;
        margin-top: 8px;
    }

    .dropdown-item {
        padding: 8px 16px;
        transition: background-color 0.2s;
    }

    .dropdown-item:hover {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    .dropdown-item.text-danger:hover {
        background-color: rgba(220, 53, 69, 0.2) !important;
    }

    /* Arrow indicator on avatar hover */
    .avatar-wrapper:hover {
        opacity: 0.8;
    }

    /* Notification Dropdown Styling */

    .dropdown-menu.notifications-menu {
        background: #111 !important;
        border: 1px solid #333 !important;
        border-radius: 8px !important;
        overflow: hidden;
    }

    /* Header */
    .notifications-header {
        background: #1f1f1f !important;
        color: #fff !important;
        padding: 10px 14px !important;
        font-weight: 600;
        font-size: 15px;
        border-bottom: 1px solid #333;
    }

    /* Notification Item */
    .notification-item {
        padding: 10px 14px !important;
        transition: background 0.25s ease-in-out;
    }

    .notification-item:hover {
        background: rgba(255, 255, 255, 0.06) !important;
    }

    /* Icon */
    .notification-icon {
        font-size: 18px !important;
        color: #f4c542 !important;
        /* gold tone */
    }

    /* Title */
    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #fff !important;
    }

    /* Message */
    .notification-message {
        font-size: 12px;
        color: #bbb !important;
        margin-top: 2px;
    }

    /* Time Text */
    .notification-time {
        font-size: 11px;
        color: #888 !important;
    }

    /* Delete Button */
    .delete-notification i {
        font-size: 13px;
        color: #ff5b5b !important;
    }

    .delete-notification:hover i {
        transform: scale(1.2);
        transition: 0.2s;
    }

    /* Clear All Button */
    #clear-all-notifications {
        border-radius: 6px !important;
        padding: 4px 12px !important;
        font-size: 12px;
    }

    /* Unread highlight */
    .notification-item.unread {
        background: rgba(52, 165, 224, 0.15) !important;
    }

    /* Scrollbar */
    .dropdown-menu::-webkit-scrollbar {
        width: 6px;
    }

    .dropdown-menu::-webkit-scrollbar-thumb {
        background: #444;
        border-radius: 10px;
    }
</style>

<body>

    <!-- Top Navbar -->
    <nav class="navbar navbar-dark bg-black sticky-top px-3">
        @php
            $avatar = Auth::user()->avatar;
            // Detect base64 avatar
            $isBase64 = $avatar && strlen($avatar) > 120 && !str_contains($avatar, 'uploads/users');

            // ✅ Only show star if user has GIFT but NO REAL (approved)
            $hasGiftInvestment = \App\Models\Investment::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
                ->exists();

            $hasRealInvestment = \App\Models\Investment::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['real'])
                ->exists();

            $showGiftStar = $hasGiftInvestment && !$hasRealInvestment;
        @endphp

        <div class="container-fluid d-flex flex-column flex-md-row align-items-stretch">

            <!-- 🔹 Improved Mobile Top Row -->
            <div class="d-flex w-100 align-items-center justify-content-between d-md-none py-1 gap-2">

                <!-- Sidebar toggle -->
                <button class="btn text-white p-0 flex-shrink-0" data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMenu">
                    <i class="bi bi-list fs-3"></i>
                </button>

                <!-- Center Username (truncate) -->
                <div class="flex-grow-1 text-center px-2" style="min-width:0;">
                    <span class="fw-bold text-white text-truncate d-block" style="font-size: 1rem;">
                        {{ Auth::user()->username }}

                        {{-- ✅ White Star for Gift-only users --}}
                        @if($showGiftStar)
                            <i class="bi bi-star-fill text-white ms-1" style="font-size:.85rem;"></i>
                        @endif
                    </span>
                </div>

                <!-- Right Side: Back to Admin + Notification + Avatar -->
                <div class="d-flex align-items-center gap-2 flex-shrink-0">

                    @if (app('request')->session()->get('back_to_admin'))
                        <a href="{{ route('user.login.admin') }}" class="btn btn-sm btn-danger px-2 py-1"
                            style="white-space:nowrap; font-size:.75rem; line-height:1;">
                            Back To Admin
                        </a>
                    @endif

                    <!-- Notification Bell -->
                    <i class="bi bi-bell-fill fs-5 text-light"></i>

                    <!-- Profile Avatar -->
                    <div class="avatar-wrapper" style="width:32px; height:32px;">
                        @if ($isBase64)
                            <img src="data:image/jpeg;base64,{{ $avatar }}" class="rounded-circle avatar-img"
                                style="width:32px; height:32px; object-fit:cover; border:2px solid #444;">
                        @elseif($avatar && file_exists(public_path($avatar)))
                            <img src="{{ asset($avatar) }}" class="rounded-circle avatar-img"
                                style="width:32px; height:32px; object-fit:cover; border:2px solid #444;">
                        @else
                            <img src="{{ asset('uploads/users/default.png') }}" class="rounded-circle avatar-img"
                                style="width:32px; height:32px; object-fit:cover; border:2px solid #444;">
                        @endif
                    </div>

                </div>

            </div>

            <!-- 🔹 Desktop Layout -->
            <div class="d-none d-md-flex flex-grow-1 align-items-center">
                <!-- Sidebar toggle on lg -->
                <button class="btn text-white d-lg-none me-2" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
                    <i class="bi bi-list fs-3"></i>
                </button>

                <!-- Brand -->
                <span class="navbar-brand mb-0 h1 fw-bold text-white">Task & Earn</span>

                <!-- Username (Desktop) -->
                <span class="navbar-brand mb-0 h1 fw-bold text-white" style="margin-left:350px;">
                    {{ Auth::user()->username }}

                    {{-- ✅ White Star for Gift-only users --}}
                    @if($showGiftStar)
                        <i class="bi bi-star-fill text-white ms-1" style="font-size:.85rem;"></i>
                    @endif
                </span>

                <!-- Right Side -->
                <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3 ms-auto">

                    @if (app('request')->session()->get('back_to_admin'))
                        <a href="{{ route('user.login.admin') }}" class="btn btn-sm btn-danger">Back To Admin</a>
                    @endif

                    <!-- Search Input -->
                    <div class="input-group search-group d-none d-lg-flex" style="max-width:200px;">
                        <span class="input-group-text bg-dark border-0 text-light">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control bg-dark border-0 text-white search-input"
                            placeholder="Search..." />
                    </div>

                    <!-- Notification Bell Dropdown (Desktop & Mobile) -->
                    <div class="dropdown position-relative">
                        <a href="#" class="text-decoration-none position-relative" id="notificationDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-bell-fill fs-5 text-light"></i>
                            <!-- Unread Badge -->
                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="notification-badge" style="font-size: 0.65rem; display: none;">
                                0
                            </span>
                        </a>

                        <!-- Notification Dropdown Menu -->
                        <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary p-0 notifications-menu"
                            aria-labelledby="notificationDropdown"
                            style="width: 320px; max-height: 400px; overflow-y: auto;">

                            <!-- Header -->
                            <li class="notifications-header d-flex justify-content-between align-items-center">
                                <span class="fw-bold">Notifications</span>
                                <button class="btn btn-sm btn-link text-white p-0" id="mark-all-read"
                                    style="font-size: 0.75rem;">
                                    Mark all read
                                </button>
                            </li>

                            <!-- Notifications List -->
                            <div id="notifications-list">
                                <!-- Notifications will be loaded here via AJAX -->
                                <li class="text-center text-white py-4">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                    <p class="mb-0 mt-2 small">Loading notifications...</p>
                                </li>
                            </div>

                            <!-- Footer -->
                            <li class="dropdown-divider border-secondary m-0"></li>
                            <li class="text-center py-2">
                                <button class="btn btn-sm btn-outline-danger" id="clear-all-notifications">
                                    Clear All
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Notification Item Template (Hidden) -->
                    <template id="notification-template">
                        <li class="notification-item border-bottom border-secondary" data-id="">
                            <a href="#" class="dropdown-item text-white py-2 px-3 notification-link"
                                style="white-space: normal;">
                                <div class="d-flex align-items-start">
                                    <i class="notification-icon me-2 mt-1"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-1 fw-bold small notification-title"></p>
                                        <p class="mb-1 small text-muted notification-message"></p>
                                        <small class="text-muted notification-time"></small>
                                    </div>
                                    <button class="btn btn-sm btn-link text-danger p-0 ms-2 delete-notification"
                                        style="font-size: 0.75rem;">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </a>
                        </li>
                    </template>

                    <!-- Empty State Template -->
                    <template id="no-notifications-template">
                        <li class="text-center text-white py-4">
                            <i class="bi bi-bell-slash fs-1 text-muted"></i>
                            <p class="mb-0 mt-2">No notifications yet</p>
                        </li>
                    </template>

                    <script>
                        const csrf = "{{ csrf_token() }}";
                        document.addEventListener("DOMContentLoaded", function () {

                            loadNotifications();

                            function loadNotifications() {
                                fetch("/notifications")
                                    .then(res => res.json())
                                    .then(data => {
                                        const list = document.getElementById("notifications-list");
                                        const badge = document.getElementById("notification-badge");
                                        list.innerHTML = "";

                                        if (data.unread > 0) {
                                            badge.style.display = "block";
                                            badge.innerText = data.unread;
                                        } else {
                                            badge.style.display = "none";
                                        }

                                        if (data.notifications.length === 0) {
                                            const template = document.getElementById("no-notifications-template").content
                                                .cloneNode(true);
                                            list.appendChild(template);
                                            return;
                                        }

                                        data.notifications.forEach(n => {
                                            const temp = document.getElementById("notification-template").content
                                                .cloneNode(true);

                                            temp.querySelector(".notification-item").dataset.id = n.id;
                                            temp.querySelector(".notification-title").innerText = n.title;
                                            temp.querySelector(".notification-message").innerText = n.message;
                                            temp.querySelector(".notification-icon").className =
                                                `bi ${n.icon} text-warning`;
                                            temp.querySelector(".notification-time").innerText = timeAgo(n.created_at);

                                            list.appendChild(temp);
                                        });
                                    });
                            }

                            // Mark all read
                            document.getElementById("mark-all-read").addEventListener("click", function () {
                                fetch("/notifications/mark-all-read", {
                                    method: "POST",
                                    headers: {
                                        "X-CSRF-TOKEN": csrf
                                    }
                                })
                                    .then(() => loadNotifications());
                            });

                            // Delete a single notification
                            document.addEventListener("click", function (e) {
                                if (e.target.closest(".delete-notification")) {
                                    let id = e.target.closest(".notification-item").dataset.id;

                                    fetch(`/notifications/${id}`, {
                                        method: "DELETE",
                                        headers: {
                                            "X-CSRF-TOKEN": csrf
                                        }
                                    }).then(() => loadNotifications());
                                }
                            });

                            // Clear all
                            document.getElementById("clear-all-notifications").addEventListener("click", function () {
                                fetch(`/notifications`, {
                                    method: "DELETE",
                                    headers: {
                                        "X-CSRF-TOKEN": csrf
                                    }
                                }).then(() => loadNotifications());
                            });

                            // Time Ago Function
                            function timeAgo(dateStr) {
                                const date = new Date(dateStr);
                                const seconds = Math.floor((new Date() - date) / 1000);

                                let interval = seconds / 3600;
                                if (interval > 1) return Math.floor(interval) + " hours ago";

                                interval = seconds / 60;
                                if (interval > 1) return Math.floor(interval) + " minutes ago";

                                return "Just now";
                            }
                        });
                    </script>

                    <!-- Desktop Avatar (image only) -->
                    <div class="dropdown ms-1">
                        <a href="#" class="d-flex align-items-center gap-1" id="avatarDropdown"
                            data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                            <div class="avatar-wrapper">
                                @if ($isBase64)
                                    <img src="data:image/jpeg;base64,{{ $avatar }}" class="rounded-circle avatar-img"
                                        style="width:36px; height:36px; object-fit:cover; border:2px solid #666;"
                                        alt="Avatar">
                                @elseif($avatar && file_exists(public_path($avatar)))
                                    <img src="{{ asset($avatar) }}" class="rounded-circle avatar-img"
                                        style="width:36px; height:36px; object-fit:cover; border:2px solid #666;"
                                        alt="Avatar">
                                @else
                                    <img src="{{ asset('uploads/users/default.png') }}" class="rounded-circle avatar-img"
                                        style="width:36px; height:36px; object-fit:cover; border:2px solid #666;"
                                        alt="Default Avatar">
                                @endif
                            </div>
                            <i class="bi bi-chevron-down text-white" style="font-size: 12px;"></i>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary"
                            aria-labelledby="avatarDropdown">
                            <li>
                                <a class="dropdown-item text-white d-flex align-items-center"
                                    href="{{ route('user.profile') }}">
                                    <i class="bi bi-gear-fill me-2"></i> Settings
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider border-secondary">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" id="logoutFormDesktop">
                                    @csrf
                                    <a href="#" class="dropdown-item text-danger d-flex align-items-center"
                                        onclick="event.preventDefault(); handleLogout('logoutFormDesktop');">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>
        </div>
    </nav>


    <!-- Sidebar Offcanvas (Mobile) -->
    <div class="offcanvas offcanvas-start bg-black text-white" tabindex="-1" id="sidebarMenu">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title logo">Task & Earn</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="menu-links d-flex flex-column">
                <a href="{{ route('user.dashboard') }}" class="nav-link text-white py-2 ps-4 active"><i
                        class="bi bi-house-door-fill me-2"></i>Dashboard</a>
                <a href="{{ route('user.investment') }}" class="nav-link text-white py-2 ps-4"><i
                        class="bi bi-currency-dollar me-2"></i>Investments</a>
                {{-- <a href="{{ route('user.deposits') }}" class="nav-link text-white py-2 ps-4"><i
                        class="bi bi-star-fill me-2"></i>
                    Card
                    Purchase</a> --}}
                <a href="{{ route('user.withdrawals') }}" class="nav-link text-white py-2 ps-4"> <i
                        class="bi bi-wallet2 me-2"></i>
                    Withdrawals</a>
                <a href="{{ route('user.cards') }}" class="nav-link text-white py-2 ps-4"> <i
                        class="bi bi-arrow-up-circle-fill me-2"></i>Purchase
                    Card</a>
                <a href="{{ route('user.referrals') }}" class="nav-link text-white py-2 ps-4"> <i
                        class="bi bi-person-fill me-2"></i>Referrals</a>
                {{-- <a href="{{ route('user.wallet') }}" class="nav-link text-white py-2 ps-4"><i
                        class="bi bi-wallet-fill me-2"></i>P2P
                    Wallet</a> --}}
                <a href="{{ route('user.profile') }}" class="nav-link text-white py-2 ps-4"><i
                        class="bi bi-gear-fill me-2"></i>
                    Setting</a>
                <hr class="text-secondary my-2" />
                <form method="POST" action="{{ route('logout') }}" id="logoutFormMobile">
                    @csrf
                    <a href="#" class="d-flex align-items-center text-danger menu-item"
                        onclick="event.preventDefault(); handleLogout('logoutFormMobile');">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Layout -->
    <div class="container-fluid">
        <div class="row">

            <!-- Sidebar (Desktop) -->
            <div class="col-lg-2 col-md-3 d-none d-md-block sidebar bg-dark text-white p-3" style="height: 100vh;">

                {{-- Profile Section (Image + Greeting + Name) --}}

                <div class="d-flex align-items-center mb-3">
                    @php
                        $avatar = Auth::user()->avatar;
                        // Base64 detect: long string and not a file path
                        $isBase64 = $avatar && strlen($avatar) > 100 && !str_contains($avatar, 'uploads/users');
                    @endphp

                    <div class="avatar me-2"
                        style="width:40px; height:40px; border-radius:50%; overflow:hidden; border:2px solid #666;">

                        @if ($isBase64)
                            {{-- Base64 avatar from DB --}}
                            <img src="data:image/jpeg;base64,{{ $avatar }}" alt="User Avatar" class="w-100 h-100"
                                style="object-fit:cover;">
                        @elseif($avatar && $avatar !== 'uploads/users/default.png')
                            {{-- Old path-style avatar --}}
                            <img src="{{ asset($avatar) }}" alt="User Avatar" class="w-100 h-100" style="object-fit:cover;">
                        @else
                            {{-- Default avatar --}}
                            <img src="{{ asset('uploads/users/default.png') }}" alt="User Avatar" class="w-100 h-100"
                                style="object-fit:cover;">
                        @endif

                    </div>

                    <div>
                        <p class="mb-0 small text-white">{{ greetings() }}</p>
                        {{-- Yahan ab USER ID show hogi --}}
                        <h6 class="fw-bold text-white mb-0"> {{ Auth::user()->name }}</h6>
                    </div>
                </div>


                {{-- Divider Line --}}
                <hr class="text-secondary" />

                {{-- MAIN MENU --}}
                <a href="{{ route('user.dashboard') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="dashboard">
                    <i class="bi bi-house-door-fill me-2"></i> Dashboard
                </a>
                <a href="{{ route('user.investment') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="investments">
                    <i class="bi bi-currency-dollar me-2"></i> Investments
                </a>
                {{-- <a href="{{ route('user.deposits') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="card-purchase">
                    <i class="bi bi-star-fill me-2"></i> Card Purchase
                </a> --}}
                <a href="{{ route('user.withdrawals') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="withdrawals">
                    <i class="bi bi-wallet2 me-2"></i> Withdrawals
                </a>
                <a href="{{ route('user.cards') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="upgrade-card">
                    <i class="bi bi-arrow-up-circle-fill me-2"></i> Purchase Card
                </a>
                <a href="{{ route('user.referrals') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="referrals">
                    <i class="bi bi-person-fill me-2"></i> Referrals
                </a>
                {{-- <a href="{{ route('user.wallet') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="p2p-wallet">
                    <i class="bi bi-wallet-fill me-2"></i> P2P Wallet
                </a> --}}
                <a href="{{ route('user.profile') }}" class="d-flex align-items-center mb-3 text-white menu-item"
                    id="p2p-wallet">
                    <i class="bi bi-gear-fill me-2"></i> Settings
                </a>

                <hr class="text-secondary" />

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="#" class="d-flex align-items-center text-danger menu-item"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                    </a>
                </form>

            </div>


            @yield('content')

        </div>

        <!-- ====== Scripts ====== -->
        <script src="{{ asset('user/js/jquery.min.js') }}"></script>
        <script src="{{ asset('user/js/bootstrap.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
        <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Custom / Extra JS -->
        <script src="{{ asset('user/js/main.js') }}"></script>
        <script src="{{ asset('user/js/multiple-modal.js') }}"></script>
        <script src="{{ asset('admin/assets/js/toastr.min.js') }}"></script>
        <script src="{{ asset('admin/assets/js/ext-component-toastr.js') }}"></script>
        <script src="{{ asset('user/js/iframe_api.js') }}"></script>
        <script src='https://www.google.com/recaptcha/api.js'></script>
        <!-- Notification JS -->
        <script src="{{ asset('user/js/notifications.js') }}"></script>

        <!-- FB Pixel -->
        <script>
            ! function (f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function () {
                    n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '481519961682276');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
                src="https://www.facebook.com/tr?id=481519961682276&ev=PageView&noscript=1" /></noscript>

        <!-- Toastr Flash Messages -->
        <script>
            @if (session('message'))
                toastr.success("{{ session('message') }}");
            @elseif (session('error'))
                toastr.error("{{ session('error') }}");
            @endif

            $('.datatable').dataTable({
                "order": [
                    [0, "desc"]
                ],
                "pageLength": 25
            });
        </script>

        <!-- Crisp Chat -->
        <script type="text/javascript">
            window.$crisp = [];
            window.CRISP_WEBSITE_ID = "2d2c2209-5d57-4994-920e-c4fe25a7dcdd";
            (function () {
                d = document;
                s = d.createElement("script");
                s.src = "https://client.crisp.chat/l.js";
                s.async = 1;
                d.getElementsByTagName("head")[0].appendChild(s);
            })();
        </script>

        <!-- Adsense -->
        <script async
            src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-4974153424799304"
            crossorigin="anonymous"></script>
        <ins class="adsbygoogle" style="display:block" data-ad-format="autorelaxed"
            data-ad-client="ca-pub-4974153424799304" data-ad-slot="9082528888"></ins>
        <script>
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>

        <script>
            // Handle logout with wallet disconnection
            async function handleLogout(formId) {
                // Disconnect wallet if connected
                if (window.walletPayment && typeof window.walletPayment.disconnect === 'function') {
                    try {
                        console.log('🔌 Disconnecting wallet...');
                        await window.walletPayment.disconnect();
                        console.log('✅ Wallet disconnected successfully');
                    } catch (error) {
                        console.error('⚠️ Wallet disconnect error:', error);
                        // Continue with logout even if disconnect fails
                    }
                }

                // Similarly for investment wallet payment instance
                if (window.investmentWalletPayment && typeof window.investmentWalletPayment.disconnect === 'function') {
                    try {
                        await window.investmentWalletPayment.disconnect();
                    } catch (error) {
                        console.error('⚠️ Investment wallet disconnect error:', error);
                    }
                }

                // Submit logout form
                document.getElementById(formId).submit();
            }
        </script>

        @yield('js')

</body>

</html>