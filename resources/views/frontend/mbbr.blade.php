@extends('frontend.layouts.app')
@section('title', 'MBBR Sewage Treatment Plant (STP)')
@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">MBBR Sewage Treatment Plant (STP)</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item" aria-current="page">STP</li>
                                <li class="breadcrumb-item active" aria-current="page">MBBR Sewage Treatment Plant (STP)
                                </li>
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
                <div class="col-md-12">
                    <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">

                        <div class="section-title mb-3">
                            <h2 class="text-anime-style-3" data-cursor="-opaque">MBBR Sewage Treatment Plant (STP)</h2>
                            <p><strong>Advanced Moving Bed Biofilm Reactor Technology</strong></p>

                            <p>
                                Intellect Aqua Private Limited provides high-efficiency MBBR Sewage Treatment Plants (STP)
                                designed
                                for residential, commercial, industrial, and municipal wastewater treatment.
                            </p>

                            <p>
                                The Moving Bed Biofilm Reactor (MBBR) is an advanced attached growth biological wastewater
                                treatment
                                process where microorganisms grow on specially designed plastic carrier media. These
                                carriers move
                                freely inside the reactor tank and provide a large surface area for microbial growth,
                                resulting in
                                highly efficient wastewater treatment.
                            </p>

                            <p>
                                MBBR technology combines the advantages of activated sludge systems and attached growth
                                systems,
                                providing superior treatment performance with lower maintenance.
                            </p>
                        </div>

                        <div class="row align-items-center">
                            <div class="col-sm-3 col-12">
                                <img src="{{ asset('asset/images/new-images/mbbr-new.png') }}" alt="MBBR Technology" />
                            </div>
                            <div class="col-sm-9 col-12 mt-4">
                                <h3 class="mb-2">What is MBBR Technology?</h3>
                                <p>
                                    The Moving Bed Biofilm Reactor (MBBR) is a biological wastewater treatment process in
                                    which
                                    microorganisms grow as a biofilm attached to plastic carrier media.
                                </p>

                                <p>
                                    Unlike conventional activated sludge systems, where microorganisms remain suspended in
                                    the aeration
                                    tank, MBBR uses floating media carriers that move freely in the treatment tank.
                                </p>

                                <p>
                                    These carriers provide a large surface area where beneficial microorganisms attach and
                                    grow.
                                    The biofilm formed on the media breaks down organic pollutants present in wastewater,
                                    resulting
                                    in effective treatment.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <h3 class="mb-2">MBBR Treatment Process</h3>

                            <p>
                                The MBBR wastewater treatment process used by Intellect Aqua Private Limited includes
                                several
                                stages to ensure efficient pollutant removal.
                            </p>

                            <ul class="ps-3">
                                <li><strong>Primary Clarification:</strong> Wastewater passes through screening and
                                    clarification to remove large solids.</li>
                                <li><strong>MBBR Reactor Tank:</strong> Plastic carrier media provide surface area for
                                    microbial growth.</li>
                                <li><strong>Aeration and Mixing:</strong> Media are kept in motion using diffused aeration
                                    or mixers.</li>
                                <li><strong>Biofilm Treatment:</strong> Microorganisms break down organic pollutants
                                    reducing BOD and COD.</li>
                                <li><strong>Media Retention System:</strong> Screens prevent carrier media from leaving the
                                    tank.</li>
                                <li><strong>Secondary Clarification:</strong> Remaining suspended solids settle before final
                                    discharge or reuse.</li>
                            </ul>

                            <p>
                                Unlike activated sludge systems, no sludge recirculation is required because microorganisms
                                remain
                                attached to the carrier media.
                            </p>
                        </div>

                        <div class="mt-4">
                            <h3>MBBR Media Support Carrier System</h3>

                            <p>
                                The efficiency of an MBBR plant depends on the plastic carrier media used in the reactor
                                tank.
                                These carriers are specially designed to provide:
                            </p>

                            <ul class="ps-3">
                                <li>High surface area for microbial growth</li>
                                <li>Efficient wastewater contact with biofilm</li>
                                <li>Long life and durability</li>
                            </ul>

                            <h5 class="mt-3">Typical Carrier Properties</h5>

                            <table class="water-table mt-2">
                                <thead>
                                    <tr>
                                        <th>Property</th>
                                        <th>Typical Range</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Specific Surface Area</td>
                                        <td>350 – 1200 m²/m³</td>
                                    </tr>
                                    <tr>
                                        <td>Void Ratio</td>
                                        <td>60% – 90%</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            <h3>Benefits of MBBR Wastewater Treatment Systems</h3>

                            <h5 class="mt-3 mb-2">Modular and Flexible Design</h5>
                            <ul class="ps-3">
                                <li>Modular design allows easy expansion</li>
                                <li>Plug-and-play systems reduce installation time</li>
                            </ul>

                            <h5 class="mt-3 mb-2">Easy Operation</h5>
                            <ul class="ps-3">
                                <li>Fully automated control systems</li>
                                <li>Simple operation and maintenance</li>
                            </ul>

                            <h5 class="mt-3 mb-2">Superior Treatment Performance</h5>
                            <ul class="ps-3">
                                <li>Excellent BOD and COD removal efficiency</li>
                                <li>High-quality treated water suitable for reuse</li>
                            </ul>

                            <h5 class="mt-3 mb-2">Environment Friendly</h5>
                            <ul class="ps-3">
                                <li>Odourless operation</li>
                                <li>Low noise levels</li>
                                <li>Reduced sludge generation</li>
                            </ul>

                            <h5 class="mt-3 mb-2">Cost Effective</h5>
                            <ul class="ps-3">
                                <li>Up to 40% lower cost compared to conventional plants</li>
                                <li>Reduced site construction work</li>
                                <li>Low power consumption</li>
                                <li>Low operating and maintenance costs</li>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <h3>Applications of MBBR Technology</h3>

                            <ul class="ps-3">
                                <li>Residential Apartment Complexes</li>
                                <li>Hotels and Resorts</li>
                                <li>Hospitals</li>
                                <li>Commercial Buildings</li>
                                <li>Educational Institutions</li>
                                <li>Industrial Wastewater Treatment</li>
                                <li>Municipal Sewage Treatment Plants</li>
                            </ul>
                        </div>

                        <div class="mt-4">
                            <h3 class="mb-2">Why Choose Intellect Aqua Private Limited for MBBR STP?</h3>

                            <p>
                                Intellect Aqua Private Limited specializes in designing and delivering high-performance
                                MBBR Sewage Treatment Plants tailored to specific wastewater treatment requirements.
                            </p>

                            <h5 class="mb-2">Our Services Include:</h5>

                            <ul class="ps-3 mb-3">
                                <li>Wastewater Treatment Plant Design</li>
                                <li>Engineering & Manufacturing</li>
                                <li>Supply & Installation</li>
                                <li>Automation & Control Systems</li>
                                <li>Plant Commissioning</li>
                                <li>Operation & Maintenance Support</li>
                            </ul>

                            <p>
                                Our MBBR systems are designed for high efficiency, reliability, and long-term performance.
                            </p>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
