@extends('frontend.layouts.app')

@section('title', 'Iron Removal Plant')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Iron Removal Plant </h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Iron Removal Plant </li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Why Iron Removal is
                                        Important</h2>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s">Iron is commonly present in
                                        groundwater and can cause serious aesthetic and operational issues. High iron
                                        content</p>

                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/iron.jpeg') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Key Benefits</h4>
                                            <ul>
                                                <li>Imparts reddish or rusty coloration to water</li>
                                                <li>Causes staining on sanitary fixtures, laundry, and equipment</li>
                                                <li>Produces an unpleasant metallic taste</li>
                                                <li>Leads to scaling and corrosion in pipelines</li>
                                                <li>Encourages growth of iron bacteria</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <p>In water, iron exists mainly in soluble ferrous form (Fe²⁺) or ferric form (Fe³⁺). When
                                    exposed to oxygen, ferrous iron oxidizes into ferric iron and forms insoluble iron
                                    hydroxide, which can then be removed through effective filtration.</p>
                                <p>Although iron is not typically a major health hazard, excessive accumulation in the body
                                    may contribute to conditions such as hemochromatosis and certain gastrointestinal
                                    disorders. Hence, proper treatment is essential for safe and clean water supply.</p>
                            </div>
                        </div>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Our Iron Removal Plant
                                        (IRP) Technology</h2>
                                    <p class="wow fadeInUp text-center" data-wow-delay="0.2s">Our specially designed Iron
                                        Removal Plants (IRP) are engineered to remove iron and other contaminants up to 12
                                        PPM. The system uses advanced, high-adsorptive filtration media to eliminate even
                                        trace levels of dissolved and precipitated iron.</p>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/iron-removal.jpg') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Key Benefits</h4>
                                            <ul>
                                                <li>Efficient removal of dissolved and oxidized iron</li>
                                                <li>Clear, odour-free, and taste-free water</li>
                                                <li>Reduced staining and scaling issues</li>
                                                <li>Low maintenance and user-friendly operation</li>
                                                <li>Suitable for domestic, commercial, and industrial use</li>
                                                <li>Economical and energy-efficient design</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <h4 class="mb-4">Applications</h4>
                                            <p><strong>Our Iron Removal Plants are widely installed in:</strong></p>
                                            <ul>
                                                <li>Residential Apartments & Villas</li>
                                                <li>Hotels & Resorts</li>
                                                <li>Hospitals & Institutions</li>
                                                <li>Industrial Facilities</li>
                                                <li>Government Water Supply Projects</li>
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
