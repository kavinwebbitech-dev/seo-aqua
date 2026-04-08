@extends('frontend.layouts.app')

@section('meta_title', $blog->meta_title ?? 'Home')
@section('meta_description', $blog->meta_description ?? '')
@section('meta_keyword', $blog->meta_keyword ?? '')

@section('content')
    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <span class="text-center" style="color: white">{{ \Carbon\Carbon::parse($blog->created_at)->format('M d-Y') }}</span>
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Blog</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="{{ route('blog') }}">Blog</a></li>
                                 <li class="breadcrumb-item active" aria-current="page">Blog-Details</li>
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

                                    {{-- Blog Title --}}
                                    <h2 class="text-anime-style-3 text-center" data-cursor="-opaque">
                                        {{ $blog->title ?? '' }}
                                    </h2>

                                    {{-- Optional Sub Title --}}
                                    <h4 class="mt-3">
                                        {{ $blog->sub_title ?? $blog->title }}
                                    </h4>

                                    {{-- Blog Description --}}
                                    <div class="wow fadeInUp" data-wow-delay="0.2s">
                                        {!! $blog->description ?? '' !!}
                                    </div>

                                </div>
                            </div>

                            {{-- Blog Image --}}
                            <div class="team-single-image">
                                <figure class="image-anime reveal">
                                    <img src="{{ asset($blog->image ?? 'asset/images/default-blog.webp') }}"
                                        alt="{{ $blog->title }}" class="img-fluid">
                                </figure>
                            </div>

                            {{-- Extra Content (Optional if available in DB) --}}
                            @if (!empty($blog->extra_content))
                                <div class="member-about-content">
                                    <div class="member-about-list wow fadeInUp" data-wow-delay="0.4s">
                                        {!! $blog->extra_content !!}
                                    </div>
                                </div>
                            @endif
                            @if ($blog->extra_content_2)
                                <div class="col-12">
                                    {!! $blog->extra_content_2 !!}
                                </div>
                            @endif
                            @if (!empty($blog->extra_content_list))
                                @php
                                    $listItems = is_array($blog->extra_content_list)
                                        ? $blog->extra_content_list
                                        : json_decode($blog->extra_content_list, true);
                                @endphp

                                @if (!empty($listItems))
                                    <ul class="creative-list">
                                        @foreach ($listItems as $key => $item)
                                            <li>
                                                <span class="step">
                                                    {{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endif
                            @if ($blog->extra_content_3)
                                <div class="mt-4">
                                    {!! $blog->extra_content_3 !!}
                                </div>
                            @endif

                            {{-- Tags (Optional) --}}
                            @if (!empty($blog->tags))
                                <div class="col-12 mt-4">
                                    <h4 class="text-center">
                                        Tags - {{ $blog->tags }}
                                    </h4>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
