@extends('backend.include.app')
@section('title', 'Equipments| ' . Helper::getSettings('application_name') ?? 'BPATC')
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
        .swal2-input[type=number]{
            max-width: 100%;
        }
    </style>
@endsection
@section('content')
<div class="container-fluid px-4">
    <h4 class="mt-2">Equipments Management</h4>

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

                        <select class="form-select" name="user" id="user_filter">
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                        </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group text-end mt-2">
                            <button type="submit" id="filterBtn" name="submit" class="btn btn-primary"><i class="feather icon-file mr-2"></i> Search</button>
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
                        <h5 class="m-0">Equipments List</h5>
                    </div>
                    @if (Helper::hasRight('Item-issued.create'))
                        <a class="btn btn-primary"
                            href="{{route('admin.equipments.stock.create')}}"><i class="fa-solid fa-plus"></i>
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
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Type</th>
                        <th>Create At</th>
                        <th>Action</th>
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
    function getDatatable(name = null) {
        var table = jQuery('#dataTable').DataTable({
            processing: true,
        serverSide: true,
        destroy: true,
        // ajax: '{{ route('admin.equipments.stock.list') }}', // Your controller route for fetching data
        ajax: {
            url: '{{ route('admin.equipments.stock.list') }}',
            data: function (d) {
                d.from_date = $('#from_date').val();
                d.to_date = $('#to_date').val();
                d.user_id = $('#user_filter').val();
            }
        },
        order: [[0, 'desc']],
        columns: [
            { data: 'id', name: 'id' },
            { data: 'serial_no', name: 'serial_no' },
            { data: 'user', name: 'user.name' }, // Display user name
            { data: 'item', name: 'itemStock.item.name' },
            { data: 'quantity', name: 'quantity' },
            { data: 'type', name: 'type' },
            { data: 'created_at', name: 'created_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ]
    });
}
getDatatable();

$(document).ready(function () {
    getDatatable();

    $('#filter_form').on('submit', function (e) {
        e.preventDefault();
        $('#dataTable').DataTable().ajax.reload();
    });
});

$(document).ready(function() {

    $(document).on('click', '.delete-btn', function() {
    var id = $(this).data('id'); // Get the ID of the equipment

    // Show SweetAlert confirmation dialog
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'No, keep it',
    }).then((result) => {
        if (result.isConfirmed) {
            // If confirmed, send AJAX request to delete
            $.ajax({
                url: "{{ route('admin.equipments.stock.delete') }}", // Your delete route
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',  // CSRF token for protection
                    id: id  // Send the ID of the equipment
                },
                success: function(response) {
                    if (response.success) {
                        // Show success alert
                        Swal.fire('Deleted!', response.message, 'success');
                        // Reload DataTable to reflect changes
                        $('#dataTable').DataTable().ajax.reload();
                    } else {
                        // Show error alert if deletion fails
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    // Handle any AJAX error
                    Swal.fire('Error!', 'An error occurred while deleting the record.', 'error');
                }
            });
        }
    });
});


});
</script>

@endsection
