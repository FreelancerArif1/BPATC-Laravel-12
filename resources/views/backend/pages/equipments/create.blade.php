@extends('backend.include.app')
@section('title', 'Approve Equipment | ' . (Helper::getSettings('application_name') ?? 'BPATC'))

@section('content')
    <style>
        .select2 {
            z-index: 0 !important;
        }
    </style>
    <div class="container-fluid px-4">
        <div class="row">
            <div class="col-md-6 text-start">
                <h4 class="mt-2"> Issue Equipments</h4>
            </div>
            <div class="col-md-6">
                <div class="text-end mb-3">
                    <a href="/admin/requisition-form" class="btn btn-primary btn-back"><i class="ph ph-arrow-left">
                        </i>Back</a>
                </div>
            </div>
        </div>



        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row g-3 mb-4" style="padding: 15px !important; border: 15px !important;">
                    <div class="col-md-5">
                        <label class="form-label fw-semibold">Select Requisition</label>
                        <select class="form-select select2" id="requisition_id" required>
                            <option value="">-- Choose Pending Requisition --</option>
                            @foreach ($requisitions as $id => $label)
                                <option value="{{ $id }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">User</label>
                        <input type="text" id="user_display" class="form-control bg-light" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Total Items</label>
                        <input type="text" id="total_qty" class="form-control text-center" readonly value="0">
                    </div>
                </div>

                <div class="not-table-responsive">
                    <table class="table" id="requisitionTable">
                        <thead class="table-primary">
                            <tr>
                                <th>User</th>
                                <th>Requested Items</th>
                                <th>Type</th>
                                <th>Total Qty</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Approve Requisition</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="modal-body-content">
                    <!-- AJAX loaded form -->
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            const $select = $('#requisition_id').select2({
                placeholder: "Search requisition...",
                width: '100%',
                allowClear: true
            });

            const tableBody = $('#requisitionTable tbody');
            const userDisplay = $('#user_display');
            const totalQty = $('#total_qty');

            function loadRequisition(id) {
                if (!id) {
                    tableBody.empty();
                    userDisplay.val('');
                    totalQty.val('0');
                    return;
                }

                const url = `{{ route('requisitions.details', ':id') }}`.replace(':id', id);

                tableBody.html(
                    '<tr><td colspan="6" class="text-center py-4"><i class="fas fa-spinner fa-spin fa-2x"></i> Loading...</td></tr>'
                );

                $.get(url).done(function(res) {
                    tableBody.empty();

                    if (!res.success || !res.data) {
                        tableBody.html(
                            '<tr><td colspan="6" class="text-danger text-center">Requisition not found or already processed.</td></tr>'
                        );
                        return;
                    }

                    const d = res.data;

                    userDisplay.val(d.user_name);
                    totalQty.val(d.total_quantity);

                    let itemsHtml = '<em class="text-muted">No items</em>';
                    if (d.items && d.items.length > 0) {
                        itemsHtml = d.items.map(i => {
                            if (i.rent_period) {
                                return `<div>${i.category_name} ×${i.quantity}<br><small class="text-muted">${i.rent_period}</small></div>`;
                            }
                            return `<div>${i.category_name} ×${i.quantity}</div>`;
                        }).join('');
                    }

                    const statusBadge = {
                        0: '<span class="badge bg-warning text-dark">Pending</span>',
                        1: '<span class="badge bg-success">Approved</span>',
                        3: '<span class="badge bg-danger">Cancelled</span>'
                    } [d.status] || '<span class="badge bg-secondary">Unknown</span>';

                    const approveBtn = d.status == 1 ?
                        `<button class="btn btn-success btn-sm approve-btn" data-id="${d.requisition_id}">
                            <i class="fas fa-check"></i> Issue</button>` :
                        '<span class="text-success fw-bold">Already Approved</span>';

                    tableBody.html(`
                <tr>
                    
                    <td>${d.user_name}</td>
                    <td>${itemsHtml}</td>
                    <td>${d.requisition_type}</td>
                    <td class="text-center ">${d.total_quantity}</td>
                    <td>${statusBadge}</td>
                    <td>${approveBtn}</td>
                </tr>
            `);
                }).fail(() => {
                    tableBody.html(
                        '<tr><td colspan="6" class="text-danger text-center">Failed to load data.</td></tr>'
                    );
                });
            }

            $('#requisition_id').on('change', function() {
                loadRequisition($(this).val());
            });

            // AUTO-SELECT FROM URL — 100% WORKING
            @if (request('requisition_no'))
                setTimeout(function() {
                    const urlReqNo = "{{ request('requisition_no') }}".trim();

                    let found = false;
                    $('#requisition_id option').each(function() {
                        const text = $(this).text().trim();
                        if (text.includes(urlReqNo)) {
                            $select.val($(this).val()).trigger('change');
                            found = true;
                            return false;
                        }
                    });

                    if (!found) {
                        console.warn('Requisition not found:', urlReqNo);
                    }
                }, 800);
            @endif

            // Open Approval Modal
            $(document).on('click', '.approve-btn', function() {
                const reqId = $(this).data('id');

                $('#modal-body-content').html(
                    '<div class="text-center py-5"><i class="fas fa-spinner fa-spin fa-3x"></i></div>');
                $('#detailsModal').modal('show');

                $.get("{{ route('requisitions.show', ':id') }}".replace(':id', reqId), function(html) {
                    $('#modal-body-content').html(html);

                    $('.select2-dynamic').select2({
                        width: '100%',
                        dropdownParent: $('#detailsModal'),
                        placeholder: "-- Choose Physical Item --"
                    });

                    // Prevent duplicate selection per category
                    $(document).on('change', '.select2-dynamic', function() {
                        const $select = $(this);
                        const catId = $select.data('category');
                        const selected = $select.val();

                        $(`.select2-dynamic[data-category="${catId}"]`).each(function() {
                            const current = $(this).val();
                            $(this).find('option').each(function() {
                                const val = $(this).val();
                                if (val && val !== current && val ===
                                    selected) {
                                    $(this).prop('disabled', true);
                                } else if (val === current) {
                                    $(this).prop('disabled', false);
                                }
                            });
                            $(this).trigger('change.select2');
                        });
                    });

                }).fail(() => {
                    $('#modal-body-content').html(
                        '<div class="alert alert-danger">Failed to load form.</div>');
                });
            });

            // Submit Approval
            $(document).on('submit', '#approveRequisitionForm', function(e) {
                e.preventDefault();
                const $form = $(this);
                const $btn = $form.find('button[type="submit"]');

                $btn.prop('disabled', true).html(
                    '<span class="spinner-border spinner-border-sm"></span> Processing...');

                $.post("{{ route('admin.equipments.stock.store') }}", $form.serialize())
                    .done(res => {
                        if (res.success) {
                            Swal.fire('Success!', res.message, 'success').then(() => window.location
                                .href = res.redirect);
                        } else {
                            Swal.fire('Error', res.message || 'Failed', 'error');
                        }
                    })
                    .always(() => $btn.prop('disabled', false).html('Approve & Issue Items'));
            });
        });
    </script>
@endsection
