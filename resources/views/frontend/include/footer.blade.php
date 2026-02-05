<!-- Start Footer Area -->
<footer class="footer">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-lg-12 mb-lg-0 mb-4">
                <div class="row justify-content-between">
                    <div class="col-lg-2 mb-lg-0 mb-4">
                        <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}" alt="Infy HMS" class="img-fluid" /> 
                    </div>
                    
                    <div class="col-lg-10">
                        <p class="d-block text-white">
                            জাতির পিতা বঙ্গবন্ধু শেখ মুজিবুর রহমানের স্বপ্নের ‘সোনার বাংলা’ বিনির্মাণের লক্ষ্যে সদ্য স্বাধীন দেশের প্রয়োজনীয় মানব সম্পদের চাহিদা পূরণার্থে দ্রুত এবং টেকসই উন্নয়নের লক্ষ্য বাস্তবায়নে সক্ষম একদল দক্ষ, গতিশীল, জনমুখী  সর্বোপরি দেশ মাতৃকার সেবায় অঈীঁকারাবদ্ধ সরকারী কর্মচারী গড়ে তোলার লক্ষ্যে তদানীন্তন চারটি প্রশিক্ষণ প্রতিষ্ঠান বাংলাদেশ অ্যাডমিনিস্ট্রেটিভ স্টাফ কলেজ (বিএসসি), ন্যাশনাল ইনস্টিটিউট অব পাবলিক অ্যাডমিনিস্ট্রেশন (নিপা), সিভিল অফিসার্স ট্রেনিং একাডেমি (কোটা), স্টাফ ট্রেনিং ইনস্টিটিউট (এসটিআই) একীভূত করে ১৯৮৪ সালের ২৮ শে এপ্রিল একটি সংবিধিবদ্ধ প্রতিষ্ঠান (Statutory Organisation) হিসেবে প্রতিষ্ঠিত হয় বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র (বিপিএটিসি)। বাংলাদেশ লোক-প্রশাসন প্রশিক্ষণ কেন্দ্র আইন ২০১৮ দ্বারা পরিচালিত
                        </p>
                    </div>
                </div>
                {{-- <div class="row">
                    <h3>Hospital Management System</h3>
                </div> --}}
            </div>
            <div class="col-lg-2 col-md-6 mb-3">
                {{-- <h3 class="mb-4 pb-1 text-primary">{{ __('messages.web_menu.useful_link') }}</h3> --}}
                {{-- <ul class="ps-0">
                    <li class="">
                        <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'footer-active' : '' }} text-decoration-none mb-3 d-block text-white">
                            {{ __('messages.web_home.home') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="{{ Request::is('our-services') ? 'footer-active' : '' }} text-decoration-none mb-3 d-block text-white">
                            {{ __('messages.web_home.services') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="{{ Request::is('our-doctors') ? 'footer-active' : '' }} text-decoration-none mb-3 d-block text-white">
                            {{ __('messages.web_home.doctors') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="{{ Request::is('about-us') ? 'footer-active' : '' }} text-decoration-none mb-3 d-block text-white">
                            {{ __('messages.web_menu.about') }}
                        </a>
                    </li>
                    <li>
                        <a href="#" class="{{ Request::is('contact-us') ? 'footer-active' : '' }} text-decoration-none mb-3 d-block text-white">
                            {{ __('messages.web_home.contact') }}
                        </a>
                    </li>
                </ul> --}}
            </div>
            <div class="col-lg-3 col-md-6 col-12">
                {{-- <h3 class="mb-4 pb-1 text-primary">{{ __('messages.web_menu.contact_information') }}</h3> --}}
                <div class="footer-info">

                    {{-- <div class="d-flex align-items-center footer-info__block mb-3 pb-1">
                        <i class="fa-solid fa-phone text-white fs-5 me-3"></i>
                        <p class="text-white fs-6 mb-0">
                            Time
                        </p>
                    </div>
                    <div class="d-flex align-items-center footer-info__block mb-3 pb-1">
                        <i class="fa-solid fa-clock fs-5 me-3 text-white"></i>
                        <p class="text-white fs-6 mb-0">

                        </p>
                    </div>
                    <div class="d-flex align-items-center footer-info__block mb-3 pb-1">
                        <i class="fa-solid fa-location-dot fs-5 me-3 text-white"></i>
                        <p class="text-white fs-6 mb-0">
                            Address
                        </p>
                    </div> --}}
                </div>
            </div>
            <div class="col-12 text-center mt-lg-5 mt-4 copy-right d-flex justify-content-between">
                <p class="pt-4 pb-4 mb-0 text-white">
                    All rights reserved by BPATC © 2024
                    {{-- {{ __('messages.web_menu.copyright') }} © {{ date('Y') }} {{ __('messages.web_menu.all_rights_reserved_by') }}
                    {{ getAppName() }} --}}
                </p>
                <div class="pt-4 pb-4 mb-0 text-white">
                    Made with
                    <svg width="14" height="14" viewBox="0 -2 24 24">
                        <path d="M12,21.35L10.55,20.03C5.4,15.36 2,12.27 2,8.5C2,5.41 4.42,3 7.5,3C9.24,3 10.91,3.81 12,5.08C13.09,3.81 14.76,3 16.5,3C19.58,3 22,5.41 22,8.5C22,12.27 18.6,15.36 13.45,20.03L12,21.35Z" fill="red"></path>
                    </svg>
                    by <a class="link" href="http://www.nexkraft.com" style="color: white !important;">NexKraft Limited</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- end footer section -->