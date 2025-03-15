
<h4>KYC Detail</h4>      
@if(isset($userkyc) && $userkyc->status == 'pending')
     <span class="badge bg-primary mt-16">Your Kyc Detail Submited For Approvel. Thanks!</span>
@elseif(isset($userkyc) && $userkyc->status == 'approved')
<span class="badge bg-success mt-16">Kyc Approved!</span>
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
@section('js')
<script>
$(document).ready(function () {
    $("#myForm").submit(function (e) {
        let isValid = true;
        let allowedExtensions = ["jpg", "jpeg", "png"];
        let maxSize = 2 * 1024 * 1024; // 3MB in bytes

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