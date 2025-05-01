@extends('layouts.user')
@section('title','P2P Wallet')

@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>P2P Wallet</h3>
      </div>
      <div class="row">
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Credits</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($totalCredit ?? '0',2)}} </h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Total Debits</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format($totalDebit,2)}}</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="card bg-dark">
                    <div class="card-body">
                        <h6 class="card-title text-white">Available Balance</h6>
                        <h6 class="card-subtitle mb-2 text-muted" id="total-users">${{number_format(Auth::user()->wallet_balance ?? '0',2)}}</h6>
                    </div>
                </div>
            </div>
        </div>
    
        @if (count($errors) > 0)
        <div class="alert alert-danger ">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
         @endif
    <button type="button" data-bs-toggle="modal" class="btn btn-warning mt-16" data-bs-target="#modal-wallet"><i class="fa-solid fa-sack-dollar"></i> Debit Wallet</button>
    <div class="card mt-16">
    <div class="card-body">
    <ul class="nav nav-underline fs-9" id="myTab" role="tablist">
       
        <li class="nav-item"><a class="nav-link active" id="home-tab" data-bs-toggle="tab" href="#credit-tab" role="tab" aria-controls="tab-home" aria-selected="true" >Credit</a></li>
        <li class="nav-item"><a class="nav-link" id="profile-tab" data-bs-toggle="tab" href="#debit-tab" role="tab" aria-controls="tab-profile" aria-selected="false">Debit</a></li>
        
    </ul>
    <div class="tab-content mt-3" id="myTabContent">
    <!-- For Credit -->
        <div class="tab-pane fade show active" id="credit-tab" role="tabpanel" aria-labelledby="home-tab">
        <div class="table-responsive">
        <table class="table text-white datatable">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>From</th>
                <th>Currency</th>
                <th>Amount</th>
                <th>Source</th>
                <th>Date</th>
                @if(app('request')->session()->get('back_to_admin'))
                 <th>Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($creditWallet as $data)
            <tr>
                <td>C{{$data->id}}</td>
                <td>{{$data->User->username}}</td>
                @if(isset($data->from_id))
                <td>{{$data->From->username ?? 'N/A'}}</td>
                @else
                <td>Withdrawal</td>
                @endif

                <td>USD</td>
                <td>${{ number_format($data->amount,2)}}</td>
                <td>{{$data->source ?? 'N/A'}}</td>
                <td>{{$data->created_at}}</td>
                @if(app('request')->session()->get('back_to_admin'))
                <td><a class="btn btn-primary" onclick="confirmation(event)" href="{{route('user.wallet.revert',$data->id)}}">Revert </a></td>
                @endif
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
        </div>
    <!-- end credit -->
    <!-- For debit -->
        <div class="tab-pane fade" id="debit-tab" role="tabpanel" aria-labelledby="profile-tab">
        <div class="table-responsive">
        <table class="table text-white datatable">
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
            @foreach($debitWallet as $data)
            <tr>
                <td>C{{$data->id}}</td>
                <td>{{$data->User->username}}</td>
                @if(isset($data->from_id))
                <td>{{$data->From->username ?? 'N/A'}}</td>
                @else
                <td>Withdrawal</td>
                @endif

                <td>USD</td>
                <td>${{ number_format($data->amount,2)}}</td>
                <td>{{$data->remarks ?? ''}}</td>
                <td>{{$data->source ?? 'N/A'}}</td>
                <td>{{$data->created_at}}</td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
        </div>
        <!-- End debit -->
    </div>   
    </div>
</div>

    </div>
</div>





 <!-- Debit Wallet modal -->
 <div class="modal modal--auto fade" id="modal-wallet" tabindex="-1" aria-labelledby="modal-wallet" aria-hidden="true">
      <div class="modal-dialog" role="document">
          <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
                <h4 class="modal-title fw-6">Debit Balance</h4>
            </div>
        <div class="modal-body">
          <form action="{{route('user.wallet.debit')}}" method="post" >
              @csrf
              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Debit Type</label>
              <select name="debit_type"  class="form-select " id="debit-type" required>
              <option selected="" disabled="" value="">Choose...</option>
              <option value="reinvest">Re Invest</option>
              <option value="p2p-transfer">P2P Transfer</option>
              <option value="card">Buy Card</option>
              </select>
              </div>
              </fieldset>

              <fieldset class="mt-20 input-fill cardpurchase">
                <label class="form-label" for="">Select Card</label>
                <select name="card" class="form-select" id="">
                    @foreach($plans as $plan)
                    <option value="{{$plan->id}}">{{$plan->title}} - ${{$plan->amount}}</option>
                    @endforeach
                </select>
              </fieldset>


              <fieldset class="mt-20 input-fill username">
                <label class="form-label" for="">Beneficiary Username</label>
                <input type="text" class="form-control" placeholder="Enter Beneficiary Username" name="username">
              </fieldset>

              <fieldset class="mt-20 input-fill">
                <label class="form-label" for="">Available Balance</label>
                <input type="text" id="" class="form-control balance" readonly value="{{Auth::user()->wallet_balance}}">
              </fieldset>
              <fieldset class="mt-20 input-fill amount">
              <label class="form-label" for="">Amount</label>
              <input type="text"  class="form-control" placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 0% fee deducted on every transaction.</small>
              </fieldset>
              <div class="d-flex gap-16 mt-20">
                <div class="btn-group">
                  <button type="button" class="tf-btn danger" data-bs-dismiss="modal">Close</button>
                  <button type="submit" class="tf-btn primary">Save</button>
                </div>
              </div>
          </form>
      </div>
  </div>
</div>

@endsection

@section('js')
<script>
      $(document).ready(function() {
        $('.username').hide();
        $('.cardpurchase').hide();
        $('.amount').show();
        $('#debit-type').on('change', function() {
          var selectedMethod = $('#debit-type').val();
          if (selectedMethod === 'reinvest') {
            $('.username').hide();
            $('.cardpurchase').hide();
            $('.amount').show();
          } 
          else if (selectedMethod === 'card') {
            $('.username').hide();
            $('.amount').hide();
            $('.cardpurchase').show();
          } 
          else{
            $('.username').show();
            $('.amount').show();
            $('.cardpurchase').hide();
          }
        });
      });
    </script>
@endsection