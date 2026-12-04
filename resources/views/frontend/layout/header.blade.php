    <?php 
    $genral = App\Genral::first(); 
    $banner = App\BannerSetting::first();
    ?>
    <input type="hidden" class="baseURl" value="{{url('/')}}">

    <!-- Promotional Top Banner -->
    <section class="promo-banner bg-gradient-primary text-white py-2">
    <div class="container">
        <div class="row align-items-center">
        <div class="col-12 text-center">
            @if($banner && isset($banner) && $banner->status=='1')
            <p class="mb-0 small">
                <i data-feather="gift" class="feather-14 me-2"></i>
                <strong>{{substr($banner->content,0,70)}}</strong>
            </p>
            @else
            <p class="mb-0 small">
                <i data-feather="gift" class="feather-14 me-2"></i>
                <strong>Get up to 25% cashback on first order:</strong> 
                <span class="text-warning fw-bold mx-2">GET25OFF</span>
                <a href="{{ url('shop') }}" class="text-white text-decoration-underline ms-2">SHOP NOW</a>
            </p>
            @endif
        </div>
        </div>
    </div>
    </section>

    <!-- Top Bar Start -->
    <section id="topbar" class="topbar-main-block bg-light py-2 border-bottom fullscreen-topbar-new">
    <div class="container">
        <div class="row align-items-center">
        <!-- Left Side: Contact Info -->
        <div class="col-lg-8 col-md-8 col-sm-12">
            <div class="d-flex flex-wrap align-items-center gap-3 gap-md-4">
            <span class="text-muted small d-none d-lg-inline-flex align-items-center gap-1">
                <i data-feather="check-circle" class="feather-14"></i>
                {{__('Welcome to Global NextGen Medical Sciences')}}
            </span>
            @if(!empty($genrals_settings->mobile))
                <a href="tel:{{ $genrals_settings->mobile }}" class="text-dark text-decoration-none small d-flex align-items-center gap-1 hover-primary transition">
                <i data-feather="phone" class="feather-14"></i>
                <span>{{ $genrals_settings->mobile }}</span>
                </a>
            @endif
            @if(!empty($genrals_settings->email))
                <a href="mailto:{{ $genrals_settings->email }}" class="text-dark text-decoration-none small d-flex align-items-center gap-1 hover-primary transition">
                <i data-feather="mail" class="feather-14"></i>
                <span>{{ $genrals_settings->email }}</span>
                </a>
            @endif
            <!-- <a href="{{ route('page.slug', 'about-us') }}" class="text-dark text-decoration-none small hover-primary transition d-none d-md-inline">{{__('About Us')}}</a>
            <a href="{{ route('contact.us') }}" class="text-dark text-decoration-none small hover-primary transition d-none d-md-inline">{{__('Contact')}}</a>
            <span class="text-success small d-none d-lg-inline-flex align-items-center gap-1">
                <i data-feather="check-circle" class="feather-14"></i>{{__('Safe Payment')}}
            </span>
            <span class="text-success small d-none d-lg-inline-flex align-items-center gap-1">
                <i data-feather="check-circle" class="feather-14"></i>{{__('Free Shipping')}}
            </span> -->
            </div>
        </div>

        <!-- Right Side: Language & Currency -->
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="d-flex align-items-center justify-content-end gap-3">
            <!-- Language Dropdown -->
            <div class="dropdown d-none">
                <button class="btn btn-sm btn-link text-dark text-decoration-none p-0 d-flex align-items-center gap-1 hover-primary transition" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i data-feather="globe" class="feather-14"></i>
                <span class="small">{{ Session::get('changed_language') ? strtoupper(Session::get('changed_language')) : 'EN' }}</span>
                <i data-feather="chevron-down" class="feather-12"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                @foreach($langauges as $lang)
                    <li><a class="dropdown-item small py-2" href="javascript:void(0)" onclick="changed_lng('{{ $lang->lang_code }}')">{{ $lang->name }}</a></li>
                @endforeach
                </ul>
            </div>

            <!-- Currency Dropdown -->
            @if(App\AutoDetectGeo::first()->enabel_multicurrency == '1')
                <div class="dropdown">
                <button class="btn btn-sm btn-link text-dark text-decoration-none p-0 d-flex align-items-center gap-1 hover-primary transition" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i data-feather="dollar-sign" class="feather-14"></i>
                    <span class="small">{{ Session::get('currency') ? Session::get('currency')['code'] : $defCurrency->currency->code }}</span>
                    <i data-feather="chevron-down" class="feather-12"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                    @if(App\AutoDetectGeo::first()->currency_by_country == 1)
                    @forelse($manualcurrency as $currency)
                        @if(isset($currency->currency))
                        <li><a class="dropdown-item small py-2" href="javascript:void(0)" onclick="val({{ $currency->currency->id }})">{{ $currency->currency->code }}</a></li>
                        @endif
                    @empty
                        <li><a class="dropdown-item small py-2" href="javascript:void(0)" onclick="val({{ $defCurrency->currency->id }})">{{ $defCurrency->currency->code }}</a></li>
                    @endforelse
                    @else
                    @foreach($multiCurrency as $currency)
                        <li><a class="dropdown-item small py-2" href="javascript:void(0)" onclick="val({{ $currency->currency->id }})">{{ $currency->currency->code }}</a></li>
                    @endforeach
                    @endif
                </ul>
                </div>
            @else
                <div class="dropdown d-none">
                <button class="btn btn-sm btn-link text-dark text-decoration-none p-0 d-flex align-items-center gap-1" type="button">
                    <i data-feather="dollar-sign" class="feather-14"></i>
                    <span class="small">{{ $defCurrency->currency->code }}</span>
                </button>
                </div>
            @endif
            </div>
        </div>
        </div>
    </div>
    </section>
    <!-- Top Bar End -->

    <!-- Main Header Start -->
    <header class="header-main-block bg-white py-3 border-bottom fullscreen-header">
    <div class="container">
        <div class="row align-items-center gx-4">
        <!-- Logo -->
        <div class="col-lg-2 col-md-3 col-6">
            <div class="logo">
            <a href="{{ url('/') }}" title="{{ $genral->title }}" class="d-inline-block logo-wrapper">
                <img src="{{url('images/genral/'.$front_logo)}}" class="img-fluid" alt="{{ $genral->title }}" style="max-height: 60px;">
            </a>
            </div>
        </div>

        <!-- Search Bar -->
        <div class="col-lg-7 col-md-6 col-12 order-3 order-md-2 mt-3 mt-md-0">
            <div class="topbar-search-product search-cat-box" id="search-xs">
            <form method="get" enctype="multipart/form-data" action="{{url('search/')}}" class="search-form" id="searchSubmit">
                <div class="input-group search-input-group">
                <select id="searchDropMenu" class="form-select category-select bg-light border-0" onchange="changeCategory(this.value,'main')" aria-label="Default select example" name="cat">
                    <option value="">{{__('All Categories')}}</option>
                    @foreach(App\Category::where('status','1')->orderBy('position')->get() as $key => $category)
                    <option value="{{ $category->id }}">{{ $category->title }}</option>
                    @endforeach
                </select>
                <input type="text" id="ipad_vsearch" class="form-control search-input border-0" name="keyword" placeholder="{{__('Search for products, brands & more...')}}">
                <button class="btn btn-primary search-btn px-4" type="submit">
                    <i data-feather="search" class="feather-18"></i>
                    <span class="d-none d-lg-inline ms-2">{{__('Search')}}</span>
                </button>
                <div id="course_data"></div>
                </div>
            </form>
            </div>
        </div>

        <!-- Need Help & Icons -->
        <div class="col-lg-3 col-md-3 col-6 order-2 order-md-3">
            <div class="topbar-product-icon d-flex align-items-center justify-content-end gap-3 gap-lg-4">
            <!-- Need Help -->
            @if(!Auth::check())
            @if(!empty($genrals_settings->mobile))
                <div class="d-none d-xl-block">
                <div class="text-muted small mb-0">{{__('Need Help?')}}</div>
                <a href="tel:{{ $genrals_settings->mobile }}" class="text-primary fw-bold text-decoration-none">
                    {{ $genrals_settings->mobile }}
                </a>
                </div>
            @endif
            @endif

            <!-- Wishlist -->
            @if(Auth::check())
                <a href="{{url('wishlist')}}" class="header-icon-link position-relative" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{__('Wishlist')}}">
                <i data-feather="heart" class="feather-24"></i>
                <span class="icon-badge wishlist_count">{{App\Wishlist::where('user_id',Auth::user()->id)->count()}}</span>
                </a>

                <!-- Compare -->
                <a href="{{url('comparisonlist')}}" class="header-icon-link d-none d-lg-flex" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{__('Compare')}}">
                <i data-feather="anchor" class="feather-24"></i>
                </a>
            @endif

            <!-- Cart -->
            <a href="{{url('cart')}}" class="header-icon-link position-relative" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{__('Cart')}}">
                <i data-feather="shopping-cart" class="feather-24"></i>
                <span class="icon-badge cart-badge cart_count">
                <?php
                    if(Auth::check()){
                    echo App\Cart::where('user_id', Auth::user()->id)->count();
                    } else {
                    echo Session::get('cart')?count([Session::get('cart')]):'0';
                    }
                ?>
                </span>
            </a>

            <!-- User Account -->
            <div class="dropdown user-dropdown">
                @if(Auth::check())
                <a class="header-icon-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" title="{{Auth::user()->name}}">
                    <i data-feather="user" class="feather-24"></i>
                    <div class="d-none d-xl-block text-start">
                    @if(Auth::check())
                    <div class="text-muted small">{{__('My')}}</div>
                    @else
                    <div class="text-muted small">{{__('Sign In')}}</div>
                    @endif
                    <div class="text-dark small fw-bold">{{__('Account')}}</div>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 user-dropdown-menu mt-2 account-menu">
                    <li class="dropdown-header px-3 py-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar bg-primary-subtle text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        @if(Auth::user()->image != '' && file_exists(public_path() . '/images/user/' . Auth::user()->image))
                            <img src="{{url('/images/user/'.Auth::user()->image)}}" class="img-fluid rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" alt="{{Auth::user()->name}}">
                        @else
                            <i data-feather="user" class="feather-20"></i>
                        @endif
                        </div>
                        <div>
                        <div class="fw-bold">{{ Auth::user()->name }}</div>
                        <small class="text-muted">{{ Auth::user()->email }}</small>
                        </div>
                    </div>
                    </li>
                    <li><hr class="dropdown-divider my-2"></li>
                    @if(Auth::user()->role_id == 'a')
                    <li><a class="dropdown-item py-2" href="{{route('admin.main')}}"><i data-feather="grid" class="feather-14 me-2"></i> {{ __('Admin Dashboard') }}</a></li>
                    @elseif(Auth::user()->role_id == 'v')
                    @if(isset(Auth::user()->store))
                        <li><a class="dropdown-item py-2" href="{{route('seller.dboard')}}"><i data-feather="grid" class="feather-14 me-2"></i> {{ __('Seller Dashboard') }}</a></li>
                    @endif
                    @endif
                    <li><a class="dropdown-item py-2" href="{{route('user.profile')}}"><i data-feather="user" class="feather-14 me-2"></i> {{ __('My Account') }}</a></li>
                    <li><a class="dropdown-item py-2" href="{{url('wishlist')}}"><i data-feather="heart" class="feather-14 me-2"></i> {{ __('My Wishlist') }}</a></li>
                    <li><a class="dropdown-item py-2" href="{{url('cart')}}"><i data-feather="shopping-bag" class="feather-14 me-2"></i> {{ __('My Orders') }}</a></li>
                    <li><hr class="dropdown-divider my-2"></li>
                    <li>
                    <a class="dropdown-item text-danger py-2" href="javascript:void(0)" onclick="logout()">
                        <i data-feather="log-out" class="feather-14 me-2"></i> {{ __('Logout') }}
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form display-none">
                        {{ csrf_field() }}
                    </form>
                    </li>
                </ul>
                @else
                <a href="javascript:void(0)" class="header-icon-link d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#loginModal">
                    <i data-feather="user" class="feather-24"></i>
                    <div class="d-none d-xl-block text-start">
                    <div class="text-muted small">{{__('Sign In')}}</div>
                    <div class="text-dark small fw-bold">{{__('Account')}}</div>
                    </div>
                </a>
                @endif
            </div>
            </div>
        </div>
        </div>
    </div>
    </header>
    <!-- Main Header End -->

    <!-- Navigation Bar with Categories Toggle - Desktop -->
    <nav class="navbar-main-block bg-white border-top sticky-top shadow-sm fullscreen-nav">
    <div class="container">
        <div class="row align-items-center">
        <!-- All Categories Toggle Button -->
        <div class="col-auto">
            <div class="categories-toggle-wrapper" id="categoriesToggleWrapper">
            <button class="btn categories-toggle-btn" type="button">
                <i data-feather="menu" class="feather-20 me-2"></i>
                <span class="fw-bold">{{__('All Categories')}}</span>
                <i data-feather="chevron-down" class="feather-16 ms-2"></i>
            </button>
            
            <div class="categories-mega-menu" id="categoriesMegaMenu">
    <div class="categories-menu-inner accordion-style">
        @foreach(App\Category::where('status','1')->orderBy('position')->get() as $cat)
            <details class="category-accordion">
                <summary class="category-parent-link">
                    @if($cat->icon && file_exists(public_path('images/category/'.$cat->icon)))
                        <img src="{{ url('images/category/'.$cat->icon) }}" width="24" height="24" class="category-icon" alt="{{ $cat->title }}">
                    @else
                        <i data-feather="folder" class="feather-18 category-icon"></i>
                    @endif
                    <span>{{ __($cat->title) }}</span>

                    @if(count($cat->subcategory))
                        <span class="toggle-symbol ms-auto"></span>
                    @endif
                </summary>

                @if(count($cat->subcategory))
                    <div class="subcategory-content">
                            @foreach($cat->subcategory->chunk(ceil($cat->subcategory->count() / 3)) as $subCatChunk)
                                <div class="subcategory-column">
                                    <ul class="list-unstyled mb-0">
                                        @foreach($subCatChunk as $subcat)
                                            <li class="mb-2">
                                                <a href="javascript:void(0)" onclick="changeCategory({{ $subcat->id }}, 'sub')" class="subcategory-link">
                                                    {{ __($subcat->title) }}
                                                </a>

                                                @if(count($subcat->childcategory))
                                                    <details class="child-accordion mt-1">
                                                        <summary class="child-summary">Show more</summary>
                                                        <ul class="childcategory-list list-unstyled ms-3 mt-1">
                                                            @foreach($subcat->childcategory as $childcat)
                                                                <li class="mb-1">
                                                                    <a href="javascript:void(0)" onclick="changeCategory({{ $childcat->id }}, 'child')" class="childcategory-link">
                                                                        {{ __($childcat->title) }}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </details>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                    </div>
                @endif
            </details>
        @endforeach
    </div>
