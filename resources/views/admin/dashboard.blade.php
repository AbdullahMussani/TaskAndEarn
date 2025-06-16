@extends('layouts.admin')
@section('title','Dashboard')
@section('content')

<div class="content">
<div class="mb-8">
    <h2 class="mb-2">Dashboard </h2>
</div>


    <button data-bs-toggle="modal" data-bs-target="#calculateProfit" class="btn btn-sm btn-success"><i class="fa-solid fa-calculator"></i> Calculate Profit Percentage</button>
    <div class="row">
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Users</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-users"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Deposits</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-deposit"></h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Investments</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="totalInvest"></h6>
                </div>
            </div>
        </div>

        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Withdraw</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-withdraw"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Tasks</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="total-tasks"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Active Task Worth</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="task-amount"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Task Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="task-earning"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Referral Earning</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="reff-earning"></h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mt-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Card Purchase</h5>
                    <h6 class="card-subtitle mb-2 text-muted" id="card-purchase"></h6>
                </div>
            </div>
        </div>

       
      </div>

  </div>




  <div class="modal fade" id="calculateProfit" tabindex="-1" aria-labelledby="calculateProfitLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="calculateProfitLabel">Calculate Profit Percentage</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="profitForm">
          @csrf
          <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                <label for="startDate" class="form-label">From</label>
                <input type="date" class="form-control" id="startDate" name="start_date" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                <label for="endDate" class="form-label">To</label>
                <input type="date" class="form-control" id="endDate" name="end_date" required>
                </div>
            </div>
          </div>
          
         
         
          <div class="mb-3">
                <label for="amount" class="form-label">Investment Amount</label>
                <input list="amountOptions" type="number" class="form-control" id="amount" name="amount" placeholder="Enter or select amount" required>
                
                <datalist id="amountOptions">
                    @foreach($investments as $data)
                    <option value="{{number_format($data->amount ?? '0',2)}}">
                    @endforeach
                </datalist>
            </div>

          <div class="row">
             <div class="col-md-6">
                <div class="mb-3">
                <label for="profitPercentage" class="form-label">Profit Percentage <span class="text-danger">(%)</span></label>
                <input type="text" class="form-control" id="profitPercentage" name="profit_percentage" readonly>
                </div>
             </div>
             <div class="col-md-6">
                <div class="mb-3">
                <label for="totalprofit" class="form-label">Total Profit <span class="text-danger">($)</span></label>
                <input type="text" class="form-control" id="totalProfit" name="total_profit" readonly>
                </div>
             </div>
          </div>
          

        
          <div id="errorMessage" class="text-danger d-none"></div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="calculateBtn">Calculate</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
    document.getElementById('calculateBtn').addEventListener('click', function() {
  const startDate = document.getElementById('startDate').value;
  const endDate = document.getElementById('endDate').value;
  const investmentAmount = document.getElementById('amount').value;
  const errorMessage = document.getElementById('errorMessage');
  
  if (!startDate || !endDate || !investmentAmount) {
    errorMessage.textContent = 'Both dates and investment amount field are required.';
    errorMessage.classList.remove('d-none');
    return;
  }

  errorMessage.classList.add('d-none');

  fetch("{{ route('admin.calculate.profit') }}", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: JSON.stringify({ start_date: startDate, end_date: endDate, investment_amount:investmentAmount})
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      document.getElementById('profitPercentage').value = data.profit_percentage;
      document.getElementById('totalProfit').value = data.profit;
    } else {
      errorMessage.textContent = data.message;
      errorMessage.classList.remove('d-none');
    }
  })
  .catch(error => {
    errorMessage.textContent = 'An error occurred. Please try again later.';
    errorMessage.classList.remove('d-none');
  });
});

</script>
<script>
    $(document).ready(function() {
        $.ajax({
            type: 'GET',
            url: "{{ route('admin.dashboard.data') }}",
            success: function(data) {
                $('#total-deposit').text(parseFloat(data.totalDeposit).toFixed(2));
                $('#total-withdraw').text(parseFloat(data.totalWithdraw).toFixed(3));
                $('#total-tasks').text(parseFloat(data.totalTasks).toFixed(2));
                $('#total-users').text(data.totalUsers);
                $('#totalInvest').text(parseFloat(data.totalInvest).toFixed(2));
                $('#task-earning').text(parseFloat(data.totalTaskEarning).toFixed(4));
                $('#task-amount').text(parseFloat(data.totalAmt).toFixed(4));
                $('#card-purchase').text(parseFloat(data.cardPurchase).toFixed(2));
                $('#reff-earning').text(parseFloat(data.totalReffEarning).toFixed(3));
            }
        });
    });
</script>
@endsection