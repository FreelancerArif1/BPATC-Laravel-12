@extends('frontend.include.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_design.css') }}">
@endsection
  
@section('content')
    <div class="home-page">
        {{-- hero section --}}
        <section class="hero-section position-relative pt-5 pb-5 border-bottom-right-rounded border-bottom-left-rounded bg-gray" id="div1">
            <div class="hero-overlay"></div>
            <div class="container">
                <div class="banner-slider">
                    <div class="slider-item">
                        <div class="row align-items-center flex-column-reverse flex-lg-row">
                            <div class="col-lg-12 text-lg-start text-center">
                                <div class="hero-content mt-5 mt-lg-0">
                                    <h1 class="mb-3 pb-1 text-lg-center text-white justify-content-center heading-title">We drive <span> advancements </span> in Education to improve lives.</h1>
                                    <p class="mb-lg-4 pb-lg-3 mb-4 text-center text-white justify-content-center">Research management is responsible for managing research initiatives from conception to conclusion, ensuring they are properly planned, executed, and implemented. A research management philosophy embodies the principles and ideals that guide the research team and organization to success.
                                    </p>
                                    <div class="mt-4 p-2 text-center">
                                        <button type="button" class="btn btn-success text-white fs-6 rounded pt-1 pb-1 ps-3 pe-3s">Choose Research</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end hero section -->

        <hr class="text-white fs-6">
        {{-- Notice Reader Section --}}
        <section class="notice-section p-4">
            <div class="row align-items-stretch flex-column-reverse flex-lg-row">
                <div class="col-lg-12 d-flex justify-content-between">
                    <div class="text-black notice-heading">Notice:</div> 
                    <div class="notice-content">
                        Recent notice to check to know for upcoming research.
                    </div>
                </div>
            </div> 
        </section>


        <!-- about-section -->
        <section class="about-section p-t-120 p-b-120">
            <div class="container">
                <div class="row align-items-stretch flex-column-reverse flex-lg-row">
                    <div class="col-lg-5">
                        <div class="about-right pb-5 pt-lg-5 text-lg-start text-center">
                            <h2 class="mt-md-3 text-white">
                                About BPATC-RMS
                            </h2>
                            <div class="col-lg-8 about-image rounded border-0 mt-2 text-lg-end text-center">
                                <img class="img-fluid image-custom" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Care" />
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-12">
                        <div class="row h-100">
                            <div class="col-lg-12 col-md-12">
                                <div class="about-right-content">
                                    <p class="mt-4 text-justify text-white" style="text-align: justify;">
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
                                    <div class="about-count-block h-100 br-2 text-center d-flex align-items-center justify-content-between me-2 text-white">
                                        <div>
                                            <h3 class="text-white fs-5">22+</h3>
                                            <p class="fw-normal  text-white">Total Research</p>
                                        </div>
                                        <div>
                                            <h3 class="text-white fs-5">22+</h3>
                                            <p class="fw-normal  text-white">Total Participants</p>
                                        </div>
                                        <div>
                                            <h3 class="text-white fs-5">22+</h3>
                                            <p class="fw-normal  text-white">Total On Going Research</p>
                                        </div>
                                        <div>
                                            <h3 class="text-white fs-5">22+</h3>
                                            <p class="fw-normal  text-white">Total Completed Research</p>
                                        </div>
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
                        <h2 class="mb-1 pb-xl-4">
                            Choose your research
                        </h2>
                        <p class="text-primary mb-0">Call For Researches - Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                    </div>
                </div>
                <div class="our-service row p-4 mt-5">
                    <div class="col-md-4 border rounded mb-3 mt-4 p-3 bg-success text-white">
                        <div class="facet facet--search mt-4 mb-3">
                            <div class="form-group">
                                <div class="border border-gray-600 d-flex">
                                    <input id="filter_queries" name="filter_queries[]" type="text" class="form-control border-0 flex-grow-1 h-100 bg-transparent" placeholder="Search within results">
                                    <button type="submit" class="btn btn-link-secondary m-0">
                                        <span class="sr-only">Search</span>
                                        <span aria-hidden="true" class="glyph-append glyph-append-search d-flex"><i class="fa-solid fa-magnifying-glass"></i></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- years filter --}}
                        <p class="text-primary p-2">Years</p>
                        <hr class="text-black">
                        <div class="list-group mt-2">
                            <div style="max-height: 200px; overflow-y: auto;" class="overflow-scroll">
                                @foreach($fiscal_years as $year)
                                    <div class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" value="{{ $year->fiscal_year }}" id="yearCheckbox">
                                        <label class="form-check-label" for="">{{ $year->fiscal_year }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- research filter --}}
                        <p class="text-primary p-2">Research Areas</p>
                        <hr class="text-black">
                        <div class="list-group mt-2">
                            <div style="max-height: 200px; overflow-y: auto;" class="overflow-scroll">
                                @foreach($customOptions as $option)
                                    <div class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" value="{{ $option->id }}" id="researchCheckbox">
                                        <label class="form-check-label text-wrap" for="">{{ $option->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="research-section overflow-scroll shadow-sm ms-3 p-3">
                            <div class="col-10 p-0">
                                {{-- <h4 class="card-section-title text-left my-2 text-wrap fs-5">{{ $customOptions->name }}</h4> --}}
                            </div>
                            @foreach ($jobCustomOptions as $subtopic)
                                {{-- <h6>Education</h6> --}}
                                <a href="{{ route('jobs.show', $topics_subtopics->id) }}?fiscal_year={{ $topics_subtopics->fiscal_year }}&&sub_topic={{$subtopic->id}}" class="research-item row mb-2 py-2 rounded">
                                    <div class="col-10">
                                        <h3 class="card-title mx-3 text-left  my-2 text-wrap">{{ $subtopic->custom_option_values }}</h3>
                                        <p class="card-description text-black mx-3 text-left my-2 text-wrap">{{ $subtopic->custom_option_values }}</p>
                                        <div class="row mx-1 my-2 d-flex justify-content-between">
                                            <div class="col-6">
                                                <small>
                                                    <i class="fa-solid fa-calendar-minus"></i> Apply Start: {{ $topics_subtopics->start_date }}
                                                </small>
                                            </div>
                                            <div class="col-6">
                                                <small>
                                                    <i class="fa-solid fa-calendar-minus"></i> Deadline: {{ $topics_subtopics->end_date }}
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <hr class="text-black mt-3 fs-4">
                                </a>
                            @endforeach
                        </div>
                    </div>
                    {{-- <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('jobs.index') }}" class="btn btn-success">See more</a>
                    </div> --}}
                    <br>
                    <br>
                    <div class="research-section__btn mt-5 mb-3">
                        <a href="{{ route('jobs.index') }}" class="btn btn-success float-end">See more</a>
                    </div>
                </div>
            </div>
        </section>
      
          <section class="easy-solution-section position-relative steps-apply-section">
            <div class="container">
                <div class="col-lg-12 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Steps to Apply</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
                {{-- Research Steps Section --}}
                <div class="easy-solution-cards">
                    <div class="row row-cols-1 row-cols-md-3 g-5">

                        <div class="col">
                             <div class="card h-100 bg-dark w-75 p-3">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                    <div class="mb-1s text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-check-double fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">01</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start text-wrap h-50">
                                    <h4 class="text-white">Choose Your Research</h4>
                                    <p class="mb-0 text-white fs-14">Choose your research from the research section.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 bg-dark w-75 p-3 mt-5">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                    <div class="mb-1 d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-newspaper fs-5 text-white"></i>
                                    </div>
                                    <div class="icon-serial br-5 d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">02</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start">
                                    <h4 class="text-white">Research Details</h4>
                                    <p class="mb-0 text-white fs-14">Check your research details.</p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-100 bg-dark w-75 p-3">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                   <div class="mb-1 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-file-lines fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">03</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start text-wrap h-50">
                                    <h4 class="text-white text-start">
                                        Choose Your Research
                                    </h4>
                                    <p class="mb-0 text-white text-start fs-14">
                                        Choose your research form the research section.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-75 bg-dark w-75 p-3">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                    <div class="mb-1 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">04</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start text-wrap h-50">
                                    <h4 class="text-white text-start">
                                        Choose Your Research
                                    </h4>
                                    <p class="mb-0 text-white text-start fs-14">
                                        Choose your research form the research section.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-75 bg-dark w-75 p-3 mt-5">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                    <div class="mb-1 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">05</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start text-wrap h-50">
                                    <h4 class="text-white text-start">
                                        Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start fs-14">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col">
                            <div class="card h-75 bg-dark w-75 p-3">
                                <div class="d-flex align-content-center justify-content-between h-25">
                                     <div class="mb-1 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">06</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-start text-wrap h-50">
                                     <h4 class="text-white text-start">
                                        Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start fs-14">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>



        {{-- steps to apply section --}}
        <section class="easy-solution-section position-relative steps-apply-section">
            <div class="container">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Steps to Apply</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
                {{-- Research Steps Section --}}
                <div class="easy-solution-cards">
                    <div class="row mb-3">
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-4 h-50">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-check-double fs-5 text-white"></i>
                                    </div>
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">01</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                        Choose Your Research
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        Choose your research form the research section.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-4 my-5 h-50">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-newspaper fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">02</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                        Research Details
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        Check your research details.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-4 h-50">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-file-lines fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">03</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                       Fill Up Details
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        After completing the form, submit the form.
                                    </p>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4 h-50 my-5">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">04</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                        Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center mt-5">
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4 h-50">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">05</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                        Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4 h-50 my-5">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">06</div>
                                    </div>
                                </div>
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                        Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start">
                                        Go to Profile and select My Research and Check your apply status
                                    </p>
                                </div>
                            </div>
                        </div>
                         <div class="col-xl-3 col-md-6 text-center solution-card mb-xxl-0 mb-lg-4 mb-4 h-50">
                            <div class="card d-flex flex-column">
                                <div class="d-flex align-content-center justify-content-between">
                                    <div class="mb-2 text-start d-flex align-items-center justify-content-center">
                                        <i class="fa-solid fa-circle-check fs-5 text-white"></i>
                                    </div>
                                    
                                    <div class="icon-serial br-5 text-start d-flex align-items-center justify-content-center">
                                        <div class="text-primary fs-1">07</div>
                                    </div>
                                </div>
                                
                                <div class="card-body flex-grow-1 p-0 text-center">
                                    <h4 class="text-white text-start">
                                      Check Apply Status
                                    </h4>
                                    <p class="mb-0 text-white text-start">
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


        <!-- seminar event section -->
        <section class="quality-section pt-5 pb-5 mt-5">
            <div class="container p-3 mt-5">
                <div class="row d-flex justify-content-around">
                    <div class="col-lg-5 text-center mt-3">
                        <h2 class="text-primary mb-3 fs-10">Join Our Next Seminars</h2>
                        <button class="btn-see-events btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 mb-3">See All Events</button>
                    </div>
                    <div class="col-lg-7">
                        <div class="row seminar-slider">
                            @foreach ($events as $event)
                                <div class="col-12 col-sm-6 col-md-6 col-lg-6 mb-4">
                                    <div class="card h-100 shadow">
                                        <a href="{{ route('events.show', $event->id) }}" class="fancylight popup-btn" data-fancybox-group="light">
                                            <img src="{{ asset('uploads/eventBanner/' . $event->banner) }}" class="card-img-top seminar-image-banner" alt="{{ $event->title }}">
                                        </a>
                                        <div class="card-body">
                                            @php
                                                $formatted_datetime = date('jS F Y, h:i A', strtotime($event->start_date));
                                            @endphp
                                            <p class="card-text">
                                                <small>Date & Time: {{ $formatted_datetime }}</small>
                                                <small class="d-block">Venue: {{ $event->location }}</small>
                                            </p>
                                            <p class="card-title seminar-card__eventtxt">
                                                Seminar: <span><a href="{{ route('events.show', $event->id) }}" class="eventtxt_title text-primary">{{ $event->title }}</a></span>
                                            </p>
                                            <p class="card-title seminar-card__researchtxt">
                                                Research: <span><a href="{{ route('jobs.show', $topics_subtopics->id) }}?fiscal_year={{ $topics_subtopics->fiscal_year }}&&sub_topic={{$subtopic->id}}" class="researchtxt_title text-primary">{{ $event->job->title }}</a></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>



        <!-- research keyword circle section -->
        <section class="research-keyword-section easy-solution-section position-relative mt-5">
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

     
        {{-- team section --}}
        <section class="team-section pt-5 p-b-100">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Team</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <div class="mx-auto p-3 rounded">
                            <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        </div>
                        <div class="card-body">
                            <div class="mx-auto">
                                <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                <p class="card-subtitle other-text__color text-center mt-2">Assistant Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow h-100">
                        <div class="mx-auto p-3 rounded">
                            <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        </div>
                        <div class="card-body">
                            <div class="mx-auto">
                                <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                <p class="card-subtitle other-text__color text-center mt-2">Assistant Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <div class="mx-auto p-3 rounded">
                            <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        </div>
                       
                        <div class="card-body">
                            <div class="mx-auto">
                                <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                <p class="card-subtitle other-text__color text-center mt-2">Assistant Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <div class="mx-auto p-3 rounded">
                            <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        </div>
                        <div class="card-body">
                            <div class="mx-auto">
                                <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                <p class="card-subtitle other-text__color text-center mt-2">Assistant Manager</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </section>

        {{-- reactor message setup --}}
        <section class="rector-section">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-4">
                        <img src="http://localhost:8000/assets/img/home/hero.jpg" alt="Rector Image" class="rector-img h-100">
                    </div>
                    <div class="col-md-8">
                        <div class="rector-message">
                            <div class="rector-icon">
                                <span class="fs-2 mt-3">&#10077;</span>
                            </div>
                            <div class="rector-title">Rector Message</div>
                        </div>
                        <div class="border-0 h-100">
                            <p class="text-white mt-3 mx-3">Welcome to BPATC Research, where innovation meets dedication. Our mission is to empower researchers worldwide with the tools and resources they need to make groundbreaking discoveries. We are committed to fostering a collaborative environment that drives scientific advancement. Join us in our quest to transform ideas into impactful solutions.</p>
                            <div class="rector-name text-white mx-3">Md. Ashraf Uddin</div>
                            <div class="rector-position text-white mx-3">Rector<br>Secretary to Government</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- head of research section --}}
        <section class="head-of-research-section pt-5 p-b-100">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Head Of Research Message</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-12 text-left mb-2">
                    <div class="card mb-3 p-4">
                        <div class="row g-0">
                            <div class="col-md-8">
                                <div class="card-body">
                                    <p class="card-text">Greeting Setup.</p>
                                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                                    <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>

                                    <div class="card-text">
                                        <small class="text-body-secondary d-block">Name</small>
                                        <small class="text-body-secondary d-block">Designation</small>
                                        <small class="text-body-secondary d-block">Institute</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <img src="{{ asset('assets/img/home/hero.jpg') }}" class="card-img-top card-img-bottom head-research-msgimage-card image-fluid mt-3 mb-4" alt="...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- news feed section --}}
        <section class="feed-section pt-5 p-b-100">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">News Feed</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-3 text-left mb-2">
                    <div class="badge badge-dark bg-dark text-white pt-1 pb-1 ps-3 pe-3 mx-2 rounded-0 mt-0 mb-0">Latest</div>
                    <div class="border-0 h-100">
                        <div class="border-right border-black">
                            <div class="text-left p-2 flex-grow-1 mt-4">
                                <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                            <div class="mt-auto mx-2">
                                <h6 class="card-title default-heading__color">40mins ago</h6>
                                <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white pt-1 pb-1 ps-3 pe-3 rounded">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="border-0 h-100">
                        <div class="border-right border-black">
                            <div class="text-left p-2 flex-grow-1 mt-5">
                                <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk of the card's content Some quick example text to build on the card title and make up the bulk of the card's content Some quick example text to build on the card title and make up the bulk of the card's content Some quick example text to build on the card title and make up the bulk of the card's content Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                            <div class="mt-auto mx-2">
                                <h6 class="card-title default-heading__color">40mins ago</h6>
                                <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white pt-1 pb-1 ps-3 pe-3 rounded">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="border-0 h-100">
                        <div class="border-right border-black">
                            <div class="text-left p-2 flex-grow-1 mt-5">
                                <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                            <div class="mt-auto mx-2">
                                <h6 class="card-title default-heading__color">40mins ago</h6>
                                <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white pt-1 pb-1 ps-3 pe-3 rounded">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="border-0 h-100">
                        <div class="border-right border-black">
                            <div class="text-left p-2 flex-grow-1 mt-5">
                                <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                            </div>
                            <div class="mt-auto mx-2">
                                <h6 class="card-title default-heading__color">40mins ago</h6>
                                <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white pt-1 pb-1 ps-3 pe-3 rounded">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- reviewer testimonial section  --}}
        <section class="container-fluid reviewer-testimonial-section py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h2 class="pb-4">Reviewer Testimonial</h2>
                    <p class="text-primary pb-2 mb-5">Shuchona foundation gets MoU with BPATC to help bureaucrats know about neurodevelopment disorders.</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
                    <div class="testimonial-item bg-dark p-2 rounded">
                        <div class="row g-0">
                            <div class="col-4 col-lg-4 col-xl-3">
                                <div class="h-100 p-2">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid h-100 rounded" style="object-fit: cover; width: 200px !important;" alt="Client 1">
                                </div>
                            </div>
                            <div class="col-8 col-lg-8 col-xl-9">
                                <div class="d-flex flex-column my-auto text-start p-4">
                                    <p class="mb-0 text-white">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam.”</p>
                                    <div class="mt-3">
                                        <h6 class="text-white mb-0">Client Name</h6>
                                        <p class="mb-3 text-white">Profession</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item bg-dark p-2 rounded">
                        <div class="row g-0">
                            <div class="col-4 col-lg-4 col-xl-3">
                                <div class="h-100 p-2">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid h-100 rounded" style="object-fit: cover; width: 200px !important;" alt="Client 2">
                                </div>
                            </div>
                            <div class="col-8 col-lg-8 col-xl-9">
                                <div class="d-flex flex-column my-auto text-start p-4">
                                    <p class="mb-0 text-white">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam.”</p>
                                    <div class="mt-3">
                                        <h6 class="text-white mb-0">Client Name</h4>
                                        <p class="mb-3 text-white">Profession</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Add more testimonials as needed -->
                </div>
                <!-- custom navigation buttons -->
                <div class="owl-nav d-flex justify-content-center align-items-center mt-5">
                    <button type="button" role="presentation" class="owl-prev rounde-1 bg-dark text-white mx-2 ps-2 pe-2">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    
                    <button type="button" role="presentation" class="owl-next rounded-1 bg-dark text-white mx-2 ps-2 pe-2">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

            </div>
        </section>


        {{-- reviewer testimonial section  --}}
        <section class="container-fluid reviewer-testimonial-section py-5">
            <div class="container py-5">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h2 class="pb-4">Participants Testimonial</h2>
                    <p class="text-primary pb-2 mb-5">Shuchona foundation gets MoU with BPATC to help bureaucrats know about neurodevelopment disorders.</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
                    <div class="testimonial-item bg-dark p-2 rounded">
                        <div class="row g-0">
                            <div class="col-4 col-lg-4 col-xl-3">
                                <div class="h-100 p-2">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid h-100 rounded" style="object-fit: cover; width: 200px !important;" alt="Client 1">
                                </div>
                            </div>
                            <div class="col-8 col-lg-8 col-xl-9">
                                <div class="d-flex flex-column my-auto text-start p-4">
                                    <p class="mb-0 text-white">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam.”</p>
                                    <div class="mt-3">
                                        <h6 class="text-white mb-0">Client Name</h6>
                                        <p class="mb-3 text-white">Profession</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-item bg-dark p-2 rounded">
                        <div class="row g-0">
                            <div class="col-4 col-lg-4 col-xl-3">
                                <div class="h-100 p-2">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid h-100 rounded" style="object-fit: cover; width: 200px !important;" alt="Client 2">
                                </div>
                            </div>
                            <div class="col-8 col-lg-8 col-xl-9">
                                <div class="d-flex flex-column my-auto text-start p-4">
                                    <p class="mb-0 text-white">“Lorem ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam.”</p>
                                    <div class="mt-3">
                                        <h6 class="text-white mb-0">Client Name</h4>
                                        <p class="mb-3 text-white">Profession</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Add more testimonials as needed -->
                </div>
                <!-- custom navigation buttons -->
                <div class="owl-nav d-flex justify-content-center align-items-center mt-5">
                    <button type="button" role="presentation" class="owl-prev rounde-1 bg-dark text-white mx-2 ps-2 pe-2">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    
                    <button type="button" role="presentation" class="owl-next rounded-1 bg-dark text-white mx-2 ps-2 pe-2">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

            </div>
        </section>


        {{-- blog section --}}
        <section class="blog-section pt-5 p-b-100">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Blog</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white p-2 ps-2 pe-2 rounded">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow h-100">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content Some quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's content contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's content.contentSome quick example text to build on the card title and make up the bulk
                                of the card's contentSome quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white p-2 ps-2 pe-2 rounded">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white p-2 ps-2 pe-2 rounded">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 text-left mb-2">
                    <div class="card shadow">
                        <img class="card-img-top feed-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-content-center">
                                <h5 class="card-title default-heading__color">Card title</h5>
                                <p class="card-subtitle other-text__color">March 24, 2017</p>
                            </div>
                            <p class="card-text feed-card-text">Some quick example text to build on the card title and make up the bulk
                                of the card's content.</p>
                            <a href="{{ route('front.feeds.description', ['id' => 1]) }}" class="btn btn-success text-white p-2 ps-2 pe-2 rounded">Read More <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- temporary galary --}}
        <div class="container text-center my-3">
            <div class="col-lg-6 text-center mx-auto">
                <h2 class="pb-4 justify-content-center">Gallary</h2>
                <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
            </div>
            <div id="recipeCarousel" class="carousel slide w-100" data-bs-ride="carousel">
                <div class="carousel-inner w-100" role="listbox">
                    <div class="carousel-item active">
                        <div class="row g-2">
                            <div class="col-3">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 1">
                            </div>
                            <div class="col-3 mt-5">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 2">
                            </div>
                            <div class="col-3">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 3">
                            </div>
                            <div class="col-3 mt-5">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 4">
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <div class="row g-2">
                            <div class="col-3">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 5">
                            </div>
                            <div class="col-3 mt-5">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 6">
                            </div>
                            <div class="col-3">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 7">
                            </div>
                            <div class="col-3 mt-5">
                                <img style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Image 8">
                            </div>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#recipeCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#recipeCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
            <div class="m-4 p-3">
                <a href="#">See More</a>
            </div>
        </div>



        {{-- galary section --}}
        <section class="container galary-container">
            <div class="col-lg-6 text-center mx-auto">
                <h6 class="text-primary pb-2">Gallary</h6>
                <h2 class="mb-4 pb-xl-4">
                    Gallary
                </h2>
            </div>
            <div class="row gallery-slider2 galary-preview__rows">
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
            </div>
             <div class="row galary-preview__rows">
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
               <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
                            {{-- <p class="card-text">Description of Image 1.</p> --}}
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Modal -->
        <div class="modal fade galary-preview__modal" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content p-0 border-0 rounded-0 m-0">
                    {{-- <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div> --}}
                    <div class="modal-body text-center bg-transparent">
                        <img src="" id="previewImage" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>

        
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
                                                <img src="http://localhost:8000/assets/img/home/hero.jpg"" alt="testimonial image"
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
            // $('.banner-slider').slick({
            //     autoplay: true,
            //     autoplaySpeed: 3200,
            //     arrows: false,
            //     dots: true,
            // });
            $('.testimonial-slider').slick({
                autoplay: true,
                autoplaySpeed: 5000,
                arrows: false,
                dots: true,
            });
            $('.seminar-slider').slick({
                // autoplay: true,
                infinite: true,
                slidesToShow: 3,
                slidesToScroll: 3,
                arrows: false,
                dots: true,
                autoplaySpeed: 3400,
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
    
    <script>
        $(document).ready(function() {
            $('.preview-btn').on('click', function() {
                var imgSrc = $(this).data('img');
                $('#previewImage').attr('src', imgSrc);
                $('#imagePreviewModal').modal('show');
            });
        });

    </script>

@endsection
