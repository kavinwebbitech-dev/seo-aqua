@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')

    <div class="hero-gold parallaxie">
        <video autoplay muted loop playsinline class="bg-video" id="heroVideo">
            <source src="{{ asset('asset/images/new-images/expo-banner.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div class="row">
                <div class="col-lg-7">
                    <!-- <div class="hero-content-gold">
                                <div class="section-title">
                                    <h3 class="text-white wow fadeInUp">Welcome to Intellect Aqua</h3>
                                    <h1 class="text-white text-anime-style-3" data-cursor="-opaque">Your Trusted Source for Pure, Safe, and Refreshing Drinking Water Solutions</h1>
                                    <p>We provide pure, safe, and refreshing drinking water solutions designed to ensure quality, health, and trust in every drop.</p>
                                </div>
                                <div class="hero-btn-gold wow fadeInUp" data-wow-delay="0.4s">
                                    <a href="about.php" class="btn-default btn-highlighted">Read More</a>
                                    <a href="contact.php" class="btn-default hero-video-btn">Contact Us</a>
                                </div>
                            </div> -->
                </div>
            </div>
        </div>
        <div class="down-arrow-gold">
            <a href="#about-us">
                <img src="{{ asset('asset/images/arrow-white.svg') }}" alt="">
            </a>
        </div>
    </div>

    <section class="wastewater-hero" id="about-us">
        <div class="water-drops">
            <img src="{{ asset('asset/images/new-images/water_drop.webp') }}" alt="" class="drop drop-1">
            <img src="{{ asset('asset/images/new-images/water_drop2.webp') }}" alt="" class="drop drop-2">
        </div>
        <div class="container">
            <div class="row w-100">
                <div class="col-sm-8 col-12">
                    <div class="hero-left">
                        <div class="section-title">
                            <div class="">
                                <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">About us
                                </h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque" style="perspective: 400px;">Intellect
                                    Aqua</h2>
                            </div>
                            <p class="wow fadeInUp text-justify" data-wow-delay="0.2s"
                                style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">Intellect Aqua
                                Private Limited is one of the Leading Manufacturer of Water and Waste Water Treatment
                                Solutions, Providing environmental consultancy and operation and maintenance our expertise
                                ranges in offering multiple products based on industry application with reliable
                                performance, flexible design and flow ranges, Guaranteed quality output.
                            </p>
                            <p class="wow fadeInUp text-justify" style="visibility: visible; animation-name: fadeInUp;">With
                                strong expertise in environmental consultancy, system engineering, and operation &amp;
                                maintenance services, we deliver innovative and cost-effective solutions tailored to diverse
                                industrial, commercial, and domestic applications. </p>
                        </div>
                        <div class="stats">
                            <div class="stat-box">
                                <h3>700+</h3>
                                <span>Clients</span>
                            </div>
                            <div class="stat-box">
                                <h3>30000000+</h3>
                                <span>Treated Water</span>
                            </div>
                            <div class="stat-box">
                                <h3>2M+</h3>
                                <span>Visitors Every Year</span>
                            </div>
                            <div class="stat-box">
                                <h3>50K+</h3>
                                <span>Festival & Seasonal Event</span>
                            </div>
                        </div>
                        <div class="header-btn mt-4" style="display: block !important;">
                            <a href="{{ route('about') }}" class="btn-default btn-highlighted">Read more</a>
                        </div>
                    </div>
                </div>
                <div class="col-sm-4 col-12">
                    <div class="hero-right">
                        <div class="blob-wrapper">
                            <div class="blob green-blob"></div>
                            <div class="blob blue-blob">
                                <img src="{{ asset('asset/images/new-images/about-1.webp') }}" alt="Water Glass">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="our-service-gold">
        <div class="container">
            <div class="row section-row align-items-center justify-content-center">
                <div class="col-lg-11 col-12">
                    <div class="section-title text-center">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our Products</h2>
                        <p class="text-justify" data-cursor="-opaque">Our Wide Range of Products include design and
                            Manufacture of Membrane filtration technology (UF, RO), Packaged/ Civil modalized Sewage
                            Treatment Plant, Effluent Treatment Plants ranging from 10 KLD to 2 MLD, Zero Liquid Discharge
                            System, Bio Gas, Organic Waste Composter, Environmental consultancy, critical spares and
                            consumables, operation, Maintenance aspects
                        </p>
                    </div>
                </div>
            </div>
            <div class="gallery-slider">
                <div class="swiper myProducts">
                    <div class="swiper-wrapper">
                         <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.2s">
                                <div class="service-body-gold">
                                    <h4>ROS</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('reverse-osmosis') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/reverse-1.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                         <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Softener</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('water-softener') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/softener.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                         <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.2s">
                                <div class="service-body-gold">
                                    <h4>STP</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('stp') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/stp-tank.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp">
                                <div class="service-body-gold">
                                    <h4>ETP</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('etp') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/etp-treatment.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Ultra Filter</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('ultra-filter') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/ultra-filtration.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>ZLD</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('zlr') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/zld.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                         <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>OWC</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('organic-waste-converter') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/organic-waste-converter-manufacturer-in-coimbatore.webp') }}"
                                                alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Bio Digester</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('bio-digester') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/bio-gas.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Solar Plant</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('solar-power-plant') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/ongrid.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp">
                                <div class="service-body-gold">
                                    <h4>GTC</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('grease') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/greese-1.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div> 
                       
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>ECOSBR</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('ecosbr') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/wat-2.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                       
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Demineralization</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('demineralization') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/demineralization-plant.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Bio Gas</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('bio-gas') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/Frp-Biogas-Plant-Manufacturer-in-coimbatore.webp') }}"
                                                alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                       
                        <div class="swiper-slide">
                            <div class="service-item-gold wow fadeInUp" data-wow-delay="0.4s">
                                <div class="service-body-gold">
                                    <h4>Storage Tank</h4>
                                </div>
                                <div class="service-image-gold">
                                    <a href="{{ route('storage-tank') }}" data-cursor-text="view">
                                        <figure class="image-anime">
                                            <img src="{{ asset('asset/images/new-images/enamel.webp') }}" alt="">
                                        </figure>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-features pt-0">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Advanced Water Treatment Solutionsc</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Water Treatment</h2>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item wow fadeInUp">
                        <div class="feature-image">
                            <figure class="image-anime">
                                <img src="{{ asset('asset/images/new-images/ro-500.webp') }}" alt="">
                            </figure>
                        </div>

                        <div class="feature-item-body">
                            <div class="feature-item-content">
                                <h3>RO</h3>
                                <p>High-performance RO systems remove impurities and deliver pure, safe drinking water.</p>
                            </div>
                            <div class="feature-item-btn">
                                <a href="#0" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item wow fadeInUp" data-wow-delay="0.2s">
                        <div class="feature-image">
                            <figure class="image-anime">
                                <img src="{{ asset('asset/images/new-images/ulltra-filter.webp') }}" alt="">
                            </figure>
                        </div>
                        <div class="feature-item-body">
                            <div class="feature-item-content">
                                <h3>ULTRA FILTRATION</h3>
                                <p>Ultra filtration systems eliminate bacteria and suspended particles while retaining
                                    essential minerals.</p>
                            </div>
                            <div class="feature-item-btn">
                                <a href="#0" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-item wow fadeInUp" data-wow-delay="0.4s">
                        <div class="feature-image">
                            <figure class="image-anime">
                                <img src="{{ asset('asset/images/new-images/softener.webp') }}" alt="">
                            </figure>
                        </div>

                        <div class="feature-item-body">
                            <div class="feature-item-content">
                                <h3>SOFTENER</h3>
                                <p>Water softeners remove hardness-causing minerals to protect equipment and improve water
                                    quality.</p>
                            </div>
                            <div class="feature-item-btn">
                                <a href="#0" class="readmore-btn">Read More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-features-gold">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Featured Attractions</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Renewable Energy</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="our-features-list-gold">
                        <div class="our-features-item-gold">
                            <div class="our-features-image-gold order-lg-0 order-1">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/food-weaste.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="our-features-content-gold order-lg-1 order-0">
                                <div class="our-features-body-gold">
                                    <h3><a href="{{ route('organic-waste-converter') }}">Organic Waste Composter (OWC)</a></h3>
                                    <p>Organic Waste Composter efficiently transforms food and organic waste into natural
                                        compost.</p>
                                </div>
                                <div class="icon-box">
                                    <img src="{{ asset('asset/images/icon-our-features-1-gold.svg') }}" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="our-features-item-gold">
                            <div class="our-features-image-gold order-lg-0 order-1">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/bio-gas.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="our-features-content-gold order-lg-1 order-0">
                                <div class="our-features-body-gold">
                                    <h3><a href="{{ route('bio-gas') }}">Bio Gas Plant</a></h3>
                                    <p>Bio gas plant converts organic waste into clean, renewable energy and eco-friendly
                                        fuel.</p>
                                </div>
                                <div class="icon-box">
                                    <img src="{{ asset('asset/images/icon-our-features-2-gold.svg') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="intro-video-gold dark-section parallaxie">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Achievements</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Delivering Excellence in Water Technology
                        </h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="intro-video-counter-gold">
                        <div class="intro-counter-item-gold">
                            <h2><span class="counter">700</span>+</h2>
                            <p>Happy Clients</p>
                        </div>
                        <div class="intro-counter-item-gold">
                            <h2><span class="counter">30000000</span>+</h2>
                            <p>Treated Water</p>
                        </div>
                        <div class="intro-counter-item-gold">
                            <h2><span class="counter">2</span>M+</h2>
                            <p>Visitors Every Year</p>
                        </div>
                        <div class="intro-counter-item-gold">
                            <h2><span class="counter">50</span>K+</h2>
                            <p>Festival & Seasonal Event</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-features-gold partner-section bg-white">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Featured Attractions</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Renewable Energy</h2>
                    </div>
                    <div class="our-partners">
                        <div class="partner-slider">
                            <div class="swiper myPartners">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/1.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/2.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/3.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/4.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/5.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/6.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/7.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/9.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/10.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/11.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/12.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/13.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/14.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/15.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/16.png') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/17.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/18.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/19.png') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/20.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/21.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/22.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/23.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/24.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/25.webp') }}" alt="">
                                    </div>
                                    <div class="swiper-slide">
                                        <img src="{{ asset('asset/images/new-images/partners/26.webp') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="intellect-services">
        <h2 class="section-title">Intellect <span>Services</span></h2>
        <div class="services-wrapper">
            <div class="services-column left">
                <div class="service-item">
                    <div class="icon"><i class="fa-solid fa-gear"></i></div>
                    <div class="content">
                        Design Consultancy For <br> Water And Waste Water Systems
                    </div>
                </div>
                <div class="service-item">
                    <div class="icon"><i class="fa-solid fa-industry"></i></div>
                    <div class="content">Hydro Pneumatic Systems</div>
                </div>
                <div class="service-item">
                    <div class="icon"><i class="fa-solid fa-flask"></i></div>
                    <div class="content">Acid and Alkaline Dosing Systems</div>
                </div>
                <div class="service-item">
                    <div class="icon"><i class="fa-solid fa-vial"></i></div>
                    <div class="content">Hypo and Alum Dosing Systems</div>
                </div>
                <div class="service-item">
                    <div class="icon"><i class="fa-solid fa-filter"></i></div>
                    <div class="content">Belt Filter Press, Plate and Frame Filter Press</div>
                </div>
            </div>

            <div class="services-center">
                <!-- <div class="center-circle">
                            <img src="images/new-images/favicon.webp" alt="logo">
                            <h3>Intellect Aqua</h3>
                            <p>Private Limited</p>
                            <span>Group of Prime Aqua Tech</span>
                        </div> -->
            </div>


            <!-- RIGHT SERVICES -->
            <div class="services-column right">

                <div class="service-item">
                    <div class="content">Bio Media</div>
                    <div class="icon"><i class="fa-solid fa-bacteria"></i></div>
                </div>

                <div class="service-item">
                    <div class="content">
                        Pressure Sand Filter, Activated Carbon Filter, Spray Filter
                    </div>
                    <div class="icon"><i class="fa-solid fa-water"></i></div>
                </div>

                <div class="service-item">
                    <div class="content">
                        Sedimentation – Floatation Clarifier (DAF)
                    </div>
                    <div class="icon"><i class="fa-solid fa-droplet"></i></div>
                </div>

                <div class="service-item">
                    <div class="content">
                        Oil Separators, Oil Skimmers – Rack and Arm Method
                    </div>
                    <div class="icon"><i class="fa-solid fa-oil-can"></i></div>
                </div>

                <div class="service-item">
                    <div class="content">
                        Cutter Version Pump, Dewatering Pumps
                    </div>
                    <div class="icon"><i class="fa-solid fa-gears"></i></div>
                </div>

            </div>

        </div>
    </section>

    <section class="d-none water-services">

        <h3 class="water-services__title text-center">
            Intellect Services
        </h3>

        <div class="water-services__wrapper">

            <!-- Left Column -->
            <div class="water-services__column water-services__column--left">

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                    </span>
                    Design Consultancy For Water And Waste Water Systems
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-water"></i>
                    </span>
                    Hydro Pneumatic Systems
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-flask"></i>
                    </span>
                    Acid and Alkaline Dosing Systems
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-vial"></i>
                    </span>
                    Hypo and Alum Dosing Systems
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-filter"></i>
                    </span>
                    Belt Filter Press, Plate and Frame Filter Press
                </div>

            </div>

            <!-- Center Logo -->
            <div class="water-services__center">
                <img src="{{ asset('asset/images/new-images/logo.webp') }}" alt="Intellect Aqua Logo">
            </div>

            <!-- Right Column -->
            <div class="water-services__column water-services__column--right">

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </span>
                    Bio Media
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-droplet"></i>
                    </span>
                    Pressure Sand Filter, Activated Carbon Filter, Spray Filter
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-industry"></i>
                    </span>
                    Sedimentation – Floatation Clarifier (DAF)
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-oil-can"></i>
                    </span>
                    Oil Separators, Oil Skimmers – Rack and Arm Method
                </div>

                <div class="water-services__box">
                    <span class="water-services__icon">
                        <i class="fa-solid fa-gears"></i>
                    </span>
                    Cutter Version Pump, Dewatering Pumps
                </div>

            </div>

        </div>

    </section>

    <div class="our-faqs-gold">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Our FAQs Content Start -->
                    <div class="our-faqs-content-gold">
                        <!-- Section Title Start -->
                        <div class="section-title mb-3">
                            <h3 class="wow fadeInUp">Frequently Asked Questions</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Common questions about water systems, RO
                                solutions, and services</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.25s">We understand you may have questions about
                                water treatment, filtration systems, and our services. Here are some of the most frequently
                                asked questions to help you make informed decisions.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- FAQs Content Body Start -->
                        <div class="faqs-content-body-gold">
                            <!-- FAQs Content List Start -->
                            <div class="faqs-content-list-gold wow fadeInUp pb-2" data-wow-delay="0.5s">
                                <h3>12+ Years of Experience</h3>
                                <p class="text-justify">With over two decades of expertise, Intellect Aqua Private Limited
                                    delivers reliable, advanced, and sustainable water treatment solutions across
                                    residential, commercial, and industrial sectors.</p>
                            </div>
                            <!-- FAQs Content List End -->

                            <!-- FAQs Content List Start -->
                            <div class="faqs-content-list-gold wow fadeInUp" data-wow-delay="0.75s">
                                <h3>24/7 Support Avaible</h3>
                                <p class="text-justify">Our dedicated support team is available round the clock to ensure
                                    smooth operation, quick assistance, and uninterrupted water solutions whenever you need
                                    us.</p>
                            </div>
                            <!-- FAQs Content List End -->
                        </div>
                        <!-- FAQs Content Body End -->
                    </div>
                    <!-- Our FAQs Content End -->
                </div>

                <div class="col-lg-6">
                    <!-- Our Faqs Section Start -->
                    <div class="our-faq-section-gold">
                        <!-- FAQ Accordion Start -->
                        <div class="faq-accordion-gold" id="accordion">
                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        1. What water solutions does Intellect Aqua Private Limited provide?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                                    data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>We offer RO systems, water treatment plants, filtration systems, softeners, and
                                            customized water solutions for homes, businesses, and industries.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        2. Do you provide installation and maintenance services?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                                    data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, we provide complete installation, servicing, and annual maintenance support
                                            for all our water systems.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        3. Are your water systems suitable for residential and industrial use?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                                    data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Absolutely. Our solutions are designed for residential, commercial, and
                                            large-scale industrial applications.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        4. What happens if there is a system issue or breakdown?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4"
                                    data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Our technical experts are always ready to assist with quick troubleshooting,
                                            repairs, and maintenance support.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-testimonials-gold d-none">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-5">
                    <!-- Our Testimonial Image Start -->
                    <div class="our-testimonials-image-gold">
                        <figure class="image-anime">
                            <img src="{{ asset('asset/images/new-images/test.webp') }}" alt="">
                        </figure>
                    </div>
                    <!-- Our Testimonial Image End -->
                </div>

                <div class="col-lg-7">
                    <!-- Our Testimonial Content Start -->
                    <div class="our-testimonial-content-gold">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our testimonials</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Guest experiences that speak louder than
                                words</h2>
                        </div>

                        <!-- Testimonial Slider Start -->
                        <div class="testimonial-slider-gold">
                            <div class="swiper">
                                <div class="swiper-wrapper" data-cursor-text="Drag">
                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item-gold">
                                            <div class="testimonial-body-gold">
                                                <div class="testimonial-content-gold">
                                                    <p>We visited during the summer festival, and every moment was packed
                                                        with fun. The rides were fantastic, the food was great, and my kids
                                                        loved the fireworks show!</p>
                                                </div>
                                            </div>
                                            <div class="testimonial-body-gold">
                                                <div class="author-image-gold">
                                                    <figure class="image-anime">
                                                        <img src="{{ asset('asset/images/author-1.jpg') }}" alt="">
                                                    </figure>
                                                </div>
                                                <div class="author-content-gold">
                                                    <h3>Leslie Alexander</h3>
                                                    <p>Ride Operator</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->

                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item-gold">
                                            <div class="testimonial-content-gold">
                                                <p>We visited during the summer festival, and every moment was packed with
                                                    fun. The rides were fantastic, the food was great, and my kids loved the
                                                    fireworks show!</p>
                                            </div>
                                            <div class="testimonial-body-gold">
                                                <div class="author-image-gold">
                                                    <figure class="image-anime">
                                                        <img src="{{ asset('asset/images/author-2.jpg') }}" alt="">
                                                    </figure>
                                                </div>
                                                <div class="author-content-gold">
                                                    <h3>arlene mcCoy</h3>
                                                    <p>Guest Services</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->
                                </div>
                            </div>
                        </div>
                        <!-- Testimonial Slider End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="our-testimonials-gold">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-5">
                    <!-- Our Testimonial Image Start -->
                    <div class="our-testimonials-image-gold">
                        <figure class="image-anime">
                            <img src="{{asset('asset/images/new-images/test.webp') }}" alt="">
                        </figure>
                    </div>
                    <!-- Our Testimonial Image End -->
                </div>


                <div class="col-lg-7">
                    <!-- Our Testimonial Content Start -->
                    <div class="our-testimonial-content-gold">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Our Testimonials</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Guest experiences that speak louder than words</h2>
                        </div>


                        <!-- Testimonial Slider Start -->
                        <div class="testimonial-slider-gold">
                            <div class="swiper">
                                <div class="swiper-wrapper" data-cursor-text="Drag">
                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item-gold">
                                            <div class="testimonial-body-gold">
                                                <div class="testimonial-content-gold">
                                                    <p>We visited during the summer festival, and every moment was packed with fun. The rides were fantastic, the food was great, and my kids absolutely loved the fireworks show!</p>
                                                </div>
                                            </div>
                                            <div class="testimonial-body-gold">
                                                <div class="author-content-gold">
                                                    <h3>Arun Kumar </h3>
                                                    <p>Guest Services</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->


                                    <!-- Testimonial Slide Start -->
                                    <div class="swiper-slide">
                                        <div class="testimonial-item-gold">
                                            <div class="testimonial-content-gold">
                                                <p>An amazing experience from start to finish. The staff was friendly, the environment was clean, and everything was well organized. Highly recommended for families!</p>
                                            </div>
                                            <div class="testimonial-body-gold">
                                                <div class="author-content-gold">
                                                    <h3>Priya Sharma </h3>
                                                    <p>Visitor</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Testimonial Slide End -->
                                </div>
                            </div>
                        </div>
                        <!-- Testimonial Slider End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
@endsection
