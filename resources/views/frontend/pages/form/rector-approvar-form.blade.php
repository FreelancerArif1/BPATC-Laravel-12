<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Rector Approval Form</title>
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
                            <span class="badge bg-secondary">Approval Form</span>
                        </div>
                        <div class="mt-2 text-center">
                            <p class="lh-1" style="font-size: 11px;"><b>N.B.:</b> All Proposal of {{ $notice->fiscal_year }} has beed sended to you for approval. Please check and give your opinion.</p>
                        </div>
                        <hr>
                        <form method="post" action="{{ route('front.proposal.rector.approval.store', $notice->id) }}" enctype="multipart/form-data">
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
                                
                                <div class="col-lg-12">
                                    <table class="table">
                                        <thead>
                                            <th>#</th>
                                            <th>Topic</th>
                                            <th>Plagiarism</th>
                                            <th>Evaluator Marks</th>
                                            <th>Budget</th>
                                            <th>Recommendation</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            @foreach ($notice->applications()->where('current_step', 'WS8644')->get() as $row)
                                                <tr>
                                                    <td>#{{$row->id}}</td>
                                                    <td>{{$row->topic_name}}</td>
                                                    <td>{{ $row->logs->sum('plagiarism_percent') }}%</td>
                                                    <td>{{ ($row->markings->sum('total_marks') / 2)}}</td>
                                                    <td>{{ ($row->budget) ? $row->budget.' TK' : '-' }}</td>
                                                    <td>{{ (($row->recomendations->where('is_recomended', 1)->count()) > $row->notice->committee->count()) ? 'Recomend' : 'Not Recomend' }}</td>
                                                    <td>
                                                        <label for="approve_check{{ $loop->iteration}}"><input type="checkbox" name="approve_check{{ $loop->iteration}}" id="approve_check{{ $loop->iteration}}"> Approve</label>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="">Signature:</label>
                                        <input type="file" class="form-control" name="signature" value="{{ old('signature') }}" >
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
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
