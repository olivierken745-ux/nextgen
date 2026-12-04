@extends("frontend.layout.master")
@section('title','Global NextGen Medical Sciences | Home')
@section("content")

{{-- Offer Popup Modal --}}
@if($offersettings && $offersettings->enable_popup=='1' && Cookie::get('popup') == '')
<div id="homemodal" class="modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-4 shadow-lg border-0 overflow-hidden">
            <button type="button" class="btn-close position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="modal-body p-0">
                <div class="row g-0 align-items-center">
                    <div class="col-lg-6">
                        <div class="position-relative" style="height: 400px; background: url('<?= URL::to('/'); ?>/images/offerpopup/{{$offersettings->image}}') center/cover no-repeat;"></div>
                    </div>
                    <div class="col-lg-6 p-3">
                        <div class="text-center">
                            <div class="mb-4">
                                <i data-feather="gift" class="feather-48 text-primary"></i>
                            </div>
                            <h3 class="fw-bold mb-3" style="color: {{ $offersettings->heading_color }};">{{$offersettings?$offersettings->heading:''}}</h3>
                            <h5 class="mb-4" style="color: {{ $offersettings->subheading_color }};">{{$offersettings?$offersettings->subheading:''}}</h5>
                            <p class="mb-4 text-muted" style="color: {{ $offersettings->description_text_color }};">{{$offersettings?$offersettings->description:''}}</p>
                            @if($offersettings->enable_button=='1' && $offersettings->button_text)
                                <a href="{{$offersettings?$offersettings->button_link:''}}" class="btn btn-lg btn-primary rounded-pill px-5 py-3 mb-4 w-100" style="background-color: {{ $offersettings->button_color }}; border-color: {{ $offersettings->button_color }}; color: {{ $offersettings->button_text_color }};">
                                    {{$offersettings?$offersettings->button_text:''}}
                                    <i data-feather="arrow-right" class="feather-18 ms-2"></i>
                                </a>
                            @endif
                            <div class="form-check d-flex justify-content-center align-items-center">
                                <input class="form-check-input offerpop_not_show me-2" type="checkbox" name="do_not_show_me" id="flexCheckDefault">
                                <label class="form-check-label text-muted small" for="flexCheckDefault">{{__("Don't show me this popup again!")}}</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- Hero Slider Section --}}
<section id="home" class="home-main-block position-relative overflow-hidden">
    <div class="container-fluid px-0">
        <div class="fade-home-slider">
            @foreach($sliders as $key => $slider)
                <div class="item position-relative">
                    <div class="home-image">
                        <img src="{{url('images/slider/'.$slider->image)}}" class="w-100" alt="{{$slider->heading}}" style="height: 70vh; object-fit: cover;">
                        <div class="slider-overlay"></div>
                    </div>
                    <div class="home-block position-absolute top-50 start-0 translate-middle-y ps-lg-5 ps-4 text-white z-2 w-100">
                        <div class="container">
                            <div class="row">
                                <div class="col-lg-7 col-md-9" data-aos="fade-right" data-aos-duration="1000">
                                    @if($slider->topheading)
                                        <h6 class="text-uppercase fw-bold mb-3 letter-spacing-2" style="color: {{ $slider->topheading ? '#fff' : 'transparent' }};">
                                            <i data-feather="zap" class="feather-18 me-2"></i>
                                            {{ $slider->topheading }}
                                        </h6>
                                    @endif
                                    <h1 class="home-title display-3 fw-bold mb-4 line-height-1-2" style="color:#fff;">
                                        {{ $slider->heading }}
                                    </h1>
                                    <p class="lead mb-4 fs-5" style="color: {{ $slider->short_description_color }};">
                                        {{ $slider->short_description }}
                                    </p>
                                    <div class="d-flex gap-3 mb-4 flex-wrap">
                                        <a href="{{url('shop')}}" class="btn btn-primary btn-lg rounded-pill px-5 py-3 shadow-lg">
                                            <i data-feather="shopping-bag" class="feather-18 me-2"></i>
                                            {{__('Shop Now')}}
                                        </a>
                                        <a href="{{url('contact-us')}}" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3">
                                            {{__('Learn More')}}
                                            <i data-feather="arrow-right" class="feather-18 ms-2"></i>
                                        </a>
                                    </div>
                                    @if($slider->call_support_status=='1')
                                        <div class="home-contact d-none align-items-center gap-3 bg-white bg-opacity-10 backdrop-blur p-4 rounded-4 d-inline-flex">
                                            <div class="contact-icon bg-white rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i data-feather="phone-call" class="feather-24" style="color: {{ $slider->call_icon_color }};"></i>
                                            </div>
                                            <div class="contact-dtl">
                                                <h6 class="mb-1 fw-bold" style="color: {{ $slider->call_title_color }};">{{ $slider->call_title }}</h6>
                                                <p class="mb-0 fs-5 fw-bold" style="color: {{ $slider->call_no_color }};">{{ $slider->call_no }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Features/Trust Badges Section --}}
