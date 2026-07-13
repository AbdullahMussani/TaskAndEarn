@extends('layouts.user')
@section('title', 'Card Deposits')
@section('content')

    <div class="col-lg-10 col-md-9 px-4 py-4">
        <h5 class="te-page-title mb-3">Card Deposits</h5>

        <!-- KPI Cards -->
        <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Total Deposits</small>
                    <div class="stat-row">
                        <h5 class="mb-0">${{ number_format($deposits->sum('amount'), 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Pending Deposits</small>
                    <div class="stat-row">
                        <h5 class="mb-0">${{ number_format($pendingDeposits, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="stat-card">
                    <small>Approved Deposits</small>
                    <div class="stat-row">
                        <h5 class="mb-0">{{ number_format($approveddeposits, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="te-panel">
            <!-- Search + Add -->
            <div class="row mb-3">
                <div class="col-12 col-md-6">
                    <div class="input-group te-search">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" placeholder="Search here">
                    </div>
                </div>
                <div class="col-12 col-md-6 d-flex justify-content-md-end mt-2 mt-md-0">
                    <button class="btn te-btn-add" id="openModal">
                        <i class="bi bi-plus-lg me-2"></i>Add Card Deposit
                    </button>
                </div>
            </div>

            <!-- Deposits Table -->
            <div class="te-table-wrap">
                <div class="table-responsive">
                    <table class="table te-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Trx</th>
                                <th>Type</th>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Payment Method</th>
                                <th>Transaction Id</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Attachment</th>
                                <th class="text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($deposits as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->trx }}</td>
                                    <td>{{ $data->detail ?? 'n/a' }}</td>
                                    <td>${{ number_format($data->amount, 2) }}</td>
                                    <td>USD</td>
                                    <td>{{ $data->payment_method ?? '' }}</td>
                                    <td>{{ $data->trans_id ?? '' }}</td>
                                    <td>
                                        @if ($data->status == 'pending')
                                            <span class="te-pill te-pill-blue">Pending</span>
                                        @elseif($data->status == 'cancel')
                                            <span class="te-pill te-pill-red">Cancel</span>
                                        @elseif($data->status == 'approved')
                                            <span class="te-pill te-pill-green">Approved</span>
                                        @else
                                            <span class="te-pill te-pill-yellow">{{ $data->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn-info btn badge detailBtn"
                                            data-admin_feedback="{{ $data->admin_feedback }}">
                                            <i class="fas fa-info"></i>
                                        </button>
                                    </td>
                                    <td>
                                        @if ($data->attachment_data)
                                            <button class="te-file view-image"
                                                data-image="{{ route('attachment.deposit', $data->id) }}">
                                                File
                                            </button>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td class="text-end">{{ $data->created_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Sidebar Modal -->
    <div id="modalBackdrop" class="te-backdrop"></div>
    <div id="depositModal" class="te-modal">
        <div class="te-modal-header">
            <h5>Add Card Deposit</h5>
            <button id="closeModal" class="te-modal-close">&times;</button>
        </div>
        <div class="te-modal-body">
            <form action="{{ route('user.add.deposit') }}" method="post" enctype="multipart/form-data">
                @csrf

                <label>Deposit Type<span class="text-danger">*</span></label>
                <select name="deposit_type" class="form-select" required>
                    <option value="card">Card Deposit</option>
                </select>

                <label>Currency<span class="text-danger">*</span></label>
                <select name="currency" class="form-select" id="currency" required>
                    <option value="PKR">PKR</option>
                    <option value="USD">USD</option>
                </select>

                <label>Amount<span class="text-danger">*</span></label>
                <input type="text" id="amount" class="form-control" name="amount" required>
                <p class="text-danger" id="result"></p>
                <p class="text-danger">Min Deposit Limit is $5</p>

                <label>Payment Method<span class="text-danger">*</span></label>
                <select name="payment_method" class="form-select" id="payment-method" required>
                    <option selected disabled value="">Choose...</option>
                    <option value="bank-transfer">Bank Transfer</option>
                    <option value="usdt-wallet">USDT TRC20</option>
                    <option value="usdt-bep">USDT BEP20</option>
                </select>

                <!-- Bank details -->
                <div class="text-success mt-2" id="bank-details" style="display:none;">
                    <p>Bank Name: Habib Metro Politen</p>
                    <p>Account Title: Task Media Management</p>
                    <p>Account Number: 6983129319714149394</p>
                    <p>IBAN: PK88MPBL9831737140149394</p>
                </div>

                <!-- Wallets -->
                <div class="text-success mt-2 text-center" id="usdt-wallet-details" style="display:none;">
                    <img style="width:150px;height:150px" src="{{ asset('uploads/usdtqr.png') }}" alt="">
                    <p>USDT (TRC20): TE7Am7swdEnBUr9H1TFLfAfskbYZwkwKuM</p>
                </div>
                <div class="text-success mt-2 text-center" id="usdt-bep" style="display:none;">
                    <img style="width:150px;height:150px" src="{{ asset('uploads/usdtbep.png') }}" alt="">
                    <p>USDT (BEP20): 0x12104c8C9742dAd65841d9A349823599148506BC</p>
                </div>

                <label>Transaction ID<span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="trans_id" required>

                <label>Proof<span class="text-danger">*</span></label>
                <input type="file" class="form-control" name="attachment" required>

                <div class="te-modal-footer mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" id="closeModal2" class="btn btn-danger">Close</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Remarks Modal -->
    <div class="modal fade" id="detailModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Remarks</h4>
                </div>
                <div class="modal-body">
                    <div class="feedback"></div>
                </div>
                <div class="d-flex gap-16 mt-20">
                    <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-16">
                <div class="modal-header justify-content-center">
                    <h4 class="modal-title fw-6">Attachment Preview</h4>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="Preview">
                </div>
                <div class="d-flex gap-16 mt-20">
                    <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        const openBtn = document.getElementById('openModal');
        const modal = document.getElementById('depositModal');
        const overlay = document.getElementById('modalBackdrop');
        const closeBtn1 = document.getElementById('closeModal');
        const closeBtn2 = document.getElementById('closeModal2');

        function openModal() {
            modal.classList.add('show');
            overlay.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.remove('show');
            overlay.classList.remove('show');
            document.body.style.overflow = '';
        }
        if (openBtn) openBtn.addEventListener('click', openModal);
        [closeBtn1, closeBtn2, overlay].forEach(el => el && el.addEventListener('click', closeModal));

        // preview image
        $(document).on("click", ".view-image", function(e) {
            e.preventDefault();
            var imageUrl = $(this).data("image");
            $("#modalImage").attr("src", imageUrl);
        });

        // remarks
        $('.detailBtn').on('click', function() {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p>${feedback}</p>`);
            modal.modal('show');
        });

        // currency conversion
        $('#currency, #amount').on('change input', function() {
            var currency = $('#currency').val();
            var amount = $('#amount').val();
            if (currency === 'PKR' && amount) {
                var usd = amount / 270;
                $('#result').text(usd.toFixed(2) + ' USD');
            } else if (currency === 'USD' && amount) {
                $('#result').text(amount + ' USD');
            }
        });

        // toggle payment method details
        $('#payment-method').on('change', function() {
            var sel = $(this).val();
            $('#bank-details,#usdt-wallet-details,#usdt-bep').hide();
            if (sel === 'bank-transfer') $('#bank-details').show();
            if (sel === 'usdt-wallet') $('#usdt-wallet-details').show();
            if (sel === 'usdt-bep') $('#usdt-bep').show();
        });
    </script>
@endsection
