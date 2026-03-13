@extends('frontend.layouts.app')

@section('title', 'ECOSBR')

@section('content')
<div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">ECOSBR (Eco Friendly Sequential Batch Reactor)</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Products</li>
                                <li class="breadcrumb-item active" aria-current="page">ECOSBR (Eco Friendly Sequential Batch Reactor)</li>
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
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/wat-2.webp') }}" alt="">
                                </figure>
                            </div>
                            <div class="member-about-content">
                                <div class="section-title mb-2">
                                    <h2 class="text-anime-style-3" data-cursor="-opaque">ECOSBR (Eco Friendly Sequential Batch Reactor)</h2>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">ECOSBR (ECO Friendly– Sequential Batch Reactor) is an advanced, fully automated sewage treatment solution developed by INTELLECT AQUA PVT LTD . It integrates cutting-edge German engineering with Indian innovation to provide efficient and sustainable wastewater treatment.
                                    </p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Sewage is a suspension of water and solid waste, transported through sewer for disposal or treatment. Sewage treatment keeps people healthy by preventing illness, pollution, and dangers from sewage pollutants.
                                    </p>
                                    <p class="wow fadeInUp" data-wow-delay="0.2s">Hence wastewater treatment is necessary. The operation of a Sewage Treatment Plant (STP) is comparable to that of a septic tank; however, mechanical components offer extra steps in the solids breakdown process that result in cleaner and more ecologically friendly effluents
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection