@extends('frontend.layouts.app')

@section('title', 'Automobile Industry')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Automobile Industry</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">industries</li>
                                <li class="breadcrumb-item active" aria-current="page">Automobile Industry</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="page-single-sidebar">
                        <div class="page-category-list">
                            <h3>Discover our Industries</h3>
                            <ul class="industries-category">
                                <li><a href="{{ route('agriculture') }}">Agriculture</a></li>
                                <li><a href="{{ route('boiler-feed-water') }}">Boiler Feed Water Purification Process</a></li>
                                <li><a href="{{ route('coir-industry') }}">Coir Industry</a></li>
                                <li><a href="{{ route('environmental') }}">Environmental - Freshwater & Seawater Conservation</a></li>
                                <li><a href="{{ route('food-beverage') }}">Food & Beverage</a></li>
                                <li><a href="{{ route('hospital') }}">Hospital</a></li>
                                <li><a href="{{ route('hotel-restaurent') }}">Hotel And Restaurants</a></li>
                                <li><a href="{{ route('municipality') }}">Municipality & Govt Tenders</a></li>
                                <li><a href="{{ route('power-energy') }}">Power & Energy</a></li>
                                <li><a href="{{ route('spot-free') }}">Spot Free</a></li>
                                <li><a href="{{ route('refinery') }}">Refinery</a></li>
                                <li class="active"><a href="{{ route('automobile') }}">Automobile Industry</a></li>
                                <li><a href="{{ route('pharma-food') }}">Pharma & Food Processing</a></li>
                                <li><a href="{{ route('heavy-engineering') }}">Heavy Engineering Industry</a></li>
                                <li><a href="{{ route('paper') }}">Paper Industry</a></li>
                                <li><a href="{{ route('leather') }}">Leather Industry</a></li>
                                <li><a href="{{ route('textile-industry') }}">Textile Industry</a></li>
                                <li><a href="{{ route('institution') }}">Institution</a></li>
                                <li><a href="{{ route('rice-mill') }}">Rice Mill</a></li>
                                <li><a href="{{ route('turnkey') }}">Turnkey Projects</a></li>
                                <li><a href="{{ route('distillery-waste') }}">Distillery Waste Water Treatment</a></li>
                                <li><a href="{{ route('gold-factories') }}">Gold Factories</a></li>
                                <li><a href="{{ route('dairy') }}">Dairy Industry</a></li>
                                <li><a href="{{ route('construction-building') }}">Construction And Building Industry</a></li>
                                <li><a href="{{ route('textile-industry') }}">Textile Industry</a></li>
                                <li><a href="{{ route('institution') }}">Institution</a></li>
                            </ul>
                        </div>

                        <div class="page-cta-box sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">

                            <div class="page-cta-contact-item">
                                <div class="icon-box">
                                    <img src="{{ asset('asset/images/icon-mail-white.svg') }}" alt="">
                                </div>
                                <div class="page-cta-contact-content">
                                    <p>Email Us: <a href="mailto:sales@intellectaqua.com">sales@intellectaqua.com</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="service-single-content">
                        <div class="service-entry">
                            <div class="service-experience-box">
                                <h2 class="text-anime-style-3">Automobile Industry</h2>
                                <p class="wow fadeInUp">In the car business, wastewater treatment is essential. Water is
                                    used in the business for a variety of purposes, including washing, painting, and
                                    cooling. But if not adequately treated, the contaminants and toxins in this water could
                                    harm the ecosystem. Prior to the water being released into the environment, wastewater
                                    treatment aids in the removal of these contaminants and compounds.
                                </p>
                                <p class="wow fadeInUp">Wastewater treatment assists the automotive sector economically in
                                    addition to the environment. Reusing treated wastewater is possible for non-essential
                                    tasks like cleaning or gardening. This lowers the industry's reliance on freshwater
                                    resources, which saves money.
                                </p>
                                <p class="wow fadeInUp">In conclusion, the automotive sector benefits economically,
                                    environmentally, and sustainably from the usage of wastewater treatment. To guarantee a
                                    cleaner and healthier environment, automakers must invest in high-quality wastewater
                                    treatment systems.
                                </p>
                                <div class="service-experience-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('asset/images/new-images/automatic-ndustry.webp') }}" alt="">
                                    </figure>
                                </div>
                                <div class="my-4 text-end">
                                    <a href="{{ route('contact') }}" class="btn-default btn-highlighted">Contact Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
