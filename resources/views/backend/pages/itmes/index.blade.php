@extends('backend.include.app')
@section('title', 'Items | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        {{-- <h4 class="mt-2">Item Management</h4> --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="serach_wrapper profile-init-div">
                    <h4>
                        Items Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Items Managements from this page. </small>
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
                                <div class="col-sm-4">
                                    <label>Categories</label>
                                    <select id="filterCategory" name="item_category_id" class="form-control w-200px">
                                        <option value="">All Categories</option>
                                        @foreach ($itemsCategory as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <label>Brands</label>
                                    <select id="subcategory_id" name="subcategory_id" class="form-control w-200px">
                                        <option value="">All Brands</option>
                                        @foreach ($sub_categories as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>Units</label>
                                    <select id="filterUnit" class="form-control w-150px">
                                        <option value="">All Units</option>
                                        <option value="kg">kg</option>
                                        <option value="liter">liter</option>
                                        <option value="piece">piece</option>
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
                    <h5>Items List</h5>
                </div>
                <div class="exportButtons">

                    <button
                        class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button create_form_btn"
                        data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="ph ph-plus"></i>
                        Add</button>
                </div>
            </div>

            <div class="card-body not-table-responsive">
                <table id="dataTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Brand</th>

                            <th>Unit</th>
                            <th>Created At</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.itmes.modal')
@endsection

@section('script')
    <script type="text/javascript">
        let table;

        function initDatatable() {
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
                }],

                ajax: {
                    url: "{{ route('admin.items.list') }}",
                    type: 'GET',
                    data: function(d) {
                        // Pull current filter values
                        d.name = $('#filterName').val().trim();
                        d.item_category_id = $('#filterCategory').val();
                        d.subcategory_id = $('#subcategory_id').val();
                        d.unit = $('#filterUnit').val();
                    }
                },

                pageLength: 25,
                createdRow: function(row, data, dataIndex) {
                    $(row).addClass('trclass_' + data.id);
                },
                columns: [
                    // {
                    //     data: null,
                    //     orderable: false,
                    //     searchable: false
                    // },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'category_name',
                        name: 'itemcategory.name'
                    },
                    {
                        data: 'subcategory_name',
                        name: 'subcategory.name'
                    },

                    {
                        data: 'unit',
                        name: 'unit',
                        searchable: true,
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
                    }
                ],
                // columnDefs: [{
                //     targets: 0,
                //     render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
                // }]
            });

            table.buttons().container().appendTo('.exportButtons');
        }
        initDatatable();

        $('#filterName').on('keyup', function() {
            clearTimeout($(this).data('timer'));
            $(this).data('timer', setTimeout(function() {
                table.ajax.reload();
            }, 300));
        });
    </script>


    <script>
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
        $(document).ready(function() {
            $('#item_category_id').on('change', function() {
                let categoryId = $(this).val(); // Get selected category

                // Clear previous subcategories
                $('#subcategory').empty();
                $('#subcategory').append('<option value="">Select Brand</option>');

                if (categoryId) {
                    // Make AJAX request to fetch subcategories for the selected category
                    $.ajax({
                        url: "{{ route('admin.items.categories.subcategories') }}", // New route to get subcategories
                        type: 'GET',
                        data: {
                            category_id: categoryId
                        },
                        success: function(response) {
                            if (response.subcategories.length > 0) {
                                // Append subcategories to the subcategory dropdown
                                response.subcategories.forEach(function(subcategory) {
                                    $('#subcategory').append('<option value="' +
                                        subcategory.id + '">' + subcategory.name +
                                        '</option>');
                                });
                            } else {
                                $('#subcategory').append(
                                    '<option value="">No Brand available</option>');
                            }
                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                            Swal.fire('Error', 'Failed to load subcategories', 'error');
                        }
                    });
                }
            });

            // Handle form submission for adding a new item
            $('#createForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this); // ✅ FIX

                $.ajax({
                    url: "{{ route('admin.items.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false, // ✅ REQUIRED
                    contentType: false, // ✅ REQUIRED

                    beforeSend: function() {
                        $('#createSubmitBtn')
                            .prop('disabled', true)
                            .text('Adding...');
                    },

                    success: function(response) {
                        if (response.success) {
                            $('#createModal').modal('hide');
                            $('#dataTable').DataTable().ajax.reload();
                            Swal.fire('Success!', response.message, 'success');

                            // Optional: reset form
                            $('#createForm')[0].reset();
                        } else {
                            Swal.fire('Error!', response.message, 'error');
                        }
                    },

                    error: function(xhr) {
                        console.error(xhr.responseText);
                        Swal.fire('Error!', 'Something went wrong.', 'error');
                    },

                    complete: function() {
                        $('#createSubmitBtn')
                            .prop('disabled', false)
                            .text('Add');
                    }
                });
            });






        });
    </script>
@endsection
