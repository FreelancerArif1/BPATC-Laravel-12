<form id="EditForm" method="POST" enctype="multipart/form-data"
    action="{{ route('admin.printing.update', $printing->id) }}">
    @csrf
    @method('PUT')
    <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>





    <div class="modal-body">
        <div class="row">

            {{-- <div class="col-md-6">
                <div class="form-group">
                    <label>Page Size A5 Price</label>
                    <input type="number" step="0.01" class="form-control" name="page_size_a5_price"
                        value="{{ $printing->page_size_a5_price ?? '' }}" placeholder="Enter A5 price">
                </div>
            </div> --}}

            <div class="col-md-6">
                <div class="form-group">
                    <label>Page Size:A4 Price</label>
                    <input type="number" step="0.01" class="form-control" name="page_size_a4_price"
                        value="{{ $printing->page_size_a4_price ?? '' }}" placeholder="Enter A4 price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Page Size:A3 Price</label>
                    <input type="number" step="0.01" class="form-control" name="page_size_a3_price"
                        value="{{ $printing->page_size_a3_price ?? '' }}" placeholder="Enter A3 price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Page Size:Letter Price</label>
                    <input type="number" step="0.01" class="form-control" name="page_size_letter_price"
                        value="{{ $printing->page_size_letter_price ?? '' }}" placeholder="Enter Letter price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Black & White Price</label>
                    <input type="number" step="0.01" class="form-control" name="black_and_white_price"
                        value="{{ $printing->black_and_white_price ?? '' }}" placeholder="Enter B&W price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Colored Price</label>
                    <input type="number" step="0.01" class="form-control" name="colored_price"
                        value="{{ $printing->colored_price ?? '' }}" placeholder="Enter colored price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Single Side Price</label>
                    <input type="number" step="0.01" class="form-control" name="single_side_price"
                        value="{{ $printing->single_side_price ?? '' }}" placeholder="Enter single side price">
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-group">
                    <label>Double Side Price</label>
                    <input type="number" step="0.01" class="form-control" name="double_side_price"
                        value="{{ $printing->double_side_price ?? '' }}" placeholder="Enter double side price">
                </div>
            </div>
        </div>

    </div>







    <div class="modal-footer">
        <button type="submit" id="EditFormSubmitBtn" class="btn btn-sm btn-primary">Update</button>
    </div>
</form>
