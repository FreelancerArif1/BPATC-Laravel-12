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
                        Requisition Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Requisition from this page. </small>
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

                                    <select id="filterType" name="requisition_type" class="form-control w-200px">
                                        <option value="">All</option>
                                        <option value="Product">Product</option>
                                        <option value="Rental">Rental</option>
                                        <option value="Printing Job">Printing Job</option>
                                        <option value="Replacement">Replacement</option>
                                        <option value="Return">Return</option>
                                        <option value="Hiring Requisition">Hiring Requisition</option>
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
                    @if (Helper::hasRight('requisition.create'))
                        <a href="{{ route('admin.requisition.stock.create') }}"
                            class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button">
                            <i class="ph ph-plus"></i>
                            Add</a>
                    @endif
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
    @include('backend.pages.requisition.modal')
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
                    url: "{{ route('admin.requisition.stock.list') }}",
                    type: "GET",
                    dataType: "json",
                    data: function(d) {
                        d.input_search = $('#input_search').val();
                        d.search = $('#input_search').val();
                        d.user_id = $('#user_id').val();
                        d.type = $('#filterType').val();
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
                        name: 'status',
                        className: 'min_w_75'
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
        $(document).ready(function() {


            $(document).on('click', '.change-status', function() {
                var requisitionId = $(this).data('id');
                var currentStatus = $(this).data('status');

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you want to change the status?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!',
                    cancelButtonText: 'No, cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Proceed with the AJAX call if the user confirms
                        $.ajax({
                            url: "{{ route('admin.requisition.updateStatus') }}",
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                requisition_id: requisitionId,
                                status: currentStatus == 0 ? 1 : 0
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#dataTable').DataTable().ajax.reload();
                                    Swal.fire(
                                        'Updated!',
                                        'The status has been updated.',
                                        'success'
                                    );
                                } else {
                                    Swal.fire(
                                        'Failed!',
                                        'Failed to update status.',
                                        'error'
                                    );
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while updating status.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });


            $(document).on('click', '.cancel-requisition', function() {
                var requisitionId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to cancel this requisition.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, cancel it!',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "{{ route('admin.requisition.updateStatus') }}",
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                requisition_id: requisitionId,
                                status: 3 // Cancelled status
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#dataTable').DataTable().ajax.reload();
                                    Swal.fire(
                                        'Cancelled!',
                                        'The requisition has been cancelled.',
                                        'success'
                                    );
                                } else {
                                    Swal.fire(
                                        'Failed!',
                                        'Failed to cancel requisition.',
                                        'error'
                                    );
                                }
                            },
                            error: function(xhr, status, error) {
                                console.error('Error:', error);
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while cancelling.',
                                    'error'
                                );
                            }
                        });
                    }
                });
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
        });

        //confirm for next step
        $(document).on('click', '.approve-swal', function(e) {
            e.preventDefault(); // Prevent any default button behavior

            const button = $(this);
            const form = button.closest('form');
            const stepName = button.data('step'); // Get from data-step attribute
            const requisitionId = button.data('id'); // Optional: if you use it for feedback

            Swal.fire({
                title: 'Are you sure?',
                text: `You want to approve this requisition at step: ${stepName}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, Approve it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading spinner
                    Swal.fire({
                        title: 'Processing...',
                        // text: 'Please wait while we approve the requisition.',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal
                                .showLoading(); // This shows the default SweetAlert2 spinner
                        }
                    });
                    // Submit the form via AJAX
                    $.ajax({
                        url: form.attr('action'), // Uses the form's action URL
                        type: 'POST',
                        data: form.serialize(), // Includes _token and any other inputs
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            Swal.fire({
                                title: 'Approved!',
                                text: response.message ||
                                    'The requisition has been moved to the next step.',
                                icon: 'success',
                                timer: 2000,
                                showConfirmButton: false
                            });

                            // Reload DataTable without resetting pagination
                            $('#dataTable').DataTable().ajax.reload(null, false);
                        },
                        error: function(xhr) {
                            let errorMsg =
                                'An error occurred while approving the requisition.';

                            if (xhr.responseJSON && xhr.responseJSON.message) {
                                errorMsg = xhr.responseJSON.message;
                            }

                            Swal.fire({
                                title: 'Error!',
                                text: errorMsg,
                                icon: 'error'
                            });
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
                        btn.prop('disabled', false).html(
                            '<i class="fas fa-undo"></i> Return');
                    }
                });
            });
        });
    </script>


@endsection
