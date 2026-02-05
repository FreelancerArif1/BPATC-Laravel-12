@extends('backend.include.app')
@section('title', 'Dashboard | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/vendor/datepicker/bootstrap-datepicker3.min.css') }}">

    <style>
        .dashboard-card-amount {
            font-size: 32px;
        }
    </style>
@endsection
@section('content')

    <div class="container-fluid mt-2" id="dashboard_data_container"></div>
    <div class="container-fluid mt-2 p-4">
        <div class="row">
            <div class="col-lg-6 bg-white rounded">
                <canvas id="requisitionChart"></canvas>
            </div>
            <div class="col-lg-6">
                <div class="budget bg-white p-4 rounded">
                    <h2 class="budget-title mb-5">Requisition</h2>
                    <div class="budget-body">
                        <div class="d-flex align-items-center border-bottom pb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 25 24"
                                fill="none" style="border: 1px solid #843DB9; border-radius: 5px; padding: 5px">
                                <path
                                    d="M8.359 13.924C8.724 13.541 9.078 13.109 9.352 12.648C9.783 11.921 9.212 11 8.37 11H4.629C3.786 11 3.216 11.921 3.647 12.648C3.92 13.109 4.275 13.542 4.64 13.924C2.274 15.01 0.5 17.985 0.5 20.511C0.5 22.434 2.07 23.999 4 23.999H9C10.93 23.999 12.5 22.434 12.5 20.511C12.5 17.984 10.724 15.01 8.359 13.924ZM8.999 22H3.999C3.172 22 2.499 21.333 2.499 20.512C2.499 18.217 4.667 15.5 6.499 15.5C8.331 15.5 10.499 18.217 10.499 20.512C10.499 21.333 9.826 22 8.999 22ZM21.499 0H6.998C5.069 0 3.499 1.571 3.499 3.5V8C3.499 8.552 3.947 9 4.499 9C5.051 9 5.499 8.552 5.499 8V3.5C5.499 2.673 6.172 2 6.999 2C7.826 2 8.499 2.673 8.499 3.5C8.499 4.878 9.621 6 10.999 6H19.499V19C19.499 20.654 18.153 22 16.499 22H14.499C13.947 22 13.499 22.448 13.499 23C13.499 23.552 13.947 24 14.499 24H16.499C19.256 24 21.499 21.757 21.499 19V6H21.999C23.377 6 24.499 4.878 24.499 3.5V3C24.499 1.346 23.153 0 21.499 0ZM22.499 3.5C22.499 3.776 22.275 4 21.999 4H10.999C10.723 4 10.499 3.776 10.499 3.5C10.499 2.963 10.377 2.455 10.161 2H21.499C22.05 2 22.499 2.449 22.499 3V3.5Z"
                                    fill="#843DB9" />
                            </svg>
                            <div class="participant ms-2">
                                <p class="mb-0 text-gray-500">Total Requisition</p>
                                <p class="fs-5 mb-0">{{ $data['participants'] }}</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center border-bottom pb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24"
                                fill="none" style="border: 1px solid #EF4444; border-radius: 5px; padding: 5px">
                                <path
                                    d="M8.359 13.924C8.724 13.541 9.078 13.109 9.352 12.648C9.783 11.921 9.212 11 8.37 11H4.629C3.786 11 3.216 11.921 3.647 12.648C3.92 13.109 4.275 13.542 4.64 13.924C2.274 15.01 0.5 17.985 0.5 20.511C0.5 22.434 2.07 23.999 4 23.999H9C10.93 23.999 12.5 22.434 12.5 20.511C12.5 17.984 10.724 15.01 8.359 13.924ZM8.999 22H3.999C3.172 22 2.499 21.333 2.499 20.512C2.499 18.217 4.667 15.5 6.499 15.5C8.331 15.5 10.499 18.217 10.499 20.512C10.499 21.333 9.826 22 8.999 22ZM21.499 0H6.998C5.069 0 3.499 1.571 3.499 3.5V8C3.499 8.552 3.947 9 4.499 9C5.051 9 5.499 8.552 5.499 8V3.5C5.499 2.673 6.172 2 6.999 2C7.826 2 8.499 2.673 8.499 3.5C8.499 4.878 9.621 6 10.999 6H19.499V19C19.499 20.654 18.153 22 16.499 22H14.499C13.947 22 13.499 22.448 13.499 23C13.499 23.552 13.947 24 14.499 24H16.499C19.256 24 21.499 21.757 21.499 19V6H21.999C23.377 6 24.499 4.878 24.499 3.5V3C24.499 1.346 23.153 0 21.499 0ZM22.499 3.5C22.499 3.776 22.275 4 21.999 4H10.999C10.723 4 10.499 3.776 10.499 3.5C10.499 2.963 10.377 2.455 10.161 2H21.499C22.05 2 22.499 2.449 22.499 3V3.5Z"
                                    fill="#EF4444" />
                            </svg>
                            <div class="participant ms-2">
                                <p class="mb-0 text-gray-500">Total Equipments</p>
                                <p class="fs-5 mb-0">{{ $data['total_participants'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- My Products Section -->
    <div class="container-fluid mt-4">
        <div class="card border-0 shadow-sm" style="border-radius: 16px;">
            {{-- <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="ph ph-package me-2 text-primary"></i>
                        My Assigned Products
                        <span class="badge rounded-pill" style="background-color: #69C3FF; id="my-products-count">0</span>
                    </h4>
                    <small class="text-muted">Products currently issued to you</small>
                </div>
                <div id="my-products-loading" class="spinner-border spinner-border-sm text-primary d-none" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div> --}}
            <div class="card-header bg-white border-0 py-4 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0 fw-bold text-dark">
                        <i class="ph ph-package me-2 text-primary"></i>
                        My Products
                        <span class="badge bg-primary rounded-pill ms-2" id="my-products-count">0</span>
                    </h4>
                    <small class="text-muted">Products currently issued to you</small>
                </div>
                <div id="my-products-loading" class="spinner-border spinner-border-sm text-primary d-none" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <div class="card-body p-0">
                <div id="my-products-container">
                    <!-- Content loaded via AJAX -->
                    <div class="text-center py-5">
                        <i class="ph ph-package fs-1 text-muted mb-3"></i>
                        <p class="text-muted">Loading your assigned products...</p>
                    </div>
                </div>

                <!-- Pagination Controls (initially hidden) -->
                <nav aria-label="My products pagination" class="p-3 border-top d-none" id="my-products-pagination">
                    <ul class="pagination justify-content-end mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#" tabindex="-1">Previous</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/vendor/datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script>
        function getData(from = null, to = null) {
            $.ajax({
                url: "{{ route('admin.dashboard.get.data') }}",
                type: "get",
                data: {
                    from,
                    to
                },
                dataType: "json",
                success: function(response) {
                    $('#dashboard_data_container').html(response.html);
                }
            })
        }
        $(document).ready(function() {
            getData();
            $(".date_picker").datepicker({
                format: 'dd/mm/yyyy',
            });

            $(document).on('click', '#search_btn', function() {
                const from = $('#form_date').val();
                const to = $('#to_date').val();
                getData(from, to);
            })
        })
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('requisitionChart').getContext('2d');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($labels), // e.g., ['July', 'August', ..., 'December']
                    datasets: [{
                        label: 'Requisitions',
                        data: @json($chartData), // e.g., [25, 35, ..., 75]
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: '#36A2EB',
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                },
                                color: '#333'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            cornerRadius: 8,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            },
                            ticks: {
                                color: '#666',
                                stepSize: 10
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#666'
                            }
                        }
                    }
                }
            });
        });
    </script>

    {{-- Load Assigned Products --}}

    <script>
        const ITEMS_PER_PAGE = 15;
        let allItems = []; // Store items globally to avoid re-fetching

        function renderTable(page = 1) {
            const start = (page - 1) * ITEMS_PER_PAGE;
            const end = start + ITEMS_PER_PAGE;
            const paginatedItems = allItems.slice(start, end);

            let tableRows = '';
            paginatedItems.forEach(item => {
                const imageHtml = item.image_url ?
                    `<img src="${item.image_url}" alt="${item.name}" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">` :
                    `<div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                       <i class="ph ph-cube fs-3 text-muted"></i>
                   </div>`;

                tableRows += `
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            ${imageHtml}
                            <div>
                                <div class="fw-semibold">${item.name || 'Unknown Item'}</div>
                                <small class="text-muted">ID: #${item.id}</small>
                            </div>
                        </div>
                    </td>
                    <td>${item.category || '—'}</td>
                    <td><span class="badge bg-light text-dark">${item.serial_no || 'N/A'}</span></td>
                    <td>${item.issued_at || '—'}</td>
                </tr>
            `;
            });

            return tableRows;
        }

        function renderPagination(currentPage) {
            const totalItems = allItems.length;
            const totalPages = Math.ceil(totalItems / ITEMS_PER_PAGE);

            if (totalPages <= 1) {
                $('#my-products-pagination').addClass('d-none');
                return;
            }

            let paginationHtml = `
            <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                <a class="page-link pagination-link" href="#" data-page="${currentPage - 1}">Previous</a>
            </li>`;

            for (let i = 1; i <= totalPages; i++) {
                paginationHtml += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link pagination-link" href="#" data-page="${i}">${i}</a>
                </li>`;
            }

            paginationHtml += `
            <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                <a class="page-link pagination-link" href="#" data-page="${currentPage + 1}">Next</a>
            </li>`;

            $('#my-products-pagination ul').html(paginationHtml);
            $('#my-products-pagination').removeClass('d-none');
        }

        function loadMyProducts() {
            const container = $('#my-products-container');
            const loading = $('#my-products-loading');

            loading.removeClass('d-none');
            container.html(`
            <div class="text-center py-5">
                <i class="ph ph-package fs-1 text-muted mb-3"></i>
                <p class="text-muted">Loading your assigned products...</p>
            </div>
        `);

            $.ajax({
                url: '{{ route('requisition.items', auth()->id()) }}',
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    loading.addClass('d-none');

                    if (!response.success || !response.items || response.items.length === 0) {
                        $('#my-products-count').text('0');
                        container.html(`
                        <div class="text-center py-5">
                            <i class="ph ph-package fs-1 text-muted mb-3"></i>
                            <p class="text-muted mb-0">
                                ${response.message || 'No products are currently assigned to you.'}
                            </p>
                        </div>
                    `);
                        $('#my-products-pagination').addClass('d-none');
                        return;
                    }

                    // Store items globally and update count
                    allItems = response.items;
                    const itemCount = allItems.length;
                    $('#my-products-count').text(itemCount);

                    // Render first page
                    container.html(`
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Category</th>
                                    <th>Serial No</th>
                                    <th>Issued On</th>
                                </tr>
                            </thead>
                            <tbody>${renderTable(1)}</tbody>
                        </table>
                    </div>
                `);

                    renderPagination(1);
                },
                error: function() {
                    loading.addClass('d-none');
                    $('#my-products-count').text('0');
                    container.html(`
                    <div class="text-center py-5 text-danger">
                        <i class="ph ph-warning fs-1 mb-3"></i>
                        <p>Failed to load assigned products. Please try again later.</p>
                    </div>
                `);
                    $('#my-products-pagination').addClass('d-none');
                }
            });
        }

        // Pagination click handler (no AJAX needed — uses cached data)
        $(document).on('click', '.pagination-link', function(e) {
            e.preventDefault();
            const page = parseInt($(this).data('page'));
            if (isNaN(page) || $(this).parent().hasClass('disabled')) return;

            $('#my-products-container tbody').html(renderTable(page));
            renderPagination(page);
            $('#my-products-container').scrollTop(0);
        });

        $(document).ready(function() {
            loadMyProducts();
        });
    </script>
@endsection
