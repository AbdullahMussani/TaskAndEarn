@extends('layouts.admin')
@section('title','Users')
@section('content')

<div class="content">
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
            <input type="text" name="username" id="username" class="form-control" placeholder=""  required>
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
            {data: 'id', name: 'id'},
            {data: "name", name: 'name'},
            {data: 'username', name: 'username'},
           
            {data: "parentId", name: 'parentId', defaultContent: 'n/a'},
            {data: "email", name: 'email'},
            {data: "plan", name: 'plan'},
            {data: "reff_lvl1", name: 'reff_lvl1'},
            {data: "balance", name: 'balance'},
            {data: "role", name: 'role'},
           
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
    "use strict";
    $(document).on('click', '.changeBtn', function(){
            var modal = $('#changeParentModal');
            modal.find('form').attr('action', $(this).data('action'));
            $('#userId').val($(this).data('id'));
            $('#username').val($(this).data('username'));
          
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