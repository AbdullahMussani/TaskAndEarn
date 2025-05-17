@extends('layouts.user')
@section('title','Team Bonus')
@section('content')
<div class="main-section">
    <div class="tf-container">
      <div class="section-title d-flex justify-content-between align-items-center mt-4">
      <a href="javascript:void(0);" class="icon back-btn"><i class="icon-back"></i></a>  
      <h3>Team Bonus</h3>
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
    
    <div class="card mt-16">
    <div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped table-bordered table-hover referrals" id="">
                        <thead>
                        <th>#</th>
                        <th>Username</th>
                        <th>From</th>
                        <th>Currency</th>
                        <th>Bonus</th>
                        <th>Percentage</th>
                        <th>Date</th>
                        </thead>
                    </table>   
       
        </div>
    </div>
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

        $('.referrals').DataTable({
            processing: true,
            serverSide: true,
            autoWidth: false,
            pageLength: 10,
            scrollX: false,
            order: [[ 6, "desc" ]],
            destroy: true, // In case of re-initializing

            ajax: "{{ route('user.team.bonus.ajax') }}",

            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'username', name: 'u.username', orderable: true, searchable: true },
                { data: 'from', name: 'from', orderable: false, searchable: false },
                { data: 'currency', name: 'currency', defaultContent: 'n/a', searchable: true },
                { data: 'amount', name: 'amount' },
                { data: 'percentage', name: 'percentage', searchable: false },
               
                {
                    data: 'created_at',
                    name: 'reff_earnings.created_at',
                    title: "Created At",
                    orderable: true,
                    searchable: true,
                    render: function (data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            const date = new Date(data);
                            return date.toISOString().slice(0, 10);
                        }
                        return data;
                    }
                }
            ]
        });
    }
});
</script>

@endsection