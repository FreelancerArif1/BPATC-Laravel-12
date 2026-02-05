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
    </style>
@endsection
@section('content')
    <div class="container-fluid px-4">
        <h4 class="mt-2">Job Create</h4>

        <div class="mt-5">
            <div class="">
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add
                    </button>
                </div>
                <div class="modal fade mt-3" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Add new</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{ route('admin.preference.store') }}" method="post"
                                    enctype="multipart/form-data" class="row">
                                    @csrf
                                    <div class="col-6 pb-3">
                                        <label for="title" class="pb-2">Title</label>
                                        <input type="text" name="title" class="add-input" placeholder="Title"
                                            name="title">
                                    </div>
                                    <div class="col-6 pb-3">
                                        <label for="short_description" class="pb-2">Short Description</label>
                                        <input type="text" name="short_description" class="add-input"
                                            placeholder="Short Description" title="short_description">
                                    </div>
                                    <div class="col-12 pb-3">
                                        <label for="description" class="pb-2">Description</label>
                                        <textarea name="description" placeholder="Description" class="description" id="description" rows="10"
                                            name="description"></textarea>
                                    </div>
                                    {{-- <div class="col-6 pb-3">
                                        <label for="slug" class="pb-2">Slug</label>
                                        <input type="text" name="slug" class="add-input" placeholder="Slug" value="{{ old('slug') }}">
                                    </div> --}}
                                    <div class="col-12 pb-3">
                                        <label for="image" class="pb-2">Image</label>
                                        <input type="file" name="image" class="pb-3">
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

@endsection

@section('script')


@endsection
