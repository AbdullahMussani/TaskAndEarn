@extends('layouts.user')
@section('content')

    <style>
        /* Table */
        .kyc-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .kyc-table th,
        .kyc-table td {
            padding: 12px 16px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            vertical-align: middle;
        }

        .kyc-table th {
            width: 35%;
            font-weight: 600;
            color: #aaa;
            text-align: left;
        }

        .kyc-table td {
            color: var(--text);
        }

        /* Form Elements */
        .form-control,
        .form-select {
            background: #111;
            border: 1px solid #2a2a2a;
            color: var(--text);
            border-radius: 8px;
            padding: 10px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(63, 182, 244, 0.25);
            outline: none;
        }

        /* Buttons */
        .btn-submit {
            background: var(--primary);
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            color: #fff;
            transition: 0.2s;
        }

        .btn-submit:hover {
            background: #34a2d9;
        }

        .form-label {
            color: #bbb;
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
        }

        .custom-input {
            background: #1c1c1c !important;
            border: 1px solid #333 !important;
            border-radius: 8px !important;
            color: #fff !important;
            padding: 10px 12px !important;
        }

        .custom-input:focus {
            border-color: #2D8CFF !important;
            box-shadow: -6px 0 26px rgba(0, 0, 0, .55) !important;
        }

        .file-input {
            padding: 8px !important;
            cursor: pointer;
        }

        .btn-submit {
            background: #2D8CFF;
            color: #000;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px 20px;
            border: none;
        }

        .btn-submit:hover {
            background: #2D8CFF;
        }

        .wcard {
            background: #111;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 15px;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
            text-align: center;
        }

        .wcard.active {
            border: 2px solid #2D8CFF;
            box-shadow: -6px 0 26px rgba(0, 0, 0, .55);
        }

        .wallet-btn {
            margin-top: 10px;
        }
    </style>
    <div class="col-lg-10 col-md-9 px-4 py-4">

        <h5 class="te-page-title mb-3">Settings</h5>

        <!-- Tabs -->
        <ul class="set-tabs nav" id="settingsTabs">
            <li class="nav-item"><a class="nav-link active" data-pane="paneAccount"><i
                        class="bi bi-person-fill me-2"></i>Account</a></li>
            <li class="nav-item"><a class="nav-link" data-pane="paneSecurity"><i
                        class="bi bi-shield-lock-fill me-2"></i>Security</a></li>
            <li class="nav-item"><a class="nav-link" data-pane="paneWallet"><i class="bi bi-wallet2 me-2"></i>Wallet</a>
            </li>
            <li class="nav-item"><a class="nav-link" data-pane="paneKyc"><i class="bi bi-badge-ad-fill me-2"></i>KYC</a>
            </li>
        </ul>

        <!-- ACCOUNT -->
        <div class="set-panel tab-pane" id="paneAccount">
            <div class="set-title mb-3">Profile Details</div>

            <!-- Avatar Upload -->
            <div class="d-flex align-items-center gap-3 flex-wrap mb-3">
                @php
                    $avatar = Auth::user()->avatar;
                    // Assume Base64 if string is long and not a file path
                    $isBase64 = $avatar && strlen($avatar) > 100 && !str_contains($avatar, 'uploads/users');
                @endphp

                @if ($isBase64)
                    {{-- Base64 avatar from DB --}}
                    <img src="data:image/jpeg;base64,{{ $avatar }}" class="rounded-3 set-avatar" alt="avatar">
                @elseif($avatar && $avatar !== 'uploads/users/default.png')
                    {{-- Old style path stored in DB (uploads/users/...) --}}
                    <img src="{{ asset($avatar) }}" class="rounded-3 set-avatar" alt="avatar">
                @else
                    {{-- Default avatar --}}
                    <img src="{{ asset('uploads/users/default.png') }}" class="rounded-3 set-avatar" alt="default avatar">
                @endif

                <form id="profile-picture-form" action="{{ route('user.avatar.update') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <label class="btn set-btn-upload mb-0">
                        Upload new photo
                        <input type="file" name="avatar" id="profile-picture-input" hidden accept="image/*">
                    </label>
                </form>
            </div>


            <!-- Profile Update (sirf name update hota hai) -->
            <form action="{{ route('user.profile') }}" method="get">
                @csrf
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="set-label">Name</label>
                        <input class="form-control set-input" name="name" value="{{ Auth::user()->name }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="set-label">User Name</label>
                        <input class="form-control set-input" readonly value="{{ Auth::user()->username }}">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="set-label">Email</label>
                        <input class="form-control set-input" readonly value="{{ Auth::user()->email }}">
                    </div>
                    <div class="col-12 mt-2">
                        <button class="btn set-btn-update px-4">Update</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- SECURITY -->
        <div class="set-panel tab-pane d-none" id="paneSecurity">
            <div class="set-title mb-3">Security</div>
            <form action="{{ route('user.change.password') }}" method="post">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="set-label">Current Password</label>
                        <input type="password" name="old_password" class="form-control set-input">
                        <x-input-error :messages="$errors->get('old_password')" class="mt-2 text-danger" />
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="set-label">New Password</label>
                        <input type="password" name="password" class="form-control set-input">
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-danger" />
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="set-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control set-input">
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-danger" />
                    </div>
                    <div class="col-12 mt-2">
                        <button class="btn set-btn-update px-4">Update</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- WALLET -->
        <div class="set-panel tab-pane d-none" id="paneWallet">
            <div class="set-title mb-2">Wallet</div>
            <p class="text-white-50 mb-3">Connect your payout methods here.</p>
            <a href="{{ route('user.account') }}" class="btn btn-primary">Manage Accounts</a>
        </div>

        {{-- KYC --}}


        <div class="main-section kyc-form set-panel tab-pane d-none" id="paneKyc">

            <style>
                /* Dark theme overrides */
                .kyc-table {
                    width: 100%;
                    border-collapse: collapse;
                    background: var(--surface-dark);
                    color: var(--text);
                    border-radius: 8px;
                    overflow: hidden;
                }

                .kyc-table th,
                .kyc-table td {
                    padding: 12px 16px;
                    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
                }

                .kyc-table th {
                    width: 35%;
                    font-weight: 600;
                    background: #111;
                    color: #bbb;
                }

                .kyc-table td {
                    color: #eee;
                }

                .btn-submit {
                    background: var(--primary);
                    color: #fff;
                    border: none;
                    padding: 10px 18px;
                    border-radius: 6px;
                    transition: 0.2s;
                }

                .btn-submit:hover {
                    opacity: 0.9;
                }

                .form-control,
                .form-select {
                    background: #111;
                    border: 1px solid #2a2a2a;
                    color: #eee;
                    border-radius: 6px;
                }

                .form-control:focus,
                .form-select:focus {
                    border-color: var(--primary);
                    box-shadow: 0 0 0 2px rgba(63, 182, 244, 0.25);
                }
            </style>

            <!-- ✅ PENDING / APPROVED DETAILS -->
            @if (isset($userkyc) && in_array($userkyc->status, ['pending', 'approved']))
                <h5 class="mb-3 text-light">KYC Details</h5>
                <table class="kyc-table">
                    <tbody>
                        <tr>
                            <th>Full Name</th>
                            <td>{{ $userkyc->full_name }}</td>
                        </tr>
                        <tr>
                            <th>Identity Type</th>
                            <td>{{ ucwords(str_replace('_', ' ', $userkyc->identity_type)) }}</td>
                        </tr>
                        <tr>
                            <th>Identity Number</th>
                            <td>{{ $userkyc->identity_number }}</td>
                        </tr>
                        <tr>
                            <th>WhatsApp Number</th>
                            <td>{{ $userkyc->phone_number ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Phone Number</th>
                            <td>{{ $user->phone_number ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Country</th>
                            <td>{{ $userkyc->country ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>City</th>
                            <td>{{ $userkyc->city ?? '' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($userkyc->status === 'approved')
                                    <span class="badge bg-success">Approved</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- ❌ CANCELLED (FORM AGAIN) -->
            @elseif(isset($userkyc) && $userkyc->status == 'cancel')
                <span class="badge bg-danger">Your KYC Cancelled! Reason: {{ $userkyc->remarks ?? '' }}</span>

                <h5 class="mt-4 text-light">Re-Submit KYC</h5>
                <form method="POST" action="{{ route('user.kyc.update', $userkyc->id) }}" enctype="multipart/form-data"
                    class="mt-3">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control"
                                value="{{ $userkyc->full_name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="phone_number" class="form-control"
                                value="{{ $userkyc->phone_number }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Type</label>
                            <select name="identity_type" class="form-select" required>
                                <option value="identity_card"
                                    {{ $userkyc->identity_type == 'identity_card' ? 'selected' : '' }}>Identity Card
                                </option>
                                <option value="passport" {{ $userkyc->identity_type == 'passport' ? 'selected' : '' }}>
                                    Passport</option>
                                <option value="driving_license"
                                    {{ $userkyc->identity_type == 'driving_license' ? 'selected' : '' }}>Driving License
                                </option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Number</label>
                            <input type="text" name="identity_number" class="form-control"
                                value="{{ $userkyc->identity_number }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Picture (Front)</label>
                            <input type="file" name="identity_front_side" class="form-control" accept="image/*"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Picture (Back)</label>
                            <input type="file" name="identity_back_side" class="form-control" accept="image/*"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-select" required>
                                <option value="Pakistan" selected>Pakistan</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c->name }}"
                                        {{ $userkyc->country == $c->name ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" value="{{ $userkyc->city }}"
                                required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-submit">Update Again</button>
                        </div>
                    </div>
                </form>

                <!-- ➕ NEW SUBMISSION -->
            @else
                <h5 class="mb-3 text-light">Submit KYC</h5>
                <form method="POST" action="{{ route('user.kyc.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">WhatsApp Number</label>
                            <input type="text" name="phone_number" class="form-control"
                                value="{{ Auth::user()->phone_number ?? '' }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Type</label>
                            <select name="identity_type" class="form-select" required>
                                <option value="identity_card">Identity Card</option>
                                <option value="passport">Passport</option>
                                <option value="driving_license">Driving License</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Number</label>
                            <input type="text" name="identity_number" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Picture (Front)</label>
                            <input type="file" name="identity_front_side" class="form-control" accept="image/*"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Identity Picture (Back)</label>
                            <input type="file" name="identity_back_side" class="form-control" accept="image/*"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Country</label>
                            <select name="country" class="form-select" required>
                                <option value="Pakistan" selected>Pakistan</option>
                                @foreach ($countries as $c)
                                    <option value="{{ $c->name }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn-submit">Submit</button>
                        </div>
                    </div>
                </form>
            @endif

        </div>

    </div>

    <script>
        document.getElementById('settingsTabs').addEventListener('click', (e) => {
            const link = e.target.closest('.nav-link');
            if (!link) return;
            document.querySelectorAll('#settingsTabs .nav-link').forEach(a => a.classList.remove('active'));
            link.classList.add('active');
            const paneId = link.getAttribute('data-pane');
            document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('d-none'));
            document.getElementById(paneId).classList.remove('d-none');
        });

        // Auto-open KYC tab when redirected with ?tab=kyc
        (function () {
            const params = new URLSearchParams(window.location.search);
            const tab = params.get('tab');
            if (tab === 'kyc') {
                const kycLink = document.querySelector('#settingsTabs .nav-link[data-pane="paneKyc"]');
                if (kycLink) {
                    kycLink.click();
                }
            }
        })();

        // auto-submit avatar upload
        document.getElementById('profile-picture-input')?.addEventListener('change', () => {
            document.getElementById('profile-picture-form').submit();
        });
    </script>
@endsection