@if(!empty($footer3_widget))
<section id="customer-support" class="customer-support-main-block py-5 bg-gradient-light">
    <div class="container">
        <div class="row g-4">
            @if($footer3_widget->shiping)
                <div class="col-lg-3 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="customer-support-block p-4 h-100 rounded-4 bg-white shadow-hover-lift transition-all border border-light">
                        <div class="d-flex align-items-center gap-4">
                            <div class="support-icon bg-primary-light rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i data-feather="truck" class="feather-32 text-primary"></i>
                            </div>
                            <div class="support-dtl">
                                <h5 class="mb-1 fw-bold text-dark">{{ $footer3_widget->shiping }}</h5>
                                <p class="text-muted small mb-0">{{__('On all orders')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($footer3_widget->mobile)
                <div class="col-lg-3 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="customer-support-block p-4 h-100 rounded-4 bg-white shadow-hover-lift transition-all border border-light">
                        <div class="d-flex align-items-center gap-4">
                            <div class="support-icon bg-success-light rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i data-feather="headphones" class="feather-32 text-success"></i>
                            </div>
                            <div class="support-dtl">
                                <h5 class="mb-1 fw-bold text-dark">{{ $footer3_widget->mobile }}</h5>
                                <p class="text-muted small mb-0">{{__('Dedicated support')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($footer3_widget->return)
                <div class="col-lg-3 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="customer-support-block p-4 h-100 rounded-4 bg-white shadow-hover-lift transition-all border border-light">
                        <div class="d-flex align-items-center gap-4">
                            <div class="support-icon bg-warning-light rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i data-feather="shield" class="feather-32 text-warning"></i>
                            </div>
                            <div class="support-dtl">
                                <h5 class="mb-1 fw-bold text-dark">{{ $footer3_widget->return }}</h5>
                                <p class="text-muted small mb-0">{{__('100% Secure')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if($footer3_widget->money)
                <div class="col-lg-3 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="customer-support-block p-4 h-100 rounded-4 bg-white shadow-hover-lift transition-all border border-light">
                        <div class="d-flex align-items-center gap-4">
                            <div class="support-icon bg-info-light rounded-circle p-3 d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                <i data-feather="dollar-sign" class="feather-32 text-info"></i>
                            </div>
                            <div class="support-dtl">
                                <h5 class="mb-1 fw-bold text-dark">{{ $footer3_widget->money }}</h5>
                                <p class="text-muted small mb-0">{{__('Money back')}}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Top Categories Section --}}
@if(count($featured_category))
<section id="categories" class="categories-main-block py-6 bg-white">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary-light text-primary rounded-pill px-3 py-2 mb-3">
                <i data-feather="grid" class="feather-16 me-2"></i>
                {{__('Explore')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3">{{__('Top Categories')}}</h2>
            <p class="text-muted fs-6">{{__('Browse our most popular medical equipment categories')}}</p>
        </div>
        <div class="row g-4">
            @foreach($featured_category as $key => $featured_cat)
                <div class="col-lg-3 col-md-6 col-sm-6" data-aos="zoom-in" data-aos-delay="{{$key * 100}}">
                    <div class="categories-block position-relative rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all bg-white">
                        <a href="javascript:" onclick="changeCategory({{$featured_cat->id}},'main')" class="d-block">
                            <div class="cat-image-wrapper position-relative overflow-hidden">
                                @if($featured_cat->image != '' && file_exists(public_path() . '/images/category/' . $featured_cat->image))
                                    <img src="{{ url('images/category/'.$featured_cat->image) }}" class="w-100 category-image" style="height: 280px; object-fit: cover;" alt="{{__($featured_cat->title)}}">
                                @else
                                    <img class="w-100 category-image" style="height: 280px; object-fit: cover;" src="{{url('images/no-image.png')}}" alt="No Image" />
                                @endif
                                <div class="category-overlay position-absolute top-0 start-0 w-100 h-100"></div>
                            </div>
                            <div class="cat-dtl position-absolute bottom-0 start-0 end-0 bg-gradient-overlay p-4">
                                <h4 class="cat-title mb-3 text-white fw-bold">{{__($featured_cat->title)}}</h4>
                                <div class="btn btn-white btn-sm rounded-pill px-4 py-2">
                                    {{__('Shop Now')}}
                                    <i data-feather="arrow-right" class="feather-16 ms-2"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Featured Products Section --}}
@if(count($featured_products))
<section id="featured-product" class="featured-product-main-block py-6 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-warning-light text-warning rounded-pill px-3 py-2 mb-3">
                <i data-feather="star" class="feather-16 me-2"></i>
                {{__('Best Sellers')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3">{{__('Featured Products')}}</h2>
            <p class="text-muted fs-6">{{__('Discover our handpicked selection of premium medical equipment')}}</p>
        </div>
        <div class="row g-4">
            @if(count($featured_products))
                {{-- Main Featured Product --}}
                <div class="col-lg-3 col-md-6 d-none" data-aos="fade-right">
                    <div class="featured-main-block rounded-4 overflow-hidden shadow-lg hover-lift transition-all bg-white h-100">
                        <div class="position-relative">
                            <a href="{{ route('show.product',['id' => $featured_products[0]->id, 'slug' => $featured_products[0]->slug]) }}">
                                @if($featured_products[0]->thumbnail != '' && file_exists(public_path().'/images/simple_products/'.$featured_products[0]->thumbnail))
                                    <img src="{{ url('images/simple_products/'.$featured_products[0]->thumbnail) }}" class="w-100" style="height: 200px; object-fit: cover;" alt="{{__($featured_products[0]->product_name)}}">
                                @else
                                    <img class="w-100" style="height: 200px; object-fit: cover;" src="{{url('images/no-image.png')}}" alt="No Image" />
                                @endif
                            </a>
                            @if($featured_products[0]->offer_price != 0)
                                <?php
                                    $offamount = round((($featured_products[0]->price - $featured_products[0]->offer_price) / $featured_products[0]->price) * 100);
                                ?>
                                <span class="position-absolute top-0 start-0 badge bg-danger text-white fw-bold m-3 px-3 py-2 rounded-pill fs-6">
                                    <i data-feather="percent" class="feather-14 me-1"></i>
                                    {{ $offamount }}% {{__("OFF")}}
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <div class="mb-3">
                                <p class="text-muted small mb-2">{{__('By')}} <span class="text-primary fw-bold">{{__($featured_products[0]->store?$featured_products[0]->store->name:'Admin')}}</span></p>
                                <h5 class="featured-dtl-title mb-2">
                                    <a href="{{ route('show.product',['id' => $featured_products[0]->id, 'slug' => $featured_products[0]->slug]) }}" class="text-decoration-none text-dark hover-primary">
                                        {{__($featured_products[0]->product_name)}}
                                    </a>
                                </h5>
                                <?php
                                $review_t = 0;
                                $price_t = 0;
                                $value_t = 0;
                                $sub_total = 0;
                                $ratings_var = 0;
                                $count = count($featured_products[0]->reviews);
                                foreach ($featured_products[0]->reviews as $review) {
                                    $review_t = $review->qty * 5;
                                    $price_t = $review->price * 5;
                                    $value_t = $review->value * 5;
                                    $sub_total += $review_t + $price_t + $value_t;
                                }
                                $count = ($count * 3) * 5;
                                if ($count > 0) {
                                    $rat = $sub_total / $count;
                                    $ratings_var = ($rat * 100) / 5;
                                }
                                ?>
                                @if(isset($ratings_var))
                                    <div class="mb-3">
                                        <div class="star-ratings-sprite d-inline-block"><span style="width:<?php echo min(100, $ratings_var); ?>%;" class="star-ratings-sprite-rating"></span></div>
                                        <span class="text-muted small ms-2">({{count($featured_products[0]->reviews)}} {{__('reviews')}})</span>
                                    </div>
                                @endif
                            </div>
                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                                <div class="featured-price">
                                    <h3 class="mb-0 text-primary fw-bold">
                                        <i class="{{ session()->get('currency')?session()->get('currency')['value']:'' }}"></i>
                                        {{ $featured_products[0]->offer_price != 0 && $featured_products[0]->offer_price != '' ? price_format($featured_products[0]->offer_price) :  price_format($featured_products[0]->price)  }}
                                    </h3>
                                    @if($featured_products[0]->offer_price != 0)
                                        <small class="text-muted text-decoration-line-through">
                                            <i class="{{ session()->get('currency')?session()->get('currency')['value']:'' }}"></i>
                                            {{ price_format($featured_products[0]->price) }}
                                        </small>
                                    @endif
                                </div>
                                <form method="POST" action="{{ $featured_products[0]->type == 'ex_product' ? $featured_products[0]->external_product_link : route('add.cart.simple',['pro_id' => $featured_products[0]->id, 'price' => $featured_products[0]->price, 'offerprice' => $featured_products[0]->offer_price]) }}" class="addSimpleCardFrom{{$featured_products[0]->id}}">
                                    @csrf
                                    <input name="qty" type="hidden" value="{{ $featured_products[0]->min_order_qty }}" max="{{ $featured_products[0]->max_order_qty }}" class="qty-section">
                                    <button type="button" class="btn btn-primary rounded-pill px-4 py-3 add-cart-btn" onclick="addSimpleProCard({{$featured_products[0]->id}})">
                                        <i data-feather="shopping-cart" class="feather-18 me-2"></i>
                                        {{__('Add to Cart')}}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            {{-- Product Grid --}}
            <div class="col-lg-12">
                <div class="row g-4">
                    @foreach($featured_products as $key => $featured_pro)
                        
                            <div class="col-lg-3 col-md-6 col-sm-6 col-6" data-aos="fade-up" data-aos-delay="{{$key * 50}}">
                                <div class="product-card rounded-4 overflow-hidden shadow-sm hover-lift transition-all bg-white h-100 position-relative">
                                    <div class="product-image-wrapper position-relative overflow-hidden">
                                        <a href="{{ route('show.product',['id' => $featured_pro->id, 'slug' => $featured_pro->slug]) }}" class="d-block">
                                            @if($featured_pro->thumbnail != '' && file_exists(public_path().'/images/simple_products/'.$featured_pro->thumbnail))
                                                <img src="{{ url('images/simple_products/'.$featured_pro->thumbnail) }}" class="w-100 product-image" style="height: 220px; object-fit: cover;" alt="{{__($featured_pro->product_name)}}">
                                            @else
                                                <img class="w-100 product-image" style="height: 220px; object-fit: cover;" src="{{url('images/no-image.png')}}" alt="No Image" />
                                            @endif
                                        </a>
                                        <div class="product-actions position-absolute top-0 end-0 p-2 d-flex flex-column gap-2">
                                            <a href="{{ route('show.product',['id' => $featured_pro->id, 'slug' => $featured_pro->slug]) }}" class="btn btn-white btn-icon-sm rounded-circle shadow-sm" data-bs-toggle="tooltip" title="{{__('View')}}">
                                                <i data-feather="eye" class="feather-16"></i>
                                            </a>
                                            @auth
                                                @if($featured_pro->type != 'ex_product')
                                                    <a class="add_in_wish_simple btn btn-white btn-icon-sm rounded-circle shadow-sm {{ inwishlist($featured_pro->id) ? 'text-danger' : '' }}" data-proid="{{ $featured_pro->id }}" href="javascript:void(0)" data-bs-toggle="tooltip" title="{{__('Wishlist')}}">
                                                        <i data-feather="heart" class="feather-16"></i>
                                                    </a>
                                                @endif
                                            @endauth
                                            <a href="{{ route('compare.product',$featured_pro->id) }}" class="btn btn-white btn-icon-sm rounded-circle shadow-sm" data-bs-toggle="tooltip" title="{{__('Compare')}}">
                                                <i data-feather="anchor" class="feather-16"></i>
                                            </a>
                                        </div>
                                        @if($featured_pro->offer_price != 0)
                                            <?php
                                                $offamount = round((($featured_pro->price - $featured_pro->offer_price) / $featured_pro->price) * 100);
                                            ?>
                                            <span class="position-absolute top-0 start-0 badge bg-danger text-white fw-bold m-2 px-2 py-1 rounded-pill small">
                                                -{{ $offamount }}%
                                            </span>
                                        @endif
                                    </div>
                                    <div class="p-3">
                                        <p class="text-muted small mb-1">{{__($featured_pro->store?$featured_pro->store->name:'Admin')}}</p>
                                        <h6 class="product-title mb-2">
                                            <a href="{{ route('show.product',['id' => $featured_pro->id, 'slug' => $featured_pro->slug]) }}" class="text-decoration-none text-dark hover-primary line-clamp-2">
                                                {{__($featured_pro->product_name)}}
                                            </a>
                                        </h6>
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <div class="product-price">
                                                <h6 class="mb-0 text-primary fw-bold">
                                                    <i class="{{ session()->get('currency')?session()->get('currency')['value']:'' }}"></i>
                                                    {{ $featured_pro->offer_price != 0 && $featured_pro->offer_price != '' ? price_format($featured_pro->offer_price) :  price_format($featured_pro->price)  }}
                                                </h6>
                                            </div>
                                            <form method="POST" action="{{ $featured_pro->type == 'ex_product' ? $featured_pro->external_product_link : route('add.cart.simple',['pro_id' => $featured_pro->id, 'price' => $featured_pro->price, 'offerprice' => $featured_pro->offer_price]) }}" class="addSimpleCardFrom{{$featured_pro->id}} d-inline">
                                                @csrf
                                                <input name="qty" type="hidden" value="{{ $featured_pro->min_order_qty }}" class="qty-section">
                                                <button type="button" class="btn btn-primary btn-icon-sm rounded-circle shadow-sm" onclick="addSimpleProCard({{$featured_pro->id}})" data-bs-toggle="tooltip" title="{{__('Add To Cart')}}">
                                                    <i data-feather="shopping-cart" class="feather-16"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Flash Deals Section --}}
@if(count($deals) && $deals)
<section id="flash-deal" class="flash-deal-main-block py-6 position-relative overflow-hidden" style="background: linear-gradient(135deg, #2d2c68 0%, #4a48a0 100%);">
    <div class="container position-relative z-2">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-3">
                <i data-feather="zap" class="feather-16 me-2"></i>
                {{__('Limited Time')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3 text-white">{{__('Flash Deals')}}</h2>
            <p class="text-white-50 fs-6">{{__('Grab amazing deals before time runs out!')}}</p>
        </div>
        <div class="flash-deals-slider">
            @foreach($deals as $deal)
                <div class="item px-2">
                    <a href="{{ route('flashdeals.view',['id' => $deal->id, 'slug' => str_slug($deal->title,'-')]) }}" class="text-decoration-none">
                        <div class="flashdeal-card rounded-4 overflow-hidden shadow-lg position-relative" style="background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%); backdrop-filter: blur(10px);">
                            <div class="row g-0 align-items-center p-4">
                                <div class="col-7">
                                    <h4 class="text-white fw-bold mb-3">{{$deal->title}}</h4>
                                    <div class="btn btn-white rounded-pill px-4 py-2">
                                        {{__('Shop Now')}}
                                        <i data-feather="arrow-right" class="feather-16 ms-2"></i>
                                    </div>
                                </div>
                                <div class="col-5">
                                    @if($deal->background_image && file_exists(public_path('images/flashdeals/'.$deal->background_image)))
                                        <img src="{{ url('images/flashdeals/'.$deal->background_image) }}" class="img-fluid rounded-3" alt="{{$deal->title}}" style="max-height: 150px; object-fit: contain;">
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
    <div class="flash-bg-pattern position-absolute top-0 start-0 w-100 h-100 opacity-10"></div>
</section>
@endif

{{-- Promotional Banners Section --}}
@if(isset($three_layout_banners) && $three_layout_banners)
<section id="offer-one" class="offer-one-main-block py-6 bg-white d-none">
    <div class="container">
        <div class="row g-4">
            @if($three_layout_banners->image1 && file_exists(public_path() . '/images/layoutads/' . $three_layout_banners->image1))
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="promo-banner-card rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all position-relative h-100">
                        <a href="{{$three_layout_banners->url1?$three_layout_banners->url1:'javascript:'}}" class="d-block h-100">
                            <img src="{{ url('/images/layoutads/'.$three_layout_banners->image1) }}" class="w-100 h-100" style="min-height: 350px; object-fit: cover;" alt="{{$three_layout_banners->heading1}}">
                            <div class="promo-content position-absolute bottom-0 start-0 end-0 bg-gradient-overlay p-4">
                                <h4 class="text-white fw-bold mb-2">{{$three_layout_banners->heading1}}</h4>
                                <p class="text-white-75 mb-3">{{$three_layout_banners->sub_heading1}}</p>
                                <div class="btn btn-white rounded-pill px-4 py-2">
                                    {{__('Shop Now')}}
                                    <i data-feather="arrow-right" class="feather-16 ms-2"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif
            <div class="col-lg-8 col-md-6">
                <div class="row g-4 h-100">
                    @if($three_layout_banners->image2 && file_exists(public_path() . '/images/layoutads/' . $three_layout_banners->image2))
                        <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                            <div class="promo-banner-card rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all position-relative">
                                <a href="{{$three_layout_banners->url2?$three_layout_banners->url2:'javascript:'}}" class="d-block">
                                    <img src="{{ url('/images/layoutads/'.$three_layout_banners->image2) }}" class="w-100" style="height: 280px; object-fit: cover;" alt="{{$three_layout_banners->heading2}}">
                                    <div class="promo-content-horizontal position-absolute top-50 start-0 translate-middle-y ps-5">
                                        <h5 class="text-white fw-bold mb-2">{{$three_layout_banners->heading2}}</h5>
                                        <p class="text-white-75 mb-3">{{$three_layout_banners->sub_heading2}}</p>
                                        <div class="btn btn-white rounded-pill px-4 py-2">
                                            {{__('Shop Now')}}
                                            <i data-feather="arrow-right" class="feather-16 ms-2"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif
                    @if($three_layout_banners->image3 && file_exists(public_path() . '/images/layoutads/' . $three_layout_banners->image3))
                        <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                            <div class="promo-banner-card rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all position-relative">
                                <a href="{{$three_layout_banners->url3?$three_layout_banners->url3:'javascript:'}}" class="d-block">
                                    <img src="{{ url('/images/layoutads/'.$three_layout_banners->image3) }}" class="w-100" style="height: 280px; object-fit: cover;" alt="{{$three_layout_banners->heading3}}">
                                    <div class="promo-content-horizontal position-absolute top-50 start-0 translate-middle-y ps-5">
                                        <h5 class="text-white fw-bold mb-2">{{$three_layout_banners->heading3}}</h5>
                                        <p class="text-white-75 mb-3">{{$three_layout_banners->sub_heading3}}</p>
                                        <div class="btn btn-white rounded-pill px-4 py-2">
                                            {{__('Shop Now')}}
                                            <i data-feather="arrow-right" class="feather-16 ms-2"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Popular Items by Category Section --}}
@if(count($categories_tab))
<section id="popular-item" class="popular-item-main-block py-6 bg-light">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-success-light text-success rounded-pill px-3 py-2 mb-3">
                <i data-feather="trending-up" class="feather-16 me-2"></i>
                {{__('Trending')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3">{{ __('Popular Items') }}</h2>
            <p class="text-muted fs-6">{{__('Explore our most loved products by category')}}</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-3 col-md-4">
                <div class="nav flex-column nav-pills category-pills rounded-4 overflow-hidden shadow-sm bg-white p-2" id="v-pills-tab" role="tablist">
                    @foreach($categories_tab as $key => $cat)
                        <button class="nav-link category-pill-item {{ $key == 0 ? 'active' : '' }} px-4 py-3 d-flex align-items-center gap-3 rounded-3 mb-2"
                           id="{{ str_replace(' ', '-', $cat->title) }}-tab"
                           data-bs-toggle="pill"
                           data-bs-target="#{{ str_replace(' ', '-', $cat->title) }}"
                           type="button"
                           role="tab">
                            @if($cat->icon && file_exists(public_path('images/category/' . $cat->icon)))
                                <img src="{{ url('images/category/' . $cat->icon) }}" width="32" height="32" class="rounded" alt="{{ __($cat->title) }}">
                            @else
                                <div class="bg-primary-light rounded p-2">
                                    <i data-feather="package" class="feather-20 text-primary"></i>
                                </div>
                            @endif
                            <span class="fw-600">{{ __($cat->title) }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-9 col-md-8">
                <div class="tab-content" id="v-pills-tabContent">
                    @foreach($categories_tab as $key => $cat)
                        <div class="tab-pane fade {{ $key == 0 ? 'show active' : '' }}" id="{{ str_replace(' ', '-', $cat->title) }}" role="tabpanel">
                            <div class="row g-4">
                                @php
                                    $simpleProducts = $cat->simpleproducts()->where('status', 1)->take(12)->get();
                                @endphp
                                @if($simpleProducts->count() > 0)
                                    @foreach($simpleProducts as $product)
                                        <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6 col-6">
                                            <div class="product-card rounded-4 overflow-hidden shadow-sm hover-lift transition-all bg-white h-100 position-relative">
                                                <div class="product-image-wrapper position-relative overflow-hidden">
                                                    <a href="{{ route('show.product', ['id' => $product->id, 'slug' => $product->slug]) }}" class="d-block">
                                                        @if($product->thumbnail && file_exists(public_path('images/simple_products/' . $product->thumbnail)))
                                                            <img src="{{ url('images/simple_products/' . $product->thumbnail) }}" class="w-100 product-image" style="height: 220px; object-fit: cover;" alt="{{ $product->product_name }}">
                                                        @else
                                                            <img src="{{ url('images/no-image.png') }}" class="w-100 product-image" style="height: 220px; object-fit: cover;" alt="No Image">
                                                        @endif
                                                    </a>
                                                    <div class="product-actions position-absolute top-0 end-0 p-2 d-flex flex-column gap-2">
                                                        <a href="{{ route('show.product', ['id' => $product->id, 'slug' => $product->slug]) }}" class="btn btn-white btn-icon-sm rounded-circle shadow-sm">
                                                            <i data-feather="eye" class="feather-16"></i>
                                                        </a>
                                                        @auth
                                                            @if($product->type != 'ex_product')
                                                                <a class="add_in_wish_simple btn btn-white btn-icon-sm rounded-circle shadow-sm {{ inwishlist($product->id) ? 'text-danger' : '' }}" data-proid="{{ $product->id }}" href="javascript:void(0)">
                                                                    <i data-feather="heart" class="feather-16"></i>
                                                                </a>
                                                            @endif
                                                        @endauth
                                                    </div>
                                                    @if($product->offer_price > 0)
                                                        <?php
                                                            $offamount = round((($product->price - $product->offer_price) / $product->price) * 100);
                                                        ?>
                                                        <span class="position-absolute top-0 start-0 badge bg-danger text-white fw-bold m-2 px-2 py-1 rounded-pill small">
                                                            -{{ $offamount }}%
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="p-3">
                                                    <h6 class="product-title mb-2 line-clamp-2">
                                                        <a href="{{ route('show.product', ['id' => $product->id, 'slug' => $product->slug]) }}" class="text-decoration-none text-dark hover-primary">
                                                            {{ $product->product_name }}
                                                        </a>
                                                    </h6>
                                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                        <h6 class="mb-0 text-primary fw-bold">
                                                            <i class="{{ session()->get('currency')['value'] ?? '' }}"></i>
                                                            {{ $product->offer_price > 0 ? price_format($product->offer_price) : price_format($product->price) }}
                                                        </h6>
                                                        <form method="POST" action="{{ $product->type == 'ex_product' ? $product->external_product_link : route('add.cart.simple', ['pro_id' => $product->id, 'price' => $product->price, 'offerprice' => $product->offer_price]) }}" class="addSimpleCardFrom{{ $product->id }} d-inline">
                                                            @csrf
                                                            <input name="qty" type="hidden" value="{{ $product->min_order_qty ?? 1 }}" class="qty-section">
                                                            <button type="button" class="btn btn-primary btn-icon-sm rounded-circle shadow-sm" onclick="addSimpleProCard({{ $product->id }})">
                                                                <i data-feather="shopping-cart" class="feather-16"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="col-12">
                                        <div class="text-center py-5">
                                            <i data-feather="inbox" class="feather-64 text-muted mb-3"></i>
                                            <h5 class="text-muted">{{ __('No Products Available') }}</h5>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Featured Brands Section --}}
@if($brands_info && count($brands_info))
<section id="feature-brand" class="feature-brand-main-block py-6 bg-white">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-info-light text-info rounded-pill px-3 py-2 mb-3">
                <i data-feather="award" class="feather-16 me-2"></i>
                {{__('Trusted By')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3">{{__('Featured Brands')}}</h2>
            <p class="text-muted fs-6">{{__('Shop from the world\'s leading medical equipment brands')}}</p>
        </div>
        <div id="featured-brand-slider" class="owl-carousel owl-theme">
            @foreach($brands_info as $brand)
                <div class="item px-3">
                    <div class="brand-card rounded-4 overflow-hidden shadow-sm hover-lift transition-all bg-white p-4 text-center border border-light">
                        <a href="{{ route('brand.slug', ['slug' => \Illuminate\Support\Str::slug($brand->name)]) }}" class="d-block">
                            @if($brand->image != '' && file_exists(public_path().'/images/brands/'.$brand->image))
                                <img src="{{ url('/images/brands/'.$brand->image) }}" class="img-fluid mb-3" style="max-height: 80px; object-fit: contain; filter: grayscale(100%); transition: all 0.3s ease;" alt="{{__($brand->name)}}" onmouseover="this.style.filter='grayscale(0%)'" onmouseout="this.style.filter='grayscale(100%)'">
                            @else
                                <div class="bg-light rounded p-4 mb-3">
                                    <i data-feather="package" class="feather-48 text-muted"></i>
                                </div>
                            @endif
                            <h6 class="brand-title mb-0 fw-600">{{$brand->name}}</h6>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Two Banner Ads Section --}}
@if($two_adv_banners && isset($two_adv_banners))
<section id="offer-two" class="offer-two-main-block py-6 bg-light">
    <div class="container">
        <div class="row g-4">
            @if($two_adv_banners->image1 && file_exists(public_path() . '/images/layoutads/' . $two_adv_banners->image1))
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="large-promo-card rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all position-relative h-100">
                        <a href="{{$two_adv_banners->url1?$two_adv_banners->url1:'javascript:'}}" class="d-block h-100">
                            <img src="{{ url('/images/layoutads/'.$two_adv_banners->image1) }}" class="w-100 h-100" style="min-height: 400px; object-fit: cover;" alt="{{$two_adv_banners->heading1}}">
                            <div class="large-promo-content position-absolute bottom-0 start-0 p-5 text-white">
                                <h3 class="fw-bold mb-2">{{$two_adv_banners->heading1}}</h3>
                                <h5 class="opacity-90 mb-4">{{$two_adv_banners->sub_heading1}}</h5>
                                <div class="btn btn-white rounded-pill px-5 py-3">
                                    {{__('Explore Now')}}
                                    <i data-feather="arrow-right" class="feather-18 ms-2"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif
            @if($two_adv_banners->image2 && file_exists(public_path() . '/images/layoutads/' . $two_adv_banners->image2))
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="large-promo-card rounded-4 overflow-hidden shadow-sm hover-lift-scale transition-all position-relative h-100">
                        <a href="{{$two_adv_banners->url2?$two_adv_banners->url2:'javascript:'}}" class="d-block h-100">
                            <img src="{{ url('/images/layoutads/'.$two_adv_banners->image2) }}" class="w-100 h-100" style="min-height: 400px; object-fit: cover;" alt="{{$two_adv_banners->heading2}}">
                            <div class="large-promo-content position-absolute bottom-0 start-0 p-5 text-white">
                                <h3 class="fw-bold mb-2">{{$two_adv_banners->heading2}}</h3>
                                <h5 class="opacity-90 mb-4">{{$two_adv_banners->sub_heading2}}</h5>
                                <div class="btn btn-white rounded-pill px-5 py-3">
                                    {{__('Explore Now')}}
                                    <i data-feather="arrow-right" class="feather-18 ms-2"></i>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
@endif

{{-- Blog Section --}}
@if($blogs && count($blogs))
<section id="blog" class="blog-main-block py-6 bg-white">
    <div class="container">
        <div class="section-header text-center mb-5" data-aos="fade-up">
            <span class="badge bg-secondary-light text-secondary rounded-pill px-3 py-2 mb-3">
                <i data-feather="book-open" class="feather-16 me-2"></i>
                {{__('News & Updates')}}
            </span>
            <h2 class="section-title display-6 fw-bold mb-3">{{__('Latest Blog')}}</h2>
            <p class="text-muted fs-6">{{__('Stay updated with the latest news and insights from our blog')}}</p>
        </div>
        <div class="row g-4">
            @foreach($blogs as $key => $blog)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6" data-aos="fade-up" data-aos-delay="{{$key * 50}}">
                    <article class="blog-card rounded-4 overflow-hidden shadow-sm hover-lift transition-all bg-white h-100">
                        <a href="{{ route('front.blog.show',$blog->slug) }}" class="d-block">
                            @if($blog->image != '' && file_exists(public_path().'/images/blog/'.$blog->image))
                                <img src="{{ url('/images/blog/'.$blog->image) }}" class="w-100 blog-image" style="height: 220px; object-fit: cover;" alt="{{__($blog->heading)}}">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i data-feather="image" class="feather-48 text-muted"></i>
                                </div>
                            @endif
                        </a>
                        <div class="p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="blog-meta small text-muted">
                                    <i data-feather="calendar" class="feather-14 me-1"></i>
                                    {{date('M d, Y', strtotime($blog->created_at))}}
                                </div>
                                <div class="blog-read-time small text-primary">
                                    <i data-feather="clock" class="feather-14 me-1"></i>
                                    {{ read_time($blog->des) }}
                                </div>
                            </div>
                            <h5 class="blog-title mb-2 line-clamp-2">
                                <a href="{{ route('front.blog.show',$blog->slug) }}" class="text-decoration-none text-dark hover-primary">
                                    {{ $blog->heading }}
                                </a>
                            </h5>
                            <p class="text-muted small mb-3 line-clamp-3">{{ str_limit(strip_tags(html_entity_decode($blog->des)), $limit = 100, $end = '...') }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="blog-author small text-muted">
                                    <i data-feather="user" class="feather-14 me-1"></i>
                                    By {{$blog->user}}
                                </div>
                                <a href="{{ route('front.blog.show',$blog->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    {{__('Read More')}}
                                    <i data-feather="arrow-right" class="feather-14 ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Testimonial Section --}}
@if($genral && $genral->content && $genral->writer)
<section id="testimonial" class="testimonial-main-block py-6" style="background: linear-gradient(135deg, #2d2c68 0%, #5a59a3 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <div class="testimonial-content position-relative">
                    <div class="quote-icon mb-4">
                        <i data-feather="message-circle" class="feather-64 text-white opacity-25"></i>
                    </div>
                    <blockquote class="testimonial-text display-6 fw-light text-white mb-4 line-height-1-6">
                        {!!$genral->content!!}
                    </blockquote>
                    <footer class="testimonial-author">
                        <div class="author-name text-white fs-4 fw-600">― {{$genral->writer}}</div>
                    </footer>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Complete CSS Styling --}}
<style>
/* ========================================
   VARIABLES
======================================== */
:root {
    --primary: #2d2c68;
    --primary-light: #4a48a0;
    --primary-dark: #1a1940;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --secondary: #6c757d;
    --white: #ffffff;
    --light: #f8f9fa;
    --transition: all 0.3s ease;
    --shadow-sm: 0 2px 8px rgba(0,0,0,0.08);
    --shadow: 0 4px 16px rgba(0,0,0,0.12);
    --shadow-lg: 0 8px 32px rgba(0,0,0,0.16);
}

/* ========================================
   GLOBAL STYLES
======================================== */
body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    color: #212529;
}

.feather-14 { width: 14px; height: 14px; }
.feather-16 { width: 16px; height: 16px; }
.feather-18 { width: 18px; height: 18px; }
.feather-20 { width: 20px; height: 20px; }
.feather-24 { width: 24px; height: 24px; }
.feather-32 { width: 32px; height: 32px; }
.feather-48 { width: 48px; height: 48px; }
.feather-64 { width: 64px; height: 64px; }

/* ========================================
   UTILITIES
======================================== */
.py-6 {
    padding-top: 5rem !important;
    padding-bottom: 5rem !important;
}

.transition-all {
    transition: var(--transition);
}

.hover-lift {
    transform: translateY(0);
    transition: var(--transition);
}

.hover-lift:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg) !important;
}

.hover-lift-scale {
    transform: scale(1);
    transition: var(--transition);
}

.hover-lift-scale:hover {
    transform: scale(1.02);
    box-shadow: var(--shadow-lg) !important;
}

.shadow-hover-lift {
    box-shadow: var(--shadow-sm);
    transition: var(--transition);
}

.shadow-hover-lift:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-height-1-2 {
    line-height: 1.2;
}

.line-height-1-6 {
    line-height: 1.6;
}

.letter-spacing-2 {
    letter-spacing: 2px;
}

.fw-600 {
    font-weight: 600;
}

.z-2 {
    z-index: 2;
}

.z-3 {
    z-index: 3;
}

/* ========================================
   COLOR VARIANTS
======================================== */
.bg-primary-light {
    background-color: rgba(45, 44, 104, 0.1) !important;
}

.bg-success-light {
    background-color: rgba(40, 167, 69, 0.1) !important;
}

.bg-warning-light {
    background-color: rgba(255, 193, 7, 0.1) !important;
}

.bg-danger-light {
    background-color: rgba(220, 53, 69, 0.1) !important;
}

.bg-info-light {
    background-color: rgba(23, 162, 184, 0.1) !important;
}

.bg-secondary-light {
    background-color: rgba(108, 117, 125, 0.1) !important;
}

.bg-gradient-light {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}

.bg-gradient-overlay {
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0.4) 50%, transparent 100%);
}

