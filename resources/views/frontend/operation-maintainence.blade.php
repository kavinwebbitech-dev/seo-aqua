@extends('frontend.layouts.app')

@section('title', 'Operations and Maintenance')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Operations and Maintenance</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Operations and Maintenance</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Operations and
                                        Maintenance</h2>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s"><b>Comprehensive water
                                            treatment system operations with cutting-edge technology, expert management, and
                                            sustainable solutions for optimal performance and reliability.</b>
                                    </p>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s">At Intellect Aqua, we provide
                                        comprehensive Operation and Maintenance services to ensure optimal performance of
                                        your water treatment systems. Our expert team delivers reliable maintenance
                                        solutions with a focus on efficiency, compliance, and system longevity, minimizing
                                        downtime and maximizing your return on investment.
                                    </p>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper justify-content-center">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/monitoring.webp') }}" alt="">
                                            <p>24/7 SYSTEM MONITORING & CONTROL </p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/regulatory.webp') }}" alt="">
                                            <p>REGULATORY COMPLIANCE MANAGEMENT </p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/system-optim.webp') }}" alt="">
                                            <p>SYSTEM PERFORMANCE OPTIMIZATION </p>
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
