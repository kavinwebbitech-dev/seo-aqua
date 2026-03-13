@extends('frontend.layouts.app')

@section('title', 'Solar Power Plant')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Solar Power Plant</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Solar Power Plant</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-team-single detail pb-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/ongrid.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">On-Grid Solutions</h2>
                                            </div>
                                            <ul>
                                                <li>On-Grid Solutions works on the principle,the A/c Output from the Solar
                                                    System is connected to the Power Grid. </li>
                                                <h4 class="mb-2">Benefits</h4>
                                                <li>Surplus Power generated from the System can be fed to the Grid via Net
                                                    Metering resulting in Significant Cost Savings.
                                                    Uninterrupted Power is assured at all times
                                                    Suitable for Industries,Residential Apartments & Homes . </li>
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

    <div class="page-team-single detail pb-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">Off Grid Solutions</h2>
                                            </div>
                                            <ul>
                                                <li>Off-Grid Solar System is a battery dependent,self regulated Solar System
                                                    operating without support of the Utility Grid. This Comprehensive Solar
                                                    System comprises Solar Panels ,Solar Battery & Solar Inverter. </li>
                                                <h4 class="mb-2">Benefits</h4>
                                                <li>Continuous A/c power to appliances is ensured either directly from
                                                    panels or Battery.
                                                </li>
                                                <li>Utility Grid Support not required. </li>
                                                <li>This System is apt for powering vital loads in places where there is no
                                                    access to a power grid.
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/off-grid.webp') }}" alt="">
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-team-single detail pb-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/sol.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">Hybrid Solutions</h2>
                                            </div>
                                            <ul>
                                                <li>Hybrid Solar System Combines both on-grid and off-grid Solar Energy
                                                    Technologies. It is a grid connected solar power system with a battery
                                                    backup.
                                                </li>
                                                <h4 class="mb-2">Benefits</h4>
                                                <li>Power Generated in the day by the Solar System is stored in Batteries.
                                                </li>
                                                <li>This generated power can be used for Peak Hour Utilization and Grid
                                                    Power can be used post Sunset Hours.
                                                </li>
                                                <li>Assured Continuous power to the appliances.
                                                </li>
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

    <div class="page-team-single detail">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="member-about-content">
                                <div class="row">
                                    <div class="col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">Why Intellect Aqua !
                                                </h2>
                                            </div>
                                            <ul>
                                                <li>Team of Experienced & Highly Skilled Professionals focussing on Design &
                                                    Implementation of Solar EPC Projects.
                                                </li>
                                                <li>Design of Customised Solar EPC as per Client Energy Saving Requirements
                                                </li>
                                                <li>Efficient service support post implementation.
                                                </li>
                                                <li>Excellent Quality Tested Materials for Solar System </li>
                                                <li>Timely Delivery of Materials & Project Execution</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/main.avif') }}" alt="">
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
