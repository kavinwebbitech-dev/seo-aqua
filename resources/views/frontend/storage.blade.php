@extends('frontend.layouts.app')

@section('title', 'Storage Tank')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Storage Tank</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Storage Tank</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Storage Tank</h2>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s">At Intellect Aqua, we
                                        specialize in providing top-quality Storage Tanks designed to meet the diverse needs
                                        of industries. Known for their durability, corrosion resistance, and sustainability,
                                        our storage tanks are an ideal solution for safe and efficient storage.
                                    </p>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/biogas.webp') }}" alt="">
                                            <p>GFS BIOGAS DIGESTER TANKS</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/enamel.webp') }}" alt="">
                                            <p>GLASS FUSED STEEL TANK</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zincwater.webp') }}" alt="">
                                            <p>ZINCALUME TANKS</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/gfstank.webp') }}" alt="">
                                            <p>ENAMEL STEEL WATER TANKS</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/firewater.webp') }}" alt="">
                                            <p>FM APPROVED FIRE WATER TANKS</p>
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
