@extends('frontend.layouts.app')
@section('title', 'Dairy Industry')
@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Dairy Industry</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">industries</li>
                                <li class="breadcrumb-item active" aria-current="page">Dairy Industry</li>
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
                                <li><a href="{{ route('automobile') }}">Automobile Industry</a></li>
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
                                <li class="active"><a href="{{ route('dairy') }}">Dairy Industry</a></li>
                                <li><a href="{{ route('construction-building') }}">Construction And Building Industry</a></li>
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
                                <h2 class="text-anime-style-3">Dairy Industry</h2>
                                <p class="wow fadeInUp">Selecting an efficient wastewater treatment regime is challenging
                                    due to the highly variable nature of dairy wastewaters in terms of volumes and flow
                                    rates (which depend on the size of the factory and operation shifts) as well as pH and
                                    suspended solid (SS) content (which are primarily the result of the cleaning strategy
                                    chosen). Dairy wastewaters can be effectively treated with biological wastewater
                                    treatment systems due to their high biodegradability; however, improper treatment may
                                    result in environmental hazards The dairy business has three primary options: (a)
                                    dumping factory wastewater into a nearby sewage treatment facility and having it treated
                                    there; (b) hiring contractors to remove semisolid and special wastes from the site; or
                                    (c) treating the wastewater at the plant.
                                </p>
                                <div class="service-experience-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('asset/images/new-images/dairy.webp') }}" alt="">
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
