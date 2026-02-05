@extends('frontend.include.app')
@section('css')
@endsection
@section('content')
{{-- <section id="blogDetailes1"> --}}
    <div class="container-fluid blogDetailes1">
        <div class="row">
            <div class="col-12">
                <div class="card shadow border-0 p-3">
                    <div class="card-body">
                        <div class="m-4 event-card__image">
                            {{-- <img src="{{ asset($blog->thumbnail) }}" class="w-100" alt=""> --}}
                            <img src="{{ asset('uploads/eventBanner/' . $event->banner) }}" class="w-100 border border-transparent" alt="">
                        </div>
                        <div class="event-card__desc m-4">
                            <div class="row mt-5">
                                <h1 class="fw-bold text-dark" style="font-size: 26px;">Seminar : {{$event->title}}</h1>
                                <h3 style="font-size: 20px">Research Name : {{$event->job->title}}</h3>
                            </div>
                            <div class="row mt-4 justify-content-between">
                                <div class="col-5 flex-row d-flex justify-content-start align-items-center">
                                    <div class="event-card__date">
                                        <p class="fw-semibold">Date:  {{ \Carbon\Carbon::parse($event->created_at)->format('Y-m-d') }}</p>
                                    </div>
                                </div>
                                {{-- <div class="col-4 d-flex justify-content-end align-items-center">
                                    <button class="btn btn-danger text-white"> <span class="me-2 text-white" ><i class="fa-solid fa-download text-white"></i></span> Download</button>
                                </div> --}}
                            </div>
                            <hr class="fw-bold">

                            <div class="row">
                                <p>{{$event->description}}</p>
                            </div>
                        </div>                        
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@section('script')
@endsection
