@extends('frontend.include.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_2.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_design.css') }}">
@endsection
  
@section('content')
    <div class="home-page">
        
        <!-- start research section -->
        <section class="service-section pt-5 p-b-100 bg-gray">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 text-center mx-auto">
                        <h6 class="text-primary mb-0">All Researches Information</h6>
                        <h2 class="mb-4 pb-xl-4">
                            See below available research
                        </h2>
                    </div>
                </div>
                
               <div class="our-service row shadow p-4">
                    <div class="col-md-3 mb-3 mt-3">
                        <p class="text-primary p-2">Filter by year</p>
                        <div class="list-group mt-2">
                            <div style="max-height: 200px; overflow-y: auto;" class="overflow-y-scroll">
                                @foreach($fiscal_years as $year)
                                    <div class="list-group-item">
                                        <input class="form-check-input me-1" type="checkbox" value="{{ $year->fiscal_year }}" id="yearCheckbox">
                                        <label class="form-check-label" for="">{{ $year->fiscal_year }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="col-md-9 mt-3">
                        <div class="filter-div d-flex justify-content-between px-3">
                            <div class="facet facet--search">
                                <div class="form-group">
                                    {{-- <label for="filter_queries">Search within these results</label> --}}
                                    <div class="border border-gray-600 d-flex">
                                        <input id="filter_queries" name="filter_queries[]" type="text" class="form-control border-0 flex-grow-1 h-100 bg-transparent" placeholder="Search within results">
                                        <button type="submit" class="btn btn-link-secondary m-0">
                                            <span class="sr-only">Search</span>
                                            <span aria-hidden="true" class="glyph-append glyph-append-search d-flex"><i class="fa-solid fa-magnifying-glass"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="faceted-search__skeleton form-inline p-2">
                                <label for="sort-by" class="mr-2">Sort by</label>
                                <div class="d-inline-block w-auto">
                                    <select id="sort-by" name="sort_by" class="custom-select">
                                        <option value="most-recent">Most recent</option>
                                        <option value="a-to-z">Alphabetical: a to z</option>
                                        <option value="z-to-a">Alphabetical: z to a</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="research-section-page border-start p-4 mt-4 mb-4">
                            <div class="col-10">
                                <h4 class="card-title text-left my-2 text-wrap fs-5">{{ $customOptions->name }}</h4>
                                <div class="row mx-1 my-2 d-flex justify-content-between">
                                    {{-- <div class="col-6">
                                        <small>
                                            <i class="fa-solid fa-calendar-minus"></i> Apply Start: {{ $topics_subtopics->start_date }}
                                        </small>
                                    </div>
                                    <div class="col-6">
                                        <small>
                                            <i class="fa-solid fa-calendar-minus"></i> Deadline: {{ $topics_subtopics->end_date }}
                                        </small>
                                    </div> --}}
                                </div>
                            </div>
                            @foreach ($jobCustomOptions as $subtopic)
                                <a href="{{ route('jobs.show', $topics_subtopics->id) }}?fiscal_year={{ $topics_subtopics->fiscal_year }}&&sub_topic={{$subtopic->id}}" class="research-item row bg-white mb-2 py-2 rounded">
                                    <div class="col-10">
                                        <h4 class="card-title mx-3 text-left my-2 text-wrap">{{ $subtopic->custom_option_values }}</h4>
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
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- end service-section -->

    </div>
@endsection
@section('script')
   
@endsection
