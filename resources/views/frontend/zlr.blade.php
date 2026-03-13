@extends('frontend.layouts.app')

@section('title', 'Zero Liquid Discharge')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Zero Liquid Discharge</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Zero Liquid Discharge</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Zero Liquid Discharge
                                    </h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Zero liquid discharge (ZLD) is a treatment
                                        process that converts wastewater to recycled water and solids, leaving zero
                                        discharge at the end of the treatment cycle. The end product of a zero liquid
                                        discharge system is a solid residue of precipitate salts that needs to be
                                        transferred to a solid waste disposal facility, such as a landfill. The process
                                        starts after secondary treatment. ZLD systems include the use of evaporators and
                                        brine crystallizers to completely separate dissolved salts from the water. The
                                        treatment system combines clarifiers, membrane technologies such as ultrafiltration
                                        and reverse osmosis, with final stages of brine concentrators, evaporators and
                                        crystallizers.
                                    </p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/zld.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                    <h4 class="mb-4">THERE ARE SEVERAL ZERO LIQUID DISCHARGE SYSTEMS INCLUDING: </h4>
                                    <ul>
                                        <li>Combination Thermal Process with zero liquid discharge</li>
                                        <li>Mechanical and thermal evaporation zero liquid discharge</li>
                                        <li>Enhanced Membrane and thermal zero liquid discharge</li>
                                        <li>Enhanced Membrane and thermal zero liquid discharge</li>
                                        <li>Wind-Aided Intensified Evaporation</li>
                                        <li>Devaporation </li>
                                        <li>Salt Solidification and Sequestration </li>
                                    </ul>
                                </div>
                                <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                    <h4 class="mb-4">BENEFITS : </h4>
                                    <ul>
                                        <li>Water conservation</li>
                                        <li>Reducing intake of fresh water, and</li>
                                        <li>Enhanced Membrane and thermal zero liquid discharge</li>
                                        <li>Enhanced Membrane and thermal zero liquid discharge</li>
                                        <li>Wind-Aided Intensified Evaporation</li>
                                        <li>Devaporation </li>
                                        <li>Salt Solidification and Sequestration </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-1.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-3.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-4.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-5.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-6.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-7.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-8.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-9.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-10.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-11.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-12.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-13.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-14.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-15.webp') }}" alt="">
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/zld-16.webp') }}" alt="">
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