</div>
            </div>
        </div>

        <!-- Main Navigation Menu -->
        <div class="col">
            <ul class="navbar-nav-list d-flex align-items-center gap-1 mb-0 list-unstyled">
            <li class="nav-item-custom">
                <a class="nav-link-custom {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                <i data-feather="home" class="feather-16 me-1"></i>
                {{__('HOME')}}
                </a>
            </li>
            <li class="nav-item-custom">
                <a class="nav-link-custom {{ request()->is('shop*') ? 'active' : '' }}" href="{{ url('/shop') }}">
                {{__('SHOP')}}
                </a>
            </li>
            <li class="nav-item-custom dropdown-hover">
                <a class="nav-link-custom" href="{{ url('/shop') }}">
                {{__('CATEGORIES')}}
                <i data-feather="chevron-down" class="feather-14 ms-1"></i>
                </a>
                <ul class="dropdown-menu-custom shadow-sm border-0">
                @foreach(App\Category::where('status','1')->orderBy('position')->take(8)->get() as $cat)
                    <li>
                    <a class="dropdown-item-custom" href="{{ url('/shop?category='.$cat->id) }}">
                        {{ __($cat->title) }}
                    </a>
                    </li>
                @endforeach
                </ul>
            </li>
            <li class="nav-item-custom">
                <a class="nav-link-custom {{ request()->is('about-us') ? 'active' : '' }}" href="{{ url('/about-us') }}">
                {{__('ABOUT')}}
                </a>
            </li>
            <li class="nav-item-custom">
                <a class="nav-link-custom {{ request()->is('contact-us') ? 'active' : '' }}" href="{{ url('/contact-us') }}">
                {{__('CONTACT')}}
                </a>
            </li>
            </ul>
        </div>

        <!-- Right Side: Shop CTA -->
        <div class="col-auto d-none d-xl-block">
            <a href="{{ url('/shop') }}" class="btn btn-link text-primary text-decoration-none fw-bold d-flex align-items-center gap-2">
            <i data-feather="award" class="feather-18"></i>
            {{__('Shop Products')}}
            </a>
        </div>
        </div>
    </div>
    </nav>
    <!-- Navigation Bar End -->

    <!-- Mobile/Tablet Header -->
    <section id="topbar" class="topbar-main-block smallscreen-topbar">
    <div class="container">
        <div class="row">
        <div class="col-4 col-md-1">
            <div class="hamburger-menu">
            <span onclick="openNav()" class="hamburger">&#9776;</span>
            <div id="mySidenav" class="sidenav">
                <div class="topbar-sidenav">
                <div class="row">
                    <div class="col-8">
                    <div class="logo">
                        <img src="{{url('images/genral/'.$front_logo)}}" class="img-fluid" alt="Logo">
                    </div>
                    </div>
                    <div class="col-4">
                    <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                    </div>
                </div>
                
                <div class="topbar-search-product mt-3 d-none">
                    <form method="get" action="{{url('search/')}}" class="search-form">
                    <div class="input-group">
                        <div class="form-group">
                        <input type="text" name="keyword" class="form-control" id="search" placeholder="{{__('Search for products...')}}">
                        <button type="submit" class="btn-search"><i data-feather="search"></i></button>
                        </div>
                    </div>
                    </form>
                </div>
                
                <ul class="nav nav-tabs mt-3" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="menu-tab" data-bs-toggle="tab" data-bs-target="#menu-tab-pane" type="button" role="tab">{{__('Menu')}}</button>
                    </li>
                    <li class="nav-item" role="presentation">
                    <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories-tab-pane" type="button" role="tab">{{__('Categories')}}</button>
                    </li>
                </ul>
                
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="menu-tab-pane" role="tabpanel">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}"><i data-feather="home"></i>{{__('Home')}}</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ url('/shop') }}"><i data-feather="shopping-bag"></i>{{__('Shop')}}</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link dropdown-toggle" href="{{ url('/shop') }}" data-bs-toggle="dropdown"><i data-feather="grid"></i>{{__('Categories')}}</a>
                        <ul class="dropdown-menu">
                            @foreach(App\Category::where('status','1')->orderBy('position')->take(10)->get() as $cat)
                            <li>
                                <a class="dropdown-item" href="{{ url('/shop?category='.$cat->id) }}">
                                {{ __($cat->title) }}
                                </a>
                            </li>
                            @endforeach
                        </ul>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about-us') }}"><i data-feather="info"></i>{{__('About')}}</a>
                        </li>
                        <li class="nav-item">
                        <a class="nav-link" href="{{ url('/contact-us') }}"><i data-feather="mail"></i>{{__('Contact')}}</a>
                        </li>
                        @if(Auth::check())
                        <li class="nav-item">
                            <a class="nav-link" href="{{url('comparisonlist')}}"><i data-feather="anchor"></i>{{__('Compare')}}</a>
                        </li>
                        @if(Auth::user()->role_id == 'a')
                            <li class="nav-item"><a class="nav-link" href="{{route('admin.main')}}"><i data-feather="globe"></i>{{ __('Admin Dashboard') }}</a></li>
                        @elseif(Auth::user()->role_id == 'v' && isset(Auth::user()->store))
                            <li class="nav-item"><a class="nav-link" href="{{route('seller.dboard')}}"><i data-feather="globe"></i>{{ __('Seller Dashboard') }}</a></li>
                        @endif
                        <li class="nav-item"><a class="nav-link" href="{{route('user.profile')}}"><i data-feather="user"></i>{{ __('My Account') }}</a></li>
                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0)" onclick="logout()"><i data-feather="log-out"></i>{{ __('Logout') }}</a>
                            <form action="{{ route('logout') }}" method="POST" class="logout-form display-none">{{ csrf_field() }}</form>
                        </li>
                        @else
                        <li class="nav-item">
                            <a class="nav-link" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i data-feather="log-in"></i> {{__('Login / Register')}}
                            </a>
                        </li>
                        @endif
                        <li class="nav-item dropdown lang-dropdown">
                        <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"><i data-feather="globe"></i>{{ Session::get('changed_language') ? strtoupper(Session::get('changed_language')) : 'EN' }}</a>
                        <ul class="dropdown-menu">
                            @foreach($langauges as $lang)
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="changed_lng('{{ $lang->lang_code }}')">{{ $lang->name }}</a></li>
                            @endforeach
                        </ul>
                        </li>
                        @if(App\AutoDetectGeo::first()->enabel_multicurrency == '1')
                        <li class="nav-item dropdown lang-dropdown">
                            <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">
                            <i data-feather="dollar-sign"></i>{{ Session::get('currency') ? Session::get('currency')['code'] : $defCurrency->currency->code }}
                            </a>
                            <ul class="dropdown-menu">
                            @if(App\AutoDetectGeo::first()->currency_by_country == 1)
                                @forelse($manualcurrency as $currency)
                                @if(isset($currency->currency))
                                    <li><a class="dropdown-item" href="javascript:void(0)" onclick="val({{ $currency->currency->id }})">{{ $currency->currency->code }}</a></li>
                                @endif
                                @empty
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="val({{ $defCurrency->currency->id }})">{{ $defCurrency->currency->code }}</a></li>
                                @endforelse
                            @else
                                @foreach($multiCurrency as $currency)
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="val({{ $currency->currency->id }})">{{ $currency->currency->code }}</a></li>
                                @endforeach
                            @endif
                            </ul>
                        </li>
                        @endif
                    </ul>
                    </div>
                    
                    <div class="tab-pane fade" id="categories-tab-pane" role="tabpanel">
                    <ul class="navbar-nav mobile-category-nav">
                            @foreach(App\Category::where('status','1')->orderBy('position')->get() as $cat)
                            <li class="nav-item mobile-cat-item {{ count($cat->subcategory) ? 'has-children' : '' }}">
                                <div class="mobile-cat-row d-flex align-items-center">
                                    <a class="dropdown-item mobile-cat-link flex-grow-1" href="javascript:void(0)" onclick="changeCategory({{$cat->id}},'main')">
                                        @if($cat->image && file_exists(public_path('images/category/'.$cat->image)))
                                            <img src="{{url('images/category/'.$cat->image)}}" class="img-fluid me-2" alt="{{ $cat->title }}" style="width: 24px; height: 24px; object-fit: cover;">
                                        @endif
                                        <span>{{ __($cat->title) }}</span>
                                    </a>
                                    @if(count($cat->subcategory))
                                        <button type="button" class="btn btn-link mobile-cat-toggle p-2" aria-expanded="false" aria-label="Toggle subcategories" onclick="toggleMobileCat(this, event)">
                                            <i data-feather="chevron-right" class="feather-16"></i>
                                        </button>
                                    @endif
                                </div>
                                @if(count($cat->subcategory))
                                <ul class="mobile-submenu list-unstyled">
                                    @foreach($cat->subcategory as $subcat)
                                    <li>
                                        <a class="dropdown-item" href="javascript:void(0)" onclick="changeCategory({{$subcat->id}},'sub')">{{ __($subcat->title) }}</a>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </li>
                            @endforeach
                    </ul>
                    </div>
                </div>
                </div>
            </div>
            </div>
        </div>
        <div class="col-4 col-md-5">
            <div class="logo text-center">
            <a href="{{ url('/') }}"><img src="{{url('images/genral/'.$front_logo)}}" class="img-fluid" alt="Logo" style="max-height: 40px;"></a>
            </div>
        </div>
        <div class="col-4 col-md-6">
            <div class="topbar-product-icon">
            <ul>
                @if(Auth::check())
                <li>
                    <a href="{{url('wishlist')}}" data-bs-toggle="tooltip" title="{{__('Wishlist')}}">
                    <i data-feather="heart"></i>
                    <span class="topbar-action-badge wishlist_count">{{App\Wishlist::where('user_id',Auth::user()->id)->count()}}</span>
                    </a>
                </li>
                @endif
                <li>
                <a href="{{url('cart')}}" data-bs-toggle="tooltip" title="{{__('Cart')}}">
                    <i data-feather="shopping-cart"></i>
                    <span class="topbar-action-badge cart_count">
                    <?php
                        if(Auth::check()){
                        echo App\Cart::where('user_id', Auth::user()->id)->count();
                        } else {
                        echo Session::get('cart')?count([Session::get('cart')]):'0';
                        }
                    ?>
                    </span>
                </a>
                </li>
                <li>
                <div class="dropdown">
                    <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i data-feather="user"></i>
                    </a>
                    @if(Auth::check())
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                        <div class="user-img">
                            @if(Auth::user()->image != '' && file_exists(public_path() . '/images/user/' . Auth::user()->image))
                            <img src="{{url('/images/user/'.Auth::user()->image)}}" class="img-fluid" alt="{{Auth::user()->name}}">
                            @else
                            <img src="{{Avatar::create(Auth::user()->name)->toBase64()}}" class="img-fluid" alt="{{Auth::user()->name}}">
                            @endif
                        </div>
                        <div class="user-dtl">
                            <h6 class="user-name">{{Auth::user()->name}}</h6>
                            <p><a href="mailto:{{Auth::user()->email}}">{{Auth::user()->email}}</a></p>
                        </div>
                        </li>
                    </ul>
                    @endif
                </div>
                </li>
            </ul>
            </div>
        </div>
        </div>
    </div>
    </section>

    <!-- Hidden Form for Category Filter -->
    <form action="{{route('filtershop')}}" method="Get" id="fillterform" class="d-none">
    <input type="hidden" name="category" id="categoryId">
    <input type="hidden" name="start" value="0.00">
    <input type="hidden" name="end" value="0.00">
    <input type="hidden" name="sid" id="subId">
    <input type="submit" class="form-control" value="Filter">
    </form>

    <!-- Complete CSS Styling -->
    <style>
    /* ========================================
    VARIABLES & GLOBAL STYLES
    ======================================== */
    :root {
    --primary-color: #2d2c68;
    --primary-light: #4a48a0;
    --primary-dark: #1a1940;
    --secondary-color: #17a2b8;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
    --light-bg: #f8f9fa;
    --white: #ffffff;
    --text-dark: #212529;
    --text-muted: #6c757d;
    --border-color: #dee2e6;
    --shadow-sm: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    --shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
    --transition: all 0.3s ease;
    }

    /* Hide elements by default */
    .display-none {
    display: none !important;
    }

    /* ========================================
    PROMOTIONAL BANNER
    ======================================== */
    .promo-banner {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    position: relative;
    z-index: 1;
    }

    .promo-banner a {
    transition: var(--transition);
    }

    .promo-banner a:hover {
    opacity: 0.8;
    }

    .bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
    }

    /* ========================================
    TOP BAR
    ======================================== */
    .topbar-main-block {
    font-size: 13px;
    }

    .hover-primary {
    transition: var(--transition);
    }

    .hover-primary:hover {
    color: var(--primary-color) !important;
    }

    .topbar-main-block .dropdown-menu {
    min-width: 150px;
    padding: 0.5rem;
    border-radius: 0.5rem;
    margin-top: 0.5rem;
    }

    .topbar-main-block .dropdown-item {
    border-radius: 0.375rem;
    transition: var(--transition);
    }

    .topbar-main-block .dropdown-item:hover {
    background-color: var(--light-bg);
    color: var(--primary-color);
    }

    /* ========================================
    MAIN HEADER
    ======================================== */
    .header-main-block {
    position: relative;
    z-index: 1040;
    }

    .logo-wrapper {
    transition: var(--transition);
    }

    .logo-wrapper:hover {
    opacity: 0.8;
    }

    /* Search Bar Styling */
    .search-form-wrapper,
    .topbar-search-product {
    width: 100%;
    }

    .search-input-group {
    border: 2px solid var(--border-color);
    border-radius: 50px;
    overflow: hidden;
    transition: var(--transition);
    background: var(--white);
    display: flex;
    align-items: center;
    }

    .search-input-group:focus-within {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(45, 44, 104, 0.15);
    }

    .search-input-group .category-select {
    max-width: 150px;
    font-size: 14px;
    color: var(--text-dark);
    font-weight: 500;
    cursor: pointer;
    padding: 0.75rem 1rem;
    border-right: 1px solid var(--border-color);
    }

    .search-input-group .category-select:focus {
    box-shadow: none;
    }

    .search-input-group .search-input {
    font-size: 14px;
    padding: 0.75rem 1.5rem;
    flex: 1;
    border: none;
    }

    .search-input-group .search-input:focus {
    box-shadow: none;
    outline: none;
    }

    .search-input-group .search-input::placeholder {
    color: var(--text-muted);
    }

    .search-input-group .search-btn {
    background: var(--primary-color);
    border: none;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: var(--transition);
    border-radius: 0 50px 50px 0;
    color: var(--white);
    }

    .search-input-group .search-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-1px);
    }

    /* Header Icons Styling */
    .topbar-product-icon ul {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    /* align-items: center; */
    /* gap: 1rem; */
    }
    .account-menu {
    position: absolute;
    left: -140px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: opacity 1s ease, transform 1s ease;
    }

    .user-dropdown:hover .account-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    }


    .header-icon-link {
    position: relative;
    color: var(--text-dark);
    text-decoration: none;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.5rem;
    }

    .header-icon-link:hover {
    color: var(--primary-color);
    transform: translateY(-2px);
    }

    .icon-badge,
    .topbar-action-badge {
    position: absolute;
    top: -8px;
    right: -8px;
    background: var(--danger-color);
    color: var(--white);
    font-size: 10px;
    font-weight: 700;
    padding: 2px 6px;
    border-radius: 50px;
    min-width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--white);
    }

    .cart-badge,
    .cart_count {
    background: var(--primary-color);
    }

    /* User Dropdown */
    .user-dropdown-menu {
    min-width: 280px;
    border-radius: 0.75rem;
    padding: 0.5rem;
    }

    .user-dropdown-menu .dropdown-header {
    background: var(--light-bg);
    border-radius: 0.5rem;
    padding: 1rem;
    margin-bottom: 0.5rem;
    }

    .user-dropdown-menu .dropdown-item {
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    transition: var(--transition);
    display: flex;
    align-items: center;
    }

    .user-dropdown-menu .dropdown-item:hover {
    background: var(--light-bg);
    color: var(--primary-color);
    transform: translateX(5px);
    }

    /* ========================================
    NAVIGATION BAR WITH CATEGORIES
    ======================================== */
    .navbar-main-block {
    position: sticky;
    top: 0;
    z-index: 1030;
    background: var(--white);
    padding: 0.75rem 0;
    }

    /* Categories Toggle Button */
    .categories-toggle-wrapper {
    position: relative;
    }

    .categories-toggle-btn {
    background: var(--primary-color);
    color: var(--white);
    border: none;
    padding: 0.75rem 1.5rem;
    border-radius: 0.5rem;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
    box-shadow: var(--shadow-sm);
    }

    .categories-toggle-btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow);
    color: var(--white);
    }
