@extends('backend.include.app')
@section('title', 'Items Stock | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
                        Assets Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Assets from this page. </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 80%;">
                        <div class="input-group big-search">
                            <input name="name" id="input_search" type="text" class="form-control"
                                placeholder="Search  stock no, user, product, category..">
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
                                <div class="col-sm-3">
                                    <label>Users</label>
                                    <select class="form-select" name="user_id" id="user_id">
                                        <option value="">Select User</option>
                                        @foreach ($user as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-3">
                                    <label>Categories</label>
                                    @php
                                        $uniqueCategories = $itemsStock
                                            ->pluck('item.itemCategory')
                                            ->filter()
                                            ->unique('id');
                                    @endphp
                                    <select id="filterCategory" name="item_category_id" class="form-control w-200px">
                                        <option value="">All Categories</option>
                                        @foreach ($uniqueCategories as $item)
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
                    <h5>Asset List</h5>
                </div>
                <div class="exportButtons">
                    @if (Helper::hasRight('Item-stocks.create'))
                        <button
                            class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button create_form_btn"
                            data-bs-toggle="modal" data-bs-target="#createModal">
                            <i class="ph ph-plus"></i>
                            Add</button>
                    @endif
                </div>
            </div>



            <div class="card-body">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            {{-- <th>SL#</th> --}}
                            <th>Stock No</th>
                            <th>User</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>QTY</th>
                            <th>Price</th>
                            <th>Created At</th>
                            <th class="action_buttons">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.itmes-stock.modal')
@endsection

@section('script')
    <script type="text/javascript">
        let table;

        function getDatatable() {
            table = $('#dataTable').DataTable({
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
                    url: "{{ route('admin.items.stock.list') }}",
                    type: 'GET',
                    data: function(d) {
                        d.input_search = $('#input_search').val();
                        d.user_id = $('#user_id').val();
                        d.categoryId = $('#filterCategory').val();
                        d.from_date = $('#from_date').val();
                        d.to_date = $('#to_date').val();

                    }
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                columns: [
                    // {
                    //     data: 'DT_RowIndex',
                    //     orderable: false,
                    //     searchable: false,
                    //     className: 'text-center'
                    // },
                    {
                        data: 'serial_no',
                        name: 'serial_no'
                    },
                    {
                        data: 'user_name',
                        name: 'user_name'
                    },
                    {
                        data: 'item_name',
                        name: 'item_name'
                    },

                    {
                        data: 'item_category_name',
                        name: 'item_category_name'
                    },

                    {
                        data: 'quantity',
                        name: 'quantity',
                        className: 'number_column'
                    },
                    {
                        data: 'price',
                        name: 'price',
                        className: 'number_column'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'action_buttons'
                    },
                ],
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

        $(document).on('click', '.delete_btn', function(e) {
            e.preventDefault();
            let id = $(this).attr('data-id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: "{{ route('admin.participant.delete') }}",
                        type: "post",
                        data: {
                            id: id
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.status) {
                                $.toast({
                                    heading: 'Success',
                                    text: response.msg,
                                    position: 'top-center',
                                    icon: 'success'
                                })
                            } else {
                                $.toast({
                                    heading: 'Error',
                                    text: response.msg,
                                    position: 'top-center',
                                    icon: 'error'
                                })
                            }
                            $('#dataTable').DataTable().destroy();
                            getDatatable();
                        }
                    })

                }
            })
        })
    </script>

    <script>
        $(document).ready(function() {
            $(document).on('change', '.item_category_id', function() {
                var categoryId = $(this).val(); // Get the selected category ID
                if (categoryId) {
                    // Use the route helper to generate the URL for the AJAX request
                    var url = '{{ route('items.get', ':categoryId') }}';
                    url = url.replace(':categoryId', categoryId);

                    // Make AJAX request to get items for the selected category
                    $.ajax({
                        url: url, // Use the generated URL
                        type: 'GET',
                        dataType: 'json',
                        success: function(response) {
                            if (response.items.length > 0) {
                                // Clear the item dropdown
                                $('.item_id').empty().append(
                                    '<option value="">Select Item</option>');

                                // Loop through items and append them to the item dropdown
                                $.each(response.items, function(index, item) {
                                    $('.item_id').append('<option value="' + item.id +
                                        '">' + item.name + '</option>');
                                });
                            } else {
                                // No items for the selected category
                                $('.item_id').empty().append(
                                    '<option value="">No items available</option>');
                            }
                        },
                        error: function() {
                            alert('An error occurred while fetching items.');
                        }
                    });
                } else {
                    // If no category is selected, clear the item dropdown
                    $('.item_id').empty().append('<option value="">Select Item</option>');
                }
            });

            $('#createForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                $.ajax({
                    url: "{{ route('admin.items.stock.store') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Success!', response.message, 'success')
                                .then(() => {
                                    $('#createModal').modal('hide');
                                    $('#createForm')[0].reset();
                                    $('#dataTable').DataTable().ajax.reload();
                                });
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    }
                });
            });

            // edit

            // Handle Edit Button Click
            $(document).on('click', '.editBtn', function() {
                var id = $(this).data('id'); // Get the item id

                // Use Laravel's route helper to generate the URL dynamically
                var url = '{{ route('admin.items.stock.edit', ':id') }}'.replace(':id', id);
                // Make AJAX request to fetch the data for editing
                $.ajax({
                    url: url, // Adjust the URL based on your routing
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            // Populate the modal fields with the data
                            var itemStock = response.data;

                            // Populate select options with corresponding values
                            $('#editModal select[name="user_id"]').val(itemStock.user_id);
                            // $('#editModal input[name="serial_no"]').val(itemStock.serial_no); // Assuming serial_no is not editable
                            $('#editModal textarea[name="description"]').val(itemStock
                                .description);
                            $('#editModal select[name="item_category_id"]').val(itemStock
                                .item_category_id);
                            $('#editModal select[name="item_id"]').val(itemStock.item_id);
                            $('#editModal input[name="quantity"]').val(itemStock.quantity);
                            $('#editModal input[name="price"]').val(itemStock.price);
                            $('#editModal input[name="inventory_id"]').val(itemStock.id);
                            // Show the modal
                            $('#EditForm').data('id', id);

                            $('#editModal').modal('show');
                        } else {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to load data for editing.',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Something went wrong while fetching data.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            // update

            $(document).on('submit', '#EditForm', function(e) {
                e.preventDefault(); // Prevent the default form submission

                // Get the form data
                var formData = $(this).serialize(); // Serialize the form data

                // Get the URL for the update route using Laravel's route name
                var url = '{{ route('admin.items.stock.update') }}';

                // Make the AJAX request to update the item stock
                $.ajax({
                    url: url, // Use the dynamically generated URL
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            // If update is successful, show success message using SweetAlert
                            Swal.fire({
                                title: 'Success!',
                                text: response.message, // The success message
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(function() {
                                // Reload the page or close the modal
                                $('#editModal').modal('hide'); // Close the modal
                                $('#dataTable').DataTable().ajax.reload();
                            });
                        } else {
                            // If update fails, show error message using SweetAlert
                            Swal.fire({
                                title: 'Error!',
                                text: response.message, // The error message
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function() {
                        // If AJAX request fails, show error message using SweetAlert
                        Swal.fire({
                            title: 'Error!',
                            text: 'An error occurred while updating the item stock.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            // delete

            $(document).on('click', '.deleteBtn', function() {
                const itemId = $(this).data('id'); // Get the item id to delete

                // Show a confirmation dialog using SweetAlert
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'You won\'t be able to revert this!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Perform the AJAX request to delete
                        $.ajax({
                            url: "{{ route('admin.items.stock.delete') }}", // Use the route you defined
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}', // CSRF token
                                inventory_id: itemId // Send the item ID to be deleted
                            },
                            success: function(response) {
                                // Show success alert if the delete is successful
                                Swal.fire(
                                    'Deleted!',
                                    'The item has been deleted.',
                                    'success'
                                );

                                // Optionally, remove the row from the UI after deletion
                                // For example, if you want to remove the row based on the item id
                                $('#row-' + itemId).remove();
                                $('#dataTable').DataTable().ajax.reload();
                            },
                            error: function(xhr, status, error) {
                                // Show error alert if something goes wrong
                                Swal.fire(
                                    'Error!',
                                    'Something went wrong, please try again.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });

            // show

            $('#dataTable').on('click', '.showBtn', function() {
                var itemStockId = $(this).data('id');
                var url = "{{ route('admin.items.stock.showMutiple', ['id' => '__ID__']) }}";
                url = url.replace('__ID__', itemStockId); // Replace the placeholder with the actual ID

                // Make an AJAX request to fetch the MultipleItemStock data
                $.ajax({
                    url: url, // Adjust route to match the controller method
                    method: 'GET',
                    success: function(response) {
                        var modalBody = $('#multipleItemStockTable tbody');
                        modalBody.empty(); // Clear previous data

                        // Check if the response contains MultipleItemStock data
                        if (response.data && response.data.length > 0) {
                            // Populate the table inside the modal with the fetched data
                            response.data.forEach(function(item) {
                                modalBody.append(`
                                     <tr>
                        <td>${item.item_number}</td>
                        <td>${item.item ? item.item.name : ''}-${item.item_number}</td> <!-- Display item name -->
                      <!--   <td>${item.item ? item.item.name : ''}-${item.item_number}</td> -->
                        <td>${item.quantity}</td>
                    </tr>
                                `);
                            });
                        } else {
                            // If no data, show a message
                            modalBody.append(`
                                <tr>
                                    <td colspan="4">No data available.</td>
                                </tr>
                            `);
                        }

                        // Show the modal
                        $('#showModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred while fetching the data.');
                    }
                });
            });

        });



        // status


        $('#dataTable').on('click', '.status-toggle', function() {
            var status = $(this).hasClass('active') ? 0 : 1; // 1 means OFF, 0 means ON
            var itemStockId = $(this).data('id'); // Get the corresponding item stock ID

            // Toggle the active/inactive classes and icons
            $(this).toggleClass('active inactive');
            $(this).find('i').toggleClass('fa-toggle-on fa-toggle-off');

            // Make an AJAX request to update the status
            $.ajax({
                url: '{{ route('admin.items.stock.updateStatus') }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: itemStockId,
                    status: status
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: 'Success!',
                            text: response.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: response.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        title: 'Error!',
                        text: 'Something went wrong. Please try again.',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            });
        });
    </script>
@endsection
