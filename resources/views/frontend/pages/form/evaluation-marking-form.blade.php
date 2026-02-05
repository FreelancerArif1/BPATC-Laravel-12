<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Research Proposal Evaluation Form of BPATC</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}" rel="stylesheet" />
    <link rel="shortcut icon" href="{{ asset('uploads/settings/' . Helper::getSettings('site_favicon')) }}" />
</head>
<style>
    i {
        color: #ffffff;
        font-size: 57px;
        line-height: 92px;
        margin-left: -12px;
    }
</style>

<body>
    <div class="container">
        <div class="row">
            <div class="m-auto col-lg-8 pt-5 pb-5">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                                alt="HMS" style="height: 100px;" class="img-fluid">
                            <p class="p-0 m-0">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</p>
                            <p class="p-0 m-0">সাভার, ঢাকা - ১৩৪৩</p>
                            <p class="p-0 m-0"><a href="http://www.bpatc.gov.bd">www.bpatc.gov.bd</a></p>
                            <span class="badge bg-secondary">Research Proposal Evaluation Form of BPATC</span>
                        </div>
                        <div class="mt-2 text-justify">
                            <p class="lh-1" style="font-size: 11px;"><b>N.B.:</b> Please evaluate the proposal using
                                the indicators on the right side of this from.
                                In the first two indicators, look for relevance of the proposal with the scope of the
                                research policy. In the third indicator, judge how successful is the researcher in
                                depicting the research problem clearly. In the fourth indicator, judge whether the
                                research questions / objectives are articulated in line with the depicted research
                                problem. In the fifth indicator, judge whether the methods match with the research
                                questions/objectives.</p>
                        </div>
                        <div class="">
                            <p class="m-0"><b>Topic:</b> {{ $participant->topic_name }}</p>
                            <p class="m-0"><b>Application Date:</b>
                                {{ date('d F, Y', strtotime($participant->created_at)) }}</p>
                            {{-- <p class="m-0"><b>Applicant Name:</b> {{ $participant->participant->name ?? 'N/A' }}</p>
                            <p class="m-0"><b>Phone:</b> {{ $participant->participant->phone ?? 'N/A' }}</p>
                            <p class="m-0"><b>Email:</b> {{ $participant->participant->email ?? 'N/A' }}</p> --}}
                        </div>
                        <hr>
                        @if ($existingMarking)
                            <div class="alert text-center" role="alert">
                                <div
                                    style="border-radius:200px;height: 100px;width: 100px;background: #527819;margin:0 auto;">
                                    <i class="checkmark">✓</i>
                                </div>
                                <h1>Success</h1>
                                <p>You already give your evaluation marks and comment!</p>
                            </div>
                        @else
                            <form method="post"
                                action="{{ route('front.evaluation.marking.form.store', ['id' => $participant->id, 'evaluator_no' => $evaluator_no]) }}">
                                @csrf
                                <div class="row">
                                    <div class="col-lg-12">
                                        @if (session('success'))
                                            <div class="alert alert-success">
                                                {{ session('success') }}
                                            </div>
                                        @endif

                                        @if (session('error'))
                                            <div class="alert alert-danger">
                                                {{ session('error') }}
                                            </div>
                                        @endif

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul>
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                    <h6 for="">Relevance with the scope of the research policy (40):</h6>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="">Relevance with training activities of the Centre
                                                (20):</label>
                                            <input type="number" min="0" max="20" class="form-control"
                                                name="training_activities" value="{{ old('training_activities') }}"
                                                required>
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="form-group">
                                            <label for="">Relevance with governance process of the Country
                                                (20):</label>
                                            <input type="number" min="0" max="20" class="form-control"
                                                name="governance_process" value="{{ old('governance_process') }}"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <h6 for="">Structure of the research proposal (60):</h6>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Nature and Importance of the research problem
                                                (20):</label>
                                            <input type="number" min="0" max="20" class="form-control"
                                                name="research_problem" value="{{ old('research_problem') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Articulation of the research questions / objectives
                                                (20):</label>
                                            <input type="number" min="0" max="20" class="form-control"
                                                name="articulation_questions"
                                                value="{{ old('articulation_questions') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="">Relevance of methods with research questions /
                                                objectives (20):</label>
                                            <input type="number" min="0" max="20" class="form-control"
                                                name="relevance_methods_questions"
                                                value="{{ old('relevance_methods_questions') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-lg-12">
                                        <label for="">Comment:</label>
                                        <textarea name="comment" class="form-control" id="" cols="30" rows="4">{{ old('comment') }}</textarea>
                                    </div>
                                    <div class="col-lg-12 pt-3 text-end">
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
