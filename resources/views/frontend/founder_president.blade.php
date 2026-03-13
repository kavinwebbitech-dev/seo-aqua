@extends('frontend.layouts.app')

@section('title', 'Founder & President')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Founder & President</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Founder & President</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-approach">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="approach-content">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Guiding the Future of Aqua Tech</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Founder & President</h2>
                            <p class="wow text-justify fadeInUp" data-wow-delay="0.2s">Mr. Pandiyan Pitchaimuthuboopathi,
                                the Founder and President of Intellect Aqua Private Limited, is a visionary leader with
                                extensive experience in the water and wastewater treatment industry. With a strong
                                commitment to innovation, sustainability, and quality, he has played a key role in
                                establishing Intellect Aqua as a trusted name in delivering advanced water treatment
                                solutions across multiple sectors.</p>
                            
                        </div>
                        <div class="approach-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="contact.php" class="btn-default">contact us</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="approach-image">
                        <div class="approach-img-box-1">
                            <div class="approach-img-1">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/founder.webp') }}" alt="">
                                </figure>
                            </div>
                        </div>

                        <div class="approach-img-box-2">
                            <div class="approach-img-2">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset('asset/images/new-images/stp-tank.webp') }}" alt="">
                                </figure>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