/* Accordion container */
.accordion-style .category-accordion {
    margin: 0;
    border-bottom: 1px solid #eee;
}

.accordion-style .category-accordion:last-child {
    border-bottom: none;
}

/* Summary / toggle row */
.category-accordion summary {
    list-style: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.9rem 1.2rem;
    border-radius: 0.5rem;
    transition: background 0.2s ease;
    user-select: none;
}

.category-accordion summary:hover {
    background: rgba(45, 44, 104, 0.06);
}

/* Hide default details marker */
.category-accordion summary::-webkit-details-marker {
    display: none;
}

/* + / − symbol only when there are subcategories */
.toggle-symbol {
    font-size: 1.1rem;
    font-weight: bold;
    color: #777;
    width: 1.2em;
    text-align: center;
}

.category-accordion[open] .toggle-symbol::before {
    content: "−";
}

.category-accordion:not([open]) .toggle-symbol::before {
    content: "+";
}

/* Content when expanded */
.subcategory-content {
    padding: 0.8rem 1.2rem 1.2rem 3rem; /* indented a bit for hierarchy */
    background: rgba(248, 249, 250, 0.5);
}

/* Subcategory links */
.subcategory-link {
    color: #444;
    text-decoration: none;
    font-size: 13.5px;
    display: block;
    padding: 0.4rem 0;
    transition: color 0.2s, padding-left 0.2s;
}

