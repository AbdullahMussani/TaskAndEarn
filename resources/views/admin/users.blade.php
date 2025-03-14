@extends('layouts.admin')
@section('title','Users')
@section('content')

<div class="content">
@if(Session::has('message'))
		<div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
			<strong>Message!</strong> {{ Session::get('message') }}
		</div>
@endif
  @if(count($errors) > 0)
      <div class="alert alert-danger ">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
  @endif
  <div class="btn-group">
  <button data-bs-toggle="modal" data-bs-target="#addBalance" type="button" class="btn btn-warning"><i class="fa fa-plus"></i> Add Balance</button>
  <button data-bs-toggle="modal" data-bs-target="#upgradePlan" type="button" class="btn btn-success"><i class="fa fa-plus"></i> Upgrade Plan</button>

  </div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive">
          <table class="table table-striped table-bordered table-hover users" id="">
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
 <!-- add Balance Model -->
<div class="modal fade" id="upgradePlan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Upgrade Plan</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.update.plan')}}" method="post">
       @csrf
  
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" name="username" id="username" class="form-control" placeholder=""  required>
        </div>
      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Plan') <span class="text-danger">*</span></label>
            <select name="plan" class="form-select" id="">
              @foreach($plans as $data)
              <option value="{{$data->id}}">{{$data->title}}</option>
              @endforeach
            </select>
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Balance Type') <span class="text-danger">*</span></label>
            <select name="payment_method" class="form-select" id="">
              <option value="balance">Earning Balance</option>
              <option value="deposit">Deposit Balance</option>
            </select>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>


<!-- add Balance Model -->
<div class="modal fade" id="addBalance" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">add Balance</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="{{route('admin.balance.update')}}" method="post">
       @csrf
  
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" name="username" id="username" class="form-control" placeholder=""  required>
        </div>
      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Balance Amount') <span class="text-danger">*</span></label>
            <input type="text" name="balance" class="form-control" placeholder="Enter Balance Amount"  required>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>



<!-- Rejected Model -->
<div class="modal fade" id="changeParentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Parent</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="userId">
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" readonly name="username" id="userna" class="form-control" placeholder=""  required>
        </div>
      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Parent Username') <span class="text-danger">*</span></label>
            <input type="text" name="parent_id" class="form-control" placeholder="Enter Parent Username"  required>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>


<!-- Change Password -->
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Password</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input class="userId" type="hidden" name="id" id="">
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" name="username" id="" class="form-control username" readonly placeholder=""  required>
        </div>
      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('New Password') <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" placeholder="Enter New Password"  required>
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Confirm Password') <span class="text-danger">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Enter Confirm Password"  required>
        </div>
      </div>
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>


<!-- Add To Block -->
<div class="modal fade" id="blockModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Change Password</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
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
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
      </form>
    </div>
  </div>
</div>


<!-- Promo Model -->
<div class="modal fade" id="addPromoModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Promo</h5><button class="btn btn-close p-1" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <form action="" method="post">
       @csrf
        <input type="hidden" name="id" id="id">
        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Username')</label>
            <input type="text" name="username" id="user" value="" class="form-control " readonly placeholder=""  required>
        </div>
      <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Discount') %<span class="text-danger">*</span></label>
            <input type="text" name="discount" class="form-control" placeholder="Enter Discount Percentage"  required>
        </div>

        <div class="form-group">
            <label class="font-weight-bold mt-2">@lang('Code')<span class="text-danger">*</span></label>
            <input type="text" name="code" class="form-control" placeholder="Enter Promo Code"  required>
        </div>
      </div> 
      <div class="modal-footer">
      <button class="btn btn-outline-primary" type="submit" >Submit</button>  
      <button class="btn btn-outline-warning" type="button" data-bs-dismiss="modal">Cancel</button></div>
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
        "order": [[ 0, "desc" ]],
        
        ajax: "{{ route('admin.users.ajax') }}",
        data: {},
        columns: [
            {data: 'id', name: 'id',"orderable": true, "searchable": true},
            {data: "name", name: 'name', "orderable": true, "searchable": true},
            {data: 'username', name: 'username', "orderable": true, "searchable": true},
           
            {data: "parentId", name: 'parentId', defaultContent: 'n/a', "orderable": true, "searchable": true},
            {data: "email", name: 'email', "orderable": true, "searchable": true},
            {data: "plan", name: 'plan'},
            {data: "referrals", name: 'referrals', defaultContent: 'n/a',  "orderable": true, "searchable": true},
            {data: "balance", name: 'balance'},
            {data: "role", name: 'role', "orderable": true, "searchable": true},
           
            {data: "status", name: 'status',
                'render': function (data, type, row) {
                    if(row.status == 'active'){
                      return '<span class="badge bg-success">Active</span>';
                    }
                    else if(row.status == 'blocked'){
                        return '<span class="badge bg-danger">Blocked</span>';
                    }
                   
                    else{
                        return row.status;
                    }
                }
            },
             {data: "promo", name: 'promo', defaultContent: 'n/a'},
            {data: "created_at", "title": "Created At", "orderable": true, "searchable": true,
            'render': function (data, type, row) {
                var created_date = new Date(row.created_at);
                            return created_date.toISOString().slice(0, 10);
                    }
            },
            
            {data: "action", name: 'action'},
        ]
    });
}

});

</script>
<script>
$(document).ready(function(){
    $(document).on("click", ".changeBtn", function(e){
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
    $(document).on('click', '.blockBtn', function(){
            var modal = $('#blockModal');
            modal.find('form').attr('action', $(this).data('link'));
            $('#usrId').val($(this).data('usrid'));
            modal.modal('show');
        });
</script>


<script>
    "use strict";
    $(document).on('click', '.changePassword', function(){
            var modal = $('#changePasswordModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('.userId').val($(this).data('id'));
            $('.username').val($(this).data('username'));
          
            modal.modal('show');
        });
</script>

<script>
    "use strict";
    $(document).on('click', '.addPromo', function(){ 
            var modal = $('#addPromoModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#id').val($(this).data('userid'));
            $('#user').val($(this).data('user'));
          
            modal.modal('show');
        });
</script>
@endsection