<form id="editForm">
    @csrf
    <input type="hidden" name="id" value="{{ $user->id }}">
    <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true"><i class="fa-solid fa-xmark"></i></span>
        </button>
    </div>
    <div class="modal-body">
        <div class="col-sm-12">
            <div class="server_side_error" role="alert">

            </div>
        </div>
        <div class="form-group  row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Add Image</label>
            <div class="col-sm-10">
                <div class="profile_image_input--container position-relative">
                    <label class="w-100 h-100 rounded-circle overflow-hidden bg-blue-100 cursor-pointer"
                        for="edit_profile_image">
                        <img class="w-100 h-100 object-fit-cover preview_image"
                            src="{{ $user->current_profile_image ? asset($user->current_profile_image) : asset('assets/img/ui/no-image.png') }}" alt="">
                        <input type="file" id="edit_profile_image" name="profile_image"
                            class="form-control d-none" placeholder="Name" onchange="previewImage(this, '#editForm .preview_image')">
                    </label>
                    <div
                        class="profile_picture_edit_icon--container bg-white position-absolute d-flex flex-column align-items-center justify-content-center rounded-circle shadow">
                        <i class="fa-solid fa-pen text-primary text-12"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group  row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Full Name</label>
            <div class="col-sm-10">
                <input type="text" name="name" class="form-control" placeholder="Name" value="{{ $user->name }}" required>
            </div>
        </div>
        <div class="form-group  row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Email</label>
            <div class="col-sm-10">
                <input type="text" name="email" class="form-control" placeholder="Email" value="{{ $user->email }}" required>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Phone No.</label>
            <div class="col-sm-10">
                <input type="text" name="phone" class="form-control" placeholder="Phone No." value="{{ $user->phone }}" required>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Gender</label>
            <div class="col-sm-10">
                <select name="gender" class="form-control" id="gender">
                    <option value="">Select Gender</option>
                    <option {{ $user->gender == 'male' ? 'selected' : '' }} value="male">Male</option>
                    <option {{ $user->gender == 'female' ? 'selected' : '' }} value="female">Female</option>
                    <option {{ $user->gender == 'other' ? 'selected' : '' }} value="other">Other</option>
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Region</label>
            <div class="col-sm-10">
                <select name="region" class="form-control select3" id="edit_region" onchange="regionChange('#edit_region', '#edit_country', 'edit')" required>
                    <option data-id="a" value="">Select Region</option>
                        @foreach ($regions as $region)
                            <option data-id="{{ $region->id }}" value="{{ $region->name }}" {{ $user->region == $region->name ? 'selected' : '' }}>{{ $region->name }}</option>
                        @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Country</label>
            <div class="col-sm-10">
                <select name="country" class="form-control select3" id="edit_country" required onchange="countryChange('#edit_country', '#edit_state', 'edit')">
                        <option value="">Select Country</option>
                        @foreach ($countries as $country)
                            <option data-id="{{ $country->id }}" value="{{ $country->name }}" {{ $user->country == $country->name ? 'selected' : '' }}>{{ $country->name }}</option>
                        @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">State</label>
            <div class="col-sm-10">
                <select name="state" class="form-control select3" id="edit_state" required onchange="stateChange('#edit_state', '#edit_city', 'edit')">
                        <option value="">Select State</option>
                        @foreach ($states as $state)
                            <option data-id="{{ $state->id }}" value="{{ $state->name }}" {{ $user->state == $state->name ? 'selected' : '' }}>{{ $state->name }}</option>
                        @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">City</label>
            <div class="col-sm-10">
                <select name="city" class="form-control select3" id="edit_city" required>
                        <option value="">Select City</option>
                        @foreach ($cities as $city)
                            <option data-id="{{ $city->id }}" value="{{ $city->name }}" {{ $user->city == $city->name ? 'selected' : '' }}>{{ $city->name }}</option>
                        @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="address" class="text-gray-700 fw-medium col-sm-2 col-form-label">Address</label>
            <div class="col-sm-10">
                <textarea id="address" type="text" class="form-control h-auto resize-none" name="address" placeholder="Address" rows="5">{{ $user->address }}</textarea>
            </div>
        </div>
        <div class="form-group  row">
            <label for="" class="text-gray-700 fw-medium col-sm-2 col-form-label">Status</label>
            <div class="col-sm-4 d-flex align-items-center">
                <div class="form-check form-switch">
                    <input {{ $user->status ? 'checked' : '' }} class="form-check-input" type="checkbox" name="status"
                        id="flexSwitchCheckDefault">
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a type="button" class="btn btn-secondary modal__btn_space" data-bs-dismiss="modal">Close</a>
        <button type="submit" id="editSubmitBtn" class="btn btn-primary" data-check-area="modal-body">Update</button>
    </div>
</form>
