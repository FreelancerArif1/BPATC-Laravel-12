<div class="card p-2 custom-options mt-2">
    <p>{{ $custom_option->parent->alternate_name }}'s of {{ $custom_option->name }}:</p>
    <hr>
    <div class="row">
        <input type="hidden" value="{{ $custom_option->year }}" name="years[]">
        <input type="hidden" value="{{ $custom_option->ancestor_id }}" name="parent_options[]">
        <input type="hidden" value="{{ $custom_option->id }}" name="child_options[]">
        <div class="col-lg-10">
            <div class="form-group">
                <input type="text" name="child_option_values[]" class="form-control"  placeholder="Sub {{ $custom_option->parent->alternate_name }} title">
            </div>
        </div>
        <div class="col-lg-2">
            <button type="button" class="btn btn-primary sub_option_title_add_btn ms-3 " ><i class="fa-solid fa-plus"></i></button>
        </div>
    </div>
</div>
