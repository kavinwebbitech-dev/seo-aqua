 @extends('frontend.layouts.app')

 @section('title', 'Water Softener')

 @section('content')<div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Water Softener Manufacturer</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">Products</li>
                                 <li class="breadcrumb-item active" aria-current="page">Water Softener Manufacturer</li>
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
                                     <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Water Softener
                                         Manufacturer</h2>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">Water Softener Manufacturer
                                     </p>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">The process of softening hard water
                                         involves removing minerals like calcium and magnesium as well as some other metal
                                         contaminants. Typically, ion-exchange resins or lime softening are used to soften
                                         water.
                                     </p>
                                 </div>
                             </div>
                             <div class="team-single-image">
                                 <figure class="image-anime reveal">
                                     <img src="{{ asset('asset/images/new-images/wtp-20-kld-in-coimbatore.webp') }}" alt="">
                                 </figure>
                             </div>
                             <div class="member-about-content">
                                 <div class="row">
                                     <div class="col-md-6 col-12">
                                         <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                             <h4 class="mb-4">Regular Features</h4>
                                             <ul>
                                                 <li>Automatic Multiport Valve Used</li>
                                                 <li>Built in Self Cleaning</li>
                                                 <li>Superior Water Flow </li>
                                                 <li>Quality Assurance</li>
                                                 <li>Automatic Regenerate</li>
                                                 <li>Design Customized</li>
                                             </ul>
                                         </div>
                                     </div>
                                     <div class="col-md-6 col-12">
                                         <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                             <h4 class="mb-4">Compact Features</h4>
                                             <ul>
                                                 <li>Fully Automated</li>
                                                 <li>FRP Cabinet</li>
                                                 <li>Built in Self Cleaning</li>
                                                 <li>Easy Installation & Ready-Made Product</li>
                                                 <li>Factory in Built – 24 Hrs Tested</li>
                                             </ul>
                                         </div>
                                     </div>
                                 </div>
                             </div>
                             <div class="gallery-slider mt-4">
                                 <div class="swiper mySwiper">
                                     <div class="swiper-wrapper">
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/softener.webp') }}" alt="">
                                             <p>softener mini</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/softener-plant-50-kld-in-coimbatore.webp') }}"
                                                 alt="">
                                             <p>softener plant 50 KLD</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/wtp-20-kld-in-coimbatore.webp') }}" alt="">
                                             <p>WTP 20 KLD</p>
                                         </div>
                                         <div class="swiper-slide">
                                             <img src="{{ asset('asset/images/new-images/wtp-50-kld-in-coimbatore.webp') }}" alt="">
                                             <p>WTP 50 KLD</p>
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
