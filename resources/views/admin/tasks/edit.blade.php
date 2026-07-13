@extends('layouts.admin')
@section('title', 'Edit')
@section('content')

    <style>
        /* General Form Styling */
        :root {
            --bg-dark: #0d0d0d;
            /* Dark background */
            --surface-dark: #1a1a1a;
            /* Surface dark for input areas */
            --primary: #017dc7;
            /* Blue color for buttons and accents */
            --secondary: #62BC40;
            /* Green color for highlights */
            --text: #f5f5f5;
            /* Text color */
        }

        body {
            font-family: 'Nunito Sans', sans-serif;
            background-color: var(--bg-dark);
            color: var(--text);
        }

        /* Form Container */
        .te-panel {
            background: var(--surface-dark);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.5);
        }

        /* Form Styling */
        form {
            margin-top: 20px;
        }

        /* Form Label */
        .form-label {
            color: var(--text);
            font-weight: 600;
            font-size: 14px;
        }

        /* Form Fields */
        .form-control,
        .form-select {
            background-color: var(--bg-dark);
            color: var(--text);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: none;
        }

        /* Form Validation */
        .needs-validation .form-control:invalid,
        .needs-validation .form-select:invalid {
            border-color: #dc3545;
        }

        .needs-validation .form-control:valid,
        .needs-validation .form-select:valid {
            border-color: #28a745;
        }

        /* Form Validation Feedback */
        .invalid-feedback,
        .valid-feedback {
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
            border-radius: 5px;
            padding: 12px 20px;
        }

        .btn-primary {
            background-color: var(--primary);
            border: none;
            color: var(--text);
        }

        .btn-primary:hover {
            background-color: rgba(1, 125, 199, 0.8);
        }

        /* Button Group */
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        /* Radio Button Styling */
        .form-check-label {
            color: var(--text);
            font-size: 14px;
        }

        /* Modal Styling (For any modals in the form) */
        .modal-content {
            background: var(--surface-dark);
            color: var(--text);
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header {
            background: var(--primary);
            color: var(--text);
            padding: 15px;
        }

        .modal-footer {
            background: var(--surface-dark);
            padding: 15px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-footer .btn {
            font-weight: 600;
        }

        .modal-footer .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .modal-footer .btn-outline-primary:hover {
            background-color: var(--primary);
            color: var(--bg-dark);
        }

        /* Hover effect for Select and Input */
        .form-control:hover,
        .form-select:hover {
            background-color: var(--surface-dark);
        }

        /* Radio Buttons and Code Section */
        .code {
            display: none;
        }

        .code input {
            margin-top: 5px;
        }

        /* Responsive Design for Form */
        @media (max-width: 767px) {
            .form-label {
                font-size: 12px;
            }

            .form-control,
            .form-select {
                font-size: 14px;
            }
        }
    </style>

    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4">
                <div class="col-auto">
                    <h2 class="mb-0 mt-2">edit</h2>
                </div>
            </div>
            <div class="te-panel">
                <div class="card-body">
                    <form class="row g-3 needs-validation was-validated" method="post"
                        action="{{ route('admin.task.update', $task->id) }}" novalidate="">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom01">Title</label>
                            <input class="form-control" name="title" id="validationCustom01" placeholder="ENTER TITLE"
                                type="text" value="{{ $task->title }}" required="">
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom04">Social Media Type</label>
                            <select class="form-select" name="social_media" id="validationCustom04" required="">
                                @if (isset($task->social_media))
                                    <option selected="" hidden value="{{ $task->social_media ?? '' }}">
                                        {{ $task->social_media ?? '' }}</option>
                                @endif
                                <option disabled="" value="">Choose...</option>
                                <option value="facebook">Facebook</option>
                                <option value="instagram">Instagram</option>
                                <option value="youtube">Youtube</option>
                                <option value="tiktok">Tiktok</option>
                                <option value="twitter">Twitter</option>
                                <option value="whatsapp">Whatsapp</option>
                                <option value="taskandearn">Task & Earn</option>
                                <option value="website">Website</option>
                            </select>
                            <div class="invalid-feedback">Please select a valid Social Media Platform.</div>
                        </div>


                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom04">Task Type</label>
                            <select class="form-select" name="task_type" id="validationCustom04" required="">
                                @if (isset($task->task_type))
                                    <option selected="" hidden value="{{ $task->task_type ?? '' }}">
                                        {{ $task->task_type ?? '' }}</option>
                                @endif
                                <option disabled="" value="">Choose...</option>
                                <option value="video">Video</option>
                                <option value="post">Post</option>
                                <option value="reel">Reel</option>
                                <option value="channel">Channel</option>
                                <option value="invite">Invite</option>
                                <option value="review">Review</option>
                            </select>
                            <div class="invalid-feedback">Please select a valid task type.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom04">CODE Exist IN Video OR Post?</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" id="code" type="radio" checked=""
                                        name="code" value="not" />
                                    <label class="form-check-label" for="inlineRadio1">NOT</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" id="code" type="radio" name="code"
                                        value="yes" />
                                    <label class="form-check-label" for="inlineRadio2">YES</label>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6 code d-none">
                            <label class="form-label" for="validationCustom02">Code</label>
                            <input class="form-control" name="code_number" id="validationCustom02"
                                placeholder="ENTER CODE HERE..." type="text" value="{{ $task->code_number ?? '' }}">
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom02">Amount</label>
                            <input class="form-control" name="amount" id="validationCustom02" placeholder="ENTER AMOUNT"
                                type="text" value="{{ $task->amount ?? '' }}" required="">
                            <div class="valid-feedback">Looks good!</div>
                        </div>



                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom02">Duration</label>
                            <input class="form-control" name="duration" id="validationCustom02"
                                placeholder="Enter duration is seconds" type="number"
                                value="{{ $task->duration ?? '' }}" required="">
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="validationCustom02">ADD LINK</label>
                            <input class="form-control" name="link" id="validationCustom02"
                                placeholder="ADD LINK HERE" type="text" value="{{ $task->link ?? '' }}"
                                required="">
                            <div class="valid-feedback">Looks good!</div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    @endsection

    @section('js')
        <script>
            $('input[type=radio]').change(function() {
                if (this.value == 'yes') {
                    $(".code").removeClass('d-none');
                } else {
                    $(".code").addClass('d-none');
                }

            });
        </script>

    @endsection
