@extends("frontend.layout.master")
@section('title','Global NextGen Medical Sciences | About us')
@section("content")   

@php
  $visionMissionImg = url('images/blog/2149595847.jpg');
  $newsletterImg = url('images/blog/2149611193.jpg');
@endphp

<!-- Home Start -->
<section id="home" class="home-main-block">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb" class="breadcrumb-main-block">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{url('/')}}" title="Home">{{__('Home')}}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{__('About')}} {{__('Us')}}</li>
                    </ol>
                </nav>
                <div class="about-breadcrumb-block" style="background-image: url('{{ url('frontend/assets/images/about/about-bg.png') }}');">
                    <div class="overlay-bg"></div>
                    <div class="breadcrumb-nav">
                        <h3 class="breadcrumb-title">{{__('About')}} {{__('Us')}}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Home End -->

<!-- Strategy Start -->
<section id="strategy" class="strategy-main-block">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="strategy-title">Trusted medical diagnostics &amp; supplies for hospitals, labs and clinics</h4>
                <p>Global NextGen Medical Sciences supports healthcare providers across India with quality IVD products, rapid tests, analyzers and consumables — backed by reliable supply and dedicated support.</p>
            </div>
        </div>
    </div>
</section>
<!-- Strategy End -->

@if(!empty($footer3_widget ))
<!-- Customer Support Start -->
<section id="customer-support" class="customer-support-main-block">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="customer-support-block">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="support-img">
                                <img src="{{ url('frontend/assets/images/support/shipping icon.png') }}" class="img-fluid shipping-img" alt="">
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="support-dtl">
                                <h5 class="support-title">{{ $footer3_widget->shiping }}</h5>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="customer-support-block">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="support-img">
                                <img src="{{ url('frontend/assets/images/support/headset-solid.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="support-dtl">
                                <h5 class="support-title">{{ $footer3_widget->mobile }}</h5>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="customer-support-block">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="support-img">
                                <img src="{{ url('frontend/assets/images/support/security.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="support-dtl">
                                <h5 class="support-title">{{ $footer3_widget->return }}</h5>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6">
                <div class="customer-support-block">
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="support-img">
                                <img src="{{ url('frontend/assets/images/support/money.png') }}" class="img-fluid" alt="">
                            </div>
                        </div>
                        <div class="col-lg-9">
                            <div class="support-dtl">
                                <h5 class="support-title">{{ $footer3_widget->money }}</h5>
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Customer Support End -->
@endif

<!-- Mission Vision Start -->
<section id="mission-vission" class="mission-vission-main-block">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="mission-vission-img">
                    <img src="{{ $visionMissionImg }}" class="img-fluid" alt="Global NextGen Medical Sciences">
                    <div class="top"></div>
                    <div class="right"></div>
                    <div class="left"></div>
                    <div class="bottom"></div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6">
                <div class="mission-vission-dtl">
                    <div class="mission-block">
                        <h4 class="mission-vission-title">Our Mission</h4>
                        <p>To make reliable medical diagnostics and laboratory supplies accessible to hospitals, labs and clinics across India — with quality products, clear information and responsive support that healthcare teams can depend on.</p>
                    </div>
                    <div class="vission-block">
                        <h4 class="mission-vission-title">Our Vision</h4>
                        <p>To be a trusted partner in India's diagnostics supply chain, helping providers deliver faster, better patient care through dependable IVD solutions and a service-first approach.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Mission Vision End -->

<!-- About Count Start -->
<section id="about-count" class="about-count-main-block">
    <div class="container">
    <div class="row g-0">
        <div class="col-lg-4 col-md-4">
        <div class="about-count-block">
            <ul>
            <li class="js-num">500</li>
            <li>+</li>
            </ul>
            <p>Diagnostic Products</p>
        </div>
        </div>
        <div class="col-lg-4 col-md-4">
        <div class="about-count-block">
            <ul>
            <li class="js-num">100</li>
            <li>+</li>
            </ul>
            <p>Healthcare Partners</p>
        </div>
        </div>
        <div class="col-lg-4 col-md-4">
        <div class="about-count-block">
            <ul>
            <li class="js-num">25</li>
            <li>+</li>
            </ul>
            <p>States Served in India</p>
        </div>
        </div>
    </div>
    </div>
</section>
<!-- About Count End -->

{{-- Our Team (theme dummy) — hidden until real team photos/content are ready --}}

{{-- Our Clients — hidden as requested --}}

@php
$enable_newsletter_widget = App\Widgetsetting::where('name','newsletter')->first();
@endphp

@if($enable_newsletter_widget && ($enable_newsletter_widget->home == '1' || $enable_newsletter_widget->shop == '1'))
<!-- Newsletter Start -->
<section id="newsletter" class="newsletter-main-block">
    <div class="container">
    <div class="row g-0">
        <div class="col-lg-6">
        <div class="newsletter-block">
            <h1 class="newsletter-title">Stay updated with Global NextGen Medical Sciences</h1>
            <p>Get product updates, offers and diagnostics news delivered to your inbox.</p>
            <div class="newsletter-mail">
            <form method="post" action="{{url('newsletter')}}">
                @csrf
                <input type="email" name="email" id="email" placeholder="Your Email" class="form-control">
                <button class="btn" type="submit"><i data-feather="send"></i></button>
            </form>
            <label>
                <input type="checkbox" checked="checked" name="subscribe">I agree with the terms and conditions
            </label>
            </div>
        </div>
        </div>
        <div class="col-lg-6">
        <div class="newsletter-img">
            <img src="{{ $newsletterImg }}" class="img-fluid" alt="Global NextGen Medical Sciences">
        </div>
        </div>
    </div>
    </div>
</section>
<!-- Newsletter End -->
@endif

@endsection
