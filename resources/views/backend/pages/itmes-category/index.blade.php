@extends('backend.include.app')
@section('title', 'Items Categories | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')

@endsection
@section('content')
    <div class="container-fluid px-4">


        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        Items Category Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Items Category Managements from this page.
                        </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 70%;">
                        <div class="input-group big-search">
                            <input name="name" id="filterName" type="text" class="form-control"
                                placeholder="Search  name, category, brand, unit..">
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
                                <div class="col-sm-12">
                                    <label>Parent Categories</label>
                                    <select id="filterCategory" name="item_category_id" class="form-control w-200px">
                                        <option value="">All Categories</option>
                                        @foreach ($parentCategories as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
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
            <div class="card-header">
                <div class="row ">
                    <div class="col-12 d-flex justify-content-between">
                        <div class="d-flex align-items-center">
                            <h5 class="m-0">Category List</h5>
                        </div>
                        @if (Helper::hasRight('Item-categories.create'))
                            <button
                                class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button create_form_btn"
                                data-bs-toggle="modal" data-bs-target="#createModal">
                                <i class="ph ph-plus"></i>
                                Add</button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table" id="dataTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Parent</th>
                            <th class="action_buttons">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.itmes-category.modal')
@endsection

@section('script')
    <script type="text/javascript">
        let table;

        function getDatatable(name = null) {
            table = jQuery('#dataTable').DataTable({
                destroy: true,
                responsive: true,
                processing: true,
                serverSide: false,
                ordering: false,
                searching: false,
                lengthChange: false,
                info: false,
                paging: true,
                pagingType: 'simple_numbers',
                ajax: {
                    url: "{{ route('admin.items.categories.list') }}",
                    type: 'GET',
                    data: function(d) {
                        d.name = $('#filterName').val().trim();
                        d.parent_id = $('#filterCategory').val();
                    }
                },
                aLengthMenu: [
                    [25, 50, 100, 500, 5000, -1],
                    [25, 50, 100, 500, 5000, "All"]
                ],
                iDisplayLength: 25,
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'parent_category_name',
                        name: 'parent_category_name',
                        render: function(data, type, row) {
                            return data ? data : 'N/A';
                        },
                        "className": "text-center"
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
        }
        getDatatable();

        $('#filterName').on('keyup', function() {
            clearTimeout($(this).data('timer'));
            $(this).data('timer', setTimeout(function() {
                table.ajax.reload();
            }, 300));
        });

        $(document).on('click', '#filterBtn', function(e) {
            e.preventDefault();
            let name = $('#filter_form #name').val();
            let email = $('#filter_form #email').val();
            let phone = $('#filter_form #phone').val();

            $('#dataTable').DataTable().destroy();
            getDatatable(name, email, phone);
        })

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

            $(document).ready(function() {
                $('#category_type').on('change', function() {
                    var categoryType = $(this).val();
                    if (categoryType === 'child') {
                        $('#parent_category_group')
                            .show();
                    } else {
                        $('#parent_category_group')
                            .hide();
                    }
                });

                function reloadParentCategories() {
                    $.ajax({
                        url: "{{ route('admin.items.categories.parents') }}",
                        type: "GET",
                        success: function(categories) {
                            let options = '<option value="">Select Parent Category</option>';

                            categories.forEach(function(cat) {
                                options +=
                                    `<option value="${cat.id}">${cat.name}</option>`;
                            });
                            $('#parent_id').html(options);
                            $('#parent_category').html(options);
                        }
                    });
                }
                $('#createForm').on('submit', function(e) {
                    e.preventDefault(); // Prevent form submission

                    let formData = $(this).serialize();

                    $.ajax({
                        url: "{{ route('admin.items.categories.store') }}",
                        type: "POST",
                        data: formData,
                        success: function(response) {
                            if (response.success) {
                                // Reload parent dropdowns
                                reloadParentCategories();

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success!',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false,
                                });

                                $('#dataTable').DataTable().ajax
                                    .reload();
                                $('#createForm')[0].reset();
                                $('#createModal').modal('hide');
                            }
                        },
                        error: function(xhr) {
                            let errors = xhr.responseJSON.errors;
                            if (errors) {
                                let errorMessage = '';
                                $.each(errors, function(key, value) {
                                    errorMessage += value[0] + '\n';
                                });

                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: errorMessage,
                                });
                            }
                        }
                    });
                });
            });


            // Edit
            $(document).on('click', '.edit-btn', function() {
                let id = $(this).data('id'); // Get the ID of the item to edit

                // Fetch the item data using AJAX
                $.ajax({
                    url: "{{ route('admin.items.categories.edit') }}", // Edit route
                    type: 'GET',
                    data: {
                        id: id
                    },
                    success: function(response) {
                        if (response.error) {
                            Swal.fire('Error', response.error, 'error');
                        } else {
                            // Populate the form with the data
                            $('#item_category').val(response.item
                                .name); // Set the item category name
                            $('#parent_category').val(response.item
                                .parent_id); // Set the selected parent category

                            // Store the ID in the form for update
                            $('#editForm').data('id', id);

                            // Show the modal
                            $('#editModal').modal('show');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire('Error', 'Something went wrong!', 'error');
                    }
                });
            });

            $('#editForm').on('submit', function(e) {
                e.preventDefault();

                let id = $(this).data('id');
                let formData = $(this).serialize();
                $.ajax({
                    url: "{{ route('admin.items.categories.update') }}",
                    type: 'POST',
                    data: formData + '&id=' + id,
                    success: function(response) {
                        if (response.success) {
                            $('#editModal').modal('hide');
                            $('#dataTable').DataTable().ajax.reload();
                            Swal.fire('Updated!', response.message, 'success');
                        } else {
                            // Handle validation errors
                            $('.server_side_error').text(response.message).addClass(
                                'alert alert-danger');
                        }
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire('Error!', 'Unable to update item.', 'error');
                    }
                });
            });




            // Delete
            $(document).on('click', '.delete-btn', function() {
                let id = $(this).data('id'); // Get the ID of the item to delete

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send the delete request
                        $.ajax({
                            url: "{{ route('admin.items.categories.delete') }}", // Delete route
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}", // Add CSRF token
                                id: id // Send the item ID
                            },
                            success: function(response) {
                                if (response.success) {
                                    // Reload the DataTable and show success message
                                    $('#dataTable').DataTable().ajax.reload();
                                    Swal.fire('Deleted!', response.message, 'success');
                                } else {
                                    Swal.fire('Error!', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                console.error(xhr.responseText);
                                Swal.fire('Error!',
                                    'Something went wrong. Please try again.',
                                    'error');
                            }
                        });
                    }
                });
            });

        });
    </script>
@endsection
