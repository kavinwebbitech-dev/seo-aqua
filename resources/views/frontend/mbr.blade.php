@extends('frontend.layouts.app')
@section('title', 'MBR Sewage Treatment Plant (STP)')
@section('content')


    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">MBR Sewage Treatment Plant (STP)</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item" aria-current="page">STP</li>
                                <li class="breadcrumb-item active" aria-current="page">MBR Sewage Treatment Plant (STP)</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Advanced Membrane
                                        Bioreactor Technology for Wastewater Treatment</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Intellect Aqua Private Limited offers
                                        high-performance MBR Sewage Treatment Plants (Membrane Bioreactor Systems) designed
                                        to provide superior wastewater treatment in a compact footprint.</p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Membrane Bioreactor (MBR) technology
                                        combines a biological treatment process with membrane filtration, enabling extremely
                                        high removal efficiency of contaminants such as BOD, TSS, nitrogen, phosphorus, and
                                        bacteria.</p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Compared to conventional wastewater
                                        treatment systems, MBR technology requires less space, delivers higher effluent
                                        quality, and supports water reuse applications.</p>
                                </div>
                            </div>
                            <div>
                                <h4>What is MBR Technology?</h4>
                                <p class="mb-0 mt-3">The Membrane Bioreactor (MBR) is an advanced wastewater treatment
                                    technology that integrates:</p>
                                <ul class="mt-2">
                                    <li class="mb-2">Suspended growth biological treatment</li>
                                    <li>Membrane filtration for solids separation</li>
                                </ul>
                                <p>In conventional activated sludge systems, solids are separated using secondary clarifiers
                                    and sand filters. In MBR systems, however, microfiltration membranes replace these
                                    components, allowing much finer filtration and higher treatment efficiency.</p>
                                <p>Membrane filtration enables higher biomass concentration in the bioreactor, which
                                    significantly reduces reactor size while improving treatment performance.</p>
                            </div>
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/stp-tank.webp') }}" alt="MBR Tank">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                    <h4 class="mb-4">Applications of MBR Sewage Treatment Plants</h4>
                                    <p>MBR systems are widely used in:</p>
                                    <ul>
                                        <li>Residential Apartments</li>
                                        <li>Hotels and Resorts</li>
                                        <li>Hospitals</li>
                                        <li>Commercial Complexes</li>
                                        <li>Educational Institutions</li>
                                        <li>Industrial Wastewater Treatment</li>
                                        <li>Municipal Sewage Treatment Plants</li>
                                        <li>Water Reuse and Recycling Projects</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="text-center">
                                <p>The high-quality treated water produced by MBR systems makes them ideal for reuse
                                    applications such as landscaping, flushing, cooling towers, and irrigation.</p>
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
                                                <h2 class="text-anime-style-3" data-cursor="-opaque">MBR Treatment Process
                                                </h2>
                                                <p>The MBR wastewater treatment process provided by Intellect Aqua Private
                                                    Limited typically includes the following stages.</p>
                                            </div>
                                            <ul>
                                                <h5 class="my-2">1. Pretreatment</h5>
                                                <li>Wastewater passes through fine screening systems (typically 1–3 mm
                                                    screens) to remove debris and protect the membranes from damage.</li>
                                                <h5 class="my-2">2. Biological Treatment</h5>
                                                <li>The wastewater enters a biological reactor where microorganisms break
                                                    down organic pollutants and nutrients.</li>
                                                <h5 class="my-2">3. Membrane Filtration</h5>
                                                <li>The treated water passes through microfiltration membranes that separate
                                                    solids and microorganisms from the treated water.</li>
                                                <li>Water that passes through the membrane is called permeate, while the
                                                    remaining concentrated wastewater is called retentate.</li>
                                                <h5 class="my-2">4. Treated Water Collection</h5>
                                                <li>The permeate collected after filtration is high-quality treated water
                                                    suitable for discharge or reuse.</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                            <div class="section-title mb-2">
                                                <h4 class="text-anime-style-3" data-cursor="-opaque">Membrane Filtration
                                                    Technology</h4>
                                                <p>MBR systems use polymer-based membranes designed to prevent the passage
                                                    of particles larger than about 1 micron, ensuring effective removal of
                                                    microorganisms and suspended solids.</p>
                                                <p>The two most common membrane configurations used in MBR systems include:
                                                </p>
                                            </div>
                                            <ul>
                                                <h5 class="my-2">Hollow Fiber Membranes</h5>
                                                <li>Bundles of small hollow fibers grouped together to form filtration
                                                    units. These systems are widely used due to their high filtration
                                                    capacity and compact design.</li>
                                                <h5 class="my-2">Flat Plate Membranes</h5>
                                                <li>Membranes arranged in flat plate modules connected through manifolds,
                                                    allowing easy maintenance and replacement.</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">

                                            <div class="section-title mb-3">
                                                <h2 class="text-anime-style-3 mt-4" data-cursor="-opaque">MBR System
                                                    Configurations</h2>
                                                <p>MBR plants can be designed in two main configurations:</p>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h5>Immersed Membrane System</h5>
                                                    <p>
                                                        The membrane modules are placed directly inside the biological
                                                        reactor tank.
                                                    </p>
                                                </div>

                                                <div class="col-md-6">
                                                    <h5>External Membrane System</h5>
                                                    <p>
                                                        Membrane modules are located in a separate vessel and mixed liquor
                                                        from the
                                                        biological reactor is circulated through the membranes.
                                                    </p>
                                                </div>
                                            </div>

                                            <p class="mt-2">
                                                Both systems provide high treatment efficiency and operational flexibility.
                                            </p>

                                            <div class="mt-4">
                                                <h3 class="mb-3">Design Considerations for MBR Systems</h3>
                                                <p>When designing an MBR Sewage Treatment Plant, the following factors are
                                                    considered:</p>

                                                <ul class="ps-3 mb-3">
                                                    <li>Influent wastewater characteristics</li>
                                                    <li>Effluent discharge standards</li>
                                                    <li>Daily and peak flow rates</li>
                                                    <li>Nutrient removal requirements</li>
                                                    <li>Space availability</li>
                                                </ul>

                                                <p>
                                                    For improved operational flexibility, many systems follow the
                                                    <strong>“N + 1 design concept”</strong>, where an additional membrane
                                                    unit is
                                                    installed to ensure continued operation during maintenance.
                                                </p>
                                            </div>

                                            <div class="mt-4">
                                                <h3 class="mb-3">Operation and Maintenance</h3>
                                                <p>
                                                    MBR systems require controlled operation to maintain membrane efficiency
                                                    and extend membrane life.
                                                </p>

                                                <h5 class="mt-3 mb-3">Air Scouring</h5>
                                                <p>
                                                    Air is continuously supplied around the membranes to prevent solids
                                                    buildup
                                                    on the membrane surface.
                                                </p>

                                                <h5>Back Pulsing</h5>
                                                <p>
                                                    Some systems periodically pump treated water back through the membranes
                                                    to clear blocked pores.
                                                </p>

                                                <h5 class="mb-3">Chemical Cleaning</h5>
                                                <p>Mild cleaning chemicals such as:</p>

                                                <ul class="ps-3">
                                                    <li>Sodium hypochlorite (bleach)</li>
                                                    <li>Citric acid</li>
                                                </ul>

                                                <p>
                                                    These are used periodically to maintain membrane performance. Proper
                                                    maintenance
                                                    can significantly extend membrane life and reduce operating costs.
                                                </p>
                                            </div>

                                            <div class="mt-4">
                                                <h3 class="mb-3">Downstream Sludge Handling</h3>
                                                <p>
                                                    The solids retained by the membranes remain in the biological reactor,
                                                    increasing
                                                    the biomass concentration. Excess sludge is periodically removed and
                                                    processed using
                                                    standard sludge handling methods such as:
                                                </p>

                                                <ul class="ps-3">
                                                    <li>Sludge thickening</li>
                                                    <li>Dewatering</li>
                                                    <li>Disposal or reuse</li>
                                                </ul>
                                            </div>

                                            <div class="mt-4">
                                                <h3 class="mb-3">Advantages of MBR Wastewater Treatment Systems</h3>

                                                <ul class="ps-3">
                                                    <li>Compact design requiring less land area</li>
                                                    <li>Superior treated water quality</li>
                                                    <li>High removal efficiency of BOD, TSS, and nutrients</li>
                                                    <li>Ideal for water reuse applications</li>
                                                    <li>Reduced sludge production</li>
                                                    <li>Automated operation and monitoring</li>
                                                    <li>Flexible system design for various capacities</li>
                                                </ul>
                                            </div>

                                            <div class="mt-4">
                                                <h3 class="mb-3">Why Choose Intellect Aqua Private Limited for MBR STP?
                                                </h3>

                                                <p>
                                                    Intellect Aqua Private Limited delivers customized MBR Sewage Treatment
                                                    Plants
                                                    designed to meet stringent environmental standards.
                                                </p>

                                                <h5 class="mb-2">Our Services Include:</h5>

                                                <ul class="ps-3 mb-3">
                                                    <li>Wastewater Treatment Plant Design</li>
                                                    <li>Engineering and Manufacturing</li>
                                                    <li>Supply and Installation</li>
                                                    <li>Automation and Control Systems</li>
                                                    <li>Plant Commissioning</li>
                                                    <li>Operation and Maintenance Support</li>
                                                </ul>
                                                <p>
                                                    Our MBR systems are designed to deliver reliable performance, long
                                                    membrane life,
                                                    and high-quality treated water.
                                                </p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-1.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-2.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-4.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-5.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-6.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-7.png') }}" alt="MBR System" />
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/mbr-8.png') }}" alt="MBR System" />
                                        </div>
                                    </div>
                                    <div class="swiper-button-next"></div>
                                    <div class="swiper-button-prev"></div>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
