   @extends('frontend.layouts.app')
   @section('title', 'Gallery')
   @section('content')
       <div class="page-header parallaxie">
           <div class="container">
               <div class="row">
                   <div class="col-lg-12">
                       <div class="page-header-box">
                           <h1 class="text-anime-style-3" data-cursor="-opaque">Gallery</h1>
                           <nav class="wow fadeInUp">
                               <ol class="breadcrumb">
                                   <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                   <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                               </ol>
                           </nav>
                       </div>
                   </div>
               </div>
           </div>
       </div>

       <div class="page-gallery">
           <div class="container">
               <div class="row gallery-items page-gallery-box">
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-1.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-1.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-5.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-5.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-6.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-6.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/firewater.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/firewater.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/technical-system.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/technical-system.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/softener.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/softener.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/secret-water.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/secret-water.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/about-1.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/about-1.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/etp.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/etp.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-1.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-1.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-2.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-2.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
                   <div class="col-lg-4 col-6">
                       <div class="photo-gallery wow fadeInUp">
                           <a href="{{ asset('asset/images/new-images/gal-3.webp') }}" data-cursor-text="View">
                               <figure class="image-anime">
                                   <img src="{{ asset('asset/images/new-images/gal-3.webp') }}" alt="">
                               </figure>
                           </a>
                       </div>
                   </div>
               </div>
           </div>
       </div>
   @endsection
