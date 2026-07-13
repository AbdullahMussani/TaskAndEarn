@extends('layouts.user')
@section('title', 'Purchase Spins')
@section('content')

    <style>
        /* Dark input fields */
        .form-control,
        .form-select {
            background-color: #111;
            /* dark gray */
            border: 1px solid #2a2a2a;
            color: #eee;
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.2s ease-in-out;
        }

        /* Placeholder color */
        .form-control::placeholder {
            color: #888;
        }

        /* Focus effect */
        .form-control:focus,
        .form-select:focus {
            background-color: #111;
            color: #fff;
            border-color: #3a8dff;
            /* blue glow */
            box-shadow: 0 0 0 2px rgba(58, 141, 255, 0.25);
            outline: none;
        }
    </style>


    <div class="col-lg-10 col-md-9 px-4 py-4">
        <h5 class="te-page-title mb-3">Purchase Spins</h5>



        <!-- Purchase Form -->
        <div class="te-panel mb-4">
    
            <!-- Bank Deposit Card -->
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <div class="stat-card">
                        <small>Deposit to Bank</small>
                        <div class="stat-row flex-column align-items-start">
                            <p class="mb-1"><strong>Bank Name:</strong> Bank Al falha</p>
                            <p class="mb-1"><strong>Account Title:</strong> Task Media Management</p>
                            <p class="mb-0"><strong>Account Number:</strong> PK85ALFH0719001009913841</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="te-panel-body">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form action="{{ route('user.spin.purchase.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="spin_count" class="form-label">Number of Spins <span
                                class="text-danger">*</span></label>
                        <input type="number" name="spin_count" id="spin_count" class="form-control" required
                            oninput="calculateAmount()">
                    </div>

                    <div class="mb-3">
                        <label for="amount_display" class="form-label">Amount (PKR)</label>
                        <input type="text" id="amount_display" class="form-control" readonly>
                    </div>

                    <div class="mb-3">
                        <label for="transaction_id" class="form-label">Transaction ID <span
                                class="text-danger">*</span></label>
                        <input type="text" name="transaction_id" id="transaction_id" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="payment_proof" class="form-label">Attach Payment Proof <span
                                class="text-danger">*</span></label>
                        <input type="file" name="payment_proof" id="payment_proof" accept="image/*,.pdf"
                            class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Submit Purchase Request</button>
                </form>
            </div>
        </div>

        <!-- Spins Table -->
        <div class="te-panel">
            <div class="te-panel-header">
                <h5>Spin Purchase History</h5>
            </div>
            <div class="te-table-wrap">
                <div class="table-responsive">
                    <table class="table te-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Spins</th>
                                <th>Amount</th>
                                <th>Currency</th>
                                <th>Transaction Id</th>
                                <th>Status</th>
                                <th>Remarks</th>
                                <th>Attachment</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($spins as $data)
                                <tr>
                                    <td>{{ $data->id }}</td>
                                    <td>{{ $data->user->username ?? 'n/a' }}</td>
                                    <td>{{ $data->spin_count ?? '0' }}</td>
                                    <td>PKR {{ number_format($data->amount, 2) }}</td>
                                    <td>PKR</td>
                                    <td>{{ $data->transaction_id ?? '' }}</td>
                                    <td>
                                        @if ($data->status == 'pending')
                                            <span class="badge bg-primary">Pending</span>
                                        @elseif($data->status == 'cancel')
                                            <span class="badge bg-danger">Cancel</span>
                                        @elseif($data->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-warning">{{ $data->status }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn-info btn badge detailBtn"
                                            data-admin_feedback="{{ $data->remarks }}">
                                            <i class="fas fa-info"></i>
                                        </button>
                                    </td>
                                    <td>
                                        @if (isset($data->payment_proof))
                                            <button class="btn btn-sm btn-primary view-image"
                                                data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{ $data->payment_proof ?? '' }}">
                                                <i class="fa fa-eye"></i>
                                            </button>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $data->created_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Remarks Modal -->
    <div class="modal fade" id="detailModal">
        <div class="modal-dialog">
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
        <div class="modal-dialog">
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
        function calculateAmount() {
            let count = document.getElementById('spin_count').value;
            document.getElementById('amount_display').value = (count * 150) || 0;
        }

        // preview image
        $(document).on("click", ".view-image", function(e) {
            e.preventDefault();
            var imageUrl = $(this).data("image");
            $("#modalImage").attr("src", imageUrl);
            $("#imageModal").modal("show");
        });

        // remarks
        $('.detailBtn').on('click', function() {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p>${feedback}</p>`);
            modal.modal('show');
        });
    </script>
@endsection
