@extends('backend.include.app')
@section('title', 'Maintenance| ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
        .profile_image_input--container {
            height: 200px;
        }

        .profile_picture_edit_icon--container {
            width: 24px;
            height: 24px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .swal2-input[type=number] {
            max-width: 100%;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Maintenance Management</h4>
        <div class="card my-2">
            <div class="card-body pb-0">
                <form method="" id="filter_form">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="date" class="form-control" name="from_date" id="from_date"
                                    placeholder="From Date">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="date" class="form-control" name="to_date" id="to_date"
                                    placeholder="To Date">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">

                                <select class="form-select" name="status" id="status">
                                    <option value="">Select Status</option>
                                    <option value="0">Pending</option>
                                    <option value="1">Approved</option>
                                    <option value="3">Cancelled</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="form-group text-end mt-2">
                                <button type="submit" id="filterBtn" name="submit" class="btn btn-primary"><i
                                        class="feather icon-file mr-2"></i> Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="card my-2">
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                        </div>
                        @if (Helper::hasRight('requisition.create'))
                            <a class="btn btn-primary" href="{{ route('admin.requisition.stock.create') }}"><i
                                    class="fa-solid fa-plus"></i>
                                Add</a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body not-table-responsive">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>SL#</th>
                            <th>Serial No</th>
                            <th>User</th>
                            <th>Product category</th>
                            <th>Quantity</th>
                            <th>Type</th>
                            <th>Created At</th>
                            <th>Status</th>
                            <th>Action</th>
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
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>

    <!-- Then the export dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <!-- Then the button types you need -->
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script>
        function getDatatable(name = null) {
            var table = jQuery('#dataTable').DataTable({
                destroy: true,
                processing: true,
                serverSide: false,
                ajax: {
                    url: "{{ route('admin.requisition.stock.list') }}",
                    type: "GET",
                    dataType: "json",
                    data: function(d) {
                        d.type = 'Maintenance'; // 👈 Filter Requisition records only
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();
                        d.status = $('#status').val();
                    }
                },
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excel',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm',
                        title: 'Maintenance Data',
                        exportOptions: {
                            columns: ':visible'
                        }
                    },

                ],

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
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
                        searchable: false
                    },
                ],
                order: [
                    [0, 'desc']
                ],
            });
        }
        getDatatable();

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

            // =======================
            // Delete Maintenance
            // =======================
            $(document).on('click', '.delete-btn', function() {
                const requisitionId = $(this).data('id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action will delete the requisition permanently.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (!result.isConfirmed) return;

                    $.post("{{ route('admin.requisition.stock.delete') }}", {
                            _token: "{{ csrf_token() }}",
                            id: requisitionId
                        })
                        .done(function() {
                            table.ajax.reload(null, false);
                            Swal.fire('Deleted!', 'The requisition has been deleted.',
                                'success');
                        })
                        .fail(function() {
                            Swal.fire('Error!',
                                'An error occurred while deleting the requisition.', 'error'
                            );
                        });
                });
            });
        });
    </script>


@endsection
