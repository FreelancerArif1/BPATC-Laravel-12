@extends('frontend.include.app')
@section('css')
  <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom_design.css') }}">
@endsection
@section('content')
{{-- <section id="blogDetailes1"> --}}
    <div class="container-fluid blogDetailes1">
        <div class="row">
            <div class="col-12">
                <div class="card shadow border-0 p-3">
                    <div class="card-body">
                        <div class="card-info d-flex justify-content-between align-items-center p-2">
                            <div>
                                <h5 class="card-title fs-2 feed-description__title font-weight-700">Card title</h5>
                                {{-- <div class="feed-description__title-line"></div> --}}
                            </div>
                            <p class="fw-semibold text-primary">Date:  {{ \Carbon\Carbon::now()->format('Y-m-d') }}</p>
                        </div>
                        
                        <p class="card-text">জাতির পিতা বঙ্গবন্ধু শেখ মুজিবুর রহমানের স্বপ্নের ‘সোনার বাংলা’ বিনির্মাণের লক্ষ্যে সদ্য স্বাধীন দেশের প্রয়োজনীয় মানব সম্পদের চাহিদা পূরণার্থে দ্রুত এবং টেকসই উন্নয়নের লক্ষ্য বাস্তবায়নে সক্ষম একদল দক্ষ, গতিশীল, জনমুখী সর্বোপরি দেশ মাতৃকার সেবায় অঈীঁকারাবদ্ধ সরকারী কর্মচারী গড়ে তোলার লক্ষ্যে তদানীন্তন চারটি প্রশিক্ষণ প্রতিষ্ঠান বাংলাদেশ অ্যাডমিনিস্ট্রেটিভ স্টাফ কলেজ (বিএসসি), ন্যাশনাল ইনস্টিটিউট অব পাবলিক অ্যাডমিনিস্ট্রেশন (নিপা), সিভিল অফিসার্স ট্রেনিং একাডেমি (কোটা), স্টাফ ট্রেনিং ইনস্টিটিউট (এসটিআই) একীভূত করে ১৯৮৪ সালের ২৮ শে এপ্রিল একটি সংবিধিবদ্ধ প্রতিষ্ঠান (Statutory Organisation) হিসেবে প্রতিষ্ঠিত হয় বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র (বিপিএটিসি)। বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র আইন ২০১৮ দ্বারা পরিচালিত .</p>
                        <p class="card-text"><small class="text-body-secondary">Last updated 3 mins ago</small></p>
                    </div>
                    <div class="card-image p-3 mt-4">
                        <img src="{{ asset('assets/img/home/hero.jpg') }}" class="" alt="...">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
@section('script')
@endsection
