@extends('backend.include.app')
@section('title', 'Comapnies | ' . Helper::getSettings('application_name') ?? 'BPATC')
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
                        Comapnies Management
                        <br>
                        <small style="font-size: 13px;color: #000000a3;">Manage Comapnies from this page. </small>
                    </h4>

                    <div class="search-wrapper" style="max-width: 80%;">
                        <div class="input-group big-search">
                            <input name="name" id="input_search" type="text" class="form-control"
                                placeholder="Search  name, email, phone..">
                            <span class="input-group-btn-filter">
                                <div class="btn btn-default search-btn" type="submit">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>
                                {{-- <div class="btn btn-default search-btn filter-icon">
                                    <i class="fa fa-sliders slider_icon" aria-hidden="true"></i>
                                </div> --}}
                            </span>
                        </div>

                        <!-- FILTER BOX -->
                        <div class="filter-box">
                            <div class="row">
                                {{-- <div class="col-sm-3">
                                    <label>Users</label>
                                    <select class="form-select" name="user_id" id="user_id">
                                        <option value="">Select User</option>
                                        @foreach ($user as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div> --}}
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
                    <h5>Comapany List</h5>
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
                            <th>Logo</th>
                            <th>Company Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Website</th>
                            <th class="action_buttons">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.companies.modal')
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
                    url: "{{ route('admin.company.list') }}",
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
                createdRow: function(row, data, dataIndex) {
                    $(row).addClass('trclass_' + data.id);
                },
                columns: [{
                        data: 'logo',
                        name: 'logo'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'phone',
                        name: 'phone'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },

                    {
                        data: 'website_url',
                        name: 'website_url'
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
    </script>
    <script>
        $(document).ready(function() {
            // Click on circular preview to trigger file upload (both create & edit modals)
            $('.logo-preview-container').on('click', function() {
                $(this).closest('.text-center').find('input[type="file"]').trigger('click');
            });

            // Preview new uploaded image in Create Modal
            $('#create_logo').on('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    $('#create_logo_preview').attr('src', URL.createObjectURL(e.target.files[0]));
                }
            });

            // Preview new uploaded image in Edit Modal
            $('#edit_logo').on('change', function(e) {
                if (e.target.files && e.target.files[0]) {
                    $('#edit_logo_preview').attr('src', URL.createObjectURL(e.target.files[0]));
                }
            });
        });
    </script>
@endsection
