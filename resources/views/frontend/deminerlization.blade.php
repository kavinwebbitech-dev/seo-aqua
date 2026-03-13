@extends('frontend.layouts.app')

@section('title', 'Demineralization Plant')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Demineralization Plant</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Demineralization Plant</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Demineralization Plant
                                    </h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">We are the driving demineralization plant
                                        producer in Coimbatore, Chennai, Madurai, Tirupur, Kerala, Karnataka.
                                    </p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Demineralization is the method of
                                        evacuating mineral from the water. Demineralized water is additionally known as
                                        Deionized water, water that has had its mineral particles expelled. Mineral
                                        particles such as cations of sodium, calcium, press, copper, etc. and anions such as
                                        chloride, sulfate, nitrate, etc are common particles present in Water.
                                    </p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/demineralization-plant.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Regular Features</h4>
                                            <ul>
                                                <li>Fully Skid Mounted & Required Less Space </li>
                                                <li>Compact Design </li>
                                                <li>Easy to run and maintain </li>
                                                <li>Low Power Consumption</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
