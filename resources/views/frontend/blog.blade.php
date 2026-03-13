@extends('frontend.layouts.app')
@section('title', 'Blog')
@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Blog</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Blog</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="our-blog">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Our Blogs</h3>
                        <h2 class="text-anime-style-3 mb-sm-2 mb-4" data-cursor="-opaque">Insights, innovations, and updates
                            from the world of water, energy, and engineering.</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                @foreach ($blogs as $blog)
                    <div class="col-lg-4 col-md-6">
                        <div class="post-item wow fadeInUp" data-wow-delay="0.2s">

                            <div class="post-featured-image">
                                <a href="{{ route('blog.detail', encrypt($blog->id)) }}" data-cursor-text="View">
                                    <figure class="image-anime">
                                        <img src="{{ asset($blog->image ?? 'asset/images/default-blog.webp') }}"
                                            alt="{{ $blog->title ?? 'Blog Image' }}">
                                    </figure>
                                </a>
                            </div>

                            <div class="post-item-body">
                                <div class="post-item-content">

                                    {{-- Blog Title --}}
                                    <h2 class="text-center">
                                        <a href="{{ route('blog.detail', encrypt($blog->id)) }}">
                                            {{ \Illuminate\Support\Str::limit($blog->title, 80) }}
                                        </a>
                                    </h2>

                                    {{-- Blog Date (Optional – remove if not needed) --}}
                                    <div class="d-flex align-items-center justify-content-between">
                                        <p class="post-date mb-2">
                                            <i class="far fa-calendar-alt"></i>
                                            {{ \Carbon\Carbon::parse($blog->created_at)->format('M d, Y') }}
                                        </p>
                                        <div class="post-item-btn">
                                            <a href="{{ route('blog.detail', encrypt($blog->id)) }}" class="readmore-btn">
                                                read more
                                            </a>
                                        </div>
                                    </div>
                                </div>


                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
