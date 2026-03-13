 @extends('frontend.layouts.app')

 @section('title', 'Sewage Treatment Plant')

 @section('content')
     <div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Sewage Treatment Plant</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">Products</li>
                                 <li class="breadcrumb-item active" aria-current="page">Sewage Treatment Plant</li>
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
                                     <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Sewage Treatment Plant
                                     </h2>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">We are the leading Sewage treatment plant
                                         manufacturer in Coimbatore, Chennai, Madurai, Tirupur, Kerala, Karnataka.
                                     </p>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">Sewage is a suspension of water and solid
                                         waste, transported through sewer for disposal or treatment. Sewage treatment keeps
                                         people healthy by preventing illness, pollution, and dangers from sewage
                                         pollutants.
                                     </p>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">Hence wastewater treatment is necessary.
                                         The operation of a Sewage Treatment Plant (STP) is comparable to that of a septic
                                         tank; however, mechanical components offer extra steps in the solids breakdown
                                         process that result in cleaner and more ecologically friendly effluents
                                     </p>
                                 </div>
                             </div>
                             <div class="team-single-image">
                                 <figure class="image-anime reveal">
                                     <img src="{{ asset('asset/images/new-images/stp-tank.webp') }}" alt="Sewage Treatment Plant">
                                 </figure>
                             </div>
                             <div class="member-about-content">
                                 <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                     <h4 class="mb-4">Features</h4>
                                     <ul>
                                         <li>Both Civil / Packaged Model</li>
                                         <li> Design Customized </li>
                                         <li>Wide Range of Technologies – MBBR, MBR, FBBR, SBR, UASBR, DEWATTS &
                                             CONVENTIONAL</li>
                                         <li>Compact Solutions for black and grey water treatment</li>
                                         <li>Will perform satisfactorily with waste collected either by vacuum or gravity
                                         </li>
                                         <li>No risk of Odour emissions or methane production due to aerobic process</li>
                                     </ul>
                                 </div>
                             </div>
                             <div class="gallery-slider">
                                 <div class="swiper mySwiper">
                                     <div class="swiper-wrapper">
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-1.webp') }}" alt="">
                                             <p></p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-2.webp') }}" alt="">
                                             <p></p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-3.webp') }}" alt="">
                                             <p>STP 300 KLD Packaged</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-5.webp') }}" alt="">
                                             <p>STP Civil</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-6.webp') }}" alt="">
                                             <p>STP MBR 100 KLD</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-7.webp') }}" alt="">
                                             <p>STP MBR</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-8.webp') }}" alt="">
                                             <p>STP MBBR 120 KLD</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/mbbr.png') }}" alt="">
                                             <p>MBBR</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-9.webp') }}" alt="">
                                             <p></p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-10.webp') }}" alt="">
                                             <p></p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/stp-11.webp') }}" alt="">
                                             <p></p>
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
