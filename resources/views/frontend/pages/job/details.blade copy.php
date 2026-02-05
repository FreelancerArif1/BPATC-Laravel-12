@extends('frontend.include.app')
@section('content')
    <div class="border container">
        <h3>{{ $job->title }}</h3>
        <form action="{{ route('front.store.job.details') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden"  name="job_id" value="{{ $job->id }}">
            <div class="mb-3">
                <label for="file" class="form-label">Proposal File</label>
                <input type="file" class="form-control" name="file" id="file">
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
@endsection
