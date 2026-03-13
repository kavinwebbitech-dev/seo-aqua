@extends('frontend.layouts.app')

@section('title', 'Reverse Osmosis Plant')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Reverse Osmosis Plant</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Reverse Osmosis Plant</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Reverse Osmosis Plant
                                    </h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">We are the leading Ro treatment plant
                                        manufacturers in Coimbatore, Chennai, Madurai, Tirupur, Kerala, and Karnataka. </p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">RO is a water purification technique that
                                        employs a semi-permeable membrane to remove ions, molecules, and larger molecules
                                        from drinking water. As a result, the solute is kept on the pressured side of the
                                        membrane, while the pure solvent is permitted to pass through the other side.
                                    </p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/reverse-1.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Regular Features</h4>
                                            <ul>
                                                <li>LED Display </li>
                                                <li>GPRS</li>
                                                <li>Semi – Fully Automatic </li>
                                                <li>SS Skid</li>
                                                <li>High Quality Membranes</li>
                                                <li>Good Output Product Result</li>
                                                <li>Design Customized</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Compact Features</h4>
                                            <ul>
                                                <li>Fully Automated </li>
                                                <li>GI Coated Cabinet</li>
                                                <li>Make, Hour & Error’s Indications</li>
                                                <li>Easy Installation & Ready-Made Product</li>
                                                <li>Good Quality & Long Life</li>
                                                <li>Factory in Built – 24 Hrs Tested</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mineral.webp') }}" alt="">
                                            <p>mineral water plant 10000 LPH</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/dialysis-ro.webp') }}" alt="">
                                            <p>dialysis RO</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/ro-700.webp') }}" alt="">
                                            <p>RO 700 LPH</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/ro-1000.webp') }}" alt="">
                                            <p>RO 1000 LPH</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/ro-1000-lph.webp') }}" alt="">
                                            <p>RO 1000 LPH SS Plant</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/ro-2000.webp') }}" alt="">
                                            <p>RO 2000 LPH SS Plant</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/ro-500.webp') }}" alt="">
                                            <p>RO 500 LPH</p>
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
