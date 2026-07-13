<!DOCTYPE html>
<html lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ setting()['title_name'] ?? '' }}</title>

    {{-- Favicons --}}
    <link rel="apple-touch-icon" sizes="180x180"
        href="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['favicon'] ?? '' }}">
    <link rel="icon" type="image/png" sizes="32x32"
        href="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['favicon'] ?? '' }}">
    <link rel="manifest" href="{{ asset('admin/assets/img/favicons/manifest.json') }}">

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap"
        rel="stylesheet">

    {{-- Bootstrap CSS (only once) --}}
    <link href="{{ asset('admin/vendors/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- ====== Bootstrap / Icons ====== -->
    <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Icons --}}
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css"> {{-- Unicons for sidebar --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Plugins CSS --}}
    <link href="//cdn.datatables.net/2.1.0/css/dataTables.dataTables.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/toastr.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/assets/css/ext-component-sweet-alerts.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/dropify/css/dropify.min.css') }}">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('user/css/main.css') }}">
    <style>
        :root {
            --bg-dark: #0d0d0d;
            /* Keep dark background */
            --surface-dark: #1a1a1a;
            /* Keep surface dark */
            --primary: #017dc7;
            /* Blue */
            --secondary: #62BC40;
            /* Green */
            --text: #f5f5f5;
            /* Text color */
        }

        body {
            overflow-x: hidden;
            /* disable horizontal scroll */
            background: var(--bg-dark);
            color: var(--text);
        }

        /* Sidebar links */
        .sidebar a {
            color: #aaa;
            padding: 10px 20px;
            display: block;
            text-decoration: none;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar a:hover {
            background: #1a1a1a;
            color: var(--primary);
            /* Use blue on hover */
            border-left: 3px solid var(--primary);
            /* Blue border */
        }

        .sidebar a.active {
            background: #1a1a1a;
            color: var(--secondary);
            /* Use green for active */
            border-left: 3px solid var(--secondary);
            /* Green border */
        }

        /* Mobile sidebar links */
        #mobileSidebar a {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #e0e0e0;
            /* Light gray text */
            text-decoration: none;
            /* Remove underline */
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 6px;
            transition: all 0.2s ease;
        }

        #mobileSidebar a:hover {
            background: rgba(63, 182, 244, 0.15);
            /* Blue hover */
            color: var(--primary);
            /* Blue color on hover */
        }

        #mobileSidebar a.active {
            background: rgba(98, 188, 64, 0.2);
            /* Green active */
            color: var(--secondary);
            /* Green text */
            font-weight: 600;
        }

        /* Dropdown menu */
        .user-dropdown {
            background: var(--surface-dark) !important;
            border-radius: 12px;
            min-width: 240px;
            overflow: hidden;
        }

        .user-dropdown li {
            color: var(--text);
        }

        .user-dropdown .dropdown-item {
            background: transparent;
            color: var(--text);
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.2s ease-in-out;
        }

        .user-dropdown .dropdown-item:hover {
            background: rgba(0, 124, 199, 0.1);
            /* Light blue hover */
            color: var(--primary);
            /* Blue hover color */
        }

        /* Footer links hover */
        .user-dropdown .hover-primary:hover {
            color: var(--secondary) !important;
            /* Green for footer links */
        }
    </style>

    @yield('css')
</head>



