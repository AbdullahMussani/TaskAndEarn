@extends('layouts.admin')
@section('title', 'Setting')
@section('heading', 'Setting')
@section('content')

    <style>
        /* Root Variables */
        :root {
            --bg-dark: #0d0d0d;
            --surface-dark: #1a1a1a;
            --primary: #017dc7;
            --text: #f5f5f5;
            --green: #62BC40;
            --danger: #dc3545;
            --success: #28a745;
            --warning: #f39c12;
        }

        /* Custom Styling for ClassicEditor */
        .ck-editor__editable {
            background-color: #0d0d0d !important;
            /* Dark background */
            color: #f5f5f5 !important;
            /* Light text */
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            /* Subtle border */
        }

        .ck-editor__editable[contenteditable="true"]:focus {
            border-color: #FDBB2D !important;
            /* Golden border on focus */
        }

        .ck-button {
            background-color: #1a1a1a;
            /* Dark button background */
            color: #f5f5f5;
            /* Light button text */
        }

        .ck-button:hover {
            background-color: #017dc7;
            /* Highlight on hover */
        }

        /* Optional: Style the toolbar */
        .ck-toolbar {
            background-color: #0d0d0d !important;
            /* Dark toolbar background */
            border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
        }


        /* Panel and Card Styling */
        .te-panel {
            background: var(--surface-dark);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--primary);
            color: #fff;
            padding: 15px;
            border-radius: 5px;
        }

        .card-title {
            font-size: 1.2rem;
        }

        /* Form Styling */
        .form-label {
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
        }

        /* Form Fields */
        .form-control,
        .form-select,
        textarea {
            background-color: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            border-color: var(--primary);
            box-shadow: none;
        }

        /* Form Validation */
        .needs-validation .form-control:invalid,
        .needs-validation .form-select:invalid,
        textarea:invalid {
            border-color: #dc3545;
        }

        .needs-validation .form-control:valid,
        .needs-validation .form-select:valid,
        textarea:valid {
            border-color: #28a745;
        }

        /* Form Validation Feedback */
        .invalid-feedback {
            color: #dc3545;
            /* Red for invalid feedback */
        }

        .valid-feedback {
            color: #28a745;
            /* Green for valid feedback */
        }

        /* Button Styling */
        .btn {
            font-weight: 600;
            padding: 10px 20px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: #fff;
            border: none;
        }

        .btn-primary:hover {
            background-color: rgba(1, 125, 199, 0.8);
        }

        .btn-danger {
            background-color: var(--danger);
            color: #fff;
            border: none;
        }

        .btn-danger:hover {
            background-color: rgba(220, 53, 69, 0.8);
        }

        .btn-success {
            background-color: var(--success);
            color: #fff;
            border: none;
        }

        .btn-success:hover {
            background-color: rgba(40, 167, 69, 0.8);
        }

        .btn-warning {
            background-color: var(--warning);
            color: #fff;
            border: none;
        }

        .btn-warning:hover {
            background-color: rgba(243, 156, 18, 0.8);
        }

        /* Dropify Styling (File Upload) */
        .dropify {
            background-color: var(--surface-dark);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 5px;
            padding: 20px;
            color: var(--text);
        }

        .dropify-wrapper {
            background-color: var(--bg-dark);
        }

        /* Modal Styling */
        .modal-content {
            background: var(--surface-dark);
            color: var(--text);
            border-radius: 10px;
        }

        .modal-header {
            background: var(--primary);
            color: #fff;
            padding: 15px;
            border-radius: 10px 10px 0 0;
        }

        .modal-footer {
            background: var(--surface-dark);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Breadcrumbs */
        .breadcrumb {
            background-color: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: var(--primary);
            font-weight: 600;
        }

        .breadcrumb-item.active {
            color: var(--text);
        }

        /* Card Shadow */
        .card-body {
            background: var(--surface-dark);
            border-radius: 10px;
        }

        /* Spacing and Alignment */
        .mt-4 {
            margin-top: 20px !important;
        }

        .mb-4 {
            margin-bottom: 20px !important;
        }

        .gx-6,
        .gy-3 {
            margin-bottom: 20px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>

    <div class="content">
        <div class="row gx-6 gy-3 mb-4 align-items-center">
            <div class="col-auto">
                <h3 class="mb-0 mt-2"> @yield('heading') </h3>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <form method="post" action="{{ route('admin.setting.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <!-- Banner Section -->
                        <div class="col-md-12">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Banner Section</h4>
                                </div>
                                <div class="card-body">
                                    <div class="mb-1">
                                        <label class="form-label">Title Name</label>
                                        <input type="text" value="{{ $setting['title_name'] ?? '' }}" name="title_name"
                                            class="form-control">
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label>Favicon</label>
                                                <input type="file" class="dropify dropify-event" name="favicon"
                                                    data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['favicon'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label>Logo</label>
                                                <input type="file" class="dropify dropify-event" name="logo"
                                                    data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{ setting()['logo'] ?? '' }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Section -->
                        <div class="col-md-12 mt-4">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Footer Section</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label>Footer Logo</label>
                                                <input type="file" class="dropify dropify-event" name="footer_logo"
                                                    data-default-file="https://taskandearn.sfo3.digitaloceanspaces.com/{{ $setting['footer_logo'] ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Footer Description</label>
                                                <input type="text" value="{{ $setting['footer_description'] ?? '' }}"
                                                    name="footer_description" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Phone</label>
                                                <input type="text" value="{{ $setting['phone'] ?? '' }}" name="phone"
                                                    class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Email</label>
                                                <input type="text" value="{{ $setting['email'] ?? '' }}" name="email"
                                                    class="form-control">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Address</label>
                                                <input type="text" value="{{ $setting['address'] ?? '' }}" name="address"
                                                    class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Copyright</label>
                                                <input type="text" value="{{ $setting['copyright'] ?? '' }}"
                                                    name="copyright" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Conditions Section -->
                        <div class="col-md-12 mt-4">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Terms And Conditions</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label class="form-label">TOS</label>
                                                <textarea class="tos" name="tos" cols="30" rows="10">{!! $setting['tos'] ?? '' !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Privacy Policy Section -->
                        <div class="col-md-12 mt-4">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Privacy Policy</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label class="form-label">Privacy Policy</label>
                                                <textarea class="description" name="privacy" cols="30" rows="10">{!! $setting['privacy'] ?? '' !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Merchant Terms & Conditions Section -->
                        <div class="col-md-12 mt-4">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Merchant Terms & Conditions</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-1">
                                                <label class="form-label">Merchant Terms</label>
                                                <textarea class="merchanttos" name="merchant_tos" cols="30" rows="10">{!! $setting['merchant_tos'] ?? '' !!}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Social Links Section -->
                        <div class="col-md-12 mt-4">
                            <div class="te-panel">
                                <div class="card-header card-header-primary">
                                    <h4 class="card-title">Social Links</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Facebook</label>
                                                <input type="text" value="{{ $setting['facebook'] ?? '' }}"
                                                    name="facebook" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Instagram</label>
                                                <input type="text" value="{{ $setting['instagram'] ?? '' }}"
                                                    name="instagram" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Youtube</label>
                                                <input type="text" value="{{ $setting['youtube'] ?? '' }}"
                                                    name="youtube" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Tiktok</label>
                                                <input type="text" value="{{ $setting['tiktok'] ?? '' }}"
                                                    name="tiktok" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-1">
                                                <label class="form-label">Linkedin</label>
                                                <input type="text" value="{{ $setting['linkedin'] ?? '' }}"
                                                    name="linkedin" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="btn-group pull-right mt-3">
                        <button type="submit" class="btn btn-primary">Save</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-danger">Close</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        $(document).ready(function() {
            ClassicEditor
                .create(document.querySelector('.merchanttos'))
                .then(editor => {
                    descriptionEditor = editor;
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>

    <script>
        $(document).ready(function() {
            ClassicEditor
                .create(document.querySelector('.tos'))
                .then(editor => {
                    descriptionEditor = editor;
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endsection
