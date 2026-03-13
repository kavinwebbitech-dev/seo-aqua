@extends('frontend.layouts.app')

@section('title', 'Bio_Digester')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Bio Digester</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">Bio Digester</li>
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
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Bio Digester</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">mission is to deliver pure groundwater and
                                        a pollution-free environment. We offer long-term solutions for both residential and
                                        commercial sewage issues. Because it contains liquid waste degraders and bioenzymes,
                                        our bioseptic tank is used to process and dissolve all types of organic waste,
                                        including human waste. By treating (recycling) water before it evaporates and
                                        percolates, it helps us avoid groundwater pollution and the unpleasant odour that
                                        comes from sewage water. We are able to use purified water for gardening and
                                        irrigation. Our goal is to protect the environment by preventing sewage
                                        contamination and maintaining clean groundwater.We Provide a long term Solution for
                                        both Commercial and Residential Sewage Problems.we have manufactured and installed
                                        BIO-DIGESTER accross South India
                                    </p>
                                </div>
                                <div class="section-title mb-2 mt-4">
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Bio Septic Tank
                                        Treatment</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">One excellent method to maintain the
                                        efficiency of your system is to use a Bio Septic Tank treatment product. This kind
                                        of septic tank treatment has numerous advantages. Using it around your house is
                                        safe. A combination of facultative anaerobic bacteria that break down vegetable
                                        matter, fats, oils, and grease are present in this specialized biological treatment
                                        for waste water systems. It functions by lessening the solids accumulation in your
                                        waste system.
                                    </p>
                                </div>
                                <div class="section-title mb-2 mt-4">
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Economic Bio Septic
                                        Tank</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">For those who wish to dispose of their
                                        human waste in an environmentally responsible manner, a cheap bio septic tank is the
                                        ideal choice. The benefits of this kind of system include creating odourless
                                        effluents and not requiring any energy sources. It is an excellent option for
                                        low-budget houses and small companies. Additionally, it will guarantee the
                                        protection of the environment from pollution. For your property, a bio septic tank
                                        will be the most economical choice.
                                    </p>
                                </div>
                            </div>

                            <div class="gallery-slider">
                                <div class="swiper mySwiper">
                                    <div class="swiper-wrapper justify-content-center">
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/bio-2.webp') }}" alt="">
                                            <p>STP Civil</p>
                                        </div>
                                        <div class="swiper-slide">
                                            <img src="{{ asset('asset/images/new-images/bio-1.webp') }}" alt="">
                                            <p>STP 300 KLD Packaged</p>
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
