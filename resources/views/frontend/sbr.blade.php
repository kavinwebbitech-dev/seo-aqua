@extends('frontend.layouts.app')
@section('title', 'SBR Sewage Treatment Plant')
@section('content')


    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">SBR Sewage Treatment Plant</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item" aria-current="page">STP</li>
                                <li class="breadcrumb-item active" aria-current="page">SBR Sewage Treatment Plant</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Advanced Wastewater
                                        Treatment by Sequencing Batch Reactor Technology</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Intellect Aqua Private Limited is a
                                        leading provider of SBR Sewage Treatment Plants (STP) designed for efficient and
                                        reliable wastewater treatment. Our advanced Sequencing Batch Reactor (SBR)
                                        technology ensures high treatment efficiency while requiring less space and lower
                                        operational costs.</p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">SBR technology is a modern activated
                                        sludge process where wastewater treatment occurs in a single reactor tank operating
                                        in sequential cycles. The process integrates equalization, aeration, clarification,
                                        and settling in the same tank, making it highly efficient and compact.</p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Our SBR STP systems are widely used in
                                        apartments, commercial buildings, hospitals, hotels, industries, and municipal
                                        wastewater treatment plants.</p>
                                </div>
                            </div>
                            <div>
                                <h4>What is SBR Technology?</h4>
                                <p class="mb-0 mt-2">The Sequencing Batch Reactor (SBR) is a biological wastewater
                                    treatment process where wastewater is treated in batch cycles rather than continuous
                                    flow.</p>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/stp-tank.webp') }}" alt="SBR Tank">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                    <h4 class="mb-4">In this system</h4>
                                    <ul>
                                        <li>Wastewater enters the reactor tank</li>
                                        <li>Microorganisms break down organic pollutants</li>
                                        <li>Treated water is separated from sludge</li>
                                        <li>Clean water is discharged or reused</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-center">
                                <p>Because the process occurs in a single reactor tank, SBR eliminates the need for primary
                                    and secondary clarifiers, reducing plant footprint and construction cost.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="page-team-single-box">
                        <div class="team-member-about-box">
                            <div class="member-about-content w-100">
                                <div class="row">
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">SBR Treatment Process
                                                </h2>
                                                <p>The SBR STP process used by Intellect Aqua Private Limited consists of
                                                    multiple stages designed for effective treatment.</p>
                                            </div>
                                            <ul>
                                                <h5 class="my-2">1. Screening</h5>
                                                <li>Incoming wastewater first passes through screening systems to remove
                                                    large solids and debris.</li>
                                                <h5 class="my-2">2. Fill Phase</h5>
                                                <li>Wastewater is transferred into the SBR reactor tank for treatment.</li>
                                                <h5 class="my-2">3. Aeration Phase</h5>
                                                <li>Air is supplied through blowers to promote the growth of microorganisms
                                                    that break down organic pollutants.</li>

                                                <h5 class="my-2">4. Settling Phase</h5>
                                                <li>After aeration stops, the sludge settles at the bottom of the tank.
                                                </li>
                                                <h5 class="my-2">5. Decant Phase</h5>
                                                <li>A specialized decanter system removes the treated water without
                                                    disturbing the settled sludge.</li>
                                                <h5 class="my-2">6. Post Treatment</h5>
                                                <li>The treated water may undergo:</li>
                                                <ul class="ps-3">
                                                    <li class="mb-2">Filtration</li>
                                                    <li class="mb-2">Disinfection</li>
                                                    <li class="mb-2">Equalization</li>
                                                </ul>
                                                <p class="mt-3">to meet discharge or reuse standards.</p>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h4 class="text-anime-style-3" data-cursor="-opaque">Key Features</h4>
                                                <p>SBR systems offered by Intellect Aqua Private Limited provide several
                                                    operational advantages:</p>
                                            </div>
                                            <ul>
                                                <h5 class="my-2">Compact Plant Design</h5>
                                                <li>SBR systems require smaller land area compared to conventional
                                                    treatment systems.</li>
                                                <h5 class="my-2">Fully Automated Operation</h5>
                                                <li>The treatment process is controlled through automatic control panels,
                                                    sensors, and valves ensuring efficient performance.</li>
                                                <h5 class="my-2">Flexible Tank Construction</h5>
                                                <li>SBR tanks can be constructed using:</li>
                                                <ul class="ps-3">
                                                    <li class="mb-2">RCC Tanks – suitable for municipal and large-scale
                                                        projects</li>
                                                    <li class="mb-2">Mild Steel (MS) Tanks with anti-corrosion coating –
                                                        ideal for industrial applications</li>
                                                </ul>

                                                <h5 class="my-2">Efficient Aeration Systems</h5>
                                                <li>Advanced aeration systems and positive displacement blowers maintain
                                                    optimal oxygen levels for microbial activity.</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">Performance of SBR
                                                    Wastewater Treatment</h2>
                                                <p>SBR technology provides treatment efficiency comparable to conventional
                                                    activated sludge systems.</p>
                                                <h3 class="mt-3 mb-2">Typical Treated Water Quality:</h3>
                                                <table class="water-table mt-2">
                                                    <thead>
                                                        <tr>
                                                            <th>Parameter</th>
                                                            <th>Treated Water Quality</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>BOD</td>
                                                            <td>&lt; 10 mg/L</td>
                                                        </tr>
                                                        <tr>
                                                            <td>TSS</td>
                                                            <td>&lt; 10 mg/L</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Nitrogen</td>
                                                            <td>5 – 8 mg/L</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Total Phosphorus</td>
                                                            <td>1 – 2 mg/L</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                <p>Overall BOD removal efficiency ranges from 85% to 95%, ensuring
                                                    high-quality treated water suitable for reuse.</p>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 col-12">
                                                    <ul>
                                                        <h5 class="mt-3 mb-0">Advantages of SBR Technology</h5>
                                                        <ul class="ps-3 mt-2">
                                                            <li class="mb-2">Compact design requiring less space</li>
                                                            <li class="mb-2">High treatment efficiency</li>
                                                            <li class="mb-2">Lower construction cost</li>
                                                            <li class="mb-2">Fully automated operation</li>
                                                            <li class="mb-2">Suitable for fluctuating wastewater flow
                                                            </li>
                                                            <li class="mb-2">Reduced civil construction requirements</li>
                                                            <li class="mb-2">Easy operation and maintenance</li>
                                                        </ul>
                                                    </ul>
                                                </div>
                                                <div class="col-md-6 col-12">
                                                    <ul>
                                                        <h5 class="mt-3 mb-0">Applications of SBR Sewage Treatment Plants
                                                        </h5>
                                                        <ul class="ps-3 mt-2">
                                                            <li class="mb-2">Residential Apartments</li>
                                                            <li class="mb-2">Hotels and Resorts</li>
                                                            <li class="mb-2">Hospitals</li>
                                                            <li class="mb-2">Educational Institutions</li>
                                                            <li class="mb-2">Industrial Facilities</li>
                                                            <li class="mb-2">Municipal Sewage Treatment Plants</li>
                                                        </ul>
                                                    </ul>
                                                </div>
                                                <div class="col-l">
                                                    <ul>
                                                        <h5 class="mt-3 mb-0">Our services include:</h5>
                                                        <ul class="ps-3 mt-2">
                                                            <li class="mb-2">STP Process Design</li>
                                                            <li class="mb-2">Engineering & Manufacturing</li>
                                                            <li class="mb-2">Supply & Installation</li>
                                                            <li class="mb-2">Automation & Control Systems</li>
                                                            <li class="mb-2">Commissioning & Training</li>
                                                            <li class="mb-2">Operation & Maintenance Support</li>
                                                        </ul>
                                                    </ul>
                                                </div>
                                                <div class="text-center w-100 mt-2">
                                                    <p class="text-center">We provide cost-effective, sustainable
                                                        wastewater treatment solutions to help industries and communities
                                                        manage water responsibly.</p>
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
        </div>
    </div>

@endsection
