@extends('frontend.include.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_design.css') }}">
@endsection
  
@section('content')
    <div class="home-page">
        {{-- hero section --}}
        <section class="hero-section position-relative pt-5 pb-5 border-bottom-right-rounded border-bottom-left-rounded bg-gray" id="div1">
            <div class="map-background__setup"></div>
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
                                        <button type="button" class="btn btn-success text-white fs-6 rounded pt-1 pb-1 ps-3 pe-3 hero-button__chbtn">Choose Research</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end hero section -->

        {{-- Notice Reader Section --}}
        <section class="notice-section">
            <div class="container-fluid m-0 p-0">
                <div class="notice-overlay"></div>
                <div class="row align-items-stretch flex-column-reverse flex-lg-row">
                    <div class="col-lg-12 d-flex justify-content-between">
                        <div class="text-white notice-heading">Notice:</div> 
                        <p class="notice-content text-white">
                            Recent notice to check to know for upcoming research.
                        </p>
                    </div>
                </div> 
            </div>
        </section>


        <!-- about-section -->
        <section class="about-section">
            <div class="container">
                <div class="row align-items-stretch flex-lg-row">
                    <div class="col-lg-5">
                        <div class="about-right pb-5 pt-lg-5 text-lg-start text-center">
                            <h4 class="mt-3 text-white about-section__title">
                                About BPATC-RMS
                            </h4>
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
        <section class="service-section pt-5 p-b-100 mx-auto mt-5 bg-gray">
            <div class="container">
                <div class="service-overlay"></div>
                <div class="row">
                    <div class="col-lg-6 text-center mx-auto">
                        <h2 class="mb-1 pb-xl-4 text-white">
                            Choose your research
                        </h2>
                        <p class="text-white mb-0">Call For Researches - Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                    </div>
                </div>
                <div class="filter-col row mt-5">
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 filter-box border border-white rounded mb-3 mt-4 p-2 text-white">
                        <div class="facet facet--search mt-4 mb-3">
                            <div class="form-group">
                                <div class="border border-white d-flex">
                                    <input id="filter_queries" name="filter_queries[]" type="text" class="form-control border-0 flex-grow-1 h-100 bg-transparent text-white" placeholder="Search within results">
                                    <button type="submit" class="btn btn-link-secondary m-0">
                                        <span class="sr-only">Search</span>
                                        <span aria-hidden="true" class="glyph-append glyph-append-search d-flex"><i class="fa-solid fa-magnifying-glass text-white"></i></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        {{-- years filter --}}
                        <p class="text-white p-2 filter-box__section_heading">Years</p>
                        <hr class="text-white">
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
                        <p class="text-white p-2 filter-box__section_heading">Research Areas</p>
                        <hr class="text-white">
                        <div class="list-group mt-2">
                            <div style="max-height: 200px; overflow-y: auto;" class="overflow-scroll">
                                @foreach($customOptions as $option)
                                    <div class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" value="{{ $option->id }}" id="researchCheckbox">
                                        <label class="form-check-label d-inline text-wrap" for="">{{ $option->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="research-section shadow-sm ms-3 p-1">
                            <div class="col-lg-10 p-0">
                                {{-- <h4 class="card-section-title text-left my-2 text-wrap fs-5">{{ $customOptions->name }}</h4> --}}
                            </div>
                            @foreach ($jobCustomOptions as $subtopic)
                                {{-- <h6>Education</h6> --}}
                                <a href="{{ route('jobs.show', $topics_subtopics->id) }}?fiscal_year={{ $topics_subtopics->fiscal_year }}&&sub_topic={{$subtopic->id}}" class="research-item row mb-2 py-2 rounded">
                                    <div class="col-lg-12">
                                        <h3 class="card-title mx-3 text-left my-2 text-wrap">{{ $subtopic->custom_option_values }}</h3>
                                        <p class="card-description text-white mx-3 text-left my-2 text-wrap fs-14">
                                            Operators can deploy any scheduler they desire on existing switches through programmable packet schedulers: they tag packets with ranks (which indicate their priority) and schedule them in the order of these ranks.
                                        </p>
                                    </div>
                                </a>

                                <div class="row mx-1 my-2 d-flex justify-content-between align-items-center">
                                    <div class="col-lg-8">
                                        <div class="text-white research-sec__date d-inline">
                                            <i class="fa-solid fa-calendar-minus"></i><span class="fs-14 ms-2">Apply Start: {{ $topics_subtopics->start_date }}</span>
                                        </div>
                                        <div class="text-white research-sec__date d-inline ms-4">
                                            <i class="fa-solid fa-calendar-minus"></i><span class="fs-14 ms-2">Deadline: {{ $topics_subtopics->end_date }}</span>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 text-end">
                                        <div class="d-inline">
                                            <a href="#" class="btn btn-download pt-1 pb-1 ps-3 pe-3"><i class="fa-solid fa-download me-1"></i>Download</a>
                                        </div>
                                        <div class="d-inline">
                                            <a href="#" class="btn btn-apply text-white pt-1 pb-1 ps-3 pe-3">Apply</a>
                                        </div>
                                    </div>
                                </div>     
                                <hr class="text-black mt-3 fs-4">                                
                            @endforeach
                        </div>
                    </div>
                    {{-- <div class="d-flex justify-content-end mt-3">
                        <a href="{{ route('jobs.index') }}" class="btn btn-success">See more</a>
                    </div> --}}
                    <br>
                    <br>
                    <div class="research-section__btn--section mt-5 mb-3">
                        <a href="{{ route('jobs.index') }}" class="btn float-end pt-1 pb-1 ps-3 pe-3 btn-see__more">See more</a>
                    </div>
                </div>
            </div>
        </section>
      
        <section class="position-relative steps-apply-section">
            <div class="container">
                <div class="col-lg-12 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center text-white">Steps to Apply</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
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
                            <div class="card h-100 bg-dark w-75 p-3">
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
                            <div class="card h-100 bg-dark w-75 p-3 mt-5">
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
                            <div class="card h-100 bg-dark w-75 p-3">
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
        {{-- <section class="easy-solution-section position-relative steps-apply-section">
            <div class="container">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center">Steps to Apply</h2>
                    <p class="text-primary justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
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
        </section> --}}


        <!-- seminar event section -->
        {{-- <section class="seminar-section pt-5 pb-5">
            <div class="d-flex justify-content-around p-3 mt-5">
                <div class="col-lg-5 text-center mt-3">
                    <h2 class="text-white mb-3 fs-10">Join Our Next Seminars</h2>
                    <button class="btn-see-events btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 mb-3">See All Events</button>
                </div>
                <div class="container col-lg-7">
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
        </section> --}}

        <section class="seminar-section pt-5 pb-5">
            <div class="seminar-box-content d-flex flex-column flex-lg-row justify-content-lg-around p-3 ps-5 pe-5 mt-5">
                <div class="col-lg-5 text-center mt-3">
                    <h2 class="text-white mb-3 fs-10">Join Our Next Seminars</h2>
                    <button class="btn-see-events btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 mb-3">See All Events</button>
                </div>
                <div class="col-lg-6">
                    <div class="swiper seminar-slider">
                        <div class="swiper-wrapper">
                            @foreach ($events as $event)
                                <div class="swiper-slide">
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
                        <!-- Swiper Navigation -->
                        <div class="swiper-button-next"></div>
                        <div class="swiper-button-prev"></div>
                    </div> 
                    {{-- <div class="seminar-slider">
                        <div class="container owl-carousel seminar-carousel wow fadeInUp" data-wow-delay="0.2s">
                            <div class="item text-left mb-2">
                                <div class="card shadow">
                                    <div class="mx-auto p-3 rounded">
                                        <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                    </div>
                                    <div class="card-body">
                                        <div class="mx-auto">
                                            <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                            <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item text-left mb-2">
                                <div class="card shadow h-100">
                                    <div class="mx-auto p-3 rounded">
                                        <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                    </div>
                                    <div class="card-body">
                                        <div class="mx-auto">
                                            <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                            <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item text-left mb-2">
                                <div class="card shadow">
                                    <div class="mx-auto p-3 rounded">
                                        <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                    </div>
                                
                                    <div class="card-body">
                                        <div class="mx-auto">
                                            <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                            <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="item text-left mb-2">
                                <div class="card shadow">
                                    <div class="mx-auto p-3 rounded">
                                        <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                    </div>
                                    <div class="card-body">
                                        <div class="mx-auto">
                                            <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                            <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- custom navigation buttons -->
                        <div class="owl-nav d-flex justify-content-center align-items-center mt-5">
                            <button type="button" class="owl-prev rounded bg-white text-black mx-2 px-2 py-1">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button type="button" class="owl-next rounded bg-white text-black mx-2 px-2 py-1">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div> --}}
                </div>
            </div>
        </section>
        



        <!-- research keyword circle section -->
        <section class="research-keyword-section position-relative">
            <div class="container p-4">
                <div class="research-keyword-overlay"></div>
                <div class="col-lg-12 text-center mx-auto mt-5">
                    <h2 class="pb-4 justify-content-center text-white">Research Lens</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
                {{-- research circle section --}}
                <div class="col-lg-6 text-center mx-auto mb-5">
                    <div class="circle-container">
                        <h4 class="text-white keyword1">Foundations</h4>
                        <div class="outer-circle" style="position: relative;">
                            <h4 class="text-white keyword2">Trust</h4>
                            <div class="circle">
                                <div class="circle-inner">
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


        {{-- reactor message setup --}}
        <section class="rector-section">
            <div class="container">
                <div class="rector-overlay"></div>
                <div class="row g-4">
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
                            <p class="text-white mt-3 mx-3 border-start border-white fs-8 p-3">Welcome to BPATC Research, where innovation meets dedication. Our mission is to empower researchers worldwide with the tools and resources they need to make groundbreaking discoveries. We are committed to fostering a collaborative environment that drives scientific advancement. Join us in our quest to transform ideas into impactful solutions.</p>
                            <div class="rector-name text-white mx-3">Md. Ashraf Uddin</div>
                            <div class="rector-position text-white mx-3">Rector<br>Secretary to Government</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
     
        {{-- team section --}}
        <section class="team-section pt-5 p-b-90">
            <div class="row mt-5">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center text-white">Team</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>

            <div class="container py-4 mx-auto">
                <div class="row">
                    <div class="swiper teamSwiper">
                        <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                        <div class="custom-navigation swiper-button-next"></div>
                        <div class="custom-navigation swiper-button-prev"></div>
                        {{-- <div class="swiper-pagination mt-5"></div> --}}
                    </div>
                </div>
            </div>

            {{-- <div class="owl-carousel team-carousel wow fadeInUp" data-wow-delay="0.2s">
                <div class="team-item p-2 rounded">
                    <div class="row g-0 p-2">
                        <div class="col-lg-4 col-xl-3">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item p-2 rounded">
                    <div class="row g-0 p-2">
                        <div class="col-lg-4 col-xl-3">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item p-2 rounded">
                    <div class="row g-0 p-2">
                        <div class="col-lg-4 col-xl-3">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-item p-2 rounded">
                    <div class="row g-0 p-2">
                        <div class="col-lg-4 col-xl-3">
                            <div class="card shadow">
                                <div class="mx-auto p-3 rounded">
                                    <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                                </div>
                                <div class="card-body">
                                    <div class="mx-auto">
                                        <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                        <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Add more testimonials as needed -->
            </div> --}}
            
      
            {{-- <div class="row container py-4 mx-auto">
                <div class="owl-carousel team-carousel wow fadeInUp" data-wow-delay="0.2s">
                    <div class="item text-left mb-2">
                        <div class="card shadow">
                            <div class="mx-auto p-3 rounded">
                                <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class="mx-auto">
                                    <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                    <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item text-left mb-2">
                        <div class="card shadow h-100">
                            <div class="mx-auto p-3 rounded">
                                <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class="mx-auto">
                                    <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                    <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item text-left mb-2">
                        <div class="card shadow">
                            <div class="mx-auto p-3 rounded">
                                <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                            </div>
                        
                            <div class="card-body">
                                <div class="mx-auto">
                                    <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                    <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="item text-left mb-2">
                        <div class="card shadow">
                            <div class="mx-auto p-3 rounded">
                                <img class="card-img-top card-img-bottom team-image-card image-fluid" src="{{ asset('assets/img/home/hero.jpg') }}" alt="Card image cap">
                            </div>
                            <div class="card-body">
                                <div class="mx-auto">
                                    <h5 class="card-title default-heading__color text-center">Team-1</h5>
                                    <p class="card-subtitle other-text__color text-white text-center mt-2">Assistant Manager</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- custom navigation buttons -->
                <div class="owl-nav d-flex justify-content-center align-items-center mt-5">
                    <button type="button" class="owl-prev rounded bg-white text-black mx-2 px-2 py-1">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="owl-next rounded bg-white text-black mx-2 px-2 py-1">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div> --}}
        </section>

    


        {{-- head of research section --}}
        <section class="head-of-research-section pt-5">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-cente text-white">Head Of Research Message</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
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

                                    <div class="card-text text-white">
                                        <small class="text-white d-block">Name</small>
                                        <small class="text-white d-block">Designation</small>
                                        <small class="text-white d-block">Institute</small>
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
        <section class="feed-section pt-5 p-b-90">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center text-white">News Feed</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
            </div>
            <div class="row container py-4 mx-auto">
                <div class="col-md-3 text-left mb-2">
                    <div class="badge badge-dark bg-dark text-white pt-1 pb-1 ps-3 pe-3 mx-2 rounded-0 mt-0 mb-0">Latest</div>
                    <div class="border-0 h-100">
                        <div class="border-right border-white">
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
                        <div class="border-right border-white">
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
                        <div class="border-right border-white">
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
                        <div class="border-right border-white">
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
            <div class="container py-2">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h2 class="pb-4 text-white">Reviewer Testimonial</h2>
                    <p class="text-white pb-2 mb-5">Shuchona foundation gets MoU with BPATC to help bureaucrats know about neurodevelopment disorders.</p>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
                    <div class="testimonial-item p-2 rounded">
                        <div class="row g-0 p-2">
                            <div class="col-lg-4 col-xl-3">
                                <div class="carousel-box-icon m-2">
                                    <span class="fs-2">&#10077;</span>
                                </div>
                                <div class="h-100  d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid rounded" alt="Client 1">
                                </div>
                            </div>
                            <div class="col-lg-8 col-xl-9">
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
                    <div class="testimonial-item p-2 rounded">
                        <div class="row g-0 p-2">
                            <div class="col-lg-4 col-xl-3">
                                <div class="carousel-box-icon m-2">
                                    <span class="fs-2">&#10077;</span>
                                </div>
                                <div class="h-100 d-flex justify-content-center align-items-center">
                                    <img src="{{ asset('assets/img/home/hero.jpg') }}" class="img-fluid rounded" alt="Client 2">
                                </div>
                            </div>
                            <div class="col-lg-8 col-xl-9">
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
                    <!-- Add more testimonials as needed -->
                </div>
                <!-- custom navigation buttons -->
                <div class="owl-nav d-flex justify-content-center align-items-center mt-5">
                    <button type="button" class="owl-prev rounded bg-white text-black mx-2 px-2 py-1">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="owl-next rounded bg-white text-black mx-2 px-2 py-1">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>
        


        {{-- reviewer testimonial section  --}}
        <section class="container-fluid participants-testimonial-section py-5">
            <div class="container py-2">
                <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
                    <h2 class="pb-4 text-white">Participants Testimonial</h2>
                    <p class="text-white pb-2 mb-5">Shuchona foundation gets MoU with BPATC to help bureaucrats know about neurodevelopment disorders.</p>
                </div>
        
                <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
                    <!-- Carousel indicators -->
                    <ol class="carousel-indicators">
                        <li data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></li>
                        <li data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></li>
                        <li data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></li>
                    </ol>
        
                    <!-- Wrapper for carousel items -->
                    <div class="carousel-inner">
                        <!-- First slide -->
                        <div class="carousel-item active">
                            <div class="row">
                                <div class="col-md-6 d-flex align-items-stretch mb-4 mb-md-0">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 1" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Nam eusem scelerisque tempor, varius quam luctus dui. Mauris magna metus nec.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-stretch">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 2" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Vestibulum quis quam ut magna consequat faucibus. Pellentesque eget mi suscipit tincidunt. Utmtc tempus dictum. Pellentesque virra.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Second slide -->
                        <div class="carousel-item">
                            <div class="row">
                                <div class="col-md-6 d-flex align-items-stretch mb-4 mb-md-0">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 3" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Nam eusem scelerisque tempor, varius quam luctus dui. Mauris magna metus nec.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-stretch">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 4" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Vestibulum quis quam ut magna consequat faucibus. Pellentesque eget mi suscipit tincidunt. Utmtc tempus dictum. Pellentesque virra.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Third slide -->
                        <div class="carousel-item">
                            <div class="row">
                                <div class="col-md-6 d-flex align-items-stretch mb-4 mb-md-0">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 3" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Nam eusem scelerisque tempor, varius quam luctus dui. Mauris magna metus nec.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-stretch">
                                    <div class="border carousel-box rounded p-4">
                                        <div class="media d-flex flex-column flex-md-row align-items-center">
                                            <div class="carousel-box-icon mb-3 mt-3 mb-md-0">
                                                <span class="fs-2 mt-3">&#10077;</span>
                                            </div>
                                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="mr-3 rounded mb-3 mb-md-0" alt="Testimonial 4" style="object-fit: cover;">
                                            <div class="media-body p-4">
                                                <div class="testimonial">
                                                    <p class="text-white">Vestibulum quis quam ut magna consequat faucibus. Pellentesque eget mi suscipit tincidunt. Utmtc tempus dictum. Pellentesque virra.</p>
                                                    <p class="overview m-0"><b>Paula Wilson</b></p>
                                                    <p class="text-white">Media Analyst</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        
                    <!-- Carousel controls -->
                    <a class="carousel-control-prev" href="#myCarousel" role="button" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#myCarousel" role="button" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>
            </div>
        </section>
        

        {{-- blog section --}}
        <section class="blog-section pt-5 p-b-90">
            <div class="row">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center text-white">Blog</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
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
        <section class="galary-section pt-5 p-b-90">
            <div class="container text-center my-3">
                <div class="col-lg-6 text-center mx-auto">
                    <h2 class="pb-4 justify-content-center text-white">Gallary</h2>
                    <p class="text-white justify-content-center pb-2 mb-5">Shuchona foundation get mOU with BPATC to help bureaucrates know neurodevelopement disorder.</p>
                </div>
                <!-- Swiper -->
                <div class="swiper gallarySwiper">
                    <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-1.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-2.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-3.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-4.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-5.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-6.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-7.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded"  />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-8.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    <div class="swiper-slide">
                        <img src="https://swiperjs.com/demos/images/nature-9.jpg" style="height: 330px; width:250px; object-fit:cover;" class="img-fluid border rounded" />
                    </div>
                    </div>
                    <!-- Add Pagination -->
                    <div class="swiper-pagination"></div>
                    <!-- Add Navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
                <div class="m-4 p-3">
                    <a href="#" class="text-white fs-6 pt-1 pb-1 ps-3 pe-3 btn-see__more">See More</a>
                </div>
            </div>
        </section>

       

        {{-- galary section --}}
        {{-- <section class="container-fluid p-3 galary-container">
            <div class="col-lg-6 text-center mx-auto">
                <h6 class="text-primary pb-2">Gallary</h6>
                <h2 class="mb-4 pb-xl-4 text-white">
                    Gallary
                </h2>
            </div>
            <div class="row gallery-slider2 galary-preview__rows">
                <div class="col-md-3 mb-4">
                    <div class="p-0 border">
                        <div class="card-body p-0 rounded-0">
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
                            <img src="{{ asset('assets/img/home/hero.jpg') }}" class="image-cover" alt="Image 1">
                            <button class="btn btn-success preview-btn" data-img="{{ asset('assets/img/home/hero.jpg') }}">
                                <i class="fas fa-search"></i> Preview
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
        
        <!-- Modal -->
        <div class="modal fade galary-preview__modal" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content p-0 border-0 rounded-0 m-0">
                    <div class="modal-body text-center bg-transparent">
                        <img src="" id="previewImage" class="img-fluid" alt="Preview">
                    </div>
                </div>
            </div>
        </div>

        
        {{-- testimonial section --}}
        {{-- <section class="testimonial-section pt-5 p-b-100 mt-2">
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
        </section> --}}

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
            // $('.seminar-slider').slick({
            //     // autoplay: true,
            //     infinite: true,
            //     slidesToShow: 3,
            //     slidesToScroll: 3,
            //     arrows: false,
            //     dots: true,
            //     autoplaySpeed: 3400,
            // });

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
