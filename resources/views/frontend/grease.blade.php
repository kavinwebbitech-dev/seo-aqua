 @extends('frontend.layouts.app')

 @section('title', 'Grease Trap Chambers')

 @section('content')
     <div class="page-header parallaxie">
         <div class="container">
             <div class="row">
                 <div class="col-lg-12">
                     <div class="page-header-box">
                         <h1 class="text-anime-style-3" data-cursor="-opaque">Grease Trap Chambers</h1>
                         <nav class="wow fadeInUp">
                             <ol class="breadcrumb">
                                 <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                 <li class="breadcrumb-item" aria-current="page">Products</li>
                                 <li class="breadcrumb-item active" aria-current="page">Grease Trap Chambers</li>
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
                                     <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Grease Trap Chambers
                                     </h2>
                                     <h5 class="text-center">Essential for Efficient Wastewater Management </h5>
                                     <h5 class="mt-4">What is a Grease Trap Chamber?</h5>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">A grease trap chamber is a specialized
                                         system designed to capture grease, oil, and fats (FOG) from wastewater before it
                                         flows into the main drainage or sewer system. It is a critical component in
                                         kitchens, restaurants, and other facilities where greasy waste is generated.
                                     </p>
                                     <h5 class="mt-4">Why Do You Need a Grease Trap Chamber?</h5>
                                     <p class="wow fadeInUp" data-wow-delay="0.2s">Grease and oil can solidify in pipes,
                                         leading to blockages, foul odours, and costly plumbing repairs. A grease trap
                                         chamber prevents these issues, ensuring smooth wastewater flow and compliance with
                                         environmental regulations.
                                     </p>
                                     <h5 class="mt-4">How Does a Grease Trap Chamber Work?</h5>
                                     <section class="process-section">
                                         <div class="process-box">
                                             <div class="process-item">
                                                 <div class="icon">01</div>
                                                 <div class="content">
                                                     <h5>Separation</h5>
                                                     <p>Wastewater enters the chamber, where it slows down, allowing FOG to
                                                         rise while heavier particles settle.</p>
                                                 </div>
                                             </div>

                                             <div class="process-item">
                                                 <div class="icon">02</div>
                                                 <div class="content">
                                                     <h5>Collection</h5>
                                                     <p>Grease accumulates in the chamber, and only treated water flows out
                                                         into the sewer system.</p>
                                                 </div>
                                             </div>

                                             <div class="process-item">
                                                 <div class="icon">03</div>
                                                 <div class="content">
                                                     <h5>Maintenance</h5>
                                                     <p>Regular cleaning ensures efficient operation and prevents overflow
                                                         issues.</p>
                                                 </div>
                                             </div>
                                         </div>
                                     </section>
                                 </div>
                             </div>
                             <div class="team-single-image">
                                 <figure class="image-anime reveal">
                                     <img src="{{ asset('asset/images/new-images/greese-1.webp') }}" alt="">
                                 </figure>
                             </div>
                             <div class="member-about-content">
                                 <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                     <h4 class="mb-4">Benefits of Installing a Grease Trap Chamber </h4>
                                     <ul>
                                         <li>Prevents blockages and plumbing issues. </li>
                                         <li>Reduces foul odours from grease build-up.</li>
                                         <li>Complies with local wastewater management regulations. </li>
                                         <li>Protects the environment by preventing grease from entering water systems.
                                         </li>
                                         <li>Extends the lifespan of your drainage system. </li>
                                     </ul>
                                 </div>
                             </div>
                             <div class="member-about-content">
                                 <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                     <h4 class="mb-4">Our Grease Trap Chamber Solutions </h4>
                                     <ul>
                                         <li>Durable: Made with long-lasting materials to withstand heavy use. </li>
                                         <li>Reduces foul odours from grease build-up. </li>
                                         <li>Complies with local wastewater management regulations. </li>
                                         <li>Protects the environment by preventing grease from entering water systems.
                                         </li>
                                         <li>Extends the lifespan of your drainage system. </li>
                                     </ul>
                                 </div>
                             </div>
                             <div class="team-single-image">
                                 <figure class="image-anime reveal">
                                     <img src="{{ asset('asset/images/new-images/greese-2.webp') }}" alt="">
                                 </figure>
                             </div>
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 @endsection
