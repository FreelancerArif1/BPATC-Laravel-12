@extends('backend.include.app')
@section('title', 'Maintenance | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('content')
<div class="container-fluid px-4">
    <h4 class="mt-2">Maintenance Approved Create</h4>
    <div class="text-end">
        <a href="{{route('admin.maintenances.stock.index')}}" class="btn btn-primary">Back</a>
    </div>
    <div class="card my-2">
        <div class="card-body">
            <form action="{{ route('admin.maintenances.stock.store') }}" method="post" id="">
                @csrf
                <div class="row">
                    <div class="col-md-3 form-group">
                        <label for="">Requisition No</label>
                        <select class="form-select requisition_id select2"  name="requisitions_id" id="requisition_id">
                            <option value="">Select Requisition No</option>
                            @foreach ($requisitions as $id => $requisitionNo)
                            <option value="{{ $id }}">{{ $requisitionNo }}</option>
                        @endforeach
                        </select>
                     </div>
                    <div class="col-md-3 form-group">
                        <label for="">User Name</label>
                        <select class="form-select user_id"  name="user_id" id="user_id">
                            <option value="">Select User</option>
                            @foreach ($user as $use)
                            <option value="{{$use->id}}">{{$use->name}}</option>
                            @endforeach
                        </select>
                    </div>
                        <input type="hidden" class="form-control requisition_no" name="requisition_no" value="{{ $requisitionNo }}">
                        <input type="hidden" class="form-control quantity" name="quantity">
                </div>
            </form>
            <div class="card-body not-table-responsive">
                <table id="DetailsTable" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Details</th>
                            <th>User</th>
                            <th>Product Name</th>
                            <th>Type</th>
                            <th>Quantity</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('backend.pages.maintenance.modal')
@include('backend.pages.maintenance.modal_replace')

<style>
    .modal {
    z-index: 8000  !important; /* Default Bootstrap */
}

.select2 {
    z-index: 10;
}
.custom-swal-zindex {
    z-index: 9999 !important;
}
</style>
@endsection
@section('script')
<script>
    $(document).ready(function() {
        $('.select2').select2({
        });
    });
</script>

<script>
    $(document).ready(function () {
        const userSelect = $('#user_id');
        const tableBody = $('#DetailsTable tbody');
        // const detailsModal = $('#detailsModal');
        const replaceDetailsModal = $('#replaceDetailsModal');
        const modalContent = $('#modal-content');

        $('#requisition_id').on('change', function () {
            const requisitionId = $(this).val();

            tableBody.empty();
            userSelect.val('').trigger('change');

            if (requisitionId) {
                const url = "{{ route('maintenance.requisitions.details', ':id') }}".replace(':id', requisitionId);

                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function (response) {
                        if (response.success) {
                            const { user_id, user_name, item,requisition_type ,quantity } = response.data;

                            userSelect.val(user_id).trigger('change');

                            let row = `
                                <tr>
                                    <td>
                                        <button class="btn btn-danger btn-sm view-details" data-user="${user_name}" data-item="${item}" data-quantity="${quantity}">
                                            Damage
                                        </button>
                                          <button class="btn btn-warning btn-sm replace-details" data-user="${user_name}" data-item="${item}" data-quantity="${quantity}">
                                            Replace
                                        </button>
                                    </td>
                                    <td>${user_name}</td>
                                        <td>${item.name} (${item.item_number})</td>
                                    <td>${requisition_type}</td>
                                    <td>${quantity}</td>
                                    <td>
                                        </td>
                                </tr>
                            `;
                            tableBody.append(row);
                        } else {
                            alert('Requisition not found!');
                        }
                    },
                    error: function () {
                        alert('Failed to fetch requisition details. Please try again.');
                    }
                });
            }
        });




const requisitionUrl = @json(route('maintenance.requisitions.show', ['id' => '__id__']));

const requisitionDamageUrl = @json(route('maintenance.requisitions.showDamage', ['id' => '__id__']));

// const requisitionDamageUrl_two = @json(route('maintenance.requisitions.showDamage_two', ['id' => '__id__']));

// only sewat alert
$(document).on('click', '.view-details', function () {
    const requisitionId = $('#requisition_id').val();

    console.log(requisitionId);
    if (!requisitionId) {
        Swal.fire({
            icon: 'warning',
            title: 'No Requisition Selected',
            text: 'Please select a requisition first.',
        });
        return;
    }

    Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to view the requisition details?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, show it!',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            const url = requisitionDamageUrl_two.replace('__id__', requisitionId);

            $.ajax({
                url: url,
                type: 'GET',
                dataType: "html",
                success: function (response) {

                    // Show success alert
                    Swal.fire({
                        icon: 'success',
                        title: 'Item Send To Damage ',

                        width: '20%', // optional, depending on response size
                        confirmButtonText: 'Close',
                    });

                    // Initialize select2 if required
                    setTimeout(() => {
                        $('.select2').select2();
                    }, 100);
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred while fetching details.',
                    });
                },
            });
        }
    });
});

// form select
// $(document).on('click', '.view-details', function () {
//     const ReplacerequisitionId = $('.requisition_id').val();

//     if (!ReplacerequisitionId) {
//         alert('Please select a requisition first.');
//         return;
//     }

//     const url = requisitionDamageUrl.replace('__id__', ReplacerequisitionId);

//     $.ajax({
//         url: url,
//         type: 'GET',
//         dataType: "html",
//         success: function (response) {
//             $('#DamageDetailsModal .modal-content').html(response);
//             $('#approveReplaceFormDamage').append(`<input type="hidden" id="hiddenRequisitionId_replace" name="requisitions_id" value="${ReplacerequisitionId}">`);
//             $('#DamageDetailsModal').modal('show');

//             $('.select2').select2();
//         },
//         error: function () {
//             alert('An error occurred while fetching details.');
//         },
//     });
// });



$(document).on('click', '.replace-details', function () {
    const ReplacerequisitionId = $('.requisition_id').val();

    if (!ReplacerequisitionId) {
        alert('Please select a requisition first.');
        return;
    }

    const url = requisitionUrl.replace('__id__', ReplacerequisitionId);

    $.ajax({
        url: url,
        type: 'GET',
        dataType: "html",
        success: function (response) {
            $('#replaceDetailsModal .modal-content').html(response);
            $('#approveReplaceForm').append(`<input type="hidden" id="hiddenRequisitionId_replace" name="requisitions_id" value="${ReplacerequisitionId}">`);
            $('#replaceDetailsModal').modal('show');

            $('.select2').select2();
        },
        error: function () {
            alert('An error occurred while fetching details.');
        },
    });
});



    });
</script>

@endsection