.text-white-75 {
    color: rgba(255,255,255,0.75) !important;
}

.text-white-50 {
    color: rgba(255,255,255,0.5) !important;
}

.hover-primary:hover {
    color: var(--primary) !important;
}

/* ========================================
   BUTTONS
======================================== */
.btn {
    font-weight: 600;
    transition: var(--transition);
    border-radius: 0.5rem;
}

.btn-primary {
    background-color: var(--primary);
    border-color: var(--primary);
}

.btn-primary:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
    transform: translateY(-2px);
}

.btn-outline-primary {
    color: var(--primary);
    border-color: var(--primary);
}

.btn-outline-primary:hover {
    background-color: var(--primary);
    border-color: var(--primary);
    color: white;
}

.btn-white {
    background: white;
    border: 1px solid #eee;
    color: var(--primary);
}

.btn-white:hover {
    background: var(--primary);
    color: white;
}

.btn-icon-sm {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.btn-lg {
    padding: 0.875rem 2rem;
    font-size: 1rem;
}

/* ========================================
   SECTION HEADER
======================================== */
.section-header .badge {
    font-weight: 600;
    font-size: 0.875rem;
    padding: 0.5rem 1.25rem;
}

.section-title {
    font-weight: 700;
    color: var(--primary);
}

/* ========================================
   HOME SLIDER
======================================== */
.home-main-block {
    position: relative;
}

.slider-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to right, rgba(45 44 104) 0%, rgba(0,0,0,0.3) 50%, transparent 100%);
}

