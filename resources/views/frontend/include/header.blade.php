<header class="position-relative sticky-top top-heading">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 col-10 d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" class="header-logo">
                    <img src="{{ Helper::getSettings('site_logo') ? asset('uploads/settings/' . Helper::getSettings('site_logo')) : asset('assets/img/no-img.jpg') }}"
                        alt="HMS" class="header-logo" />
                </a>
                <a href="{{ url('/') }}">
                    <h4 class="heading-log__title">BPATC</h4>
                    {{-- <img src="" alt=""> --}}
                </a>
            </div>
            <div class="col-lg-7 col-2 ps-0">
                <nav class="navbar navbar-expand-xl navbar-light justify-content-end py-0">
                    <button class="navbar-toggler border-0 p-0" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                        <ul class="navbar-nav align-items-center py-2 py-lg-0">
                            {{-- <li class="nav-item">
                                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page"
                                    href="{{ url('/') }}">
                                    Home
                                </a>
                            </li> --}}

                            {{-- <li class="nav-item">
                                <a class="nav-link {{ Request::is('our-services') ? 'active' : '' }}" href="{{ route('our-services') }}">
                                    {{ __('messages.web_home.services') }}
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('our-doctors') }}"
                                   class="nav-link {{ Request::is('our-doctors','doctor-details*') ? 'active' : '' }}">{{ __('messages.web_home.doctors') }}</a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('aboutUs') }}"
                                   class="nav-link {{ Request::is('about-us') ? 'active' : '' }}">{{ __('messages.web_menu.about') }}</a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('contact') }}"
                                   class="nav-link {{ Request::is('contact-us') ? 'active' : '' }}">{{ __('messages.web_home.contact') }}</a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link" href="#" {{ Request::is('terms-of-service', 'privacy-policy') ? 'active' : '' }}>
                                    {{ __('messages.web_menu.our_features') }}
                                    <i class="fa-solid fa-angle-down ms-1"></i>
                                </a>
                                <ul class="nav submenu">
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::is('appointment') ? 'active' : '' }}" href="{{ route('appointment') }}">
                                            {{ __('messages.web_menu.appointment') }}
                                        </a>
                                    </li>
                                    <li class="nav-item ">
                                        <a class="nav-link {{ Request::is('working-hours') ? 'active' : '' }}" href="{{ route('working-hours') }}">
                                            {{ __('messages.web_menu.working_hours') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::is('testimonial') ? 'active' : '' }}" href="{{ route('testimonials') }}">
                                            {{ __('messages.web_home.testimonials') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::is('terms-of-service') ? 'active' : '' }}" href="{{ route('terms-of-service') }}">
                                            {{ __('messages.web_home.terms_of_service') }}
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ Request::is('privacy-policy') ? 'active' : '' }}" href="{{ route('privacy-policy') }}">
                                            {{ __('messages.web_home.privacy_policy') }}
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                               <a class="nav-link" href="javascript:void(0)"> {{getCurrentLanguageName()}}</a>
                                <a class="nav-link" href="javascript:void(0)"> {{ __('messages.language.'.getCurrentLanguageName()) }}</a>
                                <ul class="nav submenu language-menu">
                                    @foreach (getLanguages() as $key => $value)
                                        @foreach (\App\Models\User::LANGUAGES_IMAGE as $imageKey => $imageValue)
                                            @if ($imageKey == $key)
                                                <li class="nav-item languageSelection" data-prefix-value="{{ $key }}">
                                                    <a href="javascript:void(0)" class="nav-link d-flex align-items-center">
                                                        <img class="me-2 country-flag"
                                                             src="{{asset($imageValue)}}"/>
                                                        {{ $value }}</a>
                                                </li>
                                            @endif
                                        @endforeach
                                    @endforeach
                                </ul>
                            </li> --}}
                        </ul>
                        <div class="text-xl-end header-btn-grp ms-xl-3">
                            @if (Auth::check())
                                @if (Auth::user()->role == '1')
                                    <a href="{{ route('admin.index') }}" class="btn-dashboard btn btn-success rounded btn-sm pt-2 pb-2 ps-4 pe-4 me-2 mb-3 mb-xl-0">
                                        <i class="fa-solid fa-window-restore"></i> Dashboard
                                    </a>
                                    <a href="http://erp.bpatc.org.bd/bpatc_erp/emp_profile.php" class="btn-dashboard btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 me-2 mb-3 mb-xl-0">
                                        <i class="fa-solid fa-sitemap"></i> ERP Page
                                    </a>
                                @else
                                    <a href="{{ url('profile/' . Auth::user()->id) }}"
                                        class="btn btn-success me-2 mb-3 mb-xl-0">
                                        {{ Auth::user()->name }}
                                    </a>
                                @endif
                            @elseif (!Auth::check())
                                <a href="{{ route('login') }}" class="btn-login btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 me-2 mb-3 mb-xl-0">
                                    Login
                                </a>
                                <a href="{{ route('register') }}" class="btn-register btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 me-2 mb-3 mb-xl-0">
                                    Sign-Up
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn-register btn btn-success btn-sm rounded pt-2 pb-2 ps-4 pe-4 me-2 mb-3 mb-xl-0">
                                    Sign-Up
                                </a>
                            @endif

                            {{-- <a href="{{ route('appointment') }}" class="btn btn-primary mb-3 mb-xl-0">
                                    {{ __('messages.web_home.book_appointment') }}
                                </a> --}}
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
<!-- End Navbar Area -->
