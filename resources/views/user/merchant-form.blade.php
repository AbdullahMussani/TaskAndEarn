@extends('layouts.user')
@section('title','Be a Merchant')
@section('content')
<div class="main-section">
    <div class="tf-container">
        <h1>Be A Merchant</h1>
        <div class="card mt-2">
            <div class="card-body">
                <h4 class="text-warning">Important Note!</h4>
                <p>
Once you convert your user account to a merchant account, you will no longer be able to revert back to a standard user account. Please carefully consider this decision before proceeding with the merchant registration process. By becoming a merchant, you will gain access to specialized features and responsibilities that are exclusive to merchant accounts, including the ability to manage referrals, track targets, and receive salary and incentives based on your performance.
If you have any questions or concerns regarding this transition, please reach out to our support team for assistance before proceeding.</p>
            </div>
        </div>

        <div class="card mt-16">
            <div class="card-body">
                 <form action="{{route('user.merchant.store')}}" method="post" enctype="multipart/form-data">
                   @csrf
                    <fieldset class="mt-20 input-icon">
                    <label class="" for="">Select Merchant Packages <span class="text-danger">*</span></label>
                    <select name="merchant_id"  class="form-select"  id="plan"  required>
                    <option selected="" disabled="" value="">Choose Packages...</option>
                        @foreach($plans as $plan)
                        <option  value="{{ $plan->id }}" data-security="{{ $plan->security_deposit }}" data-refftarget="{{ $plan->reff_target }}" data-cardtarget="{{ $plan->card_target }}"  data-salary="{{ $plan->basic_salary }}" data-incentive="{{ $plan->incentive }}" data-totalsalary="{{ $plan->total_salary }}">{{$plan->title ?? ''}}</option>
                       @endforeach
                    </select>
                    </fieldset>

                    <div id="plan-details" style="margin-top: 20px;">
                    <h4>Package Details:</h4>
                    <p><strong>Security Deposit:</strong> <span id="security">-</span></p>
                    <p><strong>Referral Target:</strong> <span id="reff-target">-</span></p>
                    <p><strong>Card Target:</strong> <span id="card-target">-</span></p>
                    <p><strong>Basic Salary:</strong> <span id="basic-salary">-</span></p>
                    <p><strong>Incentive:</strong> <span id="incentive">-</span></p>
                    <p><strong>Total Salary:</strong> <span id="total-salary">-</span></p>
                    </div>
                
            </div>
        </div>
    
        <div class="card mt-16">
            <div class="card-body">
            <h4>Add Security Deposit</h4>
           

             <fieldset class="mt-20">
              <label class="" for="">Amount <span class="text-danger">*</span></label>
              <input type="text" class="form-control" readonly id="amount" placeholder="Enter Amount" value="" name="amount" required>
              </fieldset>
                <fieldset class="mt-20 input-icon">
                <label class="form-label" for="">Payment Method <span class="text-danger">*</span></label>
                <select name="payment_method"  class="form-select text-success" id="payment-method" required>
                    <option selected="" disabled="" value="">Choose...</option>
                    <option value="bank-transfer">Bank Transfer</option>
                  
                </select>
                </fieldset>
                <div class="text-success mt-16" id="bank-details" style="display:none;">
            <p>Bank Name: Habib Metro Politen</p>
            <p>Account Title: Task Media Management </p>
            <p>Account Number: 6983129319714149394</p>
            <p>IBAN: PK88MPBL9831737140149394</p>
            </div>
            
          

            <fieldset class="mt-20 ">
              <label class="form-label" for="">Transaction ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Transaction ID" value="" name="trans_id" required>
              </fieldset>

              <fieldset class="mt-20 input-upload up-lg">
              <label class="form-label" for="">Proof <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="attachment" required>
                </fieldset>

                <label for="confirm_deposit " class="mt-20">
                    <input type="checkbox" id="confirm_deposit" name="confirm_deposit" required>
                    I confirm that I have reviewed the security deposit amount and agree to proceed with the selected package.
                    <a href="{{route('merchant.tos')}}" target="_blank" class="  text-primary">(terms & conditions)</a>
                </label>
                <div class="d-flex gap-16 mt-20">
                   
                    <button type="submit" class="tf-btn primary">Apply For Merchant</button>
                </div>
             </div>
        </div>
        </form>
    </div>
</div>

@endsection
@section('js')
<script>
    // JavaScript to display selected plan details
    document.getElementById('plan').addEventListener('change', function () {
        var selectedOption = this.options[this.selectedIndex];
        var security = selectedOption.getAttribute('data-security');
        var refftarget = selectedOption.getAttribute('data-refftarget');
        var cardtarget = selectedOption.getAttribute('data-cardtarget');
        var basicsalary = selectedOption.getAttribute('data-salary');
        var incentive = selectedOption.getAttribute('data-incentive');
        var totalsalary = selectedOption.getAttribute('data-totalsalary');

        
        // Update the plan details section
        document.getElementById('security').textContent = security ? `${security}PKR` : '-';
        document.getElementById('reff-target').textContent = refftarget ? `${refftarget}` : '-';
        document.getElementById('card-target').textContent = cardtarget ? cardtarget : '-';
        document.getElementById('basic-salary').textContent = basicsalary ? `${basicsalary}PKR` : '-';
        document.getElementById('incentive').textContent = incentive ? incentive : '-';
        document.getElementById('total-salary').textContent = totalsalary ? totalsalary : '-';
        document.getElementById('amount').value = security ? `${security}` : 'Select a plan to see the amount';

    });
</script>

<script>
  $('#currency').on('change', function() {
  var selectedCurrency = $(this).val();
  var amount = $('#amount').val();

  if (selectedCurrency === 'PKR') {
    var usdAmount = amount / 270;
    $('#result').text(usdAmount.toFixed(2) + ' USD');
  } else if (selectedCurrency === 'USD') {
    $('#result').text(amount + ' USD');
  }
});

$('#amount').on('input', function() {
  var selectedCurrency = $('#currency').val();
  var amount = $(this).val();

  if (selectedCurrency === 'PKR') {
    var usdAmount = amount / 270;
    $('#result').text(usdAmount.toFixed(2) + ' USD');
  } else if (selectedCurrency === 'USD') {
    $('#result').text(amount + ' USD');
  }
});
</script>
<script>
      $(document).ready(function() {
        $('#payment-method').on('change', function() {
          var selectedMethod = $(this).val();
          if (selectedMethod === 'bank-transfer') {
            $('#bank-details').show();
            $('#usdt-wallet-details').hide();
          } else if (selectedMethod === 'usdt-wallet') {
            $('#bank-details').hide();
            $('#usdt-wallet-details').show();
          }
        });
      });
    </script>

@endsection