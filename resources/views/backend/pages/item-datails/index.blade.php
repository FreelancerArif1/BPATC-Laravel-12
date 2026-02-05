@extends('backend.include.app')
@section('title', 'Item Datails | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
                        Items Datails Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Items Datails Managements from this page.
                        </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 70%;">
                        <div class="input-group big-search">
                            <input name="name" id="filterName" type="text" class="form-control"
                                placeholder="Search  category, item name, item number, supplier name..">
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
                                        <option value="">All</option>
                                        @foreach ($itemsCategory as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-sm-4">
                                    <label>Item</label>
                                    <select id="item_id" name="item_id" class="form-control w-150px">
                                        <option value="">All</option>
                                        @if ($items)
                                            @foreach ($items as $item)
                                                <option value="{{ $item?->item?->id }}">{{ $item?->item?->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>Supplier</label>
                                    <select id="supplier" name="supplier" class="form-control w-150px">
                                        <option value="">All</option>
                                        @if ($suppliers)
                                            @foreach ($suppliers as $item)
                                                <option value="{{ $item?->id }}">{{ $item?->name }}</option>
                                            @endforeach
                                        @endif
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
                {{-- <div class="exportButtons">

                    <button
                        class="dt-button buttons-csv buttons-html5 btn btn-outline-primary btn-sm float-end add_button create_form_btn"
                        data-bs-toggle="modal" data-bs-target="#createModal">
                        <i class="ph ph-plus"></i>
                        Add</button>
                </div> --}}
            </div>

            <div class="card-body not-table-responsive">
                <table id="dataTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Item Name</th>
                            <th>Item Number</th>
                            <th>Supplier Name</th>
                            <th>Price</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.item-datails.modal')
@endsection

@section('script')
    <script type="text/javascript">
        let table;

        function initDatatable() {
            table = $('#dataTable').DataTable({
                destroy: true,
                responsive: true,
                processing: true,
                serverSide: true,
                ordering: false,
                // dom: 'Brtp',
                searching: false,
                lengthChange: false,
                info: false,
                paging: true,
                pagingType: 'simple_numbers',
                deferRender: true,

                // buttons: [{
                //     extend: 'excelHtml5',
                //     className: 'btn btn-outline-primary btn-sm',
                //     text: '<i class="ph ph-file-xls"></i> Excel',
                //     titleAttr: 'Export to Excel'
                // }],

                ajax: {
                    url: "{{ route('admin.items.datails.list') }}",
                    type: 'GET',
                    data: function(d) {
                        // Pull current filter values
                        d.name = $('#filterName').val().trim();
                        d.item_category_id = $('#filterCategory').val();
                        d.item_id = $('#item_id').val();
                        d.supplier = $('#supplier').val();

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
                        data: 'category_name',
                        name: 'category_name'
                    },
                    {
                        data: 'item_name',
                        name: 'item_name'
                    },
                    {
                        data: 'item_number',
                        name: 'item_number'
                    },
                    {
                        data: 'supplier_name',
                        name: 'supplier_name'
                    },

                    {
                        data: 'price',
                        name: 'price',
                        className: 'number_column'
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
        $(document).on('click', '.create_modal_show', function(e) {
            e.preventDefault();
            let url = $(this).attr('data-url');
            $.ajax({
                url: url,
                type: "GET",
                dataType: "html",
                success: function(data) {
                    $('#createModal .modal-content').html(data);
                    $('#createModal').modal('show');

                }
            })
        });
    </script>

@endsection
