@extends('frontend.layouts.app')

@section('title', 'Organic Waste Composer')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Organic Waste Composer</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Organic Waste Composer</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">OWC (Organic Waste
                                        Composer)</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">We are the leading organic waste Composter
                                        manufacturer in coimbatore, chennai, Madurai, Tirupur, Kerala, Karnataka
                                        Plant works on the principle of aerobic microbial decomposition of solid waste into
                                        compost. This is a bio mechanical process which produces a homogeneous odour free
                                        output.
                                    </p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/organic-waste-converter-manufacturer-in-coimbatore.webp') }}"
                                        alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Features</h4>
                                            <ul>
                                                <li>Minimum Space & Power Requirement</li>
                                                <li>Easy Installation & Maintenance </li>
                                                <li>No Bacteria or Additives required</li>
                                                <li>No Freshwater Needed for Processing</li>
                                                <li>No Emissions, Venting, Smoke of Odour during the Process</li>
                                                <li>No need for waste segregation</li>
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
