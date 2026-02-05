@extends('backend.include.app')
@section('title', 'Items | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <style>
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">


        <div class="card mb-3">
            <div class="d-flex justify-content-between align-items-center common_title">
                <div class="d-flex gap-3 m-0">
                    <h5>Price List</h5>
                </div>
            </div>

            <div class="card-body not-table-responsive">
                <table id="dataTable" class="table" style="width:100%">
                    <thead>
                        <tr>
                            <th>A4 (BDT)</th>
                            <th>A3 (BDT)</th>
                            <th>Letter (BDT)</th>
                            <th>Black & White (BDT)</th>
                            <th>Colored (BDT)</th>
                            <th>Single Side (BDT)</th>
                            <th>Double Side (BDT)</th>
                            <th class="action_buttons">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('backend.pages.printing.modal')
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
                searching: false,
                lengthChange: false,
                info: false,
                paging: true,
                pagingType: 'simple_numbers',
                ajax: {
                    url: "{{ route('admin.admin.printing.price.list') }}",
                    type: 'GET',
                },

                pageLength: 25,
                columns: [{
                        data: 'page_size_a4_price',
                        name: 'page_size_a4_price'
                    },
                    {
                        data: 'page_size_a3_price',
                        name: 'page_size_a3_price'
                    },
                    {
                        data: 'page_size_letter_price',
                        name: 'page_size_letter_price'
                    },

                    {
                        data: 'black_and_white_price',
                        name: 'black_and_white_price'
                    },
                    {
                        data: 'colored_price',
                        name: 'colored_price'
                    },

                    {
                        data: 'single_side_price',
                        name: 'single_side_price'
                    },
                    {
                        data: 'double_side_price',
                        name: 'double_side_price'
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
    </script>
@endsection
