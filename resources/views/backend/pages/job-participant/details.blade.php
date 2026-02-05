@extends('backend.include.app')
@section('title', 'Job Participants Details | ' . (Helper::getSettings('application_name') ?? 'BPATC'))
@section('css')
    <style>
        @media screen and (max-width: 600px) {
            .time {
                margin-bottom: .3rem;
                font-size: 0.85rem;
            }

            .participant_details_sec p {
                font-size: .9rem;
            }
        }

        @media screen and (max-width: 768px) {
            .res_mt_3 {
                margin-top: 15px;
            }

            .res_padding {
                padding-left: 1px !important;
                padding-right: 5px !important;
            }

            .res_width_100 {
                width: 100% !important;
            }
        }

        @media screen and (max-width: 992px) {
            .res_width_100 {
                width: 100% !important;
            }
        }

        .ul_design,
        .li_design {
            list-style: none;
            padding: 0;
        }

        .participant_details_sec .wrapper {
            /* background: #eaf6ff; */
            padding: 2rem;
            border-radius: 15px;
        }

        .participant_details_sec h1 {
            font-size: 1.1rem;
            font-family: sans-serif;
        }

        .participant_details_sec .sessions {
            margin-top: 2rem;
            border-radius: 12px;
            position: relative;
        }

        .li_design {
            padding-bottom: 1.5rem;
            border-left: 1px solid #abaaed;
            position: relative;
            padding-left: 20px;
            margin-left: 10px;
        }

        .li_design:last-child {
            border: 0;
            padding-bottom: 0;
        }

        .li_design:before {
            content: '';
            width: 15px;
            height: 15px;
            background: white;
            border: 1px solid #4e5ed3;
            box-shadow: 3px 3px 0px #bab5f8;
            border-radius: 50%;
            position: absolute;
            left: -10px;
            top: 0;
        }

        .participant_details_sec .time {
            color: #2a2839;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            font-size: 1rem;
            line-height: 1.3rem;
        }

        .bg-secondary {
            background: #6c757d !important;
        }

        .list-disc {
            list-style-type: disc;
        }


        /* Green checkboxes when checked */
        .form-check-input.text-success:checked {
            background-color: #28a745;
            border-color: #28a745;
        }

        .form-check-input.text-success:focus {
            box-shadow: none;
        }

        /* Red checkboxes when unchecked */
        .form-check-input.text-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .form-check-input.text-danger:focus {
            box-shadow: none;
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid px-5 py-2 res_padding">
        <div class="card">
            <div class="card-body">
                <section>
                    <div class="text-center">
                        <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                            alt="HMS" style="height: 100px;" class="img-fluid">
                        <p class="mt-2">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</p>
                        <p>সাভার, ঢাকা - ১৩৪৩</p>
                        <p>www.bpatc.gov.bd</p>
                    </div>
                </section>
                <section class="mt-3">
                    <div class="text-center">
                        <h4 class="badge bg-secondary text-white"><strong>Proposal</strong></h4>
                    </div>
                    <div class="row row-cols-1 row-cols-sm-1 row-cols-md-2 row-cols-lg-2 g-4">
                        <div class="col res_mt_3">
                            <p><strong>অর্থবছরঃ {{ $job_participant->notice->subject }}</strong></p>
                            <p><strong>Topic Name:</strong> {{ $job_participant->topic_name }}</p>
                            <p><strong>Apply Date:</strong> {{ $job_participant->created_at->format('d F Y') }}</p>
                        </div>
                        <div class="col res_mt_3">
                            <div class="w-50 m-auto res_width_100">
                                <p class="fw-bold">Name: {{ $job_participant->participant->name }}</p>
                                <p><strong>E-mail:</strong> {{ $job_participant->participant->email }}</p>
                                <p><strong>Phone:</strong> {{ $job_participant->participant->phone }}</p>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="d-flex flex-wrap gap-3 m-auto justify-content-between">
                        <div>
                            <p><strong>অর্থবছর</strong></p>
                            <p>{{ $job_participant->topic_name }}</p>
                            <p>Apply Date: 20 January, 2025</p>
                        </div>
                        <div>
                            <p><strong>Name:</strong></p>
                            <p>E-mail:khdsf.ohdf@mail.com</p>
                            <p>Phone:</p>
                        </div>
                    </div> --}}
                </section>
                <section class="mt-3 participant_details_sec">
                    <div class="wrapper bg-light">
                        <h1>Timeline</h1>
                        <ul class="sessions ul_design">
                            @foreach ($job_participant->logs as $log)
                                <li class="li_design">
                                    <div class="bg-white rounded-3 p-2 shadow-sm">
                                        <div class="time">
                                            <strong>{{ $log->workFlowSetup->name ?? 'N/A' }}</strong>
                                            ({{ $log->created_at ? $log->created_at->format('d F, Y') : 'N/A' }})
                                        </div>
                                        <p>{{ $log->generated_text }}</p>

                                        @if (!empty($log->note))
                                            <p><strong>Note-</strong> {{ $log->note }}</p>
                                        @endif

                                        @if (!empty($log->reason))
                                            <p><strong>Reason-</strong> {{ $log->reason }}</p>
                                        @endif

                                        @if ($log->status == 'WS7062')
                                            <p class="fw-bold">Resources:</p>
                                            <ul class="list-disc">
                                                <li>Proposal File:
                                                    @if (!empty($job_participant->proposal_file))
                                                        <a href="{{ asset('/' . $job_participant->proposal_file) }}"
                                                            target="_blank">
                                                            View Proposal
                                                        </a>
                                                    @else
                                                        No file available
                                                    @endif
                                                </li>

                                                <li>CV of Researcher:
                                                    @if (!empty($job_participant->cv_of_researcher))
                                                        <a href="{{ asset('/' . $job_participant->cv_of_researcher) }}"
                                                            target="_blank">
                                                            View CV
                                                        </a>
                                                    @else
                                                        No file available
                                                    @endif
                                                </li>

                                                <li>Research Team:
                                                    @if (!empty($job_participant->research_team))
                                                        <a href="{{ asset('/' . $job_participant->research_team) }}"
                                                            target="_blank">
                                                            View Research Team Info
                                                        </a>
                                                    @else
                                                        No file available
                                                    @endif
                                                </li>
                                            </ul>

                                            {{-- <ul class="list-disc">
                                            <li>
                                                Proposal File:
                                                @if (!empty($job_participant->proposal_file))
                                                    <a href="{{ asset('storage/' . $job_participant->proposal_file) }}"
                                                        target="_blank">
                                                        <i class="fas fa-file-pdf"></i> <!-- File icon -->
                                                        {{ basename($job_participant->proposal_file) }} <!-- File name -->
                                                    </a>
                                                @else
                                                    No file available
                                                @endif
                                            </li>

                                            <li>
                                                CV of Researcher:
                                                @if (!empty($job_participant->cv_of_researcher))
                                                    <a href="{{ asset('storage/' . $job_participant->cv_of_researcher) }}"
                                                        target="_blank">
                                                        <i class="fas fa-file-alt"></i> <!-- File icon -->
                                                        {{ basename($job_participant->cv_of_researcher) }}
                                                        <!-- File name -->
                                                    </a>
                                                @else
                                                    No file available
                                                @endif
                                            </li>

                                            <li>
                                                Research Team:
                                                @if (!empty($job_participant->research_team))
                                                    <a href="{{ asset('storage/' . $job_participant->research_team) }}"
                                                        target="_blank">
                                                        <i class="fas fa-file"></i> <!-- File icon -->
                                                        {{ basename($job_participant->research_team) }} <!-- File name -->
                                                    </a>
                                                @else
                                                    No file available
                                                @endif
                                            </li>
                                        </ul> --}}
                                            <p class="fw-bold">Research Team Information:</p>
                                            <div class="table-responsive">
                                                <table class="table table-hover">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Name</th>
                                                            <th scope="col">Designation</th>
                                                            <th scope="col">E-mail</th>
                                                            <th scope="col">Mobile</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (!empty($job_participant->research_team_info))
                                                            @php
                                                                // Decode the JSON data to make it an array
                                                                $research_team_info = json_decode(
                                                                    $job_participant->research_team_info,
                                                                    true,
                                                                );
                                                            @endphp

                                                            @if (is_array($research_team_info))
                                                                @foreach ($research_team_info as $team_member)
                                                                    <tr>
                                                                        <th scope="row">
                                                                            {{ $team_member['name'] ?? 'N/A' }}
                                                                        </th>
                                                                        <td>{{ $team_member['designation'] ?? 'N/A' }}</td>
                                                                        <td>{{ $team_member['email'] ?? 'N/A' }}</td>
                                                                        <td>{{ $team_member['phone'] ?? 'N/A' }}</td>
                                                                    </tr>
                                                                @endforeach
                                                            @else
                                                                <tr>
                                                                    <td colspan="4">No valid research team information
                                                                        available.</td>
                                                                </tr>
                                                            @endif
                                                        @else
                                                            <tr>
                                                                <td colspan="4">No research team information available.
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        @endif

                                        @if ($log->status == 'WS8415')
                                            @if (!empty($job_participant->criteria))
                                                @php
                                                    // Decode the criteria JSON data
                                                    $criteria = json_decode($job_participant->criteria, true);
                                                @endphp

                                                @if (is_array($criteria))
                                                    <div class="d-flex gap-3 flex-wrap">
                                                        @foreach ($criteria as $key => $value)
                                                            <div class="form-check mb-2">
                                                                <!-- Add dynamic class for green or red based on the value -->
                                                                <input
                                                                    class="form-check-input @if ($value == 1) text-success @else text-danger @endif"
                                                                    type="checkbox" id="{{ $key }}"
                                                                    name="{{ $key }}" value="1"
                                                                    @if ($value == 1) checked @endif>
                                                                <label class="form-check-label text-dark"
                                                                    for="{{ $key }}">
                                                                    {{ ucfirst(str_replace('_', ' ', $key)) }}
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <p>No criteria available.</p>
                                                @endif
                                            @else
                                                <p>No criteria available.</p>
                                            @endif
                                        @endif


                                        @if ($log->status == 'WS7328')
                                            <p class="fw-bold">
                                                Plagiarism-
                                                @if ($log->plagiarism_percent <= 20)
                                                    <span class="text-success">{{ $log->plagiarism_percent }}%</span>
                                                @else
                                                    <span class="text-danger">{{ $log->plagiarism_percent }}%</span>
                                                @endif
                                            </p>
                                        @endif


                                        @if ($log->status == 'WS7221')
                                            <p class="fw-bold">Reviewer Details:</p>
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Name</th>
                                                        <th scope="col">E-mail</th>
                                                        <th scope="col">Mobile</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th scope="row">{{ $job_participant->first_evaluator->name }}
                                                        </th>
                                                        <td>{{ $job_participant->first_evaluator->email }}</td>
                                                        <td>{{ $job_participant->first_evaluator->phone }}</td>
                                                    </tr>
                                                    <tr>
                                                        <th scope="row">{{ $job_participant->secound_evaluator->name }}
                                                        </th>
                                                        <td>{{ $job_participant->secound_evaluator->email }}</td>
                                                        <td>{{ $job_participant->secound_evaluator->phone }}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        @endif


                                        @if ($log->status == 'WS1579')
                                            <p class="fw-bold">Evaluator Marks:</p>
                                            <table>
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Evaluator No</th>
                                                        <th scope="col">Training Activities</th>
                                                        <th scope="col">Governance Process</th>
                                                        <th scope="col">Research Problem</th>
                                                        <th scope="col">Articulation Questions</th>
                                                        <th scope="col">Relevance Method Questions</th>
                                                        <th scope="col">Total Marks</th>
                                                        <th scope="col">Comment</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if (!empty($job_participant->markings))
                                                        @foreach ($job_participant->markings as $mark)
                                                            <tr>
                                                                <th scope="row">
                                                                    {{ ucwords(str_replace('_', ' ', $mark->evaluator_number)) }}
                                                                </th>
                                                                <td>{{ $mark->training_activities }}</td>
                                                                <td>{{ $mark->governance_process }}</td>
                                                                <td>{{ $mark->research_problem }}</td>
                                                                <td>{{ $mark->articulation_questions }}</td>
                                                                <td>{{ $mark->relevance_methods_questions }}</td>
                                                                <td>{{ $mark->total_marks }}</td>
                                                                <td>{{ $mark->comment }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr>
                                                            <td colspan="8">No evaluator marks available.</td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
                                        @endif


                                        @if ($log->status == 'WS8641')
                                            <ul class="list-disc">
                                                <li>Rapporteur Report:
                                                    @if (!empty($job_participant->rapporteur_report))
                                                        <a href="{{ asset('/' . $job_participant->rapporteur_report) }}"
                                                            target="_blank">
                                                            View Proposal
                                                        </a>
                                                    @else
                                                        No file available
                                                    @endif
                                                </li>
                                            </ul>
                                        @endif


                                        @if ($log->status == 'WS8644')
                                            <p class="fw-bold">Recommended Committee:</p>
                                            @if (!empty($job_participant->recomendations))
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col">Name</th>
                                                            <th scope="col">Email</th>
                                                            <th scope="col">Phone</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($job_participant->recomendations as $recomendation)
                                                            <tr>
                                                                <th scope="row">{{ $recomendation->recommenders->name }}
                                                                </th>
                                                                <td>{{ $recomendation->recommenders->email }}</td>
                                                                <td>{{ $recomendation->recommenders->phone }}</td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            @endif
                                        @endif


                                        @if ($log->status == 'WS0383')
                                            <p><strong>Budget- </strong>{{ $job_participant->budget }} tk</p>
                                        @endif
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('script')
@endsection
