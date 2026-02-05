@extends('backend.include.app')
@section('title', 'Jobs | ' . Helper::getSettings('application_name') ?? 'Truck Ease')
@section('css')
    <style>
        .add-input {
            width: 100%;
            height: 40px;
            border: 1px solid rgb(219, 219, 219);
            border-radius: 4px;
            padding-left: 10px;

        }

        .add-input:focus {
            outline: none;
        }

        .description {
            width: 100%;

            border: 1px solid rgb(219, 219, 219);
            border-radius: 4px;
            padding-left: 10px;
        }

        .iamge {
            width: 100px;
        }
        .content-wrapper{
            box-shadow: rgba(0, 0, 0, 0.05) 0px 6px 24px 0px, rgba(0, 0, 0, 0.08) 0px 0px 0px 1px;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4 ps-5 pe-5">
    <div class="content-wrapper p-4 rounded" >
        <h4 class="mt-2">Edit Preference</h4>

        <div class="mt-5">
            <div class="">
                <div class="d-flex justify-content-end">
                </div>
                <form action="{{ route('admin.preference.update', $data->id) }}" method="post" enctype="multipart/form-data"
                    class="row">
                    @csrf
                    <div class="col-6 pb-3">
                        <label for="title" class="pb-2">Title</label>
                        <input type="text" value="{{ $data->title }}" name="title" class="add-input"
                            placeholder="Title" name="title">
                    </div>
                    <div class="col-6 pb-3">
                        <label for="short_description" class="pb-2">Short Description</label>
                        <input type="text" value="{{ $data->short_description }}" name="short_description"
                            class="add-input" placeholder="Short Description" title="short_description">
                    </div>
                    <div class="col-12 pb-3">
                        <label for="description" class="pb-2">Description</label>
                        <textarea name="description" placeholder="Description" class="description" id="description" name="description">{{ $data->description }}</textarea>
                    </div>
                    {{-- <div class="col-6 pb-3">
                        <label for="slug" class="pb-2">Slug</label>
                        <input type="text" name="slug" class="add-input" placeholder="Slug" value="{{ old('slug') }}">
                    </div> --}}
                    <div class="col-12 pb-3">
                        <label for="image" class="">Image</label>
                        <div class="d-flex pt-3" >
                            <input type="file" name="image" class="pb-3">
                            <img class="iamge" src="{{ asset($data->image) }}" alt="{{ $data->title }}" alt="">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>

    </div>
    </div>


@endsection

@section('script')

@endsection
