 @extends('frontend.layouts.app')

 @section('title', 'Chemical and Spares')

 @section('content')
     <div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Chemical and Spares</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">Products</li>
                                 <li class="breadcrumb-item active" aria-current="page">Chemical and Spares</li>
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
                                     <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Chemical and Spares
                                     </h2>
                                     <p class="wow fadeInUp text-center" data-wow-delay="0.2s"><b>High-quality water
                                             treatment chemicals, spare parts, and testing solutions for optimal system
                                             performance, reliability, and industry compliance.</b>
                                     </p>
                                     <p class="wow fadeInUp text-center" data-wow-delay="0.2s">At Intellect Aqua, we provide
                                         a wide range of high-quality water treatment chemicals and spare parts. Our
                                         products ensure system efficiency, reliability, and long-term performance, with all
                                         items meeting industry standards and sourced from trusted manufacturers. From RO
                                         chemicals to filtration media and mechanical spares, we offer timely supply and
                                         expert support to keep your operations running smoothly.
                                     </p>
                                 </div>
                             </div>
                             <div class="gallery-slider">
                                 <div class="swiper mySwiper">
                                     <div class="swiper-wrapper justify-content-center">
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/ro-treatment.webp') }}" alt="">
                                             <p>RO TREATMENT CHEMICALS</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/mechanical-spare.webp') }}" alt="">
                                             <p>MECHANICAL SPARE PARTS</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/water-quality.webp') }}" alt="">
                                             <p>WATER QUALITY TESTING KITS</p>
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
