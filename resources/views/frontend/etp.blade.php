@extends('frontend.layouts.app')

@section('title', 'Effluent Treatment Plant')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Effluent Treatment Plant</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Effluent Treatment Plant</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-team-single detail">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="col-12">
                                <div class="section-title mb-2">
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Effluent Treatment
                                        Plant</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">As the top producer of effluent treatment
                                        plants in Coimbatore, Chennai, Madurai, Tirupur, Kerala, and Karnataka, we the
                                        process design of an effluent treatment plant prepares industrial waste water for
                                        reuse or safe environmental discharge.
                                    </p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/etp-treatment.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                    <h4 class="mb-4">Features</h4>
                                    <ul>
                                        <li>Both Civil / Packaged Model</li>
                                        <li>Design Customized </li>
                                        <li>Required less Space as compared to conventional design. </li>
                                        <li>Reduced Installation and commissioning time on site. </li>
                                        <li>Very Compact and Aesthetic</li>
                                        <li>Typical Industries: Chemical, Pharmaceuticals, Automobiles, etc., </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-1.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-2.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-3.jpeg') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-7.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-8.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-4.jpeg') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-10.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-2.jpeg') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-12.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-13.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-14.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-15.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-1.jpeg') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-5.jpeg') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-18.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/etp-19.webp') }}" alt="">
                                        </div>
                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