.home-block {
    pointer-events: none;
}

.home-block * {
    pointer-events: auto;
}

.backdrop-blur {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
}

/* ========================================
   PRODUCT CARDS
======================================== */
.product-card {
    background: white;
    border: 1px solid #f0f0f0;
}

.product-image-wrapper {
    position: relative;
    background: #f8f9fa;
}

.product-image {
    transition: var(--transition);
}

.product-card:hover .product-image {
    transform: scale(1.05);
}

.product-actions {
    opacity: 0;
    transition: var(--transition);
}

.product-card:hover .product-actions {
    opacity: 1;
}

.product-title a {
    transition: var(--transition);
}

.product-title a:hover {
    color: var(--primary) !important;
}

/* ========================================
   CATEGORY CARDS
======================================== */
.categories-block .category-image {
    transition: var(--transition);
}
.cat-dtl{
      transform: translate(-50%, -50%) !important;
    left: 50% !important;
    top: 50% !important;
    width: 200px !important;
}
.categories-block:hover .category-image {
    transform: scale(1.1);
}
.categories-block:hover .cat-dtl{
  opacity: 1 !important;
}
.category-overlay {
    background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);
}

/* ========================================
   CATEGORY PILLS
======================================== */
.category-pills {
    position: sticky;
    top: 100px;
}

