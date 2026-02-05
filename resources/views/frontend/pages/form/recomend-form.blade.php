<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Recomend Form</title>
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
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
                            <span class="badge bg-secondary">Recomend Form</span>
                        </div>
                        <div class="mt-2 text-center">
                            <p class="lh-1" style="font-size: 11px;"><b>N.B.:</b> A {{ $participant->type }} and Repporteur report has beed sended to you to recommen or not. Please check and give your opinion.</p>
                        </div>
                        <div class="">
                            <p class="m-0"><b>Topic:</b> {{ $participant->topic_name }}</p>
                            <p class="m-0"><b>Application Date:</b> {{ date('d F, Y', strtotime($participant->created_at)) }}</p>
                        </div>
                        <hr>
                        @if ($existing_recomendation)
                            <div class="alert text-center" role="alert">
                                <div
                                    style="border-radius:200px;height: 100px;width: 100px;background: #527819;margin:0 auto;">
                                    <i class="checkmark">✓</i>
                                </div>
                                <h1>Success</h1>
                                <p>You already give your recomendation!</p>
                            </div>
                        @else
                            <form method="post" action="{{ route('front.proposal.recommend.store', ['id' => $participant->id, 'committee' => $committee->id]) }}" enctype="multipart/form-data">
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
                                    @if($participant->type == 'Application')
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="">Proposed Budget:</label>
                                                <input type="number" min="0" class="form-control" name="proposed_budget" value="{{ old('proposed_budget') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="">Client Proposed Budget:</label>
                                                <input type="number" min="0" class="form-control" name="budget" value="{{ old('budget') }}">
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group">
                                                <label for="">Signature:</label>
                                                <input type="file" class="form-control" name="signature" value="{{ old('signature') }}" required>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <div class="row mt-3">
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
