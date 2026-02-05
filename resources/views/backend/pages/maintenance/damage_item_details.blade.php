
<div class="modal-body" id="">
    <h5 class="modal-title" id="DamageDetailsModal">Damage Item</h5>
<form id="approveReplaceFormDamage">
    @csrf
    <div class="modal-body">
        <p><strong>User:</strong> {{ $data['user_name'] }}</p>
        <p><strong>Item:</strong> {{ $data['item']['name'] }}</p>
        <p><strong>Quantity:</strong>
          {{ $data['quantity'] }}
        </p>
        <input type="hidden" name="user_id" value="{{$data['user_id'] }}">
        <input type="hidden" name="item_stock_id" value="{{$data['item']['id']}}">
        <input type="hidden" name="quantity" value="{{$data['quantity']}}">
        <div class="mb-3">
            <label for="multiple_item_stocks_id">Select Item Stock (Quantity Based):</label>
            @for ($i = 0; $i < $data['quantity']; $i++)
            <select class="form-select select2" name="multiple_item_stocks_id[]" id="multiple_item_stocks_id_{{ $i }}">
                @foreach ($data['multiple_item_stocks'] as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->itemStock->item->name }} - {{ $item->item_number }}
                    </option>
                @endforeach
            </select>
        @endfor
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Approve</button>
    </div>
</form>
</div>

<script>
     $('#approveReplaceForm').on('submit', function (e) {
        e.preventDefault();

        const formData = $(this).serialize();
        const url = "{{ route('admin.maintenances.stock.store') }}";

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to approve this requisition?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, approve it!',
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Approved!', 'The requisition has been approved.', 'success');
                            $('#DamageDetailsModal').modal('hide');
                        } else {
                            Swal.fire('Error', response.message || 'Failed to approve requisition.', 'error');
                        }
                    },
                    error: function (xhr) {
    let errorMessage = 'An error occurred while processing the request.';
    if (xhr.responseJSON && xhr.responseJSON.message) {
        errorMessage = xhr.responseJSON.message;
    }

    Swal.fire('Error', errorMessage, 'error');
}
                });
            }
        });
    });



</script>