.subcategory-link:hover {
    color: var(--primary-color);
    padding-left: 0.6rem;
}

/* Child level accordion (if needed) */
.child-accordion summary {
    cursor: pointer;
    color: #666;
    font-size: 13px;
    padding: 0.4rem 0;
}

.child-accordion summary:hover {
    color: var(--primary-color);
}

.childcategory-list {
    padding-left: 1rem;
}

.childcategory-link {
    font-size: 12.5px;
    color: #555;
    padding: 0.3rem 0;
    display: block;
}

.childcategory-link:hover {
    color: var(--primary-color);
}
    /* Categories Mega Menu */
    .categories-mega-menu {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    width: 320px;
    background: var(--white);
    border-radius: 0.75rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    z-index: 1050;
    max-height: 600px;
    overflow: hidden !important;
    }

    .categories-toggle-wrapper:hover .categories-mega-menu {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    }

    .categories-menu-inner {
    padding: 0.5rem;
    }

    .category-menu-item {
    position: relative;
    }

    .category-parent-link {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.875rem 1rem;
    color: var(--text-dark);
    text-decoration: none;
    border-radius: 0.5rem;
    transition: var(--transition);
    font-size: 14px;
    font-weight: 500;
    }

    .category-parent-link:hover {
    background: var(--light-bg);
    color: var(--primary-color);
    transform: translateX(5px);
    }

    .category-icon {
    flex-shrink: 0;
    }

    /* Subcategory Menu (Right Side) */
    .subcategory-menu {
    position: absolute;
    left: 100%;
    top: 0;
    width: 600px;
    background: var(--white);
    border-radius: 0.75rem;
    box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    opacity: 0;
    visibility: hidden;
    transform: translateX(-10px);
    transition: all 0.3s ease;
    margin-left: 10px;
    max-height: 600px;
    overflow-y: auto;
    }

    .category-menu-item:hover .subcategory-menu {
    opacity: 1;
    visibility: visible;
    transform: translateX(0);
    }

    .subcategory-menu-inner {
    padding: 1.5rem;
    }

    .subcategory-title {
    font-size: 16px;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 2px solid var(--light-bg);
    }

    .subcategory-link {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 13px;
    transition: var(--transition);
    display: block;
    padding: 0.375rem 0;
    font-weight: 500;
    }

    .subcategory-link:hover {
    color: var(--primary-color);
    padding-left: 0.5rem;
    }

    .childcategory-list {
    margin-top: 0.5rem;
    }

    .childcategory-link {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 12px;
    transition: var(--transition);
    display: block;
    padding: 0.25rem 0;
    }

    .childcategory-link:hover {
    color: var(--primary-color);
    padding-left: 0.5rem;
    }

    /* Main Navigation Links */
    .navbar-nav-list {
    display: flex;
    gap: 0.25rem;
    margin: 0;
    padding: 0;
    }

    .nav-item-custom {
    list-style: none;
    position: relative;
    }

    .nav-link-custom {
    display: flex;
    align-items: center;
    padding: 0.75rem 1.25rem;
    color: var(--text-dark);
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 0.3px;
    transition: var(--transition);
    border-radius: 0.5rem;
    position: relative;
    }

    .nav-link-custom:hover {
    color: var(--primary-color);
    background: var(--light-bg);
    }

    .nav-link-custom.active {
    color: var(--primary-color);
    }

    .nav-link-custom.active::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 30px;
    height: 3px;
    background: var(--primary-color);
    border-radius: 3px 3px 0 0;
    }

    .nav-link-custom .badge {
    font-size: 10px;
    padding: 2px 6px;
    border-radius: 3px;
    }

    /* Dropdown Menu Custom */
    .dropdown-hover:hover .dropdown-menu-custom {
    display: block;
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
    }

    .dropdown-menu-custom {
    position: absolute;
    top: 100%;
    left: 0;
    min-width: 200px;
    background: var(--white);
    border-radius: 0.5rem;
    padding: 0.5rem;
    margin-top: 0.5rem;
    opacity: 0;
    visibility: hidden;
    transform: translateY(-10px);
    transition: all 0.3s ease;
    display: none;
    z-index: 1000;
    }

    .dropdown-item-custom {
    display: block;
    padding: 0.625rem 1rem;
    color: var(--text-dark);
    text-decoration: none;
    border-radius: 0.375rem;
    transition: var(--transition);
    font-size: 14px;
    }

    .dropdown-item-custom:hover {
    background: var(--light-bg);
    color: var(--primary-color);
    padding-left: 1.5rem;
    }

    /* ========================================
    MOBILE SIDEBAR NAVIGATION
    ======================================== */
    .smallscreen-topbar {
    display: none;
    padding: 1rem 0;
    background: var(--white);
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    z-index: 1040;
    }

    .hamburger {
    font-size: 24px;
    cursor: pointer;
    color: var(--text-dark);
    transition: var(--transition);
    }

    .hamburger:hover {
    color: var(--primary-color);
    }

    .sidenav {
    height: 100%;
    width: 0;
    position: fixed;
    z-index: 1060;
    top: 0;
    left: 0;
    background-color: var(--white);
    overflow-x: hidden;
    transition: 0.3s;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidenav .closebtn {
    position: absolute;
    top: 0;
    right: 15px;
    font-size: 36px;
    color: var(--text-dark);
    text-decoration: none;
    }

    .topbar-sidenav {
    padding: 1.5rem;
    }

    .sidenav .nav-tabs {
    border-bottom: 2px solid var(--border-color);
    }

    .sidenav .nav-tabs .nav-link {
    color: var(--text-dark);
    border: none;
    border-bottom: 2px solid transparent;
    }

    .sidenav .nav-tabs .nav-link.active {
    color: var(--primary-color);
    background: transparent;
    border-bottom: 2px solid var(--primary-color);
    }

    .sidenav .navbar-nav {
    padding: 0;
    margin-top: 1rem;
    }

    .sidenav .nav-item {
    margin-bottom: 0.5rem;
    }

    .sidenav .nav-link {
    padding: 0.875rem 1rem;
    color: var(--text-dark);
    border-radius: 0.5rem;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.75rem;
    }

    .sidenav .nav-link:hover {
    background: var(--light-bg);
    color: var(--primary-color);
    }

    .sidenav .dropdown-menu {
    position: static;
    float: none;
    border: none;
    box-shadow: none;
    padding-left: 1rem;
    }

    .sidenav .dropdown-item {
    padding: 0.625rem 1rem;
    border-radius: 0.375rem;
    }

    .sidenav .submenu {
    padding-left: 1.5rem;
    }

    /* Mobile categories accordion */
    .mobile-category-nav {
        padding: 0.5rem 0;
    }
    .mobile-cat-item {
        border-bottom: 1px solid #eef1f6;
    }
    .mobile-cat-row {
        gap: 0;
    }
    .mobile-cat-link {
        display: flex !important;
        align-items: center;
        padding: 0.75rem 0.75rem !important;
        color: #1d2a5b !important;
        background: transparent !important;
        white-space: normal;
    }
    .mobile-cat-link:hover,
    .mobile-cat-link:focus,
    .mobile-cat-link:active {
        background: #f5f7fb !important;
        color: #1d2a5b !important;
        box-shadow: none !important;
    }
    .mobile-cat-toggle {
        color: #1d2a5b !important;
        text-decoration: none !important;
        border: 0;
        line-height: 1;
        min-width: 42px;
    }
    .mobile-cat-toggle:hover,
    .mobile-cat-toggle:focus,
    .mobile-cat-toggle:active {
        background: #f5f7fb !important;
        box-shadow: none !important;
    }
    .mobile-cat-toggle[aria-expanded="true"] {
        transform: none;
    }
    .mobile-cat-toggle[aria-expanded="true"] svg,
    .mobile-cat-toggle[aria-expanded="true"] i {
        transform: rotate(90deg);
    }
    .mobile-cat-toggle svg,
    .mobile-cat-toggle i {
        transition: transform 0.2s ease;
        display: inline-block;
    }
    .mobile-submenu {
        display: none;
        background: #f8fafc;
        padding: 0.25rem 0 0.5rem 0.75rem;
    }
    .mobile-submenu.open {
        display: block;
    }
    .mobile-submenu .dropdown-item {
        padding: 0.55rem 0.85rem;
        color: #334155 !important;
        background: transparent !important;
        font-size: 0.92rem;
    }
    .mobile-submenu .dropdown-item:hover,
    .mobile-submenu .dropdown-item:active {
        background: #eef2ff !important;
        color: #1d2a5b !important;
    }

    /* User info in mobile dropdown */
    .user-img {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 1rem;
    }

    .user-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    }

    .user-dtl {
    text-align: center;
    padding: 0.5rem 0;
    }

    .user-name {
    font-size: 16px;
    font-weight: 600;
    margin-bottom: 0.25rem;
    }

    .user-dtl p {
    font-size: 12px;
    color: var(--text-muted);
    margin: 0;
    }

    /* ========================================
    FEATHER ICONS SIZING
    ======================================== */
    .feather-12 { width: 12px; height: 12px; }
    .feather-14 { width: 14px; height: 14px; }
    .feather-16 { width: 16px; height: 16px; }
    .feather-18 { width: 18px; height: 18px; }
    .feather-20 { width: 20px; height: 20px; }
    .feather-22 { width: 22px; height: 22px; }
    .feather-24 { width: 24px; height: 24px; }

    /* ========================================
    UTILITY CLASSES
    ======================================== */
    .transition {
    transition: var(--transition);
    }

    .bg-primary-subtle {
    background-color: rgba(45, 44, 104, 0.1);
    }

    .text-primary {
    color: var(--primary-color) !important;
    }

    .btn-primary {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    }

    .btn-primary:hover {
    background-color: var(--primary-dark);
    border-color: var(--primary-dark);
    }
    .categories-toggle-btn:hover .categories-mega-menu{
        opacity: 1 !important;
        visibility: visible !important;
    }
    .topbar-product-icon{
        padding: 0 !important;
    }
    /* ========================================
    RESPONSIVE STYLES
    ======================================== */
    @media (min-width: 992px) {
    .fullscreen-topbar-new,
    .fullscreen-header,
    .fullscreen-nav {
        display: block;
    }
    
    .smallscreen-topbar {
        display: none !important;
    }
    }

    @media (max-width: 991.98px) {
    .fullscreen-topbar-new,
    .fullscreen-header,
    .fullscreen-nav {
        display: none !important;
    }
    
    .smallscreen-topbar {
        display: block;
    }
    
    .search-input-group .category-select {
        max-width: 120px;
        font-size: 13px;
    }
    
    .search-input-group .search-input {
        font-size: 13px;
        padding: 0.625rem 1rem;
    }
    
    .search-input-group .search-btn {
        padding: 0.625rem 1.5rem;
    }
    
    .search-input-group .search-btn span {
        display: none !important;
    }
    
    .categories-toggle-btn span {
        font-size: 13px;
    }
    
    .nav-link-custom {
        padding: 0.625rem 1rem;
        font-size: 13px;
    }
    
    .categories-mega-menu {
        width: 280px;
    }
    
    .subcategory-menu {
        width: 500px;
    }
    }

    @media (max-width: 767.98px) {
    .promo-banner {
        font-size: 12px;
        padding: 0.5rem 0;
    }
    
    .topbar-main-block {
        font-size: 12px;
    }
    
    .search-input-group {
        border-radius: 0.5rem;
    }
    
    .search-input-group .search-btn {
        border-radius: 0 0.5rem 0.5rem 0;
        padding: 0.625rem 1rem;
    }
    
    .categories-toggle-btn {
        padding: 0.625rem 1rem;
        font-size: 13px;
    }
    
    .categories-toggle-btn .feather-20 {
        width: 18px;
        height: 18px;
    }
    
    .navbar-nav-list {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .nav-link-custom {
        font-size: 12px;
        padding: 0.5rem 0.875rem;
    }
    
    .categories-mega-menu {
        width: calc(100vw - 2rem);
        left: -1rem;
    }
    
    .subcategory-menu {
        position: relative;
        left: 0;
        margin-left: 0;
        margin-top: 0.5rem;
        width: 100%;
    }
    
    .category-menu-item:hover .subcategory-menu {
        transform: none;
    }
    }

    @media (max-width: 575.98px) {
    .header-icon-link .feather-24 {
        width: 20px;
        height: 20px;
    }
    
    .icon-badge,
    .topbar-action-badge {
        font-size: 9px;
        min-width: 16px;
        height: 16px;
        padding: 1px 4px;
    }
    
    .topbar-product-icon ul {
        gap: 0.5rem;
    }
    }

    /* ========================================
    CUSTOM SCROLLBAR
    ======================================== */
    .categories-mega-menu::-webkit-scrollbar,
    .subcategory-menu::-webkit-scrollbar,
    .sidenav::-webkit-scrollbar {
    width: 6px;
    }

    .categories-mega-menu::-webkit-scrollbar-track,
    .subcategory-menu::-webkit-scrollbar-track,
    .sidenav::-webkit-scrollbar-track {
    background: var(--light-bg);
    border-radius: 10px;
    }

    .categories-mega-menu::-webkit-scrollbar-thumb,
    .subcategory-menu::-webkit-scrollbar-thumb,
    .sidenav::-webkit-scrollbar-thumb {
    background: var(--primary-color);
    border-radius: 10px;
    }

    .categories-mega-menu::-webkit-scrollbar-thumb:hover,
    .subcategory-menu::-webkit-scrollbar-thumb:hover,
    .sidenav::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
    }
    </style>

    <!-- JavaScript for Navigation and Interactions -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    const allDetails = document.querySelectorAll('.category-accordion');

    allDetails.forEach(detail => {
        detail.addEventListener('toggle', function () {
            // When this one is opened
            if (this.open) {
                // Close all others
                allDetails.forEach(other => {
                    if (other !== this) {
                        other.open = false;
                    }
                });
            }
        });
    });
});
    document.addEventListener('DOMContentLoaded', function() {
    // Initialize Feather Icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    
    // Initialize Bootstrap Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    });

    // Mobile Sidebar Functions
    function openNav() {
    document.getElementById("mySidenav").style.width = "320px";
    document.body.style.overflow = "hidden";
    }

    function closeNav() {
    document.getElementById("mySidenav").style.width = "0";
    document.body.style.overflow = "auto";
    }

    // Mobile category accordion: arrow opens subs, title navigates
    function toggleMobileCat(btn, event) {
        if (event) {
            event.preventDefault();
            event.stopPropagation();
        }
        var item = btn.closest('.mobile-cat-item');
        if (!item) return;
        var submenu = item.querySelector('.mobile-submenu');
        if (!submenu) return;

        var isOpen = submenu.classList.contains('open');
        // close others
        document.querySelectorAll('#categories-tab-pane .mobile-submenu.open').forEach(function (el) {
            el.classList.remove('open');
        });
        document.querySelectorAll('#categories-tab-pane .mobile-cat-toggle[aria-expanded="true"]').forEach(function (el) {
            el.setAttribute('aria-expanded', 'false');
        });

        if (!isOpen) {
            submenu.classList.add('open');
            btn.setAttribute('aria-expanded', 'true');
        }
        if (window.feather) {
            feather.replace();
        }
    }

    // Category Change Function
    function changeCategory(id, pog) {
    var base_URL = $('.baseURl').val() || window.location.origin;
    var start = '0';
    var end = '999999999';
    
    if(pog == 'sub'){
        window.location = base_URL + '/shop?sid=' + id + '&start='+ start +'&end='+ end;
    } else if (pog == 'child') {
        window.location = base_URL + '/shop?chid=' + id + '&start='+ start +'&end='+ end;
    } else {
        window.location = base_URL + '/shop?category=' + id + '&start='+ start +'&end='+ end;
    }
    }

    // Search Input Submit
    function searchInput() {
    document.getElementById('searchSubmit').submit();
    }

    // Logout Function
    function logout() {
    document.querySelector('.logout-form').submit();
    }

    // Language Change Function


    // Close sidebar when clicking outside
    document.addEventListener('click', function(event) {
    var sidenav = document.getElementById("mySidenav");
    var hamburger = document.querySelector('.hamburger');
    
    if (sidenav && sidenav.style.width === "320px") {
        if (!sidenav.contains(event.target) && !hamburger.contains(event.target)) {
        closeNav();
        }
    }
    
    // Close dropdowns when clicking outside
    //   if (!event.target.closest('.categories-toggle-wrapper')) {
    //     var megaMenu = document.getElementById('categoriesMegaMenu');
    //     if (megaMenu) {
    //       megaMenu.style.opacity = '0';
    //       megaMenu.style.visibility = 'hidden';
    //     }
    //   }
    });

    // Re-initialize Feather icons after dynamic content loads
    if (typeof feather !== 'undefined') {
    var observer = new MutationObserver(function(mutations) {
        feather.replace();
    });
    
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
    }
    </script>