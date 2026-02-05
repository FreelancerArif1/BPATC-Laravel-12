@extends('frontend.include.app')
@section('css')
<style>
            .contact__form--container {
            padding: 20px;
        }
</style>
@endsection
@section('content')
<section id="blogDetailes1">
    <div class="container blogDetailes1">
        <div class="row">
            <div class="col-12 col-lg-7 pb-3">
                <div>
                    {{-- <img src="{{ asset($blog->thumbnail) }}" class="w-100" alt=""> --}}
                    <img src='{{ asset('assets/img/home/hero.jpg') }}' class="w-100" alt="">
                </div>

                <div class="row mt-5">
                    <h1 class="fw-bold text-dark">{{$job->title}}</h1>
                </div>

                <div class="row mt-4 justify-content-between">
                    <div class="col-5 flex-row d-flex justify-content-start align-items-center">
                        
                        <div class="ms-2">
                           
                            <p class="fw-semibold">Publish Date: {{$job->start_date}}</p>
                            <p class="fw-semibold">End Date: {{$job->end_date}}</p>
                        </div>
                    </div>

                    <div class="col-4 d-flex justify-content-end align-items-center">
                        <button class="btn btn-danger text-nowrap"> <span class="me-2" ><i class="fa-solid fa-download"></i></span> Download</button>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <p class="text-gray-500">{{$job->description}}</p>
                </div>
            </div>
            <div class="col-lg-5 col-12 pb-3" >
                <div class="contact__form--container p-3 bg-gray-100 mt-5 rounded">
                    <h4 class="mainContactTitle">APPLY</h4>
                   

                    <form class="formContainer" id="" novalidate="novalidate" method="POST">
                        {{ csrf_field() }}
                        <div class="contact__input--container">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Write your name here" required name="name">
                                @if ($errors->has('name'))
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Write your email here" name="email">
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="messageQuery" class="form-label">Message</label>
                            <textarea class="form-control" id="messageQuery" name="message" rows="3"
                                placeholder="Tell us about your project"></textarea>
                            @if ($errors->has('message'))
                                <span class="text-danger">{{ $errors->first('message') }}</span>
                            @endif
                        </div>
                        <button class="btn btn-primary w-100" >Apply</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@section('script')
@endsection
