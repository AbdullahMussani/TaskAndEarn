@extends('layouts.admin')
@section('title', 'Disable Tasks')
@section('content')

    <style>
        /* Custom button color class */
        .btn-custom {
            background-color: #111 !important;
            color: #fff !important;
            border: 1px solid #333 !important;
            padding: 6px 15px !important;
            font-weight: 600;
            border-radius: 5px;
            transition: background-color 0.25s ease;
        }

        .btn-custom:hover {
            background-color: #555 !important;
            border-color: #555 !important;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            
            margin-top: 20px;
            margin-bottom: 20px;
        }

        /* =========================================
                           UNIVERSAL FIX — NO LINE BREAK IN COLUMNS
                        ========================================= */
        /* Prevent Title Column from breaking into multiple lines */
        table td:nth-child(2),
        table th:nth-child(2) {
            white-space: nowrap !important;
            max-width: 300px;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
        }
    </style>


    <div class="content">

        <div class="mb-9">
            <div class="row g-3 mb-4 mt-2">
                <div class="col-auto">
                    <h2 class="mb-0">Disable Tasks</h2>
                </div>
            </div>
            <div class="btn-group">
                <a href="{{ route('admin.task.create') }}" class="btn btn-custom"><span
                        class="fas fa-plus me-2"></span>
                    ADD NEW</a>
                <a href="{{ route('admin.tasks') }}" class="btn btn-custom"><span
                        class="fas fa-arrow-up me-2"></span>
                    Active Tasks</a>
                <a href="{{ route('admin.tasks.disable') }}" class="btn btn-custom"><span
                        class="fas fa-arrow-up me-2"></span> Disable Tasks</a>
            </div>
            <div class="te-panel">
                <div class="">
                    <div class="table-responsive">
                        <table class="table te-table align-middle mb-0 ajaxtable" id="ajaxtable">
                            <thead>
                                <th>#</th>
                                <th>Title</th>
                                <th>Task Type</th>
                                <th>Social Media</th>
                                <th>Link</th>
                                <th>Total Views</th>
                                <th>View By</th>
                                <th>Earning</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    @endsection
    @section('js')
        <script>
            $(document).ready(function() {
                getAjaxDataTable();

                function getAjaxDataTable() {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $('#ajaxtable').DataTable({
                        processing: true,
                        serverSide: true,
                        autoWidth: false,
                        pageLength: 10,
                        scrollX: false,
                        // Latest tasks first (highest ID)
                        "order": [
                            [0, "desc"]
                        ],
                        ajax: "{{ route('admin.tasks.disable.ajax') }}",

                        data: {},
                        columns: [{
                                data: 'id',
                                name: 'id',
                                "orderable": true,
                                "searchable": true
                            },
                            {
                                data: 'title',
                                name: 'title',
                                "orderable": true,
                                "searchable": true,
                                defaultContent: 'n/a',
                            },
                            {
                                data: "task_type",
                                name: 'task_type',
                                "orderable": true,
                                "searchable": true,
                                defaultContent: 'n/a',
                            },
                            {
                                data: "social_media",
                                name: 'social_media',
                                defaultContent: 'n/a',
                            },
                            {
                                data: "link",
                                name: 'link',
                                defaultContent: 'n/a',
                            },
                            {
                                data: "views",
                                name: 'views',
                                defaultContent: 'n/a',
                            },
                            {
                                data: "viewby",
                                name: 'viewby',
                                defaultContent: 'n/a',
                            },
                            {
                                data: "amount",
                                render: $.fn.dataTable.render.number(',', '.', 6, ''),
                                name: 'amount',
                                defaultContent: 'n/a',
                            },
                            {
                                data: "created_at",
                                "title": "Created At",
                                "orderable": true,
                                "searchable": true,
                                'render': function(data, type, row) {
                                    var created_date = new Date(row.created_at);
                                    return created_date.toISOString().slice(0, 10);
                                }
                            },

                            {
                                data: "status",
                                name: 'status',
                                'render': function(data, type, row) {
                                    if (row.status == 'active') {
                                        return '<span class="badge bg-success">Active</span>';
                                    } else if (row.status == 'cancel') {
                                        return '<span class="badge bg-danger">Cancel</span>';
                                    } else if (row.status == 'revert') {
                                        return '<span class="badge bg-warning">Revert</span>';
                                    } else if (row.status == 'pending') {
                                        return '<span class="badge bg-primary">Pending</span>';
                                    } else if (row.status == 'disable') {
                                        return '<span class="badge bg-info">Disable</span>';
                                    }
                                }
                            },
                            {
                                data: "action",
                                name: 'action',
                                defaultContent: 'n/a',
                            },
                        ]
                    });
                }
            });
        </script>
    @endsection
