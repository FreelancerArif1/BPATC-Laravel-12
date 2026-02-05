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
        <table class="table table-striped">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Title</th>
                    <th scope="col">Image</th>
                    <th scope="col">Short Description</th>
                    <th scope="col">Description</th>
                    <th scope="col">Create</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $item)
                    <tr>
                        <th scope="row">{{ $item->id }}</th>
                        <td>{{ $item->title }}</td>
                        <td>

                            <img src="{{ asset($item->image) }}" alt="{{ $item->title }}" width="100">
                        </td>
                        <td>{{ $item->short_description }}</td>
                        <td>{{ $item->description }}</td>
                        <td>{{ $item->created_at }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.preference.edit', $item->id) }}"><button
                                        class="btn btn-primary">Edit</button></a>

                                <form action="{{ route('admin.preference.destroy', $item->id) }}" method="post"
                                    onsubmit="return confirm('Are you sure you want to delete this preference?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>

@endsection

@section('script')

<script type="text/javascript">
    function getPreferences(name = null, email = null, phone = null, role = null) {
        var table = jQuery('#dataTable').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ url('admin.preference.list') }}",
                type: 'GET',
                data: {
                    'name': name,
                    'email': email,
                    'phone': phone,
                },
            },
            aLengthMenu: [
                [25, 50, 100, 500, 5000, -1],
                [25, 50, 100, 500, 5000, "All"]
            ],
            iDisplayLength: 25,
            columns: [{
                    data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row, meta) {
                        return meta.row + 1;
                    },
                    "className": "text-center"
                },
                {
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'title',
                    name: 'title'
                },
                {
                    data: 'image',
                    name: 'image'
                },
                {
                    data: 'short_description',
                    name: 'short_description'
                },
                {
                    data: 'description',
                    name: 'description'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    "className": "text-center w-10"
                },
            ]
        });
    }
    getPreferences();
</script>

@endsection
