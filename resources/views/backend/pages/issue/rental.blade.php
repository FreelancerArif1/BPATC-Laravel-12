@extends('backend.include.app')
@section('title', 'Requisition| ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        Issue Rental Requisition
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Issue product for rental requisitions from this
                            page. </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 90%;">
                        <div class="input-group big-search">
                            <input name="name" id="input_search" type="text" class="form-control"
                                placeholder="Search Serial No, User, Product, Type..">
                            <span class="input-group-btn-filter">
                                <div class="btn btn-default search-btn" type="submit">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>
                                <div class="btn btn-default search-btn filter-icon">
                                    <i class="fa fa-sliders slider_icon" aria-hidden="true"></i>
                                </div>
                            </span>
                        </div>

                        <!-- FILTER BOX -->
                        <div class="filter-box">
                            <div class="row">
                                <div class="col-sm-2">
                                    <label>Users</label>
                                    <select class="form-select" name="user_id" id="user_id">
                                        <option value="">All</option>
                                        @foreach ($user as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-2">
                                    <label>Type</label>

                                    <select id="filterCategory" name="item_category_id" class="form-control w-200px">
                                        <option value="">All</option>
                                        @foreach ($itemsCategory as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label>From Date</label>
                                    <input type="date" class="form-control" name="from_date" id="from_date"
                                        placeholder="From Date">
                                </div>


                                <div class="col-sm-3">
                                    <label>To Date</label>
                                    <input type="date" class="form-control" name="to_date" id="to_date"
                                        placeholder="To Date">
                                </div>
                                <div class="col-sm-2">
                                    <label>Status</label>
                                    <select class="form-select" name="status" id="status">
                                        <option value="">All</option>
                                        <option value="0">Pending</option>
                                        <option value="1">Approved</option>
                                        <option value="2">Issued</option>
                                        <option value="3">Cancelled</option>
                                        <option value="5">Returned</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="text-end m-t-10">
                                    <div class="btn btn-secondary reset-filter">Reset</div>
                                    <div class="btn btn-primary apply-filter">Search</div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>




        <div class="card mb-3">
            <div class="d-flex justify-content-between align-items-center common_title">
                <div class="d-flex gap-3 m-0">
                    <h5>Requisition List</h5>
                </div>
                <div class="exportButtons">
                </div>
            </div>

            <div class="card-body">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Serial No</th>
                            <th>User</th>
                            <th>Product</th>
                            <th>QTY</th>
                            <th>Type</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th class="action_buttons">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@section('script')
    <script>
        let table;

        function getDatatable(name = null) {
            table = jQuery('#dataTable').DataTable({
                destroy: true,
                responsive: true,
                processing: true,
                serverSide: false,
                ordering: false,
                dom: 'Brtp',
                searching: false,
                lengthChange: false,
                info: false,
                paging: true,
                pagingType: 'simple_numbers',

                buttons: [{
                    extend: 'excelHtml5',
                    className: 'btn btn-outline-primary btn-sm',
                    text: '<i class="ph ph-file-xls"></i> Excel',
                    titleAttr: 'Export to Excel'
                }, ],

                ajax: {
                    url: "{{ route('admin.issue.getList') }}",
                    type: "GET",
                    dataType: "json",
                    data: function(d) {
                        d.input_search = $('#input_search').val();
                        d.search = $('#input_search').val();
                        d.user_id = $('#user_id').val();
                        d.type = 'Rental';
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.status = $('#status').val();
                    }
                },
                columns: [{
                        data: 'serial_no',
                        name: 'serial_no'
                    },
                    {
                        data: 'user',
                        name: 'user'
                    },
                    {
                        data: 'item',
                        name: 'item'
                    },
                    {
                        data: 'quantity',
                        name: 'quantity',
                        className: 'number_column'
                    },
                    {
                        data: 'type',
                        name: 'requisition_type'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'action_buttons'
                    },
                ]
            });
            table.buttons().container().appendTo('.exportButtons');
        }
        getDatatable();
        $('#input_search').on('keyup', function() {
            clearTimeout($(this).data('timer'));
            $(this).data('timer', setTimeout(function() {
                table.ajax.reload();
            }, 300));
        });
        $('#filter_form').on('submit', function(e) {
            e.preventDefault();
            getDatatable(); // Re-initialize with new filters
        });



        // delete
        $(document).on('click', '.delete-btn', function() {
            var requisitionId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This action will delete the requisition permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('admin.requisition.stock.delete') }}",
                        type: "POST",
                        data: {
                            id: requisitionId,
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            Swal.fire(
                                'Deleted!',
                                'The requisition has been deleted.',
                                'success'
                            );
                            $('#dataTable').DataTable().ajax.reload(null, false);
                        },
                        error: function() {
                            Swal.fire(
                                'Error!',
                                'An error occurred while deleting the requisition.',
                                'error'
                            );
                        }
                    });
                }
            });
        });

        // Manual Return Rent Requisition
        $(document).on('click', '.return-rent-btn', function() {
            const reqId = $(this).data('id');
            const btn = $(this);

            Swal.fire({
                title: 'Return all rented items?',
                html: `<p>This will return all items in this requisition to stock.</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f0ad4e',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-undo"></i> Yes, Return All',
                cancelButtonText: 'Cancel'
            }).then(result => {
                if (!result.isConfirmed) return;

                btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm"></span> Returning...');

                $.ajax({
                    url: "{{ route('requisitions.rent.return-all') }}",
                    method: "POST",
                    data: {
                        _token: '{{ csrf_token() }}',
                        requisition_id: reqId
                    },
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Returned!',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => table.ajax.reload());
                        } else {
                            Swal.fire('Error', res.message || 'Failed to return items.',
                                'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Server error. Try again.', 'error');
                    },
                    complete: function() {
                        btn.prop('disabled', false).html('<i class="fas fa-undo"></i> Return');
                    }
                });
            });
        });
    </script>



@endsection
