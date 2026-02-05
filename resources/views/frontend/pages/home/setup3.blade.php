@extends('frontend.include.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_design.css') }}">
@endsection
  
@section('content')
    <div class="home-page">
        {{-- hero section --}}
        <section
            class="hero-section position-relative pt-5 pb-5 border-bottom-right-rounded border-bottom-left-rounded bg-gray"
            id="div1">
            <div class="container">
                <div class="banner-slider">
                    <div class="slider-item">
                        <div class="row align-items-center flex-column-reverse flex-lg-row">
                            <div class="col-lg-6 text-lg-start text-center">
                                <div class="hero-content mt-5 mt-lg-0">
                                    <h1 class="mb-3 pb-1">Innovation through Collaboration</h1>
                                    <p class="mb-lg-4 pb-lg-3 mb-4">BPATC Research management plays a
                                        crucial role in
                                        guiding research projects from conception through to completion,
                                        ensuring that they
                                        are effectively planned, executed, and applied. A management
                                        motto for research
                                        encapsulates the guiding principles and values that steer the
                                        research team and
                                        organization toward success.</p>

                                    {{-- SignUp Button --}}
                                    {{-- @if (!Auth::user())
                                        <a href="{{ route('register') }}" class="btn btn-primary" data-turbo="false">if
                                            Sign Up</a>
                                    @endif --}}
                                </div>
                            </div>
                            <div class="col-lg-6 text-lg-end text-center">
                                <img class="img-fluid image-custom" src="{{ asset('assets/img/home/hero.jpg') }}"
                                    alt="Infy Care" />
                            </div>
                        </div>
                    </div>
                    <div class="slider-item">
                        <div class="row align-items-center flex-column-reverse flex-lg-row">
                            <div class="col-lg-6 text-lg-end text-center">
                                <img class="img-fluid image-custom" src="{{ asset('assets/img/home/hero.jpg') }}"
                                    alt="Care" />
                            </div>
                            <div class="col-lg-6 text-lg-start text-center">
                                <div class="hero-content mt-5 mt-lg-0">
                                    <h6 class="text-primary mb-3"></h6>
                                    <h1 class="mb-3 pb-1">Research is the formalization of interest</h1>
                                    <p class="mb-lg-4 pb-lg-3 mb-4">Research management is responsible
                                        for managing research
                                        initiatives from conception to conclusion, ensuring that they
                                        are properly planned,
                                        executed, and implemented. A research management credo embodies
                                        the principles and
                                        ideals that guide the research team and organization to success.
                                    </p>
                                    @if (!Auth::user())
                                        <a href="{{ route('register') }}" class="btn btn-primary">Sign-in Sign Up</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
        <!-- end hero section -->

        <!-- research keyword circle section -->
        <section class="easy-solution-section position-relative">
            <div class="container">
                <div class="col-lg-6 text-center mx-auto">
                    <h6 class="text-primary pb-2">Know Your Research Keyword</h6>
                    <h2 class="mb-4 pb-4">Research Keyword</h2>
                </div>
                {{-- research circle section --}}
                <div class="col-lg-6 text-center mx-auto mb-5">
                    <div class="circle-container">
                        <div class="outer-circle">
                            <div class="circle">
                                <div class="circle-inner">
                                    <h1>Trust</h1>
                                    <p>Empowerment</p>
                                    <p>Resilience</p>
                                    <p>Health</p>
                                    <p>Discovery</p>
                                    <p>Foundations</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- steps to apply section --}}
        <section class="easy-solution-section position-relative">
            <div class="container">
                <div class="col-lg-6 text-center mx-auto">
                    <h6 class="text-primary pb-2">Get Your Research</h6>
                    <h2 class="mb-4 pb-4">Steps to Apply</h2>
                </div>
                {{-- Research Steps Section --}}
                <div class="easy-solution-cards">
                    <div class="row mb-3">
                        <div class="col-xl-3 col-md-6 text-center solution-card mbxxl-0 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-check-double fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 1-Choose Your Research
                                    </h4>
                                    <p class="mb-0">
                                        Choose your research form the research section.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-newspaper fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 2-Research Details
                                    </h4>
                                    <p class="mb-0">
                                        Check your research details.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">

                                    <i class="fa-solid fa-file-lines fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 3-Fill Up Details
                                    </h4>
                                    <p class="mb-0">
                                        After completing the form, submit the form.
                                    </p>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-circle-check fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 4-Check Apply Status
                                    </h4>
                                    <p class="mb-0">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-circle-check fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 5-Check Apply Status
                                    </h4>
                                    <p class="mb-0">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-circle-check fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 6-Check Apply Status
                                    </h4>
                                    <p class="mb-0">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4">
                            <div class="card">
                                <div class="icon-box mx-auto br-5 mb-4 d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-circle-check fs-5"></i>
                                </div>
                                <div class="card-body p-0 text-center">
                                    <h4>
                                        Step 7-Check Apply Status
                                    </h4>
                                    <p class="mb-0">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- about-section -->
        <section class="about-section p-t-120 p-b-120">
            <div class="container">
                <div class="row align-items-stretch flex-column-reverse flex-lg-row">
                    <div class="col-lg-6">
                        <div class="about-right pb-5 pt-lg-5 text-lg-start text-center">
                            <h2 class="mt-md-3">
                                About BPATC-RMS
                            </h2>
                            <p class="mt-4 text-justify" style="text-align: justify;">
                                Research
                                Introduction
                                Bangladesh Public Administration Training Centre (BPATC) is mandated to
                                conduct research for knowledge generation and use research findings to
                                update curriculum and develop case study for utilization to conduct
                                sessions in different courses. BPATC has been entrusted to provide
                                consultancy to the government for policy intervention.

                                Member Directing Staff (Research and Consultancy) leads the Research and
                                Consultancy Division of the Centre and performs the task under guidance
                                of the Rector. Director (Research and Development) performs the research
                                and development tasks under the supervision of MDS (Research and
                                Consultancy). Deputy Director (Research), Senior Research Officer and
                                Research Officer support Director (Research and Development) to perform
                                his assign tasks.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12">
                        <div class="row h-100">
                            <div class="col-lg-6 col-md-6 about-count-block">
                                <div
                                    class="about-count h-100 br-2 text-center d-flex align-items-center justify-content-center py-lg-3 py-5 px-3">
                                    <div>
                                        <h3 class="text-green">22</h3>
                                        <h4 class="fw-normal mb-0">Total Research</h4>
                                    </div>
                                </div>
                            </div>
                            <div class=" col-lg-6 col-md-6 about-count-block">
                                <div
                                    class="about-count h-100 br-2 text-center d-flex align-items-center justify-content-center py-lg-3 py-5 px-3">
                                    <div>
                                        <h3 class="text-pink">54</h3>
                                        <h4 class="fw-normal mb-0">Total Participants</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 about-count-block">
                                <div
                                    class="about-count h-100 br-2 text-center d-flex align-items-center justify-content-center py-lg-3 py-5 px-3">
                                    <div>
                                        <h3 class="text-primary">4</h3>
                                        <h4 class="fw-normal mb-0">Total On Going Research</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 about-count-block">
                                <div
                                    class="about-count h-100 br-2 text-center d-flex align-items-center justify-content-center py-lg-3 py-5 px-3">
                                    <div>
                                        <h3 class="text-blue">9</h3>
                                        <h4 class="fw-normal mb-0">Total Completed Research</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- research section -->
        <section class="service-section pt-5 p-b-100 bg-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 text-center mx-auto">
                        <h6 class="text-primary mb-0">Call For Researches of 2024-2025</h6>
                        <h2 class="mb-4 pb-xl-4">
                            Choose your research
                        </h2>
                    </div>
                </div>
               <div class="our-service row shadow p-4">
                    <div class="col-md-4 mb-3">
                        <p class="text-primary p-2">Filter through year</p>
                        <div class="list-group mt-2">
                            <div style="max-height: 200px; overflow-y: auto;" class="overflow-scroll">
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="firstCheckbox">
                                    <label class="form-check-label" for="firstCheckbox">2024-2025</label>
                                </div>
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="secondCheckbox">
                                    <label class="form-check-label" for="secondCheckbox">2025-2026</label>
                                </div>
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="thirdCheckbox">
                                    <label class="form-check-label" for="thirdCheckbox">2026-2027</label>
                                </div>
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="fourthCheckbox">
                                    <label class="form-check-label" for="fourthCheckbox">2027-2028</label>
                                </div>
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="fifthCheckbox">
                                    <label class="form-check-label" for="fifthCheckbox">2028-2029</label>
                                </div>
                                <div class="list-group-item">
                                    <input class="form-check-input me-1" type="checkbox" value="" id="sixthCheckbox">
                                    <label class="form-check-label" for="sixthCheckbox">2029-2030</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="research-section overflow-scroll border-start shadow-sm p-4">
                            @foreach ($recentJobs as $job)
                                <a href="{{ route('jobs.show', $job->id) }}" class="research-item row bg-white mb-2 py-2 rounded">
                                    {{-- <div class="image-container col-2">
                                        <img src="{{ asset($job->banner) }}" class="rounded img-wh" alt="Job Banner">
                                    </div> --}}
                                    <div class="col-10">
                                        <h4 class="card-title mx-3 text-left my-2 text-wrap">{{ $job->title }}</h4>
                                        <div class="row mx-1 my-2 d-flex justify-content-between">
                                            <div class="col-6">
                                                <small>
                                                    <i class="fa-solid fa-calendar-minus"></i> Apply Start: {{ $job->start_date }}
                                                </small>
                                            </div>
                                            <div class="col-6">
                                                <small>
                                                    <i class="fa-solid fa-calendar-minus"></i> Deadline: {{ $job->end_date }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <a href="#" class="btn btn-primary p-1 ps-3 pe-3">See more</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- event section -->
        <section class="quality-section pt-5 p-b-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 text-center mx-auto">
                        <h6 class="text-primary mb-3">Seminars</h6>
                        <h2 class="mb-5 pb-xl-3">Seminars</h2>
                    </div>
                    <div class="col-lg-12">
                        <div class="gallery-slider">
                            @foreach ($events as $event)
                                <div class="slider-item col-3 px-2 p-2 mx-3 card">
                                    <a href="{{ route('events.show', $event->id) }}" class="fancylight popup-btn"
                                        data-fancybox-group="light">
                                        <img src="{{ asset('uploads/eventBanner/' . $event->banner) }}"
                                            class="rounded mx-auto d-block" alt="">
                                    </a>
                                    <div class="row px-2">
                                        <div class="p-2 d-flex flex-column justify-content-between">
                                            @php
                                                $date = date('Y-m-d', strtotime($event->start_date));
                                                $time = date('h:i A', strtotime($event->start_date));
                                                $formatted_date = date('jS F Y', strtotime($date));
                                                $formatted_datetime = $formatted_date . ', ' . $time;
                                            @endphp
                                            <div class="col-lg-12 px-2"><small>Date &
                                                    Time:{{ $formatted_datetime }}</small>
                                            </div>
                                            <div class="col-lg-12 px-2">
                                                <small>Vanue:{{ $event->location }}</small>
                                            </div>
                                        </div>
                                        <div class="row ps-3">
                                            <div class="event-card-title"> Seminar: <a
                                                    href="{{ route('events.show', $event->id) }}">{{ $event->title }}</a>
                                            </div>
                                        </div>
                                        <div class="row ps-3">
                                            <small class="fw-bold">Research: <a
                                                    href="{{ route('jobs.show', $event->id) }}">{{ $event->title }}</a></small>
                                            {{-- <small class="fw-bold">Research: <a
                                                    href="{{ route('jobs.show', $event->job->id) }}">{{ $event->job->title }}"</a></small> --}}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- galary section --}}
        <div class="container galary-container">
            <div class="col-lg-6 text-center mx-auto">
                <h6 class="text-primary pb-2">Gallary</h6>
                <h2 class="mb-4 pb-xl-4">
                    Gallary
                </h2>
            </div>
            <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
            </div>
             <div class="row">
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
               <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- newsfeed section --}}
        {{-- <section class="feed-section pt-5 p-b-100">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 text-center mx-auto">
                        <h6 class="text-primary mb-3">News Feeds</h6>
                        <h2 class="mb-5 pb-xl-3">News Feeds</h2>
                    </div>
                    <div class="row posts-entry">
                        <div class="col-lg-12">
                            <div class="blog-entry d-flex blog-entry-search-item">
                                <a href="#" class="img-link me-4">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image" class="img-fluid">
                                </a>
                                <div>
                                    <span class="date">Apr. 14th, 2022 • <a href="#">Research</a></span>
                                    <h2><a href="#">Thought you loved Python? Wait until you meet Rust</a></h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, nobis ea quis inventore vel voluptas.</p>
                                    <p><a href="#" class="btn btn-sm btn-outline-primary">Read More</a></p>
                                </div>
                            </div>

                            <div class="blog-entry d-flex blog-entry-search-item">
                                <a href="#" class="img-link me-4">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image" class="img-fluid">
                                </a>
                                <div>
                                    <span class="date">Apr. 14th, 2022 • <a href="#">Research</a></span>
                                    <h2><a href="#">Thought you loved Python? Wait until you meet Rust</a></h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, nobis ea quis inventore vel voluptas.</p>
                                    <p><a href="#" class="btn btn-sm btn-outline-primary">Read More</a></p>
                                </div>
                            </div>

                            <div class="blog-entry d-flex blog-entry-search-item">
                                <a href="#" class="img-link me-4">
                                    <img src="images/img_3_sq.jpg" alt="Image" class="img-fluid">
                                </a>
                                <div>
                                    <span class="date">Apr. 14th, 2022 • <a href="#">Research</a></span>
                                    <h2><a href="#">Thought you loved Python? Wait until you meet Rust</a></h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, nobis ea quis inventore vel voluptas.</p>
                                    <p><a href="#" class="btn btn-sm btn-outline-primary">Read More</a></p>
                                </div>
                            </div>

                            <div class="blog-entry d-flex blog-entry-search-item">
                                <a href="#" class="img-link me-4">
                                    <img src="images/img_4_sq.jpg" alt="Image" class="img-fluid">
                                </a>
                                <div>
                                    <span class="date">Apr. 14th, 2022 • <a href="#">Research</a></span>
                                    <h2><a href="#">Thought you loved Python? Wait until you meet Rust</a></h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, nobis ea quis inventore vel voluptas.</p>
                                    <p><a href="#" class="btn btn-sm btn-outline-primary">Read More</a></p>
                                </div>
                            </div>

                            <div class="blog-entry d-flex blog-entry-search-item">
                                <a href="#" class="img-link me-4">
                                    <img src="images/img_5_sq.jpg" alt="Image" class="img-fluid">
                                </a>
                                <div>
                                    <span class="date">Apr. 14th, 2022 • <a href="#">Research</a></span>
                                    <h2><a href="#">Thought you loved Python? Wait until you meet Rust</a></h2>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Unde, nobis ea quis inventore vel voluptas.</p>
                                    <p><a href="#" class="btn btn-sm btn-outline-primary">Read More</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </section> --}}
        <section class="feed-section pt-5 p-b-100">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h6 class="text-primary mb-3">News Feeds</h6>
                    <h2 class="mb-5 pb-xl-3">News Feeds</h2>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <button class="btn btn-primary text-white p-2 ps-2 pe-2 rounded-0">Read More</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- testimonial section --}}
        <section class="testimonial-section pt-5 p-b-100 mt-2">
            <div class="container">
                <div class="col-lg-6 text-center mx-auto">
                    <h6 class="text-primary pb-2">Testimontials</h6>
                    <h2 class="mb-4 pb-xl-4">
                        Testimonial
                    </h2>
                </div>
                <div class="row">
                    <div class="col-xl-9 mx-auto">
                        <div class="testimonial-slider border border-secondary shadow">
                            @foreach ($testimonials as $testimonial)
                                <div class="justify-content-center p-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-4 col-sm-4 position-relative">
                                            <div class="testimonial-img">
                                                <img src="{{ asset($testimonial->image) }}" alt="testimonial image"
                                                    class="img-fluid">
                                            </div>
                                            <div class="quote-img br-5 position-absolute">
                                                <img src='{{ asset('assets/img/home/quote.png') }}' alt="">
                                            </div>
                                        </div>
                                        <div class="col-md-8 col-sm-8 position-relative pb-md-5 mb-md-3">
                                            <div class="testimonial-desc ps-lg-5 pt-sm-0 pt-4">
                                                <h3>{{ $testimonial->title }}</h3>
                                                <h5 class="font-italic">পদবি: {{ $testimonial->short_description }}</h5>
                                                <p class="mb-0">
                                                    {{ $testimonial->description }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('.banner-slider').slick({
                autoplay: true,
                autoplaySpeed: 3200,
                arrows: false,
                dots: true,
            });
            $('.testimonial-slider').slick({
                autoplay: true,
                autoplaySpeed: 5000,
                arrows: false,
                dots: true,
            });

            $('.gallery-slider').slick({
                // autoplay: true,
                infinite: true,
                slidesToShow: 3,
                slidesToScroll: 3,
                arrows: false,
                dots: true,
                autoplaySpeed: 3400,
            });

            $('.portfolio-menu ul li').click(function() {
                $('.portfolio-menu ul li').removeClass('active');
                $(this).addClass('active');

                var selector = $(this).attr('data-filter');
                $('.portfolio-item').isotope({
                    filter: selector
                });
                return false;
            });
            $(document).ready(function() {
                var popup_btn = $('.popup-btn');
                popup_btn.magnificPopup({
                    type: 'image',
                    gallery: {
                        enabled: true
                    }
                });
            });
        })
    </script>
    
    

@endsection
