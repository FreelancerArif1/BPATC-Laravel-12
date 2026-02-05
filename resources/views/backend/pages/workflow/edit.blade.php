<form id="editUserForm" method="POST">
    @csrf
    @method('PUT')
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Workflow</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="row">
            <input type="text" name="id" id="id" hidden value="{{ $workflowExist->id }}">
            <div class="col-lg-12 form-group">
                <label for="">Current Workflow</label>
                <select name="current_step" id="" class="form-control">
                    <option value="" selected>Select</option>
                    @if (isset($workflows))
                        @foreach ($workflows as $workflow)
                            <option value="{{ $workflow->id }}" {{ $workflowExist->current_step == $workflow->id ? 'selected' : '' }}>{{ $workflow->name }}</option>
                        @endforeach 
                    @endif
                </select>
            </div>
            <div class="col-lg-12 form-group">
                <label for="">Previous Workflow</label>
                <select name="prev_step" id="" class="form-control">
                    <option value="" selected>Select</option>
                    @if (isset($workflows))
                        @foreach ($workflows as $workflow)
                            <option value="{{ $workflow->id }}" {{ $workflowExist->prev_step == $workflow->id ? 'selected' : '' }}>{{ $workflow->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-lg-12 form-group">
                <label for="">Next Workflow</label>
                <select name="next_step" id="" class="form-control">
                    <option value="" selected>Select</option>
                    @if (isset($workflows))
                        @foreach ($workflows as $workflow)
                            <option value="{{ $workflow->id }}" {{ $workflowExist->next_step == $workflow->id ? 'selected' : '' }}>{{ $workflow->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="button" id="editUserBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