.category-pill-item {
    border: none;
    background: transparent;
    color: #6c757d;
    text-align: left;
    font-weight: 500;
    transition: var(--transition);
}

.category-pill-item:hover {
    background: var(--light);
    color: var(--primary);
}

.category-pill-item.active {
    background: var(--primary);
    color: white;
}

/* ========================================
   FLASH DEALS
======================================== */
.flash-deal-main-block {
    position: relative;
}

.flash-bg-pattern {
    background-image: 
        radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(255,255,255,0.05) 0%, transparent 50%);
}

.flashdeal-card {
    border: 1px solid rgba(255,255,255,0.2);
}

/* ========================================
   PROMO BANNERS
======================================== */
.promo-banner-card {
    overflow: hidden;
}

.promo-banner-card img {
    transition: var(--transition);
}

.promo-banner-card:hover img {
    transform: scale(1.05);
}

/* ========================================
   BRAND CARDS
======================================== */
.brand-card {
    min-height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
}

/* ========================================
   BLOG CARDS
======================================== */
.blog-card {
    border: 1px solid #f0f0f0;
}

.blog-image {
    transition: var(--transition);
}

.blog-card:hover .blog-image {
    transform: scale(1.05);
}

.blog-meta, .blog-read-time, .blog-author {
    display: flex;
    align-items: center;
}

