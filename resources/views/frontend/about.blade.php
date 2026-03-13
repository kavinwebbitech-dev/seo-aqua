@extends('frontend.layouts.app')

@section('title', 'About Us')

@section('content')
    <div>
        <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">About us</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="index.php">home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">About Us</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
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
                                <h3 class="wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">About us</h3>
                                <h2 class="text-anime-style-3" data-cursor="-opaque" style="perspective: 400px;">Intellect Aqua</h2>
                            </div>
                            <p class="wow fadeInUp text-justify" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">Intellect Aqua Private Limited is one of the Leading Manufacturer of Water and Waste Water Treatment Solutions, Providing environmental consultancy and operation and maintenance our expertise ranges in offering multiple products based on industry application with reliable performance, flexible design and flow ranges, Guaranteed quality output.
                            </p>
                            <p class="wow fadeInUp text-justify" style="visibility: visible; animation-name: fadeInUp;">With strong expertise in environmental consultancy, system engineering, and operation &amp; maintenance services, we deliver innovative and cost-effective solutions tailored to diverse industrial, commercial, and domestic applications. </p>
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
                        <div class="about-us-list-gold wow fadeInUp mt-5" data-wow-delay="0.6s">
                            <ul>
                                <li>Waste Water Treatment</li>
                                <li>Water Treatment</li>
                            </ul>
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
                <div class="mt-4">
                    <p class="wow fadeInUp text-justify" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">Our wide range of products and systems are engineered to ensure reliable performance, flexible design, and optimal flow capacity, guaranteeing consistent and high-quality output for every project.</p>
                    <p class="wow fadeInUp text-justify" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">Intellect Aqua has been serving clients across various industries for several years, in offering cost effective, environmentally sustainable solutions. Our wide range of services, including from design to commissioning, Operation & Maintenance of wastewater treatment plants. We have an experienced professionals with innovative project execution skills to exceed our customer satisfaction.</p>
                    <p class="wow fadeInUp text-justify" data-wow-delay="0.2s" style="visibility: visible; animation-delay: 0.2s; animation-name: fadeInUp;">As per our customer requirements we provide complete solutions in supplying wide range of water treatment solutions.
                    </p>
                </div>
            </div>
        </div>
    </section> 

    <div class="intro-video-gold dark-section parallaxie">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Achievements</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Delivering Excellence in Water Technology</h2>
                    </div>
                    <!-- Section Title End -->

                    <!-- Intro Video Button Start -->
                    <!-- <div class="intro-video-button-gold">
                        <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video" data-cursor-text="Play">
                            <figure>
                                <img src="images/intro-video-circle-gold.svg" alt="">
                            </figure>

                            <div class="into-video-play-icon-gold">
                                <img src="images/intro-video-play-btn-gold.svg" alt="">
                            </div>
                        </a>
                    </div> -->
                    <!-- Intro Video Button End -->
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
                            <h2><span class="counter">22</span>K+</h2>
                            <p>Machines Delivered</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-faqs-gold">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Our FAQs Content Start -->
                    <div class="our-faqs-content-gold">
                        <!-- Section Title Start -->
                        <div class="section-title mb-3">
                            <h3 class="wow fadeInUp">Frequently Asked Questions</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Common questions about water systems, RO solutions, and services</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.25s">We understand you may have questions about water treatment, filtration systems, and our services. Here are some of the most frequently asked questions to help you make informed decisions.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- FAQs Content Body Start -->
                        <div class="faqs-content-body-gold">
                            <!-- FAQs Content List Start -->
                            <div class="faqs-content-list-gold wow fadeInUp pb-2" data-wow-delay="0.5s">
                                <h3>12+ Years of Experience</h3>
                                <p class="text-justify">With over two decades of expertise, Intellect Aqua Private Limited delivers reliable, advanced, and sustainable water treatment solutions across residential, commercial, and industrial sectors.</p>
                            </div>
                            <!-- FAQs Content List End -->

                            <!-- FAQs Content List Start -->
                            <div class="faqs-content-list-gold wow fadeInUp" data-wow-delay="0.75s">
                                <h3>24/7 Support Avaible</h3>
                                <p class="text-justify">Our dedicated support team is available round the clock to ensure smooth operation, quick assistance, and uninterrupted water solutions whenever you need us.</p>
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
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                        1. What water solutions does Intellect Aqua Private Limited provide?
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>We offer RO systems, water treatment plants, filtration systems, softeners, and customized water solutions for homes, businesses, and industries.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        2. Do you provide installation and maintenance services?
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Yes, we provide complete installation, servicing, and annual maintenance support for all our water systems.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.4s">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        3. Are your water systems suitable for residential and industrial use?
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Absolutely. Our solutions are designed for residential, commercial, and large-scale industrial applications.</p>
                                    </div>
                                </div>
                            </div>
                            <!-- FAQ Item End -->

                            <!-- FAQ Item Start -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay="0.6s">
                                <h2 class="accordion-header" id="heading4">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                                        4. What happens if there is a system issue or breakdown?
                                    </button>
                                </h2>
                                <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#accordion">
                                    <div class="accordion-body">
                                        <p>Our technical experts are always ready to assist with quick troubleshooting, repairs, and maintenance support.</p>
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
