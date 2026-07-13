@extends('layouts.user')
@section('content')
    <div class="col-lg-10 col-md-9 px-4 py-4">
        <h5 class="te-page-title mb-3">P2P Wallet</h5>

        <!-- KPI Cards -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Total Credits</small>
                    <h5 class="mb-0">${{ number_format($totalCredit ?? 0, 2) }}</h5>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Total Debits</small>
                    <h5 class="mb-0">${{ number_format($totalDebit ?? 0, 2) }}</h5>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Available Balance</small>
                    <h5 class="mb-0">${{ number_format(Auth::user()->wallet_balance ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>

        <!-- Panel with table -->
        <div class="te-panel">
            <div class="row mb-3">
                <div class="col-12 col-md-6">
                    <div class="input-group te-search">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search here">
                    </div>
                </div>
                {{-- <div class="col-12 col-md-6 d-flex justify-content-md-end mt-2 mt-md-0">
                    <button class="btn te-btn-add" id="openModal">
                        <i class="bi bi-plus-lg me-2"></i>Debit Wallet
                    </button>
                </div> --}}
            </div>

            <!-- Tabs -->
            <ul class="nav nav-tabs" id="walletTabs" role="tablist">
                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#credit-tab">Credits</a></li>
                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#debit-tab">Debits</a></li>
            </ul>

            <div class="tab-content mt-3">
                <!-- Credit -->
                <div class="tab-pane fade show active" id="credit-tab">
                    <div class="te-table-wrap">
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>From</th>
                                        <th>Currency</th>
                                        <th>Amount</th>
                                        <th>Source</th>
                                        <th>Date</th>
                                        @if (session()->get('back_to_admin'))
                                            <th>Action</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($creditWallet as $data)
                                        <tr>
                                            <td>C{{ $data->id }}</td>
                                            <td>{{ $data->User->username }}</td>
                                            <td>{{ $data->from_id ? $data->From->username ?? 'N/A' : 'Withdrawal' }}</td>
                                            <td>USD</td>
                                            <td>${{ number_format($data->amount, 2) }}</td>
                                            <td>{{ $data->source ?? 'N/A' }}</td>
                                            <td>{{ $data->created_at }}</td>
                                            @if (session()->get('back_to_admin'))
                                                <td><a class="btn btn-primary" onclick="return confirm('Are you sure?')"
                                                        href="{{ route('user.wallet.revert', $data->id) }}">Revert</a></td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Debit -->
                <div class="tab-pane fade" id="debit-tab">
                    <div class="te-table-wrap">
                        <div class="table-responsive">
                            <table class="table te-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>From</th>
                                        <th>Currency</th>
                                        <th>Amount</th>
                                        <th>Debit Type</th>
                                        <th>Source</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($debitWallet as $data)
                                        <tr>
                                            <td>D{{ $data->id }}</td>
                                            <td>{{ $data->User->username }}</td>
                                            <td>{{ $data->from_id ? $data->From->username ?? 'N/A' : 'Withdrawal' }}</td>
                                            <td>USD</td>
                                            <td>${{ number_format($data->amount, 2) }}</td>
                                            <td>{{ $data->remarks ?? '' }}</td>
                                            <td>{{ $data->source ?? 'N/A' }}</td>
                                            <td>{{ $data->created_at }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal (new UI but old logic) -->
    <div id="investmentModal" class="te-modal">
        <div class="te-modal-header">
            <h5>Debit Balance</h5>
            <button id="closeModal" class="te-modal-close">&times;</button>
        </div>

        <div class="te-modal-body">
            <form action="{{ route('user.wallet.debit') }}" method="post">
                @csrf
                <label>Debit Type<span>*</span></label>
                <select name="debit_type" id="debit-type" class="form-select" required>
                    <option value="" disabled selected>Choose...</option>
                    <option value="reinvest">Re Invest</option>
                    <option value="p2p-transfer">P2P Transfer</option>
                    <option value="card">Buy Card</option>
                </select>

                <div class="mt-3 cardpurchase d-none">
                    <label>Select Card</label>
                    <select name="card" class="form-select">
                        @foreach ($plans as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->title }} - ${{ $plan->amount }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-3 username d-none">
                    <label>Beneficiary Username</label>
                    <input type="text" class="form-control" name="username" placeholder="Enter Username">
                </div>

                <div class="mt-3">
                    <label>Available Balance</label>
                    <input type="text" readonly class="form-control" value="{{ Auth::user()->wallet_balance }}">
                </div>

                <div class="mt-3 amount">
                    <label>Amount</label>
                    <input type="text" class="form-control" name="amount" placeholder="Enter Amount">
                    <small id="fee-note" class="text-success">NOTE! 0% fee deducted on every transaction.</small>
                </div>

                <div class="te-modal-footer mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" id="closeModal2" class="btn btn-danger">Close</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal logic
        const openBtn = document.getElementById('openModal');
        const modal = document.getElementById('investmentModal');
        const closeBtns = [document.getElementById('closeModal'), document.getElementById('closeModal2')];
        openBtn.addEventListener('click', () => modal.classList.add('show'));
        closeBtns.forEach(btn => btn?.addEventListener('click', () => modal.classList.remove('show')));

        // Debit type logic
        document.getElementById('debit-type').addEventListener('change', function() {
            document.querySelector('.username').classList.add('d-none');
            document.querySelector('.cardpurchase').classList.add('d-none');
            document.querySelector('.amount').classList.remove('d-none');

            const feeNote = document.getElementById('fee-note');
            if (this.value === 'card') {
                document.querySelector('.cardpurchase').classList.remove('d-none');
                document.querySelector('.amount').classList.add('d-none');
                feeNote.textContent = 'NOTE! 0% fee deducted on every transaction.';
            } else if (this.value === 'p2p-transfer') {
                document.querySelector('.username').classList.remove('d-none');
                feeNote.textContent = 'NOTE! 3% fee deducted on every transaction.';
            } else if (this.value === 'reinvest') {
                feeNote.textContent = 'NOTE! 5% fee on reinvest amount deducted from remaining balance.';
            } else {
                feeNote.textContent = 'NOTE! 0% fee deducted on every transaction.';
            }
        });
    </script>
@endsection
