<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('meta_title')</title>
    <meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keyword')">

    <link rel="icon" type="image/webp" href="{{ asset('frontend/landing/assets/images/new-images/favicon.webp') }}">
    <!-- CSS FILES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap"
        rel="stylesheet">

    <link href="{{ asset('frontend/landing/assets/css/bootstrap.min.css') }}" rel="stylesheet">

    <link href="{{ asset('frontend/landing/assets/css/bootstrap-icons.css') }}" rel="stylesheet">

    <link href="{{ asset('frontend/landing/assets/css/templatemo-tiya-golf-club.css') }}" rel="stylesheet">

    <!-- Font awesome link -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Bootstrsp 5 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.8/js/bootstrap.min.js"
        integrity="sha512-nKXmKvJyiGQy343jatQlzDprflyB5c+tKCzGP3Uq67v+lmzfnZUi/ZT+fc6ITZfSC5HhaBKUIvr/nTLCV+7F+Q=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <link rel="canonical" href="{{ request()->url() }}">

    @stack('styles')
</head>

<body>

    @include('frontend.landing-pages.layouts.header')


    @yield('content')


    @include('frontend.landing-pages.layouts.footer')
    <script>
        var swiper = new Swiper(".serviceSwiper", {
            slidesPerView: 2,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3000,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                768: {
                    slidesPerView: 2
                },
                1024: {
                    slidesPerView: 2
                }
            }
        });
    </script>

    <script>
        const items = document.querySelectorAll(".category-list li");

        items.forEach(item => {
            item.addEventListener("mouseenter", function() {
                items.forEach(li => li.classList.remove("active"));
                this.classList.add("active");
            });
        });
    </script>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.validation/1.19.5/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    @stack('scripts')

    <script src="{{ asset('frontend/landing/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/jquery.sticky.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/click-scroll.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/animated-headline.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/modernizr.js') }}"></script>
    <script src="{{ asset('frontend/landing/assets/js/custom.js') }}"></script>


</body>

</html>
