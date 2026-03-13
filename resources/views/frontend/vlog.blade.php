@extends('frontend.layouts.app')

@section('title', 'Vlog')

@section('content')

    <div class="page-header parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-3" data-cursor="-opaque">Vlog</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Vlog</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-gallery">
        <div class="container">
            <div class="row gallery-items page-gallery-box">
                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/LIUrf9d2WXU"
                        title="STP PLANT REVAMPING" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>

                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/ViCdXhp_kIE"
                        title="RO 750 LPH with GPRS without manpower automatically operating the RO plant" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>

                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/6lJLRw1i8yQ"
                        title="Reverse Osmosis Plant =6000 LPH in Anrunachala Weavers" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>

                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/jlkCAKeT860"
                        title="Etp plant is running to get pure water from an oil polluted water" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>

                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/LQ9Pu55Ixpg"
                        title="Technology involved in waste water treatment" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>

                <div class="col-md-4 col-sm-6 col-12 mb-2">
                    <iframe width="100%" height="308" src="https://www.youtube.com/embed/U_5Scj-rnTA"
                        title="Intellect Aqua Private Ltd  All Staff Meeting Held At Office, Gandhipuram , Coimbatore"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
@endsection