/* ========================================
   STAR RATINGS
======================================== */
.star-ratings-sprite {
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='16' viewBox='0 0 80 16'%3E%3Cpath fill='%23ddd' d='M8,0 L10.47,4.95 L16,5.73 L12,9.59 L12.94,15.09 L8,12.51 L3.06,15.09 L4,9.59 L0,5.73 L5.53,4.95 Z M24,0 L26.47,4.95 L32,5.73 L28,9.59 L28.94,15.09 L24,12.51 L19.06,15.09 L20,9.59 L16,5.73 L21.53,4.95 Z M40,0 L42.47,4.95 L48,5.73 L44,9.59 L44.94,15.09 L40,12.51 L35.06,15.09 L36,9.59 L32,5.73 L37.53,4.95 Z M56,0 L58.47,4.95 L64,5.73 L60,9.59 L60.94,15.09 L56,12.51 L51.06,15.09 L52,9.59 L48,5.73 L53.53,4.95 Z M72,0 L74.47,4.95 L80,5.73 L76,9.59 L76.94,15.09 L72,12.51 L67.06,15.09 L68,9.59 L64,5.73 L69.53,4.95 Z'/%3E%3C/svg%3E") repeat-x;
    height: 16px;
    width: 80px;
    position: relative;
    display: inline-block;
}

