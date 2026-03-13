 @extends('frontend.layouts.app')

 @section('title', 'Ultra Filtration')

 @section('content')
     <div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Ultra Filtration</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">Products</li>
                                 <li class="breadcrumb-item active" aria-current="page">Ultra Filtration</li>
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
                                     <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Ultra Filtration</h2>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">We are the driving ultra-filtration
                                         framework producer in Coimbatore, Chennai, Madurai, Tirupur, Kerala, Karnataka .
                                     </p>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">Ultra Filtration is filtration of
                                         arrangements or suspensions beneath weight through a semi porous film. The Film has
                                         pores that permit the dissolvable and little atoms to pass through and the bigger
                                         atoms are to be held.
                                     </p>
                                 </div>
                             </div>
                             <div class="team-single-image">
                                 <figure class="image-anime reveal">
                                     <img src="{{ asset('asset/images/new-images/ultra-filtration.webp') }}" alt="">
                                 </figure>
                             </div>
                             <div class="member-about-content">
                                 <div class="row">
                                     <div class="col-12">
                                         <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                             <h4 class="mb-4">Regular Features</h4>
                                             <ul>
                                                 <li>Hollow fiber construction for removal of particles, bacteria, colloidal
                                                     silica and reduced turbidity</li>
                                                 <li>PVDF Membrane resistant to oxidizing agents</li>
                                                 <li>Filtration from outside fiber to inside of fiber </li>
                                                 <li>Low Operating Cost </li>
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
 @endsection
