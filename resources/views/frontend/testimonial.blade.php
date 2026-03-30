@extends('frontend.layouts.app')

@section('title', 'Testimonial')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Testimonial</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item" aria-current="page">Publishes</li>
                                <li class="breadcrumb-item active" aria-current="page">Testimonial</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- 
    <section class="testimonial-page">
        <div class="container">

            <!-- Heading -->
            <div class="section-title mb-2 text-center">
                <P>Our Testimonials</P>
                <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">Trusted by Clients Across Water Treatment
                    Industries</h2>
                <p class="wow fadeInUp" data-wow-delay="0.2s">At Intellect Aqua, we take pride in delivering reliable and
                    efficient water treatment solutions.
                    Here’s what our clients say about our services and support.</p>
            </div>

            <!-- Testimonial Grid -->
            <div class="testimonial-grid">

                <!-- Card 1 -->
                <div class="testimonial-card">
                    <p>
                        "Intellect Aqua installed an MBBR sewage treatment plant for our apartment. The system works
                        flawlessly and maintenance is minimal."
                    </p>
                    <h4>Ramesh Kumar</h4>
                    <span>Apartment Association</span>
                </div>

                <!-- Card 2 -->
                <div class="testimonial-card">
                    <p>
                        "We approached Intellect Aqua for an industrial ETP solution. Their team delivered on time with
                        excellent quality and support."
                    </p>
                    <h4>Vigneshwaran S</h4>
                    <span>Manufacturing Unit</span>
                </div>

                <!-- Card 3 -->
                <div class="testimonial-card">
                    <p>
                        "Highly professional team. The RO plant they installed is performing efficiently and meets all our
                        water quality requirements."
                    </p>
                    <h4>Priya Sharma</h4>
                    <span>Hospital Administration</span>
                </div>

                <!-- Card 4 -->
                <div class="testimonial-card">
                    <p>
                        "Excellent service and quick response. Their AMC support ensures our plant runs without any
                        downtime."
                    </p>
                    <h4>Suresh Patel</h4>
                    <span>Commercial Complex</span>
                </div>

                <!-- Card 5 -->
                <div class="testimonial-card">
                    <p>
                        "The team provided a customized STP solution for our campus. The project was handled professionally
                        from start to finish."
                    </p>
                    <h4>Anita Nair</h4>
                    <span>Educational Institution</span>
                </div>

                <!-- Card 6 -->
                <div class="testimonial-card">
                    <p>
                        "Very satisfied with the quality and performance of the water treatment system. Highly recommend
                        Intellect Aqua."
                    </p>
                    <h4>Arun Prakash</h4>
                    <span>Factory Owner</span>
                </div>

            </div>

        </div>
    </section> --}}

    <section class="testimonial-page">
        <div class="container">

            <!-- Heading -->
            <div class="section-title mb-2 text-center">
                <P>Our Testimonials</P>
                <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">
                    Trusted by Clients Across Water Treatment Industries
                </h2>
                <p class="wow fadeInUp" data-wow-delay="0.2s">
                    At Intellect Aqua, we take pride in delivering reliable and
                    efficient water treatment solutions.
                    Here’s what our clients say about our services and support.
                </p>
            </div>

            <!-- Testimonial Grid -->
            <div class="testimonial-grid">

                @forelse($testimonials as $item)

                    <div class="testimonial-card">
                        <p>
                            "{{ $item->message }}"
                        </p>
                        <h4>{{ $item->name }}</h4>
                        <span>{{ $item->designation }}</span>
                    </div>

                @empty

                    <!-- Optional fallback -->
                    <div class="text-center w-100">
                        <p>No testimonials found.</p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>
@endsection
