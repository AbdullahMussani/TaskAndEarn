<div class="modal fade" id="addWithdraw" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Withdraw Balance</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
          <form action="{{route('admin.withdraw.request')}}" method="post" >
            @csrf
            <fieldset class="mt-20 input-fill">
              <label for="">Username</label>
            <input type="text" class="form-control" id="username" placeholder="Enter username">
            </fieldset>
              <div class="text-danger mt-20" id="error-message"></div>
            <fieldset class="mt-20 input-fill">
            <label class="form-label" for="">Withdraw Method</label>
						<select name="withdraw_method"  class="form-select" id="withdraw-method" required>
						<option selected="" disabled="" value="">Choose...</option>
            <option value="task-earning">Task Earning Balance</option>
            <option value="profit-balance">Profit Balance</option>
            <option value="level-income">Level Income</option>
						</select>
            </div>
            </fieldset>
            <fieldset class="mt-20 input-fill">
            <label class="form-label" for="">Payment Method</label>
            <select class="form-select" id="user-accounts">
            <option selected="" disabled="" value="">Choose...</option>
            </select>
            </fieldset>

            <fieldset class="mt-20 input-fill">
                <label class="form-label" for="">Available Balance</label>
                <input type="text" id="balance" class="form-control" readonly value="">
              </fieldset>

              <fieldset class="mt-20 input-fill">
              <label class="form-label" for="">Amount</label>
              <input type="text" class="form-control" placeholder="Enter Amount" value="" name="amount" required>
              <small class="text-danger">NOTE! 5% fee deducted on every transaction.</small>
              </fieldset>

            <div class="table-responsive">
            <table class="table table-dark mt-3" id="payment-method-details">
                <thead class="thead-dark">
                    <tr>
                      <th>Type</th>
                      <th>Account Title</th>
                      <th>Account Number</th>
                    </tr>
                </thead>
            <tbody>
            </tbody>
            </table>
            </div>
              
            <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
        </form>
        </div>
        </div>
    </div>
    
    @section('js')
    
    <script>
       $(document).ready(function() {
        $('#username').on('keyup', function() {
            var username = $(this).val();
            $.ajax({
                type: 'GET',
                url: "{{route('admin.user.accounts')}}",
                data: { username: username },
                dataType: 'json',
                success: function(data) {
                  if (data.error) {
                        $('#error-message').text(data.error);
                    } else {
                    $('#user-accounts').empty();
                    $('#user-accounts').append('	<option selected="" disabled="" value="">Choose...</option>');
                    $.each(data, function(key, value) {
                        $('#user-accounts').append('<option value="' + value.id + '">' + value.account_type + '</option>');
                    });
                  }
                }
            });
        });
      });
</script>
<script>
  $(document).ready(function() {
  $('#user-accounts').on('change', function() {
    var paymentMethodId = $(this).val();
    $.ajax({
      type: 'GET',
      url: '/get-payment-method-details/' + paymentMethodId,
      success: function(data) {
        var html = '';
        html += '<tr>';
        if(data.account_type == 'bank'){
          html += '<td>' + data.bank_name + '</td>';
        }
        else{
          html += '<td>' + data.account_type + '</td>';
        }
        html += '<td>' + data.account_title + '</td>';
        html += '<td>' + data.account_number + '</td>';
        html += '</tr>';
        $('#payment-method-details tbody').html(html);
      }
    });
  });
});

</script>
    @endsection