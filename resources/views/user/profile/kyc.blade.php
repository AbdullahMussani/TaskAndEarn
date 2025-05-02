@extends('layouts.user')
@section('title','KYC Detail')
@section('css')
<style>
    .kyc-table {
        width: 100%;
        max-width: 700px;
        margin: 0 auto;
        border-collapse: collapse;
        border: 1px solid #dee2e6;
    }

    .kyc-table th,
    .kyc-table td {
        padding: 12px 16px;
        border: 1px solid #dee2e6;
        vertical-align: middle;
        background-color: #fff;
    }

    .kyc-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        text-align: left;
        width: 40%;
    }

    @media (max-width: 576px) {
        .kyc-table th,
        .kyc-table td {
            padding: 10px;
            font-size: 14px;
        }
    }
</style>

@endsection
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-16">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>KYC Detail</h3>
    </div>
  
@if(isset($userkyc) && $userkyc->status == 'pending')
<div class="card mt-16">
    <div class="card-body">
<div class="d-flex justify-content-center mt-4">
    <table class="table kyc-table">
    <tbody>
        <tr>
            <th style="width: 30%;">Full Name</th>
            <td>{{ $userkyc->full_name }}</td>
        </tr>
        <tr>
            <th>Identity Type</th>
            <td>{{ ucwords(str_replace('_', ' ', $userkyc->identity_type)) }}
            </td>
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
            <td>{{ $user->phone_number ?? ''}}</td>
        </tr>
        <tr>
            <th>Country</th>
            <td>{{ $userkyc->country ?? ''}}</td>
        </tr>
        <tr>
            <th>City</th>
            <td>{{ $userkyc->city ?? ''}}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($userkyc->status === 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($userkyc->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-danger">Rejected</span>
                @endif
            </td>
        </tr>
    </tbody>
</table>
</div>
</div>
</div>

@elseif(isset($userkyc) && $userkyc->status == 'approved')
<div class="card mt-16">
    <div class="card-body">
<div class="d-flex justify-content-center mt-4">
    <table class="table kyc-table">
    <tbody>
        <tr>
            <th style="width: 30%;">Full Name</th>
            <td>{{ $userkyc->full_name }}</td>
        </tr>
        <tr>
            <th>Identity Type</th>
            <td>{{ ucwords(str_replace('_', ' ', $userkyc->identity_type)) }}
            </td>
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
            <td>{{ $user->phone_number ?? ''}}</td>
        </tr>
        <tr>
            <th>Country</th>
            <td>{{ $userkyc->country ?? ''}}</td>
        </tr>
        <tr>
            <th>City</th>
            <td>{{ $userkyc->city ?? ''}}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                @if($userkyc->status === 'approved')
                    <span class="badge bg-success">Approved</span>
                @elseif($userkyc->status === 'pending')
                    <span class="badge bg-warning text-dark">Pending</span>
                @else
                    <span class="badge bg-danger">Rejected</span>
                @endif
            </td>
        </tr>
    </tbody>
</table>
</div>
</div>
</div>
@elseif(isset($userkyc) && $userkyc->status == 'cancel')
<span class="badge bg-danger mt-16">Your Kyc Detail Cancel!. Due to  {{$userkyc->remarks ?? ''}}</span>

<form id="myForm" action="{{route('user.kyc.update',$userkyc->id)}}" method="post"  enctype="multipart/form-data" class="mt-4">
        @csrf
        <div class="row">
        <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Full Name <span class="text-danger">(As per Identity)</span></label>
                <input type="text" class="form-control" name="full_name" value="{{$userkyc->full_name ?? ''}}" required>
                </div>
            </div>

            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Whatsapp Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="phone_number" value="{{$userkyc->phone_number ?? ''}}" required>
                </div>
            </div>

            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label" for="">Identity Type <span class="text-danger">*</span></label>
                <select name="identity_type" class="form-select" required id="">
                    
                    <option value="identity_card">Identity Card</option>
                    <option value="passport">Passport</option>
                    <option value="driving_license">Driving License</option>
                </select>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control"  name="identity_number" value="{{$userkyc->identity_number ?? ''}}" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Picture (Front Side) <span class="text-danger">*</span></label>
                <input type="file" class="form-control"  name="identity_front_side" value="" accept="image/*" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Picture (Back Side) <span class="text-danger">*</span></label>
                <input type="file" class="form-control"  name="identity_back_side" value="" accept="image/*" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label" for="">Country <span class="text-danger">*</span></label>
                <select name="country" class="form-select" id="" required>
                    <option hidden value="Pakistan">Pakistan</option>
                    @foreach($countries as $data)
                    <option value="{{$data->name}}">{{$data->name}}</option>
                    @endforeach
                </select>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">City <span class="text-danger">*</span></label>
                <input type="text" class="form-control" value="{{$userkyc->city ?? ''}}" name="city" value="" required>
                </div>
            </div>
        </div>
            <div class="mb-2 mt-3">
            <button class="btn btn-primary" type="submit">Update Again</button>
            </div>
    </form>
@else
<form action="{{route('user.kyc.store')}}" method="post" id="myForm"  enctype="multipart/form-data" class="mt-4">
        @csrf
        <div class="row">
        <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Full Name <span class="text-danger">(As per Identity)</span></label>
                <input type="text" class="form-control" name="full_name" value="" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Whatsapp Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="phone_number" value="{{Auth::user()->phone_number ?? ''}}" required>
                </div>
            </div>

            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label" for="">Identity Type <span class="text-danger">*</span></label>
                <select name="identity_type" class="form-select" required id="">
                    <option value="identity_card">Identity Card</option>
                    <option value="passport">Passport</option>
                    <option value="driving_license">Driving License</option>
                </select>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Number <span class="text-danger">*</span></label>
                <input type="number" class="form-control"  name="identity_number" value="{{Auth::user()->identity_type ?? ''}}" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Picture (Front Side) <span class="text-danger">*</span></label>
                <input type="file" class="form-control"  name="identity_front_side" value="" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">Identity Picture (Back Side) <span class="text-danger">*</span></label>
                <input type="file" class="form-control"  name="identity_back_side" value="" required>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label" for="">Country <span class="text-danger">*</span></label>
                <select name="country" class="form-select" id="" required>
                    <option hidden value="Pakistan">Pakistan</option>
                    @foreach($countries as $data)
                    <option value="{{$data->name}}">{{$data->name}}</option>
                    @endforeach
                </select>
                </div>
            </div>
            <div class="col-md-6 mt-16">
                <div class="form-group">
                <label class="form-label " for="">City <span class="text-danger">*</span></label>
                <input type="text" class="form-control"  name="city" value="" required>
                </div>
            </div>
        </div>
            <div class="mb-2 mt-3">
            <button class="btn btn-primary" type="submit">Submit</button>
            </div>
    </form>
@endif
</div>
</div>
@endsection
@section('js')

<script>
$(document).ready(function () {
    $("#myForm").submit(function (e) {
        let isValid = true;
        let allowedExtensions = ["jpg", "jpeg", "png"];
        let maxSize = 4 * 1024 * 1024; // 3MB in bytes

        $(".error-message").remove(); // Clear previous errors

        function validateFile(input) {
            let file = input[0].files[0];
            let errorMessage = "";
            
            if (!file) {
                errorMessage = "This field is required.";
            } else {
                let fileName = file.name.toLowerCase();
                let fileSize = file.size;
                let fileExtension = fileName.split('.').pop();

                if (!allowedExtensions.includes(fileExtension)) {
                    errorMessage = "Invalid file type! Only JPG, JPEG, and PNG are allowed.";
                } else if (fileSize > maxSize) {
                    errorMessage = "File size exceeds 2MB limit.";
                }
            }

            if (errorMessage) {
                input.after(`<small class="text-danger error-message">${errorMessage}</small>`);
                return false;
            }

            return true;
        }

        if (!validateFile($("input[name='identity_front_side']"))) {
            isValid = false;
        }

        if (!validateFile($("input[name='identity_back_side']"))) {
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault(); // Prevent form submission
        }
    });
});
</script>
@endsection