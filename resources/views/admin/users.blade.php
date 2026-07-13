@extends('layouts.admin')
@section('title', 'Users')
@section('content')

    <style>
        /* =======================
                 ACTION BUTTONS WRAP
              ======================= */
        /* ACTION buttons perfect vertical alignment */
        .action-btn-group {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* direct button (Login) and btn-group dono ko flex bana do */
        .action-btn-group>.btn,
        .action-btn-group>.btn-group {
            display: flex !important;
            align-items: center;
            height: 34px;
            margin: 0 !important;
        }

        /* andar ke actual buttons (login + action) */
        .action-btn-group .btn {
            height: 34px !important;
            padding: 0 14px !important;
            line-height: 1 !important;
            border-radius: 6px !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
            white-space: nowrap !important;
        }

        /* Login (red) – optional override if needed */
        .action-btn-group .btn-danger,
        .action-login-btn {
            background-color: #dc3545 !important;
            color: #fff !important;
            border: none !important;
        }

        .action-btn-group .btn-danger:hover,
        .action-login-btn:hover {
            background-color: #b92b38 !important;
        }

        /* Action dropdown (blue) – optional override */
        .action-btn-group .btn-primary,
        .action-dropdown-btn {
            background-color: #0d6efd !important;
            color: #fff !important;
            border: none !important;
        }

        .action-btn-group .btn-primary:hover,
        .action-dropdown-btn:hover {
            background-color: #0a58ca !important;
        }

        /* Prevent date column from breaking into 2 lines */
        table td:nth-child(12),
        table th:nth-child(12) {
            white-space: nowrap !important;
        }

        /* Button Group Styling */
        .btn-group {
            display: flex;
            gap: 10px;
            /* Adds a gap between the buttons */
            margin-top: 20px;
        }

        /* Blue Button */
        .btn-blue {
            background-color: #017dc7;
            /* Blue background */
            color: #fff;
            /* White text */
            border: none;
            font-weight: 600;
        }

        .btn-blue:hover {
            background-color: rgba(1, 125, 199, 0.8);
            /* Hover effect for blue button */
        }

        /* Green Button */
        .btn-green {
            background-color: #62BC40;
            /* Green background */
            color: #fff;
            /* White text */
            border: none;
            font-weight: 600;
        }

        .btn-green:hover {
            background-color: rgba(98, 188, 64, 0.8);
            /* Hover effect for green button */
        }
    </style>

    <div class="content">
        @if (Session::has('message'))
            <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                <strong>Message!</strong> {{ Session::get('message') }}
            </div>
        @endif
        @if (count($errors) > 0)
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <div class="btn-group mb-4 g-3">
            <!-- Blue Button (Add Balance) -->
            <button data-bs-toggle="modal" data-bs-target="#addBalance" type="button" class="btn btn-blue"><i
                    class="fa fa-plus"></i> Add Balance</button>

            <!-- Green Button (Upgrade Plan) -->
            <button data-bs-toggle="modal" data-bs-target="#upgradePlan" type="button" class="btn btn-green"><i
                    class="fa fa-plus"></i> Upgrade Plan</button>
        </div>


        <div class="te-panel">
            <div class="">
                <div class="table-responsive">
                    <table class="table te-table align-middle mb-0 users" id="">
                        <thead>
                            <th>#</th>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Parent</th>
                            <th>Email</th>
                            <th>Plan</th>
                            <th>Referrals</th>
                            <th>Balance</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Promo</th>
                            <th>Date</th>
                            <th>Action</th>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!-- Upgrade plan -->

    <div class="modal fade" id="upgradePlan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Upgrade Plan</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.update.plan') }}" method="post">
                        @csrf

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Username')</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Plan') <span class="text-danger">*</span></label>
                            <select name="plan" class="form-select" id="">
                                @foreach ($plans as $data)
                                    <option value="{{ $data->id }}">{{ $data->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Balance Type') <span
                                    class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" id="">
                                <option value="balance">Earning Balance</option>
                                <option value="deposit">Deposit Balance</option>
                            </select>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!-- add Balance Model -->
    <div class="modal fade" id="addBalance" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">add Balance</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('admin.balance.update') }}" method="post">
                        @csrf

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Username')</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Balance Amount') <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="balance" class="form-control" placeholder="Enter Balance Amount"
                                required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Rejected Model -->
    <div class="modal fade" id="changeParentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change Parent</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <input type="hidden" name="id" id="userId">
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Username')</label>
                            <input type="text" readonly name="username" id="userna" class="form-control" placeholder=""
                                required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Parent Username') <span
                                    class="text-danger">*</span></label>
                            <input type="text" name="parent_id" class="form-control" placeholder="Enter Parent Username"
                                required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Change Password -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change Password</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <input class="userId" type="hidden" name="id" id="">
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Username')</label>
                            <input type="text" name="username" id="" class="form-control username" readonly placeholder=""
                                required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('New Password') <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control" placeholder="Enter New Password"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Confirm Password') <span
                                    class="text-danger">*</span></label>
                            <input type="password" name="password_confirmation" class="form-control"
                                placeholder="Enter Confirm Password" required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Add To Block -->
    <div class="modal fade" id="blockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Change Password</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <input class="" type="hidden" value="" name="id" id="usrId" required>

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">Reason <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="remarks" required id=""></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>


    <!-- Promo Model -->
    <div class="modal fade" id="addPromoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Promo</h5><button class="btn btn-close p-1"
                        type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="" method="post">
                        @csrf
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Username')</label>
                            <input type="text" name="username" id="user" value="" class="form-control " readonly
                                placeholder="" required>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Discount') %<span
                                    class="text-danger">*</span></label>
                            <input type="text" name="discount" class="form-control" placeholder="Enter Discount Percentage"
                                required>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold mt-2">@lang('Code')<span class="text-danger">*</span></label>
                            <input type="text" name="code" class="form-control" placeholder="Enter Promo Code" required>
                        </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-outline-primary" type="submit">Submit</button>
                    <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button>
                </div>
                </form>
            </div>
        </div>
    </div>


@endsection
@section('js')

    <script>
        $(document).ready(function () {
            getAjaxDataTable();

            function getAjaxDataTable() {
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });
                $('.users').DataTable({
                    processing: true,
                    serverSide: true,
                    autoWidth: false,
                    pageLength: 10,
                    scrollX: false,
                    order: [
                        [0, "desc"]
                    ],

                    ajax: "{{ route('admin.users.ajax') }}",
                    columns: [{
                        data: 'id',
                        name: 'id',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'name',
                        name: 'name',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'username',
                        name: 'username',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'parentId',
                        name: 'parentId',
                        defaultContent: 'n/a',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'email',
                        name: 'email',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'plan',
                        name: 'plan'
                    },
                    {
                        data: 'referrals',
                        name: 'referrals',
                        defaultContent: 'n/a',
                        orderable: true,
                        searchable: true
                    },
                    {
                        data: 'balance',
                        name: 'balance'
                    },
                    {
                        data: 'role',
                        name: 'role',
                        orderable: true,
                        searchable: true
                    },

                    {
                        data: "status",
                        name: 'status',
                        render: function (data, type, row) {
                            if (row.status == 'active') {
                                return '<span class="badge bg-success">Active</span>';
                            } else if (row.status == 'blocked') {
                                return '<span class="badge bg-danger">Blocked</span>';
                            } else {
                                return row.status;
                            }
                        }
                    },

                    {
                        data: "promo",
                        name: 'promo',
                        defaultContent: 'n/a'
                    },

                    {
                        data: "created_at",
                        title: "Created At",
                        name: "created_at",
                        orderable: true,
                        searchable: true,
                        render: function (data, type, row) {
                            var created_date = new Date(row.created_at);
                            return created_date.toISOString().slice(0, 10);
                        }
                    },

                    {
                        data: "action",
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            // yahan backend se jo HTML aa raha hai (Login + Action dropdown + items)
                            // usko sirf ek flex wrapper me rakh diya:
                            if (!data) return '';
                            return '<div class="action-btn-group">' + data + '</div>';
                        }
                    },
                    ]
                });
            }

        });
    </script>
    <script>
        $(document).ready(function () {
            $(document).on("click", ".changeBtn", function (e) {
                e.preventDefault();
                var modal = $('#changeParentModal');
                modal.find('form').attr('action', $(this).data('action'));
                $('#userId').val($(this).data('id'));
                $('#userna').val($(this).data('userna'));
                modal.modal('show');
            });
        });
    </script>


    <script>
        "use strict";
        $(document).on('click', '.blockBtn', function () {
            var modal = $('#blockModal');
            modal.find('form').attr('action', $(this).data('link'));
            $('#usrId').val($(this).data('usrid'));
            modal.modal('show');
        });
    </script>


    <script>
        "use strict";
        $(document).on('click', '.changePassword', function () {
            var modal = $('#changePasswordModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('.userId').val($(this).data('id'));
            $('.username').val($(this).data('username'));

            modal.modal('show');
        });
    </script>

    <script>
        "use strict";
        $(document).on('click', '.addPromo', function () {
            var modal = $('#addPromoModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#id').val($(this).data('userid'));
            $('#user').val($(this).data('user'));

            modal.modal('show');
        });
    </script>
    <script>
        $(document).ready(function () {
            // Verify User Button Handler with SweetAlert ONLY
            $(document).on('click', '.verifyUserBtn', function (e) {
                e.preventDefault();
                var userId = $(this).data('id');
                var username = $(this).data('username');
                var $btn = $(this);
                var originalHtml = $btn.html();
                // :white_tick: SweetAlert Confirmation (NO browser alert)
                Swal.fire({
                    title: 'Are you sure?',
                    html: `
                        <div style="text-align: left; padding: 10px 20px;">
                            <p><strong>Username:</strong> ${username}</p>
                            <p style="margin-top: 15px;"><strong>This will:</strong></p>
                            <ul style="list-style: none; padding-left: 0;">
                                <li>:white_tick: Verify their email</li>
                                <li>:white_tick: Approve their KYC</li>
                            </ul>
                            <p style="margin-top: 15px; color: #E74C3C;">
                                <strong>:warning: This action cannot be undone!</strong>
                            </p>
                        </div>
                    `,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#28A745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, Verify!',
                    cancelButtonText: 'Cancel',
                    customClass: {
                        popup: 'swal-wide'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Show loading state
                        $btn.html('<i class="fa fa-spinner fa-spin"></i> Verifying...');
                        $btn.addClass('disabled');
                        // AJAX request
                        $.ajax({
                            url: '{{ route('admin.user.verify', ['id' => '__id__']) }}'.replace('__id__',
                                userId),
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function (response) {
                                if (response.success) {
                                    // :white_tick: Success SweetAlert (NO browser alert)
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Verified!',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                    // Reload DataTable
                                    $('.users').DataTable().ajax.reload(null, false);
                                    // Optional: Toastr notification
                                    if (typeof toastr !== 'undefined') {
                                        toastr.success(response.message, 'Success');
                                    }
                                } else {
                                    // :x: Error SweetAlert (NO browser alert)
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: response.message
                                    });
                                    $btn.html(originalHtml);
                                    $btn.removeClass('disabled');
                                }
                            },
                            error: function (xhr) {
                                var errorMsg =
                                    'An error occurred while verifying the user.';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    errorMsg = xhr.responseJSON.message;
                                }
                                // :x: Error SweetAlert (NO browser alert)
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: errorMsg,
                                    footer: '<a href="javascript:window.location.reload()">Refresh Page</a>'
                                });
                                // Reset button
                                $btn.html(originalHtml);
                                $btn.removeClass('disabled');
                            }
                        });
                    }
                });
            });
        });
    </script>
    <script>
        $(document).on('click', '.toggleGiftProfitBtn', function (e) {
            e.preventDefault();

            const userId = $(this).data('id');
            const username = $(this).data('username');

            Swal.fire({
                title: 'Toggle Daily ROI (Gift)?',
                text: `Username: ${username}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Update',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('admin.users.toggleGiftProfit', ['user' => '__id__']) }}".replace('__id__', userId),
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            $('.users').DataTable().ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            let msg = "Something went wrong.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: msg
                            });
                        }
                    });
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.toggleGiftWithdrawBtn', function (e) {
            e.preventDefault();

            const userId = $(this).data('id');
            const username = $(this).data('username');

            Swal.fire({
                title: 'Toggle Gift Withdraw?',
                text: `Username: ${username}`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, Update',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('admin.users.toggleGiftWithdraw', ['user' => '__id__']) }}".replace('__id__', userId),
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function (res) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Updated!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            $('.users').DataTable().ajax.reload(null, false);
                        },
                        error: function (xhr) {
                            let msg = "Something went wrong.";
                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                msg = xhr.responseJSON.message;
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: msg
                            });
                        }
                    });
                }
            });
        });
    </script>
@endsection