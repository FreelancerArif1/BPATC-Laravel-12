@extends('frontend.include.app')
@section('title', 'Apply | ' . Helper::getSettings('application_name') ?? 'BPATC')
@section('css')
<style>
    .contact__form--container {
        padding: 20px;
    }
</style>
@endsection
@section('content')
<style>
    /* Print-specific styles */
    @media print {
        @page {
            /* Remove margins if needed */
            margin: 0; 
        }

        /* Hide headers and footers */
        header, footer {
            display: none;
        }

        /* Optional: Hide other elements */
        .no-print {
            display: none;
        }
        /* ul {
            margin-right: 40px;
            list-style-type: disc; 
            margin-bottom: 20px;
        }

        ul > li {
            margin-top: 10px;
            margin-bottom: 16px;
        } */
    }
    ul {
        margin-right: 40px;
        list-style-type: disc; 
        margin-bottom: 20px;
    }
    ul > li {
        margin-top: 6px;
        margin-bottom: 12px;
    }
    ol li{
        margin-top: 6px;
        margin-bottom: 12px;
    }

</style>
<div class="p-5 bg-white">
    {{-- print button setup --}}
    <div class="col-12 d-flex justify-content-end align-items-center">
        <button onclick="printContent('printBodyDiv')" class="btn btn-danger text-nowrap text-white ps-4 pe-4 pt-2 pb-2">
            <span class="me-2 text-white"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-printer" viewBox="0 0 16 16">
            <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1"/>
            <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1"/>
            </svg></i></span> Print 
        </button>
    </div>
    
    <div id="printBodyDiv">
        <div class="text-center pt-1">
            <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                            alt="HMS" style="height: 100px;" class="img-fluid" />
            <p class="p-0 m-0 text-dark">বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র</p>
            <p class="p-0 m-0 text-dark">সাভার, ঢাকা - ১৩৪৩</p>
            <p class="p-0 m-0 text-dark"><a href="http://www.bpatc.gov.bd">www.bpatc.gov.bd</a></p>

            <div class="mt-3 notice-heading mb-4">বিজ্ঞপ্তি / নোটিশ</div>
        </div>
        <div class="d-flex justify-content-between">
            <p class="text-dark">নম্বর: &nbsp;{{ $job->memo_no }}</p>
            <div class="d-flex align-items-center gap-1">
                <div>তারিখ: </div>
                <div>
                    <p class="m-0 text-dark">{{ Helper::convertToBengaliDate($job->publich_date) }} বঙ্গাব্দ</p>
                    <hr class="m-0">
                    <p class="m-0 text-dark">{{ Helper::convertDateToBangla(date('d-m-Y', strtotime($job->publich_date))) }} খ্রি.</p>
                </div>
            </div>
        </div>
        <p class="text-dark">বিষয়: &nbsp;{{ $job->subject }}</p>
        <p class="text-dark">
            {{ $job->heading }}
        </p>
        <ol>
            <li class="me-5">
                &nbsp;{{ $job->descriptions }}
            </li>
            
            <li>
                &nbsp;২০২৪-২৫ অর্থবছরের গবেষণা খাত সমূহঃ {{ $customOptions->name }}
                @if($jobCustomOptions != Null)
                    :
                    <ul>
                        @foreach ($jobCustomOptions as $option)
                            <li>&nbsp;&nbsp;&nbsp;{{ $option->custom_option_values }}</li>
                        @endforeach 
                    </ul>
                @endif
            </li>

            @foreach ($all_rules as $rules)
                <li>&nbsp;
                    <span>{{ $rules['parent_rule']->name }}</span>
                    @if($rules['child_rules'] != null)
                        
                        <ul>
                            @foreach ($rules['child_rules'] as $option)
                                <li>&nbsp;&nbsp;&nbsp;{{ $option->custom_option_values }}</li>
                            @endforeach 
                        </ul>
                    @endif
                </li>
            @endforeach

        </ol>
        <div class="d-flex justify-content-end signature-div"  style="margin-top: 40px;">
            <div class="text-center">
                <p class="m-0">
                    @php
                        $img_size = [
                            'width' => '150px',
                            'height' => '50px',
                        ];
                    @endphp
                    <img src="{{ asset('uploads/signatures/' . $job->authorized_signature) }}" alt="" style="height: {{ $img_size['height'] }}; width: {{ $img_size['width'] }};" style="margin-top: 20px;">
                </p>
                <p class="m-0 text-dark">{{ Helper::convertDateToBangla(date('d-m-Y')) }}</p>
                <p class="m-0 text-dark">{{ $job->authorized_info->name }}</p>
                <p class="m-0 text-dark">{{ $job->authorized_info->roles->name }}</p>
                <p class="m-0 text-dark">{{ $job->authorized_info->phone }} (ফোন)</p>
                <p class="m-0 text-dark">{{ $job->authorized_info->email }} (ফ্যাক্স)</p>
            </div>
        </div>

        <div class="mt-5 terms-div">
            <p class="m-0 text-dark"><b>বিতরণ জ্ঞাতার্থে/জ্ঞাতার্থে ও কার্যার্থে (জ্যেষ্ঠতার ক্রমানুসারে নয়):</b></p>
            <ol>
                @foreach ($cc_to as $key => $value)
                    <li>&nbsp;&nbsp;{{ $value }}</li>
                @endforeach
            </ol>

            <p>
                {!! QrCode::size(100)->margin(2)->generate(utf8_encode('অফিসের নামঃ বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র (বিপিএটিসি), স্মারক নম্বরঃ ').utf8_encode($job->memo_no).utf8_encode(', বিষয়ঃ ').utf8_encode($job->subject)) !!}
            </p>
        </div>
    </div>

    <!--======print script=======-->
    <script>
        function printContent(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;

            window.print();

            document.body.innerHTML = originalContents;
        }

    </script>
</div>
@endsection