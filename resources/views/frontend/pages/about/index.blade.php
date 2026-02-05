
@extends('frontend.include.app')
@section('css')
<style>
    .img-fluid{
        height: 200px;
    }
</style>
@endsection
@section('content')
<div class="container pt-5" >
    <h3 class="text-primary" >About BPATC</h3>
    <h6>BPATC―Building Effective, Inclusive and Accountable Public Administration System    </h6>
    <p>
        A centre committed to excellence and a premier regional hub dedicated to provide effective, inclusive and self-mandated and bespoke training for civil servants, the Bangladesh Public Administration Training Centre (BPATC), is the apex public sector training institute in Bangladesh-meeting the challenges of the 21st century. The centre offers innovative training courses across subjects, from public administration and governance to leadership, Sustainable Development Goals (SDGs), office management, gender and development, financial management, project management, conflict management and negotiation, e-government management, Total Quality Management (TQM), training of trainers (TOT) and personal development. It also arranges seminars and workshops on various issues of national and global concerns. The Centre also arrange international conference and seminar on public administration and related issues. All courses can be customized to fit specific training needs.

A leader in the field of administration and development is not always an inborn talent but that can be taught, cultivated and practiced. The aim of the centre is to equip future leaders and policy makers with the background necessary for a broad understanding of varied social, economic, political, environmental, scientific and organizational aspects involved in the planning of national policies and strategies. In addition to focusing 3Es-efficiency, economy and effectiveness, the centre concentrates on embracing equity, responsiveness, inclusiveness, accountability, innovation and collaboration.
    </p>
    <div class="row mt-3" >
        <h3 class="mb-3">Full Time Faculty        </h3>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/1.jpeg') }}' alt="">
            <h6 class="pt-3">	সাঈদ মাহবুব খান</h6>
            <p class="text-gray-400">রেক্টর</p>
            
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/2.jpg') }}' alt="">
            <h6 class="pt-3">মোঃ জাকির হোসেন</h6>
            <p class="text-gray-400">এমডিএস (এমএন্ডপিএ)</p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/3.jpg') }}' alt="">
            <h6 class="pt-3">মোঃ মনিরুল ইসলাম</h6>
            <p class="text-gray-400">এমডিএস (আরএন্ডসি)</p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/4.jpg') }}' alt="">
            <h6 class="pt-3">মোঃ শাওগাতুল আলম</h6>
            <p class="text-gray-400">এমডিএস (ডিঅ্যান্ডই)</p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/5.jpg') }}' alt="">
            <h6 class="pt-3">	ড. মোঃ মহসীন আলী</h6>
            <p class="text-gray-400">এমডিএস (পিএন্ডএস)            </p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/6.jpg') }}' alt="">
            <h6 class="pt-3">	মোঃ শাহীনূর রহমান            </h6>
            <p class="text-gray-400">এমডিএস (প্রকল্প ও উন্নয়ন)</p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/12.jpg') }}' alt="">
            <h6 class="pt-3">	এস. এম. মেহেদী হাসান
            </h6>
            <p class="text-gray-400">পরিচালক (আন্তর্জাতিক কর্মসূচী)

            </p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/7.jpg') }}' alt="">
            <h6 class="pt-3">মোঃ আশরাফুজ্জামান</h6>
            <p class="text-gray-400">প্রকল্প পরিচালক</p>
           
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/8.jpg') }}' alt="">
            <h6 class="pt-3">মোহাম্মদ রাজিবুল ইসলাম</h6>
            <p class="text-gray-400">পরিচালক (প্রশাসন)            </p>
           
        </div>

        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/9.jpg') }}' alt="">
            <h6 class="pt-3">মোস্তাক আহম্মেদ</h6>
            <p class="text-gray-400">পরিচালক (পরিমাণগত পদ্ধতি)            </p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/10.jpg') }}' alt="">
            <h6 class="pt-3">ড. চিত্রলেখা নাজনীন            </h6>
            <p class="text-gray-400">পরিচালক (মূল্যায়ন)
            </p>
           
        </div>
        <div class="col-12 col-sm-6 col-md-4 col-lg-2 pb-3" >
            <img   class="navbar-brand img-fluid" src='{{ asset('assets/img/about/11.jpg') }}' alt="">
            <h6 class="pt-3">হাসান মূর্তাজা মাসুম            </h6>
            <p class="text-gray-400">পরিচালক (পিপিআর)
            </p>
           
        </div>
    </div>
</div>
@endsection
@section('script')

@endsection