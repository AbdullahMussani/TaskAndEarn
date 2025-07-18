@extends('layouts.user')
@section('title','Purchase Spins')
@section('content')

<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Purchase Spins</h3>
      </div>

<div class="card">
    <div class="card-body">
    <div class="">
    <h2 class="text-xl font-bold mb-4">Purchase Spins</h2>

    @if(session('success'))
        <div class="bg-green-200 text-green-800 p-3 mb-4 rounded">{{ session('success') }}</div>
    @endif

        {{-- Bank Details --}}
        <div class="bg-gray-100 p-4 rounded mb-4">
            <h4 class="font-semibold mb-2 text-lg">Deposit to Bank</h4>
            <p><strong>Bank Name:</strong> Bank Al falha</p>
            <p><strong>Account Title:</strong> Task Media Management</p>
            <p><strong>Account Number:</strong> PK85ALFH0719001009913841 </p>
        </div>

        {{-- Spin Purchase Form --}}
        <form action="{{ route('user.spin.purchase.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label for="spin_count" class="font-semibold">Number of Spins</label>
            <input type="number" name="spin_count" id="spin_count" class="w-full p-2 border rounded mb-3" required oninput="calculateAmount()">

            <label for="amount_display" class="font-semibold">Amount (PKR)</label>
            <input type="text" id="amount_display" class="w-full p-2 border rounded mb-3" readonly>

            <label for="transaction_id" class="font-semibold">Transaction ID</label>
            <input type="text" name="transaction_id" id="transaction_id" class="w-full p-2 border rounded mb-3" required>

            <label for="payment_proof" class="font-semibold">Attach Payment Proof (screenshot/receipt)</label>
            <input type="file" name="payment_proof" id="payment_proof" accept="image/*,.pdf" class="w-full p-2 border rounded mb-4" required>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-3 rounded w-full">Submit Purchase Request</button>
        </form>
    </div>
    </div>
</div>
<div class="card mt-20">
<div class="card-body">
<div class="table-responsive">
        <table class="table text-white datatable">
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
            @foreach($spins as $data)
            <tr>
            <td>{{$data->id}}</td>
                <td>{{$data->user->username ?? 'n/a'}}</td>
                <td>{{$data->spin_count ?? '0'}}</td>
                <td>{{number_format($data->amount,2)}}</td>
                <td>PKR</td>
                <td>{{$data->transaction_id ?? ''}}</td>
                @if($data->status == 'pending')
                <td><span class="badge bg-primary">Pending</span></td>
                @elseif($data->status == 'cancel')
                <td><span class="badge bg-danger">Cancel</span></td>
                @elseif($data->status == 'approved')
                <td><span class="badge bg-success">Approved</span></td>
                @else
                  <td><span class="badge bg-warning">{{$data->status}}</span></td>
                @endif
                <td><button class="btn-info btn badge detailBtn"
                        data-admin_feedback="{{$data->remarks}}"><i
                class="fas fa-info"></i></button></td>
                @if(isset($data->payment_proof))
                <td>
                   <button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/{{$data->payment_proof ?? ''}}" style="cursor: pointer; font-size: 20px;"><i class="fa fa-eye " ></i></button>
                </td>
                @else 
                <td>N/A</td>
                @endif
                <td>{{$data->created_at}}</td>
            </tr>
            @endforeach
           
            </tbody>
        </table>
        </div>
</div>    
</div>
</div>
</div>



<!-- detail Model -->
<div class="modal fade " id="detailModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
              <h4 class="modal-title fw-6">Remarks</h4>
             </div>
            <div class="modal-body">
                <p class="text-body-tertiary lh-lg mb-0"><div class="feedback"></div> </p>
            </div>
            <div class="d-flex gap-16 mt-20">
                <button type="button" class="tf-btn secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div> 
    </div>
</div>


<!-- image Model -->
<div class="modal fade " id="imageModal">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-16">
            <div class="modal-header justify-content-center">
              <h4 class="modal-title fw-6">Attachmant Preview</h4>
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
        document.getElementById('amount_display').value = count * 150 || 0;
    }
</script>
<script>
    "use strict";
    $('.detailBtn').on('click', function () {
            var modal = $('#detailModal');
            var feedback = $(this).data('admin_feedback');
            modal.find('.feedback').html(`<p> ${feedback} </p>`);
            modal.modal('show');
        });
    </script>
    <script>
    $(document).ready(function(){
        $(".view-image").click(function(){
            var imageUrl = $(this).data("image");
            $("#modalImage").attr("src", imageUrl);
        });
    });
</script>
@endsection