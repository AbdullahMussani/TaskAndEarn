@extends('layouts.admin')
@section('title', 'Promos')

@section('css')
    <style>
        .btn-custom {
            background-color: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            padding: 6px 15px !important;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.25s ease;
        }

        .btn-custom:hover {
            background-color: #555 !important;
            border-color: #555 !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background: #111;
            color: #fff;
            border: 1px solid #333;
            border-radius: 5px;
            padding: 6px 10px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            border-radius: 5px !important;
            padding: 4px 8px !important;
            margin: 0 2px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #007bff !important;
            border-color: #007bff !important;
            color: #fff !important;
        }

        .dataTables_wrapper .dataTables_filter {
            text-align: right !important;
        }

        #promoWinnersTable td,
        #promoWinnersTable th {
            white-space: nowrap !important;
            vertical-align: middle !important;
        }

        .nav-tabs .nav-link {
            color: #adb5bd;
        }

        .nav-tabs .nav-link.active {
            color: #fff;
            background-color: #111;
            border-color: #333 #333 #111;
        }
    </style>
@endsection

@section('content')
    <div class="content">
        <div class="mb-9">
            <div class="row g-3 mb-3 align-items-center">
                <div class="col-auto">
                    <h2 class="mb-0">Promos</h2>
                </div>
            </div>

            <div class="mb-3">
                <a href="{{ route('admin.withdraw') }}" class="btn btn-custom btn-sm">Back to Withdrawals</a>
            </div>

            @if (session('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ ($activeTab ?? 'winners') === 'winners' ? 'active' : '' }}"
                        href="{{ route('admin.promos', ['tab' => 'winners']) }}" role="tab">Winners</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ ($activeTab ?? '') === 'create' ? 'active' : '' }}"
                        href="{{ route('admin.promos', ['tab' => 'create']) }}" role="tab">Create promo</a>
                </li>
            </ul>

            @if (($activeTab ?? 'winners') === 'winners')
                <div class="te-panel">
                    <div class="card-body">
                        <p class="text-muted small mb-3">Users who completed personal and team targets for a promo.
                            Cash withdrawal applies only when a PKR cash reward is configured for that promo.</p>
                        <div class="table-responsive">
                            <table id="promoWinnersTable" class="table te-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User ID</th>
                                        <th>Username</th>
                                        <th>Promo</th>
                                        <th>Reward</th>
                                        <th>Cash (USD)</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($winnerRows as $index => $row)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $row['user']->id }}</td>
                                            <td>{{ $row['user']->username }}</td>
                                            <td>{{ $row['promo_title'] }}</td>
                                            <td style="white-space: normal; max-width: 220px;">
                                                <small>{{ $row['reward_text'] ?? '—' }}</small></td>
                                            <td>
                                                @if (($row['reward_pkr'] ?? null) !== null && (int) $row['reward_pkr'] > 0)
                                                    {{ number_format(((float) $row['reward_pkr']) / 270, 2) }}
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if ($row['is_applied'])
                                                    <span class="badge bg-success">Applied</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Pending apply</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($row['is_applied'])
                                                    <small class="text-muted">
                                                        Trx: {{ $row['withdraw']->trx ?? 'N/A' }}
                                                    </small>
                                                @elseif (($row['reward_pkr'] ?? null) === null || (int) $row['reward_pkr'] <= 0)
                                                    <span class="badge bg-secondary">No cash payout configured</span>
                                                @else
                                                    <form action="{{ route('admin.withdraw.promo.winners.apply') }}"
                                                        method="POST" class="d-flex align-items-center gap-2 flex-wrap">
                                                        @csrf
                                                        <input type="hidden" name="user_id" value="{{ $row['user']->id }}">
                                                        <input type="hidden" name="promo_code"
                                                            value="{{ $row['promo_code'] }}">
                                                        @if (($row['accounts'] ?? collect())->isNotEmpty())
                                                            <select name="account_id" class="form-select form-select-sm" required>
                                                                <option value="" selected disabled>Select method</option>
                                                                @foreach ($row['accounts'] as $account)
                                                                    <option value="{{ $account->id }}">
                                                                        {{ strtoupper($account->account_type) }} -
                                                                        {{ $account->account_number }}
                                                                        {{ isset($account->status) ? '(' . strtoupper($account->status) . ')' : '' }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <button type="submit" class="btn btn-primary btn-sm">
                                                                Apply withdraw
                                                            </button>
                                                        @else
                                                            <span class="badge bg-danger">No active account</span>
                                                        @endif
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center">No promo winners yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="te-panel p-3">
                            @php
                                $isEditing = isset($editingCampaign) && $editingCampaign;
                            @endphp
                            <h5 class="mb-3">{{ $isEditing ? 'Edit campaign' : 'New campaign' }}</h5>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <p class="text-muted small">Turn <strong>Active</strong> on to make this promo selectable on
                                investments and visible to users (within start/end dates). Reward text can describe any
                                prize; set <strong>Reward cash (PKR)</strong> only if winners should get an automated PKR
                                withdrawal.</p>
                            <form action="{{ $isEditing ? route('admin.promos.campaign.update', $editingCampaign) : route('admin.promos.campaign.store') }}" method="POST" class="row g-3"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="col-12">
                                    <label class="form-label">Promo name <span class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $editingCampaign->name ?? '') }}" required maxlength="255">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="3">{{ old('description', $editingCampaign->description ?? '') }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Start date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="starts_at" class="form-control"
                                        value="{{ old('starts_at', isset($editingCampaign) && $editingCampaign->starts_at ? $editingCampaign->starts_at->format('Y-m-d\TH:i') : '') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">End date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" name="ends_at" class="form-control"
                                        value="{{ old('ends_at', isset($editingCampaign) && $editingCampaign->ends_at ? $editingCampaign->ends_at->format('Y-m-d\TH:i') : '') }}" required>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                            id="camp-active" {{ old('is_active', isset($editingCampaign) ? (int) $editingCampaign->is_active : 0) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="camp-active">Active (live for selection)</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Personal sale target (PKR) <span class="text-danger">*</span></label>
                                    <input type="number" name="personal_target_pkr" class="form-control" min="1" step="1"
                                        value="{{ old('personal_target_pkr', $editingCampaign->personal_target_pkr ?? '') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label d-block">Team sale caps by level (PKR)</label>
                                    <p class="text-muted small mb-2">Level 1–10: sirf jin levels par amount > 0 ho gi,
                                        user promo page par <strong>sirf wohi levels</strong> dikhen ge. Kam az kam
                                        <strong>ek</strong> level par cap zaroor ho.</p>
                                    <div class="row g-2">
                                        @for ($lv = 1; $lv <= 10; $lv++)
                                            <div class="col-6 col-md-4 col-xl-3">
                                                <label class="form-label small mb-0">Level {{ $lv }}</label>
                                                <input type="number" name="level_{{ $lv }}_cap_pkr" class="form-control form-control-sm"
                                                    min="0" step="1" placeholder="—"
                                                    value="{{ old('level_' . $lv . '_cap_pkr', isset($editingCampaign) ? ($editingCampaign->{'level_' . $lv . '_cap_pkr'} ?? '') : '') }}">
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Reward description</label>
                                    <textarea name="reward_text" class="form-control" rows="2"
                                        placeholder="e.g. Gold chain + Rs. 25,000 cash">{{ old('reward_text', $editingCampaign->reward_text ?? '') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Reward cash (PKR) <span class="text-muted">(optional)</span></label>
                                    <input type="number" name="reward_cash_pkr" class="form-control" min="0" step="1"
                                        value="{{ old('reward_cash_pkr', $editingCampaign->reward_cash_pkr ?? '') }}" placeholder="Leave empty for non-cash only">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Login banner image <span class="text-muted">(optional)</span></label>
                                    <input type="file" name="login_banner" class="form-control" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif">
                                    @if ($isEditing && $editingCampaign->loginBannerPublicUrl())
                                        <a href="{{ $editingCampaign->loginBannerPublicUrl() }}" target="_blank" class="small d-inline-block mt-1">View current banner</a>
                                    @endif
                                    <small class="text-muted d-block mt-1">Jab user login kare aur promo active + date range ke andar ho,
                                        yeh image dashboard par turant popup mein dikhe gi (max ~5 MB).</small>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary">{{ $isEditing ? 'Update promo' : 'Create promo' }}</button>
                                    @if ($isEditing)
                                        <a href="{{ route('admin.promos', ['tab' => 'create']) }}" class="btn btn-outline-light ms-2">Cancel edit</a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="te-panel p-3 mb-3">
                            <h5 class="mb-2">Qurban (built-in) promos</h5>
                            <p class="text-muted small mb-2">Yeh wohi system hai jo pehle se chal raha hai (May 1–15, 2026 window).
                                Investment add karte waqt in codes ko bhi select kar sakte hain.</p>
                            <ul class="list-unstyled small mb-0">
                                @foreach ($builtInPromoCatalog ?? [] as $ref)
                                    <li class="mb-1">
                                        <code class="text-warning">{{ $ref['code'] }}</code>
                                        — {{ $ref['title'] }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="te-panel p-3 mb-3">
                            <h5 class="mb-2">Where custom promos appear (users)</h5>
                            <ul class="small text-muted mb-0 ps-3">
                                <li><strong>Promo Progress</strong> page (Investments → Promo Progress) — one card per active campaign or assigned promo</li>
                                <li><strong>Investments</strong> list — progress badge on rows with this promo code</li>
                                <li><strong>Dashboard</strong> — login popup if a login banner is uploaded and dates are active</li>
                                <li><strong>Winners</strong> tab here — when personal + all level targets are met</li>
                            </ul>
                            <p class="small text-muted mb-0 mt-2">Assign promo on investment approval (promo code dropdown). Built-in Eid/Qurban promos are not shown on the user progress page.</p>
                        </div>
                        <div class="te-panel p-3">
                            <h5 class="mb-3">Custom campaigns</h5>
                            <div class="table-responsive">
                                <table class="table te-table table-sm align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Name</th>
                                            <th>Code</th>
                                            <th>Levels</th>
                                            <th>Active</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($campaignPromos ?? [] as $c)
                                            <tr>
                                                <td>{{ $c->name }}</td>
                                                <td><code class="text-info">{{ $c->code }}</code></td>
                                                <td>{{ count(\App\Services\EidQurbanPromoService::levelCapsFromCampaignRow($c)) }}</td>
                                                <td>
                                                    @if ($c->is_active)
                                                        <span class="badge bg-success">Yes</span>
                                                    @else
                                                        <span class="badge bg-secondary">No</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.promos', ['tab' => 'create', 'edit' => $c->id]) }}"
                                                        class="btn btn-outline-info btn-sm me-1">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('admin.promos.campaign.toggle', $c) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-outline-light btn-sm">
                                                            Toggle
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">No custom campaigns yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('js')
    @if (($activeTab ?? 'winners') === 'winners')
        <script>
            $(document).ready(function() {
                $('#promoWinnersTable').DataTable({
                    pageLength: 25,
                    lengthMenu: [10, 25, 50, 100],
                    order: [
                        [0, 'asc']
                    ],
                    dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'f>>" +
                        "t" +
                        "<'row mt-3'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",
                });
            });
        </script>
    @endif
@endsection