.star-ratings-sprite-rating {
    background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='16' viewBox='0 0 80 16'%3E%3Cpath fill='%23ffc107' d='M8,0 L10.47,4.95 L16,5.73 L12,9.59 L12.94,15.09 L8,12.51 L3.06,15.09 L4,9.59 L0,5.73 L5.53,4.95 Z M24,0 L26.47,4.95 L32,5.73 L28,9.59 L28.94,15.09 L24,12.51 L19.06,15.09 L20,9.59 L16,5.73 L21.53,4.95 Z M40,0 L42.47,4.95 L48,5.73 L44,9.59 L44.94,15.09 L40,12.51 L35.06,15.09 L36,9.59 L32,5.73 L37.53,4.95 Z M56,0 L58.47,4.95 L64,5.73 L60,9.59 L60.94,15.09 L56,12.51 L51.06,15.09 L52,9.59 L48,5.73 L53.53,4.95 Z M72,0 L74.47,4.95 L80,5.73 L76,9.59 L76.94,15.09 L72,12.51 L67.06,15.09 L68,9.59 L64,5.73 L69.53,4.95 Z'/%3E%3C/svg%3E") repeat-x;
    height: 16px;
    position: absolute;
    top: 0;
    left: 0;
    overflow: hidden;
}
.cat-image-wrapper{
  border-radius: 12px;
}

