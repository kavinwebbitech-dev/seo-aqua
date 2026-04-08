@extends('frontend.layouts.app')

@section('title', 'Testimonial')

@section('content')
    <style>
        .testimonial-page {
            padding: 60px 0px;
            background: #f4f9fb;
            font-family: 'Poppins', sans-serif;
        }

        /* Grid */
        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 50px
        }


        /* Card */
        .testimonial-card {
            background: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: 0.3s;
            position: relative;
        }


        .testimonial-card:hover {
            transform: translateY(-5px);
        }


        /* Quote Icon */
        .testimonial-card::before {
            content: "“";
            font-size: 60px;
            color: #00a8b5;
            position: absolute;
            top: 10px;
            left: 15px;
            opacity: 0.2;
        }


        /* Text */
        .testimonial-card p {
            color: #444;
            margin-bottom: 20px;
            line-height: 1.6;
        }


        /* Name */
        .testimonial-card h4 {
            margin: 0;
            color: #0a2c3d;
            margin-bottom: 10px;
            font-size: 19px;
        }


        /* Role */
        .testimonial-card span {
            font-size: 14px;
            color: #888;
        }


        /* Responsive */
        @media (max-width: 992px) {
            .testimonial-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }


        @media (max-width: 600px) {
            .testimonial-grid {
                grid-template-columns: 1fr;
            }


            .section-header h1 {
                font-size: 26px;
            }
        }

        .section-title p {
            margin-top: 0px;
        }
    </style>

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



    <section class="testimonial-page">
        <div class="container">

            <!-- Heading -->
            <div class="section-title text-center">
                <P class="mb-3">Our Testimonials</P>
                <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">
                    Trusted by Clients Across Water Treatment Industries
                </h2>
                <p class="wow fadeInUp" data-wow-delay="0.2s">
                    At Intellect Aqua, we take pride in delivering reliable and
                    efficient water treatment solutions.
                    Here’s what our clients say about our services and support.
                </p>
            </div>

            {{-- <div class="d-flex justify-content-end mt-4">
                <button class="btn-default btn-highlighted" data-bs-toggle="modal" data-bs-target="#reviewModal">
                    Add Review
                </button>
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

            </div> --}}
            <div class="testimonial-grid">
                @foreach ($testimonials as $item)
                    <div class="testimonial-video">
                        {!! $item->video_iframe !!}
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <script src="https://elfsightcdn.com/platform.js" async></script>
    <div class="elfsight-app-75560a5a-e5d9-4fcb-b314-836cea5c12f8 mb-4" data-elfsight-app-lazy></div>
    <style>
        .testimonial-video iframe {
            width: 100%;
            height: 250px;
            border-radius: 10px;
        }

        .WidgetBackground__ContentContainer-sc * a[href*="elfsight.com"] {
            display: none !important;
        }

        a[href*="elfsight.com/google-reviews-widget"] {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
        }

        .eapps-widget-toolbar {
            display: none !important;
        }
    </style>

    <script>
        setInterval(() => {
            const el = document.querySelector('a[href*="elfsight.com/google-reviews-widget"]');
            if (el) el.style.display = 'none';
        }, 500);
    </script>
@endsection