<body>
    {{-- Top Navbar --}}
    <nav class="navbar navbar-dark bg-dark sticky-top px-3 shadow-sm">
        <div class="container-fluid">

            {{-- Sidebar Toggle (Mobile) --}}
            <button class="btn text-white d-lg-none me-2" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">
                <i class="uil uil-list-ul fs-4"></i>
            </button>

            {{-- Logo / Brand --}}
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset(setting()['logo'] ?? '') }}" alt="logo" width="70" class="me-2">

            </a>

            {{-- Right Side (User Info + Dropdown) --}}
            <div class="d-flex align-items-center ms-auto">
                <span class="me-3 text-white d-none d-md-inline">
                    {{ greetings() }}, <b>{{ Auth::user()->name }}</b>
                </span>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-white dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="{{ asset(setting()['logo'] ?? '') }}" width="36" height="36" class="">
                    </a>

                    <ul class="dropdown-menu dropdown-menu-end user-dropdown shadow-lg border-0 p-2">
                        {{-- User Profile --}}
                        <li class="text-center py-3 border-bottom border-secondary">
                            <img src="{{ asset(setting()['logo'] ?? '') }}" width="70" height="70"
                                class="">
                            <h6 class="mb-0 text-white">{{ Auth::user()->name }}</h6>
                            <small class="text-white">{{ Auth::user()->email }}</small>
                        </li>

                        {{-- Logout --}}
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="dropdown-item text-danger fw-semibold d-flex align-items-center gap-2 mt-2">
                                    <i class="uil uil-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>

                        {{-- Footer Links --}}
                        <li class="border-top border-secondary mt-2 pt-2 text-center small">
                            <a href="#!" class="text-white text-decoration-none me-2 hover-primary">Privacy</a> •
                            <a href="#!" class="text-white text-decoration-none mx-2 hover-primary">Terms</a> •
                            <a href="#!" class="text-white text-decoration-none ms-2 hover-primary">Cookies</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>


    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <div class="col-lg-2 col-md-3 d-none d-md-block sidebar">
                <br>
                <a href="{{ route('admin.dashboard') }}"
                    class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="uil uil-apps"></i> Dashboard
                </a>
                <hr class="text-secondary" />


                <a href="{{ route('admin.users') }}"
                    class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                    <i class="uil uil-users-alt"></i> Users
                </a>

                <a href="{{ route('admin.tasks') }}"
                    class="{{ request()->routeIs('admin.tasks') ? 'active' : '' }}">
                    <i class="uil uil-file-alt"></i> Manage Tasks
                </a>

                <a href="{{ route('admin.pending.deposits') }}"
                    class="{{ request()->routeIs('admin.pending.deposits') ? 'active' : '' }}">
                    <i class="uil uil-dollar-sign-alt"></i> Deposits
                </a>

                <a href="{{ route('admin.pending.investments') }}"
                    class="{{ request()->routeIs('admin.pending.investments') ? 'active' : '' }}">
                    <i class="uil uil-chart-growth"></i> Investments
                </a>
                <a href="{{ route('admin.pending.spins') }}"
                    class="{{ request()->routeIs('admin.pending.spins') ? 'active' : '' }}"><i
                        class="uil uil-spinner-alt"></i> Spins</a>
                <a href="{{ route('admin.withdraw') }}"
                    class="{{ request()->routeIs('admin.withdraw') ? 'active' : '' }}"><i class="uil uil-wallet"></i>
                    Withdrawals</a>
                <a href="{{ route('admin.promos') }}"
                    class="{{ request()->routeIs('admin.promos') || request()->routeIs('admin.withdraw.promo.winners') ? 'active' : '' }}"><i class="uil uil-megaphone"></i>
                    Promos</a>
                <a href="{{ route('admin.kyc') }}" class="{{ request()->routeIs('admin.kyc') ? 'active' : '' }}"><i
                        class="bi bi-badge-ad-fill me-2"></i> KYC</a>
                <a href="{{ route('admin.pending.cards') }}"
                    class="{{ request()->routeIs('admin.pending.cards') ? 'active' : '' }}"><i
                        class="uil uil-credit-card"></i> Cards</a>
                <a href="{{ route('admin.merchant') }}"
                    class="{{ request()->routeIs('admin.merchant') ? 'active' : '' }}"><i class="uil uil-store"></i>
                    Merchants</a>
                <a href="{{ route('admin.gift.cards') }}"
                    class="{{ request()->routeIs('admin.gift.cards') ? 'active' : '' }}"><i class="uil uil-gift"></i>
                    Gift Cards</a>
                <a href="{{ route('admin.reports') }}"
                    class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}"><i
                        class="uil uil-chart-line"></i> Reports</a>
                <a href="{{ route('admin.task.verification') }}"
                    class="{{ request()->routeIs('admin.task.verification') ? 'active' : '' }}"><i
                        class="uil uil-check-circle"></i> Task
                    Verification</a>
                <a href="{{ route('admin.pioneer.achiever') }}"
                    class="{{ request()->routeIs('admin.pioneer.achiever') ? 'active' : '' }}"><i
                        class="uil uil-trophy"></i> Pioneer Achievers</a>
                <a href="{{ route('admin.role') }}"
                    class="{{ request()->routeIs('admin.role') ? 'active' : '' }}"><i
                        class="uil uil-layer-group"></i> Roles & Permissions</a>
                <a href="{{ route('admin.setting') }}"
                    class="{{ request()->routeIs('admin.setting') ? 'active' : '' }}"><i class="uil uil-cog"></i>
                    Settings</a>
            </div>

            {{-- Main Content --}}
            <div class="col-lg-10 col-md-9 main-content">
                @yield('content')
            </div>
        </div>
    </div>

    {{-- Mobile Sidebar --}}
    <div class="offcanvas offcanvas-start bg-dark text-white" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Admin Panel</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <a href="{{ route('admin.dashboard') }}"
                class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="uil uil-apps"></i> Dashboard
            </a>

            <hr class="text-secondary" />

            <a href="{{ route('admin.users') }}" class="{{ request()->routeIs('admin.users') ? 'active' : '' }}">
                <i class="uil uil-users-alt"></i> Users
            </a>

            <a href="{{ route('admin.tasks') }}" class="{{ request()->routeIs('admin.tasks') ? 'active' : '' }}">
                <i class="uil uil-file-alt"></i> Manage Tasks
            </a>

            <a href="{{ route('admin.pending.deposits') }}"
                class="{{ request()->routeIs('admin.pending.deposits') ? 'active' : '' }}">
                <i class="uil uil-dollar-sign-alt"></i> Deposits
            </a>

            <a href="{{ route('admin.pending.investments') }}"
                class="{{ request()->routeIs('admin.pending.investments') ? 'active' : '' }}">
                <i class="uil uil-chart-growth"></i> Investments
            </a>

            <a href="{{ route('admin.pending.spins') }}"
                class="{{ request()->routeIs('admin.pending.spins') ? 'active' : '' }}">
                <i class="uil uil-spinner-alt"></i> Spins
            </a>

            <a href="{{ route('admin.withdraw') }}"
                class="{{ request()->routeIs('admin.withdraw') ? 'active' : '' }}">
                <i class="uil uil-wallet"></i> Withdrawals
            </a>
            <a href="{{ route('admin.promos') }}"
                class="{{ request()->routeIs('admin.promos') || request()->routeIs('admin.withdraw.promo.winners') ? 'active' : '' }}">
                <i class="uil uil-megaphone"></i> Promos
            </a>

             <a href="{{ route('admin.kyc') }}" 
                class="{{ request()->routeIs('admin.kyc') ? 'active' : '' }}">
                 <i class="bi bi-badge-ad-fill me-2"></i> KYC
            </a>

            <a href="{{ route('admin.pending.cards') }}"
                class="{{ request()->routeIs('admin.pending.cards') ? 'active' : '' }}">
                <i class="uil uil-credit-card"></i> Cards
            </a>

            <a href="{{ route('admin.merchant') }}"
                class="{{ request()->routeIs('admin.merchant') ? 'active' : '' }}">
                <i class="uil uil-store"></i> Merchants
            </a>

            <a href="{{ route('admin.gift.cards') }}"
                class="{{ request()->routeIs('admin.gift.cards') ? 'active' : '' }}">
                <i class="uil uil-gift"></i> Gift Cards
            </a>

            <a href="{{ route('admin.reports') }}"
                class="{{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                <i class="uil uil-chart-line"></i> Reports
            </a>

            <a href="{{ route('admin.task.verification') }}"
                class="{{ request()->routeIs('admin.task.verification') ? 'active' : '' }}">
                <i class="uil uil-check-circle"></i> Task Verification
            </a>

            <a href="{{ route('admin.pioneer.achiever') }}"
                class="{{ request()->routeIs('admin.pioneer.achiever') ? 'active' : '' }}">
                <i class="uil uil-trophy"></i> Pioneer Achievers
            </a>

            <a href="{{ route('admin.role') }}" class="{{ request()->routeIs('admin.role') ? 'active' : '' }}">
                <i class="uil uil-layer-group"></i> Roles & Permissions
            </a>

            <a href="{{ route('admin.setting') }}"
                class="{{ request()->routeIs('admin.setting') ? 'active' : '' }}">
                <i class="uil uil-cog"></i> Settings
            </a>
        </div>
    </div>


    {{-- Scripts --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <script src="//cdn.datatables.net/2.1.0/js/dataTables.min.js"></script>
    <script src="{{ asset('admin/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/toastr.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/sweetalert2.all.min.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script> --}}

    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="{{ asset('admin/vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/anchorjs/anchor.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/is/is.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/fontawesome/all.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/lodash/lodash.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/list.js/list.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/feather-icons/feather.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/dayjs/dayjs.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/echarts/echarts.min.js') }}"></script>
    <script src="{{ asset('admin/vendors/choices/choices.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/phoenix.js') }}"></script>
    <script src="{{ asset('admin/assets/js/crm-dashboard.js') }}"></script>

    <script src="//cdn.datatables.net/2.1.0/js/dataTables.min.js"></script>
    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script src="{{ asset('admin/vendors/tinymce/tinymce.min.js') }}"></script>
    <script src="{{ asset('admin/dropify/js/dropify.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/toastr.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/ext-component-toastr.js') }}"></script>
    <script src="{{ asset('admin/assets/js/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/assets/js/ext-component-sweet-alerts.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/28.0.0/classic/ckeditor.js"></script>

    <script>
        function confirmation(e) {
            e.preventDefault();

            var url = e.currentTarget.getAttribute('href')

            Swal.fire({
                icon: 'warning',
                title: 'Are you sure?',
                text: 'This action cannot be undone!',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes!'
            }).then((result) => {
                if (result.value) {
                    window.location.href = url;
                }
            })
        }
    </script>
    <script>
        @if (session('message'))
            toastr.success("{{ session('message') }}");
        @elseif (session('error'))
            toastr.error("{{ session('error') }}");
        @endif
        $('.dropify').dropify();
        $('.datatable').dataTable({
            "order": [
                [0, "desc"]
            ],
            "pageLength": 25
        });

        $('.datatable2').dataTable({
            "order": [
                [0, "asc"]
            ],
            "pageLength": 25
        });
    </script>
    <script>
        $(document).ready(function() {
            ClassicEditor
                .create(document.querySelector('.description'))
                .then(editor => {
                    descriptionEditor = editor;
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>

    @yield('js')
</body>

</html>
