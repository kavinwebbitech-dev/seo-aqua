@extends('frontend.layouts.app')

@section('title', 'FAQs')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">FAQ's</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">FAQ's</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="our-faqs-gold">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-10 m-auto">
                    <div class="our-faq-section-gold">
                        <div class="faq-accordion-gold" id="accordion">


                            @foreach ($faqs as $index => $faq)
                                @php
                                    $headingId = 'heading' . $index;
                                    $collapseId = 'collapse' . $index;
                                @endphp

                                <div class="accordion-item wow fadeInUp">

                                    <h2 class="accordion-header" id="{{ $headingId }}">
                                        <button class="accordion-button {{ $index != 0 ? 'collapsed' : '' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#{{ $collapseId }}"
                                            aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                                            aria-controls="{{ $collapseId }}">

                                            {{ $index + 1 }}. {{ $faq->question ?? '' }}

                                        </button>
                                    </h2>

                                    <div id="{{ $collapseId }}"
                                        class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                        aria-labelledby="{{ $headingId }}" data-bs-parent="#accordion">

                                        <div class="accordion-body">
                                            {!! $faq->answer ?? '' !!}
                                        </div>

                                    </div>

                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
