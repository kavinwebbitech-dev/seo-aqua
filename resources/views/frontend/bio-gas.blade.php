  @extends('frontend.layouts.app')

  @section('title', 'Bio Gas Plant')

  @section('content')

      <div class="page-header parallaxie">
          <div class="container">
              <div class="row">
                  <div class="col-lg-12">
                      <div class="page-header-box">
                          <h1 class="text-anime-style-3" data-cursor="-opaque">Bio Gas Plant </h1>
                          <nav class="wow fadeInUp">
                              <ol class="breadcrumb">
                                  <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                  <li class="breadcrumb-item" aria-current="page">Products</li>
                                  <li class="breadcrumb-item active" aria-current="page">Bio Gas Plant</li>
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
                                      <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Bio Gas Plant </h2>
                                      <p class="wow fadeInUp" data-wow-delay="0.2s">We are the leading bio gas plant
                                          manufacturer in coimbatore, chennai, Madurai, Tirupur, Kerala, Karnataka
                                          BIO GAS refers to a mixture of different gases produced by the breakdown of
                                          organic matter in the absence of oxygen.
                                      </p>
                                  </div>
                              </div>
                              <div class="team-single-image">
                                  <figure class="image-anime reveal">
                                      <img src="{{ asset('asset/images/new-images/demineralization-plant.webp') }}" alt="">
                                  </figure>
                              </div>
                              <div class="member-about-content">
                                  <div class="row">
                                      <div class="col-12">
                                          <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                              <h4 class="mb-4">Features</h4>
                                              <ul>
                                                  <li>Eco-Friendly</li>
                                                  <li>Reduces Soil and Water Pollution </li>
                                                  <li>Produces Organic Fertilizer</li>
                                                  <li>Low-Cost Technology</li>
                                                  <li>Best Alternative for Developing Areas</li>
                                              </ul>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              <div class="gallery-slider mt-4">
                                  <div class="swiper mySwiper">
                                      <div class="swiper-wrapper justify-content-center">
                                          <div class="swiper-slide">
                                              <img src="{{ asset('asset/images/new-images/biogas-plant-manufacturers-in-coimbatore.webp') }}"
                                                  alt="">
                                              <p>Bio Gas Plant</p>
                                          </div>
                                          <div class="swiper-slide">
                                              <img src="{{ asset('asset/images/new-images/Frp-Biogas-Plant-Manufacturer-in-coimbatore.webp') }}"
                                                  alt="">
                                              <p>Bio Gas Plant</p>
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
