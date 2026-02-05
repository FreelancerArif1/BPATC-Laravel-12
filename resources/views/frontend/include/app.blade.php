<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700;800&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendor/fontawesome/css/all.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/backend/sweetalert2.js') }}" crossorigin="anonymous"></script>
    <link href="{{ asset('assets/css/backend/toastr.min.css') }}" rel="stylesheet" />
    <link rel="shortcut icon" href="{{ asset('uploads/settings/' . Helper::getSettings('site_favicon')) }}" />

    <!-- Slick CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <!-- Slick JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <link rel="stylesheet" href="{{ asset('assets/frontend/css/theme.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/frontend/css/landing-page.css') }}">

     <!-- Libraries Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/lib/animate/animate.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/lib/lightbox/css/lightbox.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/lib/owlcarousel/assets/owl.carousel.min.css') }}"/>

 
    <!-- Link Swiper's CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />



   

    @yield('css')
</head>

<body>
    @include('frontend.include.header')
    @yield('content')
    @include('frontend.include.footer-2')
    @include('frontend.include.modal')

    <script src="{{ asset('assets/js/backend/jquery.min.js') }}"></script>
    <!-- Backend scripts -->
    <script src="{{ asset('assets/js/backend/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
    <script src="{{ asset('assets/js/backend/toastr.min.js') }}"></script>
    <script src="{{ asset('assets/js/backend/validator.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/third-party.js') }}"></script>
    <script src="{{ asset('assets/frontend/js/front-pages.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script src="{{ asset('assets/lib/lightbox/js/lightbox.min.js')}}"></script>
    <script src="{{ asset('assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


    <script>
        @if (session()->has('error'))
            $.toast({
                heading: 'Error',
                text: "{{ session()->get('error') }}",
                position: 'top-center',
                icon: 'error'
            })
        @endif

        @if (session()->has('success'))
            $.toast({
                heading: 'Success',
                text: "{{ session()->get('success') }}",
                position: 'top-center',
                icon: 'success'
            })
        @endif
    </script>
   <script>
    $(document).ready(function(){
        var owl = $(".owl-carousel");

        owl.owlCarousel({
            items: 1,
            loop: true,
            margin: 10,
            nav: false, 
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            autoplayHoverPause: true,
            responsive: {
                0: {
                    items: 1 
                },
                600: {
                    items: 2 
                },
                1000: {
                    items: 2 
                }
            }
        });

        // custom navigation events
        $(".owl-prev").click(function() {
            owl.trigger('prev.owl.carousel');
        });

        $(".owl-next").click(function() {
            owl.trigger('next.owl.carousel');
        });

        // Move the custom nav buttons under the carousel if not already placed correctly
        // $(".owl-nav").insertAfter(".owl-carousel");
    });
</script>

 <!-- Gallary Slider Initialize Swiper -->
 <script>
    var swiper = new Swiper(".gallarySwiper", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      autoplay: true,
      slidesPerView: 5,
      spaceBetween: 10, // Space between slides
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: true,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
      breakpoints: {            // Responsive breakpoints
        0: {
            slidesPerView: 3, // 1 slide per view for screen width <= 400px
        },
        500: {
            slidesPerView: 3, // 1 slide per view for screen width <= 500px
        },
        600: {
            slidesPerView: 3, // 2 slides per view for screen width <= 600px
        },
        768: {
            slidesPerView: 4, // 3 slides per view for screen width <= 768px
        },
        1024: {
            slidesPerView: 5, // 4 slides per view for screen width > 1024px
        }
    },
      
    });
  </script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper(".teamSwiper", {
            slidesPerView: 4,         // Show 4 slides initially
            spaceBetween: 30,         // Space between slides
            autoplay: true, 
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {            // Responsive breakpoints
                0: {
                    slidesPerView: 1, // 1 slide per view for screen width <= 400px
                    spaceBetween: 20,
                },
                500: {
                    slidesPerView: 1, // 1 slide per view for screen width <= 500px
                    spaceBetween: 20,
                },
                600: {
                    slidesPerView: 2, // 2 slides per view for screen width <= 600px
                    spaceBetween: 20,
                },
                768: {
                    slidesPerView: 3, // 3 slides per view for screen width <= 768px
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 4, // 4 slides per view for screen width > 1024px
                    spaceBetween: 30,
                }
            },
        });

    </script>

    <!-- Initialize Swiper -->
    <script>
        var swiper = new Swiper('.seminar-slider', {
            slidesPerView: 2,
            spaceBetween: 30,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                600: {
                    slidesPerView: 2,
                },
                400: {
                    slidesPerView: 1,
                },
                0: {
                    slidesPerView: 1,
                }
            }
        });
    </script>


    <script>
        $(document).ready(function(){
            $(".team-carousel").owlCarousel({
                items: 4,
                loop: true,
                margin: 10,
                nav: true,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ],
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                responsive: {
                    0: {
                        items: 4// 1 item per view for mobile devices
                    },
                    600: {
                        items: 4
                    },
                    1000: {
                        items: 6
                    }
                }
            });
        });


        $(document).ready(function(){
            $(".seminar-carousel").owlCarousel({
                items: 2,
                loop: true,
                margin: 10,
                nav: true,
                navText: [
                    '<i class="fas fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>'
                ],
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                responsive: {
                    0: {
                        items: 1// 1 item per view for mobile devices
                    },
                    600: {
                        items: 1
                    },
                    1000: {
                        items: 1
                    }
                }
            });
        });


    </script>



    @yield('script')
</body>

</html>
