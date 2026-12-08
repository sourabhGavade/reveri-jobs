@extends('admin.layouts.admin_layout')
@section('content')
<style type="text/css">
    .table td, .table th {
        font-size: 12px;
        line-height: 2.42857 !important;
    }	
     .table tbody tr td:nth-child(1) {
        text-align: center;
    }
</style>
<div class="page-content-wrapper"> 
    <!-- BEGIN CONTENT BODY -->
    <div class="page-content"> 
        <!-- BEGIN PAGE HEADER--> 
        <!-- BEGIN PAGE BAR -->
        <div class="page-bar">
            <ul class="page-breadcrumb">
                <li> <a href="{{ route('admin.home') }}">Home</a> <i class="fa fa-circle"></i> </li>
                <li> <span>Users</span> </li>
            </ul>
        </div>
        <!-- END PAGE BAR --> 
        <!-- BEGIN PAGE TITLE-->
        <h3 class="page-title">Manage Users <small>Users</small> </h3>
        <!-- END PAGE TITLE--> 
        <!-- END PAGE HEADER-->
        <div class="row">
            <div class="col-md-12"> 
                <!-- Begin: life time stats -->
                <div class="portlet light portlet-fit portlet-datatable bordered">
                    <div class="portlet-title">
                        <div class="caption"> <i class="icon-settings font-dark"></i> <span class="caption-subject font-dark sbold uppercase">Users</span> </div>
                        <div class="actions">
                            <a href="{{ route('create.user') }}" class="btn btn-xs btn-success"><i class="glyphicon glyphicon-plus"></i> Add New User</a>
                            <button type="button" id="export-users-csv" class="btn btn-xs btn-info"><i class="fa fa-download"></i> Export CSV</button>
                            <button type="button" id="export-users-xlsx" class="btn btn-xs btn-primary"><i class="fa fa-file-excel-o"></i> Export Excel</button>
                            <button type="button" id="delete-selected" class="btn btn-xs btn-danger"><i class="fa fa-trash"></i>Permanently Delete</button>
                        </div>
                    </div>
                    <div class="portlet-body">
                        <div class="table-container">
                            <form method="post" role="form" id="user-search-form">
                                <table class="table table-striped table-bordered table-hover"  id="user_datatable_ajax">
                                    <thead>
                                        <tr role="row" class="filter">           
                                            <td></td>
                                            <td><input type="text" class="form-control" name="id" id="id" autocomplete="off"></td>                    
                                            <td><input type="text" class="form-control" name="name" id="name" autocomplete="off"></td>
                                            <td><input type="text" class="form-control" name="email" id="email" autocomplete="off"></td>
                                            <td><input type="text" class="form-control" name="created_at" id="created_at" autocomplete="off"></td>
                                            <td><input type="text" class="form-control" name="job_position" id="job_position" autocomplete="off"></td>
                                            <td><input type="text" class="form-control" name="industry" id="industry" autocomplete="off"></td>
                                            <td><select class="form-control" name="cvStatus" id="cvStatus"><option value="">All</option><option value="Active">Uploaded</option><option value="Inactive">Not Uploaded</option></select></td>
                                            <td><select class="form-control" name="status" id="status"><option value="">All</option><option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending approval</option></select></td>
                                        </tr>
                                        <tr role="row" class="heading"> 
                                            <th><input type="checkbox" id="select-all-2" ></th>
                                            <th>Id</th>                                        
                                            <th>Name</th>
                                            <th>Email</th>                                        
                                            <th>Date</th>           
                                             <th>job Position</th>
                                            <th>Industry</th>
                                            <th>Is CV Uploaded?</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table></form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- END CONTENT BODY --> 