/* ========================================
   RESPONSIVE
======================================== */
@media (max-width: 991.98px) {
    .py-6 {
        padding-top: 3rem !important;
        padding-bottom: 3rem !important;
    }
    
    .section-title {
        font-size: 2rem !important;
    }
    
    .home-block {
        padding-left: 2rem !important;
    }
    
    .category-pills {
        position: relative;
        top: 0;
    }
}

@media (max-width: 767.98px) {
    .display-3 {
        font-size: 2rem !important;
    }
    
    .display-6 {
        font-size: 1.5rem !important;
    }
    
    .home-block {
        padding-left: 1rem !important;
    }
    
    .promo-content, .promo-content-horizontal {
        padding: 2rem !important;
    }
    
    .large-promo-content {
        padding: 2rem !important;
    }
}

/* ========================================
   ANIMATIONS
======================================== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeInRight {
    from {
        opacity: 0;
        transform: translateX(-30px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

[data-aos] {
    opacity: 0;
    transition-property: opacity, transform;
}

[data-aos].aos-animate {
    opacity: 1;
}

[data-aos="fade-up"] {
    animation: fadeInUp 0.8s ease-out;
}

[data-aos="fade-right"] {
    animation: fadeInRight 0.8s ease-out;
}
</style>
@endsection

@section('script')
<script src="https://unpkg.com/aos@next/dist/aos.js"></script>
<link href="https://unpkg.com/aos@next/dist/aos.css" rel="stylesheet">

<script>
$(document).ready(function () {
    // Initialize AOS (Animate On Scroll)
    AOS.init({
        duration: 800,
        once: true,
        offset: 50
    });
    
    // Initialize Feather Icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    
    // Show category list
    $('.categorylist').show();

    // Initialize Home Slider
    if ($('.fade-home-slider').length) {
        $('.fade-home-slider').slick({
            dots: true,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 5000,
            fade: true,
            infinite: true,
            prevArrow: '<button type="button" class="slick-prev"><i data-feather="chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i data-feather="chevron-right"></i></button>',
            responsive: [
                {
                    breakpoint: 768,
                    settings: {
                        arrows: false
                    }
                }
            ]
        });
        
        // Reinitialize feather icons after slider loads
        $('.fade-home-slider').on('afterChange', function(){
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    }

    // Initialize Flash Deals Slider
    if ($('.flash-deals-slider').length) {
        $('.flash-deals-slider').slick({
            dots: false,
            arrows: true,
            autoplay: true,
            autoplaySpeed: 4000,
            infinite: true,
            slidesToShow: 3,
            slidesToScroll: 1,
            prevArrow: '<button type="button" class="slick-prev"><i data-feather="chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i data-feather="chevron-right"></i></button>',
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        arrows: false
                    }
                }
            ]
        });
        
        $('.flash-deals-slider').on('afterChange', function(){
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        });
    }

    // Initialize Featured Brand Slider
    if ($('#featured-brand-slider').length) {
        $('#featured-brand-slider').owlCarousel({
            loop: true,
            margin: 24,
            nav: true,
            dots: false,
            navText: ['<i data-feather="chevron-left"></i>', '<i data-feather="chevron-right"></i>'],
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsive: {
                0: { items: 2 },
                576: { items: 3 },
                768: { items: 4 },
                992: { items: 5 },
                1200: { items: 6 }
            },
            onInitialized: function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            },
            onChanged: function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        });
    }

    // Initialize Clients Slider
    if ($('#clients-slider').length) {
        $('#clients-slider').owlCarousel({
            loop: true,
            margin: 24,
            nav: false,
            dots: true,
            autoplay: true,
            autoplayTimeout: 3000,
            autoplayHoverPause: true,
            responsive: {
                0: { items: 2 },
                576: { items: 3 },
                768: { items: 4 },
                992: { items: 5 },
                1200: { items: 6 }
            }
        });
    }

    // Bootstrap Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Show modal after page load
    @if($offersettings && $offersettings->enable_popup=='1' && Cookie::get('popup') == '')
        setTimeout(function() {
            $('#homemodal').modal('show');
        }, 2000);
    @endif
});

// Offer popup checkbox
$('.offerpop_not_show').on('change', function(){
    var opt = $(this).is(":checked") ? 1 : 0;
    $.ajax({
        type: 'GET',
        url: '{{ route("offer.pop.not.show") }}',
        data: {opt: opt},
        dataType: 'json',
        success: function(response){
            console.log('Popup preference saved');
        }
    });
});

// Smooth scroll for anchor links
$('a[href^="#"]').on('click', function(e) {
    var target = $(this.getAttribute('href'));
    if(target.length) {
        e.preventDefault();
        $('html, body').stop().animate({
            scrollTop: target.offset().top - 100
        }, 1000);
    }
});

// Reinitialize feather icons periodically
setInterval(function() {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}, 1000);
</script>
@endsection