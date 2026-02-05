@extends('frontend.include.app')
@section('css')
<style scoped>
   .job-banner {
    height: 300px;
    object-fit: contain;
}
.job-title {
    font-size: 22px;
}
.banner-text{
    font-size: xx-large;
    color: #4F790F;
    /* font-size: 16vw; */
    font-family: AudioWide, LiSu, sans-serif;
    /* color: #fff; */
    transform: rotate(0deg) skew(0deg);
    text-align: center;
    position: relative;

    &::before {
        --offset: 32px;
        content: attr(data-text);
        position: absolute;
        left: calc(var(--offset) * -1);
        top: var(--offset);
        color: rgba(0, 0, 0, 0.3);
        filter: blur(5px);
        text-shadow: none;
        z-index: -1;
    }
}
</style>
@endsection
@section('content')
<section id="blogDetailes1">
    <div class="container blogDetailes1">
        <div class="row mt-lg-4">
            <div class="col-12 col-lg-7 pb-3">
                <div class="d-flex align-items-center justify-content-center text-center rounded" style="background-color: #F7F7F7; height:300px;">
                    {{-- <img src='{{ asset($job->banner) }}' class="w-100 job-banner" alt=""> --}}
                    <h1 class="banner-text" id="banner-text"><i class="fa-solid fa-file-pen"></i> {{ $sub_topic->custom_option_values }}</h1>
                </div>

                <div class="row mt-5">
                    <h1 class="fw-bold text-dark job-title">{{ $sub_topic->custom_option_values }}</h1>
                </div>

                <div class="row mt-4 justify-content-between">
                    <div class="col-5 flex-row d-flex justify-content-start align-items-center">
                        <div class="ms-2">
                            <p class="fw-semibold">Publish Date: {{$job->publish_date}}</p>
                            <p class="fw-semibold">Deadline: {{$job->end_date}}</p>
                        </div>
                    </div>

                   
                    <div class="col-4 d-flex justify-content-between align-items-center">
                        {{-- Download PDF --}}
                        <a href="{{ route('jobs.call.for.notice', $job->id) }}" class="btn btn-danger text-nowrap text-white">
                            <span class="me-2 text-white"><i class="fa-solid fa-download text-white"></i></span> Download
                        </a>
                         {{-- See PDF --}}
                         {{-- <a href="{{ route('jobs.call.for.notice.download', $job->id) }}" class="btn btn-secondary text-nowrap text-white">
                            <span class="me-2 text-white"><i class="fa-solid fa-download text-white"></i></span> See PDF
                        </a> --}}
                    </div>

                </div>

                <hr>

                <div class="row">
                    <p class="text-gray-500">{{$job->description}}</p>
                </div>
            </div>
            <div class="col-lg-5 col-12 pb-3" >
                <div class="contact__form--container p-3 bg-gray-100 mt-lg-0 mt-5 rounded">
                    <h4 class="mainContactTitle">APPLY</h4>

                    <form class="formContainer" id="" action="{{ route('front.store.job.details') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="job_id" value="{{ $job->id }}">
                        <input type="hidden" name="topic_id" value="{{ $sub_topic->id }}">
                        <div class="contact__input--container">
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input @if($status == 'true')disabled @endif type="text" class="form-control" id="name" name="name" placeholder="Write your name here" value="@auth{{ Auth::user()->name }}@endauth" required>
                                @if ($errors->has('name'))
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                @endif
                            </div>
                        </div>
                        <div class="row">
                            <div class="mb-3">
                                <label for="file" class="form-label">Proposal File</label>
                                <input @if($status == 'true')disabled @endif type="file" class="form-control" name="file" id="file">
                                @if ($errors->has('file'))
                                    <span class="text-danger">{{ $errors->first('file') }}</span>
                                @endif
                            </div>
                        </div>
                        @if($status == "false")
                        @auth
                        <button class="btn btn-primary w-100">Apply</button>
                        @endauth
                        @elseif($status == "guest")
                            @guest
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">Sign-In / Sign-Up First</a>
                            @endguest
                        @else
                            <a href="#" class="btn btn-success text-white w-100">Already Applied</a>
                        @endif
                </div>
            </div>

        </div>
    </div>
    
    <!--======print script=======-->
    <script>
        
    </script>
</section>
<script>
    let text = document.getElementById("banner-text");
    function GenShadow(count = 20, color = "#ddd") {
        let shadow = "";
        for (let i = 0; i < count; i++) {
            shadow += `${shadow ? "," : ""}${-i * 1}px ${i * 1}px 0 ${color}`;
        }
        return shadow;
    }

    text.style.textShadow = GenShadow(10);
</script>
@endsection