</div>
@endsection
@push('scripts') 
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.2/moment.min.js"></script>
<script>
    $(function () {
        function getFilterData() {
            return {
                id: $('input[name=id]').val(),
                name: $('input[name=name]').val(),
                email: $('input[name=email]').val(),
                created_at: $('input[name=created_at]').val(),
                job_position: $('input[name=job_position]').val(),
                industry: $('input[name=industry]').val(),
                cvStatus: $('#cvStatus').val(),
                status: $('#status').val()
            };
        }

        function triggerUsersExport(format) {
            var query = $.param($.extend(getFilterData(), {format: format}));
            window.location.href = "{{ route('export.users') }}" + '?' + query;
        }

        var oTable = $('#user_datatable_ajax').DataTable({
            processing: true,
            serverSide: true,
            stateSave: true,
            searching: false,
            "order": [[0, "desc"]],
            /*		
             paging: true,
             info: true,
             */
            ajax: {
                url: '{!! route('fetch.data.users') !!}',
                data: function (d) {
                    $.extend(d, getFilterData());
                }
            }, columns: [
                /*{data: 'id_checkbox', name: 'id_checkbox', orderable: false, searchable: false},*/
                 {
                    data: 'id',
                    name: 'id',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return '<input type="checkbox" class="user-checkbox " value="' + data + '">';
                    }
                },
                {data: 'id', name: 'id'},
                {data: 'name', name: 'name'},
                {data: 'email', name: 'email'},
                {data: 'created_at', name: 'created_at',render: function (data, type, row, meta) {
                    return moment.utc(data).local().format('YYYY-MM-DD');
                }},
                 {data:'job_position',name:'job_position'},
                {data:'industry',name:'industry'},
                {data:'cvStatus',name:'cvStatus'},
                {data: 'action', name: 'action', orderable: false, searchable: false}
            ]
        });
        

        // Select all checkboxes
        $('#select-all, #select-all-2').on('click', function(){
            var checked = $(this).prop('checked');
            $('.user-checkbox').prop('checked', checked);
        });

        // Delete selected users
        $('#delete-selected').on('click', function(){
            var ids = [];
            $('.user-checkbox:checked').each(function(){
                ids.push($(this).val());
            });
            if(ids.length === 0){
                alert('Please select at least one user to delete.');
                return;
            }
            if(confirm('Are you sure you want to delete selected users?')){
                $.ajax({
                    url: "{{ route('delete.users.bulk') }}",
                    type: 'DELETE',
                    data: {
                        ids: ids,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response){
                        oTable.ajax.reload();
                    },
                    error: function(){
                        alert('Bulk delete failed!');
                    }
                });
            }
        });
        $('#user-search-form').on('submit', function (e) {
            oTable.draw();
            e.preventDefault();
        });
        $('#id').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });
        $('#name').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });
        $('#email').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });
        $('#created_at').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });
       $('#cvStatus, #status').on('change', function (e) {
            oTable.draw();
            e.preventDefault(); 
        });
        $('#job_position').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });
        $('#industry').on('keyup', function (e) {
            oTable.draw();
            e.preventDefault();
        });

        $('#export-users-csv').on('click', function () {
            triggerUsersExport('csv');
        });

        $('#export-users-xlsx').on('click', function () {
            triggerUsersExport('xlsx');
        });
    });
    function delete_user(id) {
        if (confirm('Are you sure! you want to delete?')) {
            $.post("{{ route('delete.user') }}", {id: id, _method: 'DELETE', _token: '{{ csrf_token() }}'})
                    .done(function (response) {
                        if (response == 'ok')
                        {
                            var table = $('#user_datatable_ajax').DataTable();
                            table.row('user_dt_row_' + id).remove().draw(false);
                        } else
                        {
                            alert('Request Failed!');
                        }
                    });
        }
    }
    function make_active(id) {
        $.post("{{ route('make.active.user') }}", {id: id, _method: 'PUT', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    if (response == 'ok')
                    {
                        $('#onclick_active_' + id).attr("onclick", "make_not_active(" + id + ")");
                        $('#onclick_active_' + id).html("<i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>Make InActive");
                    } else
                    {
                        alert('Request Failed!');
                    }
                });
    }
    function make_not_active(id) {
        $.post("{{ route('make.not.active.user') }}", {id: id, _method: 'PUT', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    if (response == 'ok')
                    {
                        $('#onclick_active_' + id).attr("onclick", "make_active(" + id + ")");
                        $('#onclick_active_' + id).html("<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>Make Active");
                    } else
                    {
                        alert('Request Failed!');
                    }
                });
    }
    function make_verified(id) {
        $.post("{{ route('make.verified.user') }}", {id: id, _method: 'PUT', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    if (response == 'ok')
                    {
                        $('#onclick_verified_' + id).attr("onclick", "make_not_verified(" + id + ")");
                        $('#onclick_verified_' + id).html("<i class=\"fa fa-check-square-o\" aria-hidden=\"true\"></i>Verified");
                    } else
                    {
                        alert('Request Failed!');
                    }
                });
    }
    function make_not_verified(id) {
        $.post("{{ route('make.not.verified.user') }}", {id: id, _method: 'PUT', _token: '{{ csrf_token() }}'})
                .done(function (response) {
                    if (response == 'ok')
                    {
                        $('#onclick_verified_' + id).attr("onclick", "make_verified(" + id + ")");
                        $('#onclick_verified_' + id).html("<i class=\"fa fa-square-o\" aria-hidden=\"true\"></i>Not Verified");
                    } else
                    {
                        alert('Request Failed!');
                    }
                });
    }
</script> 
@endpush