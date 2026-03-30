 @extends('frontend.layouts.app')

 @section('title', 'Paper Industry')

 @section('content')
     <div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Paper Industry</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">industries</li>
                                 <li class="breadcrumb-item active" aria-current="page">Paper Industry</li>
                             </ol>
                         </nav>
                     </div>
                 </div>
             </div>
         </div>
     </div>

     <div class="page-service-single">
         <div class="container">
             <div class="row">
                 <div class="col-lg-4">
                     <div class="page-single-sidebar">
                         <div class="page-category-list">
                             <h3>Discover our Industries</h3>
                             <ul class="industries-category">
                                 <li><a href="{{ route('agriculture') }}">Agriculture</a></li>
                                 <li><a href="{{ route('boiler-feed-water') }}">Boiler Feed Water Purification Process</a></li>
                                 <li><a href="{{ route('coir-industry') }}">Coir Industry</a></li>
                                 <li><a href="{{ route('environmental') }}">Environmental - Freshwater & Seawater Conservation</a></li>
                                 <li><a href="{{ route('food-beverage') }}">Food & Beverage</a></li>
                                 <li><a href="{{ route('hospital') }}">Hospital</a></li>
                                 <li><a href="{{ route('hotel-restaurent') }}">Hotel And Restaurants</a></li>
                                 <li><a href="{{ route('municipality') }}">Municipality & Govt Tenders</a></li>
                                 <li><a href="{{ route('power-energy') }}">Power & Energy</a></li>
                                 <li><a href="{{ route('spot-free') }}">Spot Free</a></li>
                                 <li><a href="{{ route('refinery') }}">Refinery</a></li>
                                 <li><a href="{{ route('automobile') }}">Automobile Industry</a></li>
                                 <li><a href="{{ route('pharma-food') }}">Pharma & Food Processing</a></li>
                                 <li><a href="{{ route('heavy-engineering') }}">Heavy Engineering Industry</a></li>
                                 <li class="active"><a href="{{ route('paper') }}">Paper Industry</a></li>
                                 <li><a href="{{ route('leather') }}">Leather Industry</a></li>
                                 <li><a href="{{ route('textile-industry') }}">Textile Industry</a></li>
                                 <li><a href="{{ route('institution') }}">Institution</a></li>
                                 <li><a href="{{ route('rice-mill') }}">Rice Mill</a></li>
                                 <li><a href="{{ route('turnkey') }}">Turnkey Projects</a></li>
                                 <li><a href="{{ route('distillery-waste') }}">Distillery Waste Water Treatment</a></li>
                                 <li><a href="{{ route('gold-factories') }}">Gold Factories</a></li>
                                 <li><a href="{{ route('dairy') }}">Dairy Industry</a></li>
                                 <li><a href="{{ route('construction-building') }}">Construction And Building Industry</a></li>
                                 <li><a href="{{ route('textile-industry') }}">Textile Industry</a></li>
                                 <li><a href="{{ route('institution') }}">Institution</a></li>
                             </ul>
                         </div>

                         <div class="page-cta-box sidebar-cta-box wow fadeInUp" data-wow-delay="0.2s">

                             <div class="page-cta-contact-item">
                                 <div class="icon-box">
                                     <img src="{{ asset('asset/images/icon-mail-white.svg') }}" alt="">
                                 </div>
                                 <div class="page-cta-contact-content">
                                     <p>Email Us: <a href="mailto:sales@intellectaqua.com">sales@intellectaqua.com</a></p>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>

                 <div class="col-lg-8">
                     <div class="service-single-content">
                         <div class="service-entry">
                             <div class="service-experience-box">
                                 <h2 class="text-anime-style-3">Paper Industry</h2>
                                 <p class="wow fadeInUp">One of the global sectors that uses the most water is the paper
                                     industry. Large volumes of water that may be tainted with chemicals, dyes, and other
                                     contaminants are used in the production process. In order to ensure that the water can
                                     be reused and to prevent environmental pollution, wastewater treatment is a crucial
                                     procedure in the paper business.
                                 </p>
                                 <p class="wow fadeInUp">In wastewater produced by the paper industry, suspended particles,
                                     chemical oxygen demand (COD), and biological oxygen demand (BOD) are the main
                                     contaminants. Several wastewater treatment techniques, including primary, biological,
                                     and tertiary treatments, can be used to get rid of these contaminants.
                                 </p>
                                 <p class="wow fadeInUp">Sedimentation and filtration are used in first treatment to remove
                                     physical contaminants and suspended particles. Microorganisms are used in the
                                     biological treatment process to eliminate COD, BOD, and dissolved organic waste. By
                                     eliminating any last traces of contaminants such heavy metals, nutrients, and residual
                                     particulates, tertiary treatment further cleanses the water.
                                 </p>
                                 <p class="wow fadeInUp">Reusing the treated wastewater in the manufacturing process lessens
                                     the amount of pollutants released into the environment and also lowers the amount of
                                     fresh water needed. In the paper sector, treating wastewater not only helps the
                                     environment but also saves money by using less water and producing less pollutants.
                                 </p>
                                 <div class="service-experience-image">
                                     <figure class="image-anime reveal">
                                         <img src="{{ asset('asset/images/new-images/paper-industry.webp') }}" alt="">
                                     </figure>
                                 </div>
                                 <div class="my-4 text-end">
                                     <a href="{{ route('contact') }}" class="btn-default btn-highlighted">Contact Now</a>
                                 </div>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
