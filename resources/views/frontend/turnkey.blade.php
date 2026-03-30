@extends('frontend.layouts.app')

@section('title', 'Turnkey Projects')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Turnkey Projects</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">industries</li>
                                <li class="breadcrumb-item active" aria-current="page">Turnkey Projects</li>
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
                                <li class="active"><a href="{{ route('turnkey') }}">Turnkey Projects</a></li>
                                <li><a href="{{ route('distillery-waste') }}">Distillery Waste Water Treatment</a></li>
                                <li><a href="{{ route('gold-factories') }}">Gold Factories</a></li>
                                <li><a href="{{ route('dairy') }}">Dairy Industry</a></li>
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
                                <h2 class="text-anime-style-3">Turnkey Projects</h2>
                                <p class="wow fadeInUp">For turnkey projects, wastewater treatment is essential because they
                                    frequently call for high water demand. Turnkey projects can use less water if wastewater
                                    is properly treated, and the discharged water is guaranteed to be free of dangerous
                                    pollutants.
                                </p>
                                <p class="wow fadeInUp">Modern technologies are employed by our turnkey project wastewater
                                    treatment service to efficiently treat wastewater. We provide specialized solutions made
                                    to fit the unique requirements of every project. Our team of professionals collaborates
                                    closely with turnkey project managers to create an all-inclusive plan for wastewater
                                    treatment.
                                </p>
                                <p class="wow fadeInUp">We offer primary, secondary, and tertiary treatment procedures for
                                    wastewater treatment for turnkey projects. Modern filtration and disinfection methods
                                    are employed to guarantee that the treated water is of the best calibre and can We
                                    strive to finish the wastewater treatment process by the dates established since we
                                    recognize how important it is to complete projects on time. Additionally, our staff
                                    offers routine upkeep and assistance to guarantee the wastewater treatment plant runs
                                    well.
                                </p>
                                <p class="wow fadeInUp">Turnkey projects may guarantee sustainable operations and lessen
                                    their environmental effect by utilizing our wastewater treatment solution. To find out
                                    more about our turnkey project wastewater treatment services, get in touch with us right
                                    now.
                                </p>
                                <div class="service-experience-image">
                                    <figure class="image-anime reveal">
                                        <img src="{{ asset('asset/images/new-images/turnkey-projects.webp') }}" alt="">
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
