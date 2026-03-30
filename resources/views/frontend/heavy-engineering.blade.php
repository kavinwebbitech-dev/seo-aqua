@extends('frontend.layouts.app')

@section('title', 'Heavy Engineering Industry')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Heavy Engineering Industry</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">industries</li>
                                <li class="breadcrumb-item active" aria-current="page">Heavy Engineering Industry</li>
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
                                <li class="active"><a href="{{ route('heavy-engineering') }}">Heavy Engineering Industry</a></li>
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
                                <h2 class="text-anime-style-3">Heavy Engineering Industry</h2>
                                <p class="wow fadeInUp">Construction, mining, and power generation are just a few of the
                                    industries that the heavy engineering sector produces machinery and equipment for. This
                                    sector produces a lot of effluent that is contaminated with oils, heavy metals, and
                                    other substances. It is imperative that this wastewater be properly treated in order to
                                    maintain environmental sustainability and avoid any detrimental effects on human health.
                                </p>
                                <p class="wow fadeInUp">Wastewater treatment in the heavy engineering industry involves
                                    various processes such as sedimentation, coagulation, and flocculation to remove solid
                                    particles and impurities. Advanced treatment methods like membrane filtration and
                                    reverse osmosis are also employed to further purify the wastewater.
                                </p>
                                <p class="wow fadeInUp">In the heavy engineering sector, wastewater treatment includes a
                                    number of procedures such flocculation, coagulation, and sedimentation to get rid of
                                    contaminants and solid particles. To further purify the wastewater, advanced treatment
                                    techniques like membrane filtration and reverse osmosis are also used.
                                </p>
                                <p class="wow fadeInUp">The heavy engineering sector may reduce water usage, increase
                                    operating efficiency, and comply with environmental standards by putting in place
                                    efficient wastewater treatment systems. Reusing the treated water for agriculture and
                                    other non-potable uses like cooling towers encourages sustainable water management
                                    techniques.
                                </p>
                                <div class="service-experience-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('asset/images/new-images/heavy-engineering.webp') }}" alt="">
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
