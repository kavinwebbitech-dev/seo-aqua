@extends('frontend.layouts.app')

@section('title', 'Annual Maintenance Contract')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Annual Maintenance Contract</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Annual Maintenance Contract</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Annual Maintenance
                                        Contract</h2>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s"><b>Comprehensive maintenance
                                            solutions with proactive strategies, technical audits, and certified
                                            professional services for consistent performance and regulatory compliance.</b>
                                    </p>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s">At Intellect Aqua, our Annual
                                        Maintenance Contracts offer end-to-end support for water and wastewater treatment
                                        facilities. We deliver proactive maintenance strategies, technical audits, and
                                        scheduled servicing executed by certified professionals adhering to industry
                                        standards. Our scalable contracts are designed to align with your business
                                        operations, ensuring consistent performance, regulatory compliance, and peace of
                                        mind year-round.
                                    </p>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper justify-content-center">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/sheduled.webp') }}" alt="">
                                            <p>SCHEDULED PREVENTIVE MAINTENANCE </p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/technical-system.webp') }}" alt="">
                                            <p>TECHNICAL SYSTEM AUDITS </p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/regularity-complaience.webp') }}" alt="">
                                            <p>REGULATORY COMPLIANCE REPORTING </p>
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
