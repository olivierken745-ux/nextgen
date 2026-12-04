@extends("frontend.layout.master")

@php
    /** Seo of category pages */
    if(request()->keyword){
        $title      = __('Showing all results for :keyword',['keyword' => request()->keyword]);
        $seodes     = $title;
    }
    else if($chid)
    {
        $findchid = App\Grandcategory::find($chid);
        $title    = __(':title - All products | ',['title' => $findchid?$findchid->title:'']);
        $seodes   = strip_tags($findchid?$findchid->description:'');
        $seoimage = url('images/grandcategory/'.$findchid?$findchid->image:'');
    }
    else if($sid)
    {
        $findsubcat = App\Subcategory::find($sid);
        $title      = __(':title - All products | ',['title' => $findsubcat?$findsubcat->title:'']);
        $seodes     = strip_tags($findsubcat?$findsubcat->description:'');
        $seoimage   = url('images/subcategory/'.$findsubcat?$findsubcat->image:'');
    }else{
        $findcat    = App\Category::find($catid);
        $title      = __(':title - All products | ',['title' => $findcat?$findcat->title:'']);
        $seodes     = strip_tags($findcat?$findcat->description:'');
        if($findcat && $findcat->image){
          $seoimage   = url('images/category/'.$findcat?$findcat->image:'');
        } else {
          $seoimage   = url('images/category/');;
        }
    }
  /* End */
@endphp

@section('meta_tags')
  <main id="seo_section">
    <link rel="canonical" href="{{ url()->full() }}" />
    <meta name="robots" content="all">
    <meta property="og:title" content="{{ $title }}" />
    <meta name="keywords" content="{{ $title }}">
    <meta property="og:description" content="{{ $seodes }}" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="{{ url()->full() }}" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:description" content="{{ $seodes }}" />
    <meta name="twitter:site" content="{{ url()->full() }}" />
  </main>
@endsection

@section('title','Global NextGen Medical Sciences | '. $title)
@section("content")   

<!-- Breadcrumb Section -->
<section id="breadcrumb" class="breadcrumb-section bg-light py-3">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 bg-transparent">
                        <li class="breadcrumb-item"><a href="{{url('/')}}" class="text-decoration-none"><i data-feather="home" class="feather-14 me-1"></i>{{ __('Home') }}</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('Shop') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Shop Header -->
<section class="shop-header-section bg-gradient-primary py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="shop-title text-white mb-2 display-6 fw-bold">{{ $title }}</h1>
                <p class="text-white-75 mb-0">
                    <i data-feather="package" class="feather-16 me-2"></i>
                    {{__('Discover quality medical equipment and supplies')}}
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <button class="btn btn-white rounded-pill px-4 d-lg-none" style="color: #fff" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                    <i data-feather="sliders" class="feather-18 me-2"></i>
                    {{__('Filters')}}
                </button>
            </div>
        </div>
    </div>
</section>

<!-- Shop Content -->
<section id="product-filter" class="product-filter-main-block py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <!-- Desktop Filter Sidebar -->
            <div class="col-lg-4 d-none d-lg-block shop-filter-col">
                <div class="filter-sidebar">
                    <!-- Active Filters -->
                    <div class="active-filters-card mb-4 d-none" id="activeFiltersCard" style="{{($catid || $brand_names || $featured || $varValue) ? '' : 'display: none;'}}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 fw-bold d-flex align-items-center">
                                <i data-feather="filter" class="feather-18 me-2 text-primary"></i>
                                {{__('Active Filters')}}
                            </h6>
                            <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" onclick="clearAllFilters()">
                                <i data-feather="x-circle" class="feather-14 me-1"></i>
                                {{__('Clear All')}}
                            </button>
                        </div>
                        <div class="active-filter-tags d-flex flex-wrap gap-2" id="filterTagsContainer">
                            @if($catid && isset($findcat) && $findcat)
                                <span class="filter-tag" data-filter-type="category">
                                    <i data-feather="grid" class="feather-12 me-1"></i>
                                    {{$findcat->title}}
                                    <button type="button" class="btn-remove-tag" onclick="clearCategory()">
                                        <i data-feather="x" class="feather-12"></i>
                                    </button>
                                </span>
                            @endif
                            @if($brand_names)
                                @foreach($brand_names as $brand_id)
                                    @php $brand = App\Brand::find($brand_id); @endphp
                                    @if($brand)
                                        <span class="filter-tag" data-filter-type="brand">
                                            <i data-feather="award" class="feather-12 me-1"></i>
                                            {{$brand->name}}
                                            <button type="button" class="btn-remove-tag" onclick="removeBrand({{$brand_id}})">
                                                <i data-feather="x" class="feather-12"></i>
                                            </button>
                                        </span>
                                    @endif
                                @endforeach
                            @endif
                            @if($featured == '1')
                                <span class="filter-tag" data-filter-type="featured">
                                    <i data-feather="star" class="feather-12 me-1"></i>
                                    {{__('Featured')}}
                                    <button type="button" class="btn-remove-tag" onclick="document.getElementById('featuredCheck').checked = false; submitForm();">
                                        <i data-feather="x" class="feather-12"></i>
                                    </button>
                                </span>
                            @endif
                        </div>
                    </div>

                    <form action="{{url('shop')}}" method="Post" class="submitForm" id="filterForm">
                        @csrf
                        <input type="hidden" name="category" value="{{$catid?$catid:''}}" id="categoryInput">
                        <input type="hidden" name="sid" value="{{$sid?$sid:''}}" id="subcategoryInput">
                        
                        <!-- Categories Filter -->
                        <div class="filter-card mb-4">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#categoryFilter" aria-expanded="true">
                                <h6 class="filter-title mb-0">
                                    <i data-feather="grid" class="feather-18 me-2 text-primary"></i>
                                    {{__('Categories')}}
                                </h6>
                                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                            </div>
                            <div class="collapse show" id="categoryFilter">
                                <div class="filter-body">
                                    <div class="category-filter-list" style="max-height: 300px; overflow-y: auto;">

                                        @php
                                            $facetCategories = $facetCategories ?? [];
                                            $facetAllCount = $facetAllCount ?? 0;
                                            $facetBrands = $facetBrands ?? [];
                                        @endphp
                                        <!-- === FORCED "ALL CATEGORIES" – MUST BE FIRST ITEM === -->
                                        <div class="category-filter-item">
                                            <div class="custom-radio-wrapper">
                                                <input type="radio"
                                                      name="category_filter"
                                                      value=""
                                                      id="cat_all"
                                                      {{ !filled($catid) ? 'checked' : '' }}
                                                      onchange="changeCategory('')">
                                                <label for="cat_all" class="custom-radio-label">
                                                    <i data-feather="grid" class="feather-16 me-2 text-muted"></i>
                                                    <span class="category-name fw-bold text-dark">{{ __('All Categories') }}</span>
                                                    <span class="product-count badge bg-light text-muted ms-2">
                                                        ({{ $facetAllCount }})
                                                    </span>
                                                </label>
                                            </div>
                                        </div>

                                        @forelse($facetCategories as $category)
                                            <div class="category-filter-item">
                                                <div class="custom-radio-wrapper">
                                                    <input type="radio"
                                                          name="category_filter"
                                                          value="{{ $category['id'] }}"
                                                          id="cat_{{ $category['id'] }}"
                                                          {{ (string)$catid === (string)$category['id'] ? 'checked' : '' }}
                                                          onchange="changeCategory({{ $category['id'] }})">
                                                    <label for="cat_{{ $category['id'] }}" class="custom-radio-label">
                                                        @if(!empty($category['icon']) && file_exists(public_path('images/category/'.$category['icon'])))
                                                            <img src="{{ url('images/category/'.$category['icon']) }}"
                                                                width="24" height="24" class="me-2 rounded" alt="{{ $category['title'] }}">
                                                        @else
                                                            <i data-feather="folder" class="feather-16 me-2"></i>
                                                        @endif
                                                        <span class="category-name">{{ __($category['title']) }}</span>
                                                        <span class="product-count badge bg-light text-muted ms-2">
                                                            ({{ $category['count'] }})
                                                        </span>
                                                    </label>
                                                </div>

                                                @if((string)$catid === (string)$category['id'] && !empty($category['subcategories']))
                                                    <div class="subcategory-list ms-5 mt-2 ps-3 border-start border-primary border-2">
                                                        @foreach($category['subcategories'] as $subcat)
                                                            <div class="custom-checkbox-wrapper mb-2">
                                                                <input type="checkbox"
                                                                      name="subcategory[]"
                                                                      value="{{ $subcat['id'] }}"
                                                                      id="subcat_{{ $subcat['id'] }}"
                                                                      {{ (string)$sid === (string)$subcat['id'] ? 'checked' : '' }}
                                                                      onchange="changeSubcategory({{ $subcat['id'] }})">
                                                                <label for="subcat_{{ $subcat['id'] }}" class="custom-checkbox-label small">
                                                                    {{ __($subcat['title']) }}
                                                                    <span class="text-muted ms-1">({{ $subcat['count'] }})</span>
                                                                </label>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @empty
                                            <p class="small text-muted mb-0">{{ __('No categories match current filters') }}</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Price Range Filter -->
                        @php
                            $catalogMin = isset($start) ? (float) $start : 0;
                            $catalogMax = isset($end) ? (float) $end : 0;
                            if ($catalogMin < 0) { $catalogMin = 0; }
                            if ($catalogMax <= 0) { $catalogMax = 1000; }
                            if ($catalogMax <= $catalogMin) { $catalogMax = $catalogMin + 1; }
                            // Scale = actual catalog prices (so thumbs sit correctly)
                            $sliderMin = (int) floor($catalogMin);
                            $sliderMax = (int) ceil($catalogMax);
                            $filterStartVal = request()->filled('start') ? (float) $starts : $catalogMin;
                            $filterEndVal = (request()->filled('end') && (float) $ends < 999999998)
                                ? (float) $ends
                                : $catalogMax;
                            $filterStartVal = max($sliderMin, min($filterStartVal, $sliderMax));
                            $filterEndVal = max($sliderMin, min($filterEndVal, $sliderMax));
                            if ($filterEndVal < $filterStartVal) {
                                $filterEndVal = $sliderMax;
                                $filterStartVal = $sliderMin;
                            }
                        @endphp
                        <div class="filter-card mb-4">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#priceFilter" aria-expanded="true">
                                <h6 class="filter-title mb-0">
                                    <i data-feather="dollar-sign" class="feather-18 me-2 text-success"></i>
                                    {{__('Price Range')}}
                                </h6>
                                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                            </div>
                            <div class="collapse show" id="priceFilter">
                                <div class="filter-body">
                                    <div class="price-range-slider" data-price-root="desktop">
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between small text-muted mb-1">
                                                <span>{{__('Min')}}: ₹<span id="minPriceLabel">{{ number_format((int) round($filterStartVal)) }}</span></span>
                                                <span>{{__('Max')}}: ₹<span id="maxPriceLabel">{{ number_format((int) round($filterEndVal)) }}</span></span>
                                            </div>
                                            <label class="small text-muted mb-1 d-block">{{__('Min Price')}}</label>
                                            <input type="range"
                                                   class="form-range shop-price-range"
                                                   id="priceRangeMin"
                                                   min="{{ $sliderMin }}"
                                                   max="{{ $sliderMax }}"
                                                   step="1"
                                                   value="{{ (int) round($filterStartVal) }}"
                                                   oninput="onPriceSliderChange('min')">
                                            <label class="small text-muted mb-1 d-block mt-2">{{__('Max Price')}}</label>
                                            <input type="range"
                                                   class="form-range shop-price-range"
                                                   id="priceRangeMax"
                                                   min="{{ $sliderMin }}"
                                                   max="{{ $sliderMax }}"
                                                   step="1"
                                                   value="{{ (int) round($filterEndVal) }}"
                                                   oninput="onPriceSliderChange('max')">
                                            <div class="d-flex justify-content-between small text-muted mt-1">
                                                <span>₹{{ number_format($sliderMin) }}</span>
                                                <span>₹{{ number_format($sliderMax) }}</span>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center gap-2">
                                            <div class="price-input-group">
                                                <label class="small text-muted mb-1">{{__('Min Price')}}</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">₹</span>
                                                    <input type="number"
                                                           name="start"
                                                           class="form-control form-control-sm"
                                                           value="{{ (int) round($filterStartVal) }}"
                                                           id="minPrice"
                                                           min="{{ $sliderMin }}"
                                                           max="{{ $sliderMax }}"
                                                           step="1"
                                                           onchange="onPriceInputChange()">
                                                </div>
                                            </div>
                                            <span class="mt-4">-</span>
                                            <div class="price-input-group">
                                                <label class="small text-muted mb-1">{{__('Max Price')}}</label>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text">₹</span>
                                                    <input type="number"
                                                           name="end"
                                                           class="form-control form-control-sm"
                                                           value="{{ (int) round($filterEndVal) }}"
                                                           id="maxPrice"
                                                           min="{{ $sliderMin }}"
                                                           max="{{ $sliderMax }}"
                                                           step="1"
                                                           onchange="onPriceInputChange()">
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm w-100 mt-3 rounded-pill" onclick="submitForm()">
                                            <i data-feather="check" class="feather-14 me-1"></i>
                                            {{__('Apply Price')}}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Brand Filter -->
                        <div class="filter-card mb-4">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#brandFilter" aria-expanded="false">
                                <h6 class="filter-title mb-0">
                                    <i data-feather="award" class="feather-18 me-2 text-warning"></i>
                                    {{__('Brand')}}
                                </h6>
                                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                            </div>
                            <div class="collapse" id="brandFilter">
                                <div class="filter-body">
                                    <div class="search-filter-input mb-3">
                                        <i data-feather="search" class="feather-14 search-icon"></i>
                                        <input type="text" class="form-control form-control-sm" id="brandSearch" placeholder="{{__('Search brands...')}}" onkeyup="searchBrands()">
                                    </div>
                                    <div class="filter-scroll-list" id="brandList">
                                        @forelse(($facetBrands ?? []) as $brands)
                                            <div class="custom-checkbox-wrapper mb-2 brand-item" data-brand-name="{{ strtolower($brands['name']) }}">
                                                <input type="checkbox"
                                                       id="br{{ $brands['id'] }}"
                                                       name="brands[]"
                                                       value="{{ $brands['id'] }}"
                                                       {{ $brand_names && in_array($brands['id'], $brand_names) ? 'checked' : '' }}
                                                       onchange="onBrandChanged()">
                                                <label for="br{{ $brands['id'] }}" class="custom-checkbox-label">
                                                    {{ $brands['name'] }}
                                                    <span class="product-count badge bg-light text-muted ms-2">({{ $brands['count'] }})</span>
                                                </label>
                                            </div>
                                        @empty
                                            <li class="small text-muted">{{ __('No brands match current filters') }}</li>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Featured Products Filter -->
                        <div class="filter-card mb-4 d-none">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#featuredFilter" aria-expanded="false">
                                <h6 class="filter-title mb-0">
                                    <i data-feather="star" class="feather-18 me-2 text-info"></i>
                                    {{__('Special Products')}}
                                </h6>
                                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                            </div>
                            <div class="collapse" id="featuredFilter">
                                <div class="filter-body">
                                    <div class="custom-checkbox-wrapper mb-2">
                                        <input type="checkbox" 
                                               name="featured" 
                                               id="featuredCheck"
                                               {{$featured=='1' ? 'checked' : ''}}
                                               onchange="submitForm()">
                                        <label for="featuredCheck" class="custom-checkbox-label">
                                            <i data-feather="star" class="feather-14 me-1"></i>
                                            {{__('Featured Products')}}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Color Filter -->
                        @php
                            $getattr = App\ProductAttributes::all();
                            $hasColors = false;
                            foreach($getattr as $colors) {
                                foreach($colors->provalues as $color) {
                                    if(in_array(strtolower($color->proattr->attr_name), ['color', 'colour'])) {
                                        $hasColors = true;
                                        break 2;
                                    }
                                }
                            }
                        @endphp
                        
                        @if($hasColors)
                        <div class="filter-card mb-4 d-none">
                            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#colorFilter" aria-expanded="false">
                                <h6 class="filter-title mb-0">
                                    <i data-feather="droplet" class="feather-18 me-2 text-danger"></i>
                                    {{__('Color')}}
                                </h6>
                                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                            </div>
                            <div class="collapse" id="colorFilter">
                                <div class="filter-body">
                                    <div class="color-filter-grid">
                                        @foreach($getattr as $colors)
                                            @foreach($colors->provalues as $color)
                                                @if(in_array(strtolower($color->proattr->attr_name), ['color', 'colour']))
                                                    <div class="color-filter-item">
                                                        <input type="checkbox" 
                                                               name="varValue[]" 
                                                               value="{{$color->id}}" 
                                                               id="check{{$color->id}}"
                                                               {{$varValue && in_array($color->id,$varValue) ? 'checked' : ''}}
                                                               onchange="submitForm()">
                                                        <label for="check{{$color->id}}" class="color-label" data-bs-toggle="tooltip" title="{{$color->values}}">
                                                            <span class="color-swatch" style="background-color: {{$color->values}};">
                                                                @if($varValue && in_array($color->id,$varValue))
                                                                    <i data-feather="check" class="feather-12"></i>
                                                                @endif
                                                            </span>
                                                        </label>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endforeach
                                        <input type="hidden" name="varType[]" class="varType" value="1">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Other Attributes -->
                        @foreach($getattr as $disp => $disp_val)
                            <?php $res = in_array($catid,$disp_val->cats_id); ?>
                            @if($res == $disp_val->id)
                                @if($disp_val && !in_array(strtolower($disp_val->attr_name), ['color', 'colour']))
                                    <div class="filter-card mb-4">
                                        <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#attr{{$disp}}" aria-expanded="false">
                                            <h6 class="filter-title mb-0">
                                                <i data-feather="layers" class="feather-18 me-2 text-secondary"></i>
                                                {{str_replace('_', ' ', $disp_val->attr_name)}}
                                            </h6>
                                            <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
                                        </div>
                                        <div class="collapse" id="attr{{$disp}}">
                                            <div class="filter-body">
                                                @foreach ($disp_val->provalues as $item)
                                                    @if(!in_array(strtolower($item->proattr->attr_name), ['color', 'colour']))
                                                        <div class="custom-checkbox-wrapper mb-2">
                                                            <input type="checkbox" 
                                                                   id="btnradio{{$item->id}}" 
                                                                   name="varValue[]" 
                                                                   value="{{$item->id}}"
                                                                   {{$varValue && in_array($item->id,$varValue) ? 'checked' : ''}}
                                                                   onchange="submitForm({{$disp_val->id}})">
                                                            <label for="btnradio{{$item->id}}" class="custom-checkbox-label">
                                                                {{$item->values}}{{$item->unit_value && $item->values != $item->unit_value ? $item->unit_value : ''}}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endforeach

                        <!-- Promotional Banner -->
                        <div class="filter-promo-banner d-none rounded-4 overflow-hidden shadow-sm">
                            <img src="{{ url('frontend/assets/images/product/offer.png') }}" class="w-100" alt="Special Offer">
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-8">
                <!-- Sorting & View Options -->
                <div class="shop-toolbar bg-white rounded-4 shadow-sm p-3 mb-4 d-none">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-4 col-md-6">
                            <p class="mb-0 text-muted d-flex align-items-center">
                                <i data-feather="package" class="feather-16 me-2"></i>
                                <span id="productCount">{{__('Showing products')}}</span>
                            </p>
                        </div>
                        <div class="col-lg-8 col-md-6">
                            <div class="d-flex justify-content-end align-items-center gap-3 flex-wrap">
                                <div class="sort-by-wrapper d-flex align-items-center">
                                    <label class="text-muted small me-2 mb-0">{{__('Sort by:')}}</label>
                                    <select class="form-select form-select-sm" onchange="sortProducts(this.value)">
                                        <option value="default">{{__('Default')}}</option>
                                        <option value="popularity">{{__('Popularity')}}</option>
                                        <option value="rating">{{__('Average Rating')}}</option>
                                        <option value="latest">{{__('Latest')}}</option>
                                        <option value="price_low">{{__('Price: Low to High')}}</option>
                                        <option value="price_high">{{__('Price: High to Low')}}</option>
                                    </select>
                                </div>
                                <div class="view-mode-toggle btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-primary active" onclick="changeView('grid')">
                                        <i data-feather="grid" class="feather-16"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="changeView('list')">
                                        <i data-feather="list" class="feather-16"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Products Container -->
                <div class="row g-4" id="productsContainer">
                    @include('frontend.product_filter.product')
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mobile Filter Offcanvas -->
<!-- Mobile Filter Offcanvas -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold">
            <i data-feather="sliders" class="feather-20 me-2"></i>
            {{__('Filters')}}
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <!-- Active Filters -->
        <div class="active-filters-card mb-4" id="activeFiltersCardMobile" style="{{($catid || $brand_names || $featured || $varValue) ? '' : 'display: none;'}}">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold d-flex align-items-center">
                    <i data-feather="filter" class="feather-18 me-2 text-primary"></i>
                    {{__('Active Filters')}}
                </h6>
                <button type="button" class="btn btn-sm btn-link text-danger p-0 text-decoration-none" onclick="clearAllFilters()">
                    <i data-feather="x-circle" class="feather-14 me-1"></i>
                    {{__('Clear All')}}
                </button>
            </div>
            <div class="active-filter-tags d-flex flex-wrap gap-2">
                @if($catid && isset($findcat) && $findcat)
                    <span class="filter-tag">
                        <i data-feather="grid" class="feather-12 me-1"></i>
                        {{$findcat->title}}
                        <button type="button" class="btn-remove-tag" onclick="clearCategory()">
                            <i data-feather="x" class="feather-12"></i>
                        </button>
                    </span>
                @endif
                @if($brand_names)
                    @foreach($brand_names as $brand_id)
                        @php $brand = App\Brand::find($brand_id); @endphp
                        @if($brand)
                            <span class="filter-tag">
                                <i data-feather="award" class="feather-12 me-1"></i>
                                {{$brand->name}}
                                <button type="button" class="btn-remove-tag" onclick="removeBrand({{$brand_id}})">
                                    <i data-feather="x" class="feather-12"></i>
                                </button>
                            </span>
                        @endif
                    @endforeach
                @endif
                @if($featured == '1')
                    <span class="filter-tag">
                        <i data-feather="star" class="feather-12 me-1"></i>
                        {{__('Featured')}}
                        <button type="button" class="btn-remove-tag" onclick="document.getElementById('featuredCheckMobile').checked = false; submitForm();">
                            <i data-feather="x" class="feather-12"></i>
                        </button>
                    </span>
                @endif
            </div>
        </div>

        <!-- Categories Filter -->
        <div class="filter-card mb-4">
            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#categoryFilterMobile" aria-expanded="true">
                <h6 class="filter-title mb-0">
                    <i data-feather="grid" class="feather-18 me-2 text-primary"></i>
                    {{__('Categories')}}
                </h6>
                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
            </div>
            <div class="collapse show" id="categoryFilterMobile">
                <div class="filter-body">
                    <div class="category-filter-list" style="max-height: 300px; overflow-y: auto;">
                        <!-- All Categories -->
                        <div class="category-filter-item">
                            <div class="custom-radio-wrapper">
                                <input type="radio"
                                      name="category_filter_mobile"
                                      value=""
                                      id="cat_all_mobile"
                                      {{ !filled($catid) ? 'checked' : '' }}
                                      onchange="changeCategory('')">
                                <label for="cat_all_mobile" class="custom-radio-label">
                                    <i data-feather="grid" class="feather-16 me-2 text-muted"></i>
                                    <span class="category-name fw-bold text-dark">{{ __('All Categories') }}</span>
                                    <span class="product-count badge bg-light text-muted ms-2">
                                        ({{ $facetAllCount ?? 0 }})
                                    </span>
                                </label>
                            </div>
                        </div>

                        @forelse(($facetCategories ?? []) as $category)
                            <div class="category-filter-item">
                                <div class="custom-radio-wrapper">
                                    <input type="radio"
                                          name="category_filter_mobile"
                                          value="{{ $category['id'] }}"
                                          id="cat_mobile_{{ $category['id'] }}"
                                          {{ (string)$catid === (string)$category['id'] ? 'checked' : '' }}
                                          onchange="changeCategory({{ $category['id'] }})">
                                    <label for="cat_mobile_{{ $category['id'] }}" class="custom-radio-label">
                                        @if(!empty($category['icon']) && file_exists(public_path('images/category/'.$category['icon'])))
                                            <img src="{{ url('images/category/'.$category['icon']) }}"
                                                width="24" height="24" class="me-2 rounded" alt="{{ $category['title'] }}">
                                        @else
                                            <i data-feather="folder" class="feather-16 me-2"></i>
                                        @endif
                                        <span class="category-name">{{ __($category['title']) }}</span>
                                        <span class="product-count badge bg-light text-muted ms-2">
                                            ({{ $category['count'] }})
                                        </span>
                                    </label>
                                </div>

                                @if((string)$catid === (string)$category['id'] && !empty($category['subcategories']))
                                    <div class="subcategory-list ms-5 mt-2 ps-3 border-start border-primary border-2">
                                        @foreach($category['subcategories'] as $subcat)
                                            <div class="custom-checkbox-wrapper mb-2">
                                                <input type="checkbox"
                                                      name="subcategory_mobile[]"
                                                      value="{{ $subcat['id'] }}"
                                                      id="subcat_mobile_{{ $subcat['id'] }}"
                                                      {{ (string)$sid === (string)$subcat['id'] ? 'checked' : '' }}
                                                      onchange="changeSubcategory({{ $subcat['id'] }})">
                                                <label for="subcat_mobile_{{ $subcat['id'] }}" class="custom-checkbox-label small">
                                                    {{ __($subcat['title']) }}
                                                    <span class="text-muted ms-1">({{ $subcat['count'] }})</span>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="small text-muted mb-0">{{ __('No categories match current filters') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Price Range Filter -->
        <div class="filter-card mb-4">
            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#priceFilterMobile" aria-expanded="true">
                <h6 class="filter-title mb-0">
                    <i data-feather="dollar-sign" class="feather-18 me-2 text-success"></i>
                    {{__('Price Range')}}
                </h6>
                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
            </div>
            <div class="collapse show" id="priceFilterMobile">
                <div class="filter-body">
                    <div class="price-range-slider" data-price-root="mobile">
                        <div class="mb-3">
                            <label class="small text-muted mb-1 d-block">{{__('Min Price')}}</label>
                            <input type="range"
                                   class="form-range shop-price-range"
                                   id="priceRangeMinMobile"
                                   min="{{ $sliderMin ?? 0 }}"
                                   max="{{ $sliderMax ?? 1000 }}"
                                   step="1"
                                   value="{{ (int) round($filterStartVal ?? 0) }}"
                                   oninput="onPriceSliderChangeMobile('min')">
                            <label class="small text-muted mb-1 d-block mt-2">{{__('Max Price')}}</label>
                            <input type="range"
                                   class="form-range shop-price-range"
                                   id="priceRangeMaxMobile"
                                   min="{{ $sliderMin ?? 0 }}"
                                   max="{{ $sliderMax ?? 1000 }}"
                                   step="1"
                                   value="{{ (int) round($filterEndVal ?? 1000) }}"
                                   oninput="onPriceSliderChangeMobile('max')">
                            <div class="d-flex justify-content-between small text-muted mt-1">
                                <span>₹{{ number_format($sliderMin ?? 0) }}</span>
                                <span>₹{{ number_format($sliderMax ?? 1000) }}</span>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div class="price-input-group">
                                <label class="small text-muted mb-1">{{__('Min Price')}}</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number"
                                           class="form-control form-control-sm"
                                           value="{{ (int) round($filterStartVal ?? 0) }}"
                                           id="minPriceMobile"
                                           min="{{ $sliderMin ?? 0 }}"
                                           max="{{ $sliderMax ?? 1000 }}"
                                           step="1"
                                           onchange="onPriceInputChangeMobile()">
                                </div>
                            </div>
                            <span class="mt-4">-</span>
                            <div class="price-input-group">
                                <label class="small text-muted mb-1">{{__('Max Price')}}</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">₹</span>
                                    <input type="number"
                                           class="form-control form-control-sm"
                                           value="{{ (int) round($filterEndVal ?? 1000) }}"
                                           id="maxPriceMobile"
                                           min="{{ $sliderMin ?? 0 }}"
                                           max="{{ $sliderMax ?? 1000 }}"
                                           step="1"
                                           onchange="onPriceInputChangeMobile()">
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm w-100 mt-3 rounded-pill" onclick="applyMobilePrice()">
                            <i data-feather="check" class="feather-14 me-1"></i>
                            {{__('Apply Price')}}
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Brand Filter -->
        <div class="filter-card mb-4">
            <div class="filter-header" data-bs-toggle="collapse" data-bs-target="#brandFilterMobile" aria-expanded="false">
                <h6 class="filter-title mb-0">
                    <i data-feather="award" class="feather-18 me-2 text-warning"></i>
                    {{__('Brand')}}
                </h6>
                <i data-feather="chevron-down" class="feather-18 collapse-icon"></i>
            </div>
            <div class="collapse" id="brandFilterMobile">
                <div class="filter-body">
                    <div class="search-filter-input mb-3">
                        <i data-feather="search" class="feather-14 search-icon"></i>
                        <input type="text" class="form-control form-control-sm" id="brandSearchMobile" placeholder="{{__('Search brands...')}}" onkeyup="searchBrandsMobile()">
                    </div>
                    <div class="filter-scroll-list" id="brandListMobile">
                        @forelse(($facetBrands ?? []) as $brands)
                            <div class="custom-checkbox-wrapper mb-2 brand-item-mobile" data-brand-name="{{ strtolower($brands['name']) }}">
                                <input type="checkbox"
                                       id="br_mobile_{{ $brands['id'] }}"
                                       name="brands_mobile[]"
                                       value="{{ $brands['id'] }}"
                                       {{ $brand_names && in_array($brands['id'], $brand_names) ? 'checked' : '' }}
                                       onchange="var d=document.getElementById('br{{ $brands['id'] }}'); if(d){d.checked=this.checked;} onBrandChanged();">
                                <label for="br_mobile_{{ $brands['id'] }}" class="custom-checkbox-label">
                                    {{ $brands['name'] }}
                                    <span class="product-count badge bg-light text-muted ms-2">({{ $brands['count'] }})</span>
                                </label>
                            </div>
                        @empty
                            <li class="small text-muted">{{ __('No brands match current filters') }}</li>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="offcanvas-footer border-top p-3">
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary flex-fill rounded-pill" onclick="clearAllFilters()">
                {{__('Clear All')}}
            </button>
            <button type="button" class="btn btn-primary flex-fill rounded-pill" data-bs-dismiss="offcanvas">
                {{__('Show Results')}}
            </button>
        </div>
    </div>
</div>

<!-- Complete CSS Styling -->
<style>
/* ========================================
   VARIABLES
======================================== */
:root {
    --primary: #2d2c68;
    --primary-light: #4a48a0;
    --success: #28a745;
    --warning: #ffc107;
    --danger: #dc3545;
    --info: #17a2b8;
    --light: #f8f9fa;
    --white: #ffffff;
    --border: #dee2e6;
    --text-muted: #6c757d;
    --transition: all 0.3s ease;
}

/* ========================================
   BREADCRUMB
======================================== */
.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: var(--text-muted);
}

.breadcrumb-item a {
    color: var(--primary);
    transition: var(--transition);
}

.breadcrumb-item a:hover {
    color: var(--primary-light);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
}

.text-white-75 {
    color: rgba(255,255,255,0.75);
}

/* ========================================
   FILTER SIDEBAR
   Sticky removed — scrolls with page (no floating / empty gray strip).
======================================== */
#product-filter .row {
    align-items: flex-start;
}

#product-filter .shop-filter-col {
    position: static;
    top: auto;
    max-height: none;
    overflow: visible;
    z-index: auto;
}

.filter-sidebar {
    position: static;
    max-height: none;
    overflow: visible;
    padding-right: 0;
}

.filter-card {
    background: white;
    border-radius: 1rem;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    overflow: hidden; /* clip children so all 4 corners stay rounded */
    border: 1px solid var(--border);
}

.filter-header {
    padding: 1rem 1.25rem;
    background: linear-gradient(135deg, var(--light) 0%, #ffffff 100%);
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: var(--transition);
    border-bottom: 1px solid var(--border);
    border-top-left-radius: 1rem;
    border-top-right-radius: 1rem;
}

.filter-header:hover {
    background: var(--light);
}

.filter-title {
    display: flex;
    align-items: center;
    font-size: 0.95rem;
    font-weight: 600;
    color: #212529;
}

.collapse-icon {
    transition: transform 0.3s ease;
}

.filter-header:not(.collapsed) .collapse-icon {
    transform: rotate(180deg);
}

.filter-body {
    padding: 1.25rem;
}

/* ========================================
   ACTIVE FILTERS
======================================== */
.active-filters-card {
    background: white;
    border-radius: 1rem;
    padding: 1.25rem;
    border: 1px solid var(--border);
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.filter-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.5rem 0.875rem;
    background: var(--primary);
    color: white;
    border-radius: 50px;
    font-size: 0.875rem;
    transition: var(--transition);
}

.filter-tag:hover {
    background: var(--primary-light);
}

.btn-remove-tag {
    background: none;
    border: none;
    padding: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    opacity: 0.8;
    transition: var(--transition);
}

.btn-remove-tag:hover {
    opacity: 1;
    transform: scale(1.2);
}

/* ========================================
   CATEGORY FILTER
======================================== */
.category-filter-list {
    max-height: 300px;
    overflow-y: auto;
}

.category-filter-list::-webkit-scrollbar {
    width: 4px;
}

.category-filter-list::-webkit-scrollbar-track {
    background: var(--light);
}

.category-filter-list::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 10px;
}

.category-filter-item {
    margin-bottom: 0.5rem;
}

.custom-radio-wrapper input[type="radio"] {
    display: none;
}

.custom-radio-label {
    display: flex;
    align-items: center;
    padding: 0.75rem;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: var(--transition);
    border: 2px solid transparent;
    background: var(--light);
}

.custom-radio-label:hover {
    background: #e9ecef;
    border-color: var(--primary-light);
}

.custom-radio-wrapper input[type="radio"]:checked + .custom-radio-label {
    background: rgba(45, 44, 104, 0.1);
    border-color: var(--primary);
    font-weight: 600;
}

.category-name {
    flex: 1;
    font-size: 0.9rem;
}

.product-count {
    font-size: 0.8rem;
    color: var(--text-muted);
}

.subcategory-list {
    border-left: 2px solid var(--primary-light);
    padding-left: 1rem;
}

/* ========================================
   CHECKBOX FILTER
======================================== */
.custom-checkbox-wrapper {
    position: relative;
}

.custom-checkbox-wrapper input[type="checkbox"] {
    display: none;
}

.custom-checkbox-label {
    display: flex;
    align-items: center;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    cursor: pointer;
    transition: var(--transition);
    position: relative;
    padding-left: 2.5rem;
    font-size: 0.9rem;
}

.custom-checkbox-label::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    width: 18px;
    height: 18px;
    border: 2px solid var(--border);
    border-radius: 0.25rem;
    background: white;
    transition: var(--transition);
}

.custom-checkbox-label::after {
    content: '✓';
    position: absolute;
    left: 0.75rem;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 12px;
    font-weight: bold;
    opacity: 0;
    transition: var(--transition);
}

.custom-checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox-label::before {
    background: var(--primary);
    border-color: var(--primary);
}

.custom-checkbox-wrapper input[type="checkbox"]:checked + .custom-checkbox-label::after {
    opacity: 1;
}

.custom-checkbox-label:hover {
    background: var(--light);
}

/* ========================================
   PRICE RANGE FILTER
======================================== */
.price-range-slider {
    padding: 0.5rem 0;
}

.shop-price-range {
    width: 100%;
    accent-color: var(--primary, #2d2c68);
}

.price-input-group {
    flex: 1;
}

.price-input-group .form-control {
    text-align: center;
    font-weight: 600;
    color: var(--primary);
}

/* ========================================
   SEARCH FILTER
======================================== */
.search-filter-input {
    position: relative;
}

.search-filter-input .search-icon {
    position: absolute;
    left: 0.75rem;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1;
    color: var(--text-muted);
}

.search-filter-input input {
    padding-left: 2.5rem;
    border-radius: 0.5rem;
}

.filter-scroll-list {
    max-height: 250px;
    overflow-y: auto;
}

.filter-scroll-list::-webkit-scrollbar {
    width: 4px;
}

.filter-scroll-list::-webkit-scrollbar-track {
    background: var(--light);
}

.filter-scroll-list::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 10px;
}

/* ========================================
   COLOR FILTER
======================================== */
.color-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(45px, 1fr));
    gap: 0.75rem;
}

.color-filter-item input[type="checkbox"] {
    display: none;
}

.color-label {
    display: block;
    cursor: pointer;
}

.color-swatch {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 45px;
    height: 45px;
    border-radius: 0.5rem;
    border: 2px solid var(--border);
    transition: var(--transition);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.color-filter-item input[type="checkbox"]:checked + .color-label .color-swatch {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(45, 44, 104, 0.2);
    transform: scale(1.1);
}

.color-swatch i {
    color: white;
    filter: drop-shadow(0 0 2px rgba(0,0,0,0.5));
}

/* ========================================
   SHOP TOOLBAR
======================================== */
.shop-toolbar {
    border: 1px solid var(--border);
}

.sort-by-wrapper select {
    min-width: 180px;
    border-radius: 0.5rem;
    cursor: pointer;
}

.view-mode-toggle .btn {
    padding: 0.5rem 0.75rem;
}

.view-mode-toggle .btn.active {
    background: var(--primary);
    color: white;
    border-color: var(--primary);
}

/* ========================================
   PROMO BANNER
======================================== */
.filter-promo-banner {
    margin-top: 1rem;
    overflow: hidden;
    position: relative;
}

.filter-promo-banner img {
    transition: var(--transition);
}

.filter-promo-banner:hover img {
    transform: scale(1.05);
}

/* ========================================
   UTILITIES
======================================== */
.feather-12 { width: 12px; height: 12px; }
.feather-14 { width: 14px; height: 14px; }
.feather-16 { width: 16px; height: 16px; }
.feather-18 { width: 18px; height: 18px; }
.feather-20 { width: 20px; height: 20px; }

/* ========================================
   RESPONSIVE
======================================== */
@media (max-width: 991.98px) {
    .offcanvas {
        width: 320px !important;
    }
}

@media (max-width: 767.98px) {
    .shop-toolbar {
        padding: 1rem !important;
    }
    
    .sort-by-wrapper {
        width: 100%;
    }
    
    .sort-by-wrapper select {
        width: 100%;
    }
}
.offcanvas {
    width: 340px !important;
}

.offcanvas-body {
    overflow-y: auto;
    padding: 1rem;
}

.offcanvas-footer {
    background: white;
    box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
}

@media (max-width: 575.98px) {
    .offcanvas {
        width: 85vw !important;
        max-width: 340px;
    }
}
</style>

@endsection

@section('script')
<script>
// Form submission
function submitForm(varType = '') {
    if(varType) {
        $('.varType').val(varType);
    }
    $('.submitForm').submit();
}

// Brand change: drop old price so slider rebounds to brand's real min/max
function onBrandChanged() {
    var minPrice = document.getElementById('minPrice');
    var maxPrice = document.getElementById('maxPrice');
    if (minPrice) minPrice.disabled = true;
    if (maxPrice) maxPrice.disabled = true;
    submitForm();
}

// Category change - clears other filters; drop old price so slider rebounds for new set
function changeCategory(catId) {
    document.querySelectorAll('#filterForm input[type="checkbox"]').forEach(el => el.checked = false);
    var minPrice = document.getElementById('minPrice');
    var maxPrice = document.getElementById('maxPrice');
    if (minPrice) minPrice.disabled = true; // not submitted
    if (maxPrice) maxPrice.disabled = true;
    $('#categoryInput').val(catId);
    $('#subcategoryInput').val('');
    submitForm();
}

// Subcategory change
function changeSubcategory(subcatId) {
    $('#subcategoryInput').val(subcatId);
    submitForm();
}

// Clear category filter
function clearCategory() {
    document.querySelectorAll('input[name="category_filter"]').forEach(el => el.checked = false);
    document.getElementById('cat_all').checked = true; // Select "All Categories"
    $('#categoryInput').val('');
    $('#subcategoryInput').val('');
    submitForm();
}

// Remove brand filter
function removeBrand(brandId) {
    const brandCheckbox = document.getElementById('br' + brandId);
    if(brandCheckbox) {
        brandCheckbox.checked = false;
        submitForm();
    }
}

function updatePriceLabels(minVal, maxVal) {
    var minLabel = document.getElementById('minPriceLabel');
    var maxLabel = document.getElementById('maxPriceLabel');
    if (minLabel) minLabel.textContent = Number(minVal).toLocaleString();
    if (maxLabel) maxLabel.textContent = Number(maxVal).toLocaleString();
}

function onPriceSliderChange(which) {
    const minSlider = document.getElementById('priceRangeMin');
    const maxSlider = document.getElementById('priceRangeMax');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    if (!minSlider || !maxSlider || !minPrice || !maxPrice) return;

    let minVal = Number(minSlider.value);
    let maxVal = Number(maxSlider.value);
    if (minVal > maxVal) {
        if (which === 'min') {
            maxVal = minVal;
            maxSlider.value = maxVal;
        } else {
            minVal = maxVal;
            minSlider.value = minVal;
        }
    }
    minPrice.value = minVal;
    maxPrice.value = maxVal;
    updatePriceLabels(minVal, maxVal);
}

function onPriceInputChange() {
    const minSlider = document.getElementById('priceRangeMin');
    const maxSlider = document.getElementById('priceRangeMax');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    if (!minSlider || !maxSlider || !minPrice || !maxPrice) return;

    let minVal = Number(minPrice.value);
    let maxVal = Number(maxPrice.value);
    const boundMin = Number(minSlider.min);
    const boundMax = Number(minSlider.max);
    if (isNaN(minVal)) minVal = boundMin;
    if (isNaN(maxVal)) maxVal = boundMax;
    minVal = Math.max(boundMin, Math.min(minVal, boundMax));
    maxVal = Math.max(boundMin, Math.min(maxVal, boundMax));
    if (minVal > maxVal) maxVal = minVal;
    minPrice.value = minVal;
    maxPrice.value = maxVal;
    minSlider.value = minVal;
    maxSlider.value = maxVal;
    updatePriceLabels(minVal, maxVal);
}

function resetPriceToFullRange() {
    const minSlider = document.getElementById('priceRangeMin');
    const maxSlider = document.getElementById('priceRangeMax');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    if (!minSlider || !maxSlider) return;
    minSlider.value = minSlider.min;
    maxSlider.value = maxSlider.max;
    if (minPrice) minPrice.value = minSlider.min;
    if (maxPrice) maxPrice.value = maxSlider.max;
    updatePriceLabels(minSlider.min, maxSlider.max);
}

function updatePriceValue() {
    onPriceSliderChange('max');
}

// Brand search
function searchBrands() {
    const input = document.getElementById('brandSearch');
    const filter = input.value.toLowerCase();
    const brandList = document.getElementById('brandList');
    const brands = brandList.getElementsByClassName('brand-item');
    
    for (let i = 0; i < brands.length; i++) {
        const brandName = brands[i].getAttribute('data-brand-name');
        if (brandName.indexOf(filter) > -1) {
            brands[i].style.display = "";
        } else {
            brands[i].style.display = "none";
        }
    }
}

// Clear all filters
function clearAllFilters() {
    document.querySelectorAll('#filterForm input[type="checkbox"]').forEach(el => el.checked = false);
    document.querySelectorAll('input[name="category_filter"]').forEach(el => el.checked = false);
    document.getElementById('cat_all').checked = true;
    var minPrice = document.getElementById('minPrice');
    var maxPrice = document.getElementById('maxPrice');
    if (minPrice) minPrice.disabled = true;
    if (maxPrice) maxPrice.disabled = true;
    $('#categoryInput').val('');
    $('#subcategoryInput').val('');
    submitForm();
}

// Sort products
function sortProducts(sortBy) {
    const form = document.getElementById('filterForm');
    let sortInput = form.querySelector('input[name="sort"]');
    if (!sortInput) {
        sortInput = document.createElement('input');
        sortInput.type = 'hidden';
        sortInput.name = 'sort';
        form.appendChild(sortInput);
    }
    sortInput.value = sortBy;
    submitForm();
}

// Change view (grid/list)
function changeView(view) {
    const container = document.getElementById('productsContainer');
    const buttons = document.querySelectorAll('.view-mode-toggle .btn');
    
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.closest('.btn').classList.add('active');
    
    if (view === 'list') {
        container.classList.add('list-view');
    } else {
        container.classList.remove('list-view');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Feather icons
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
    
    // Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Initialize dual price sliders
    onPriceInputChange();
    onPriceInputChangeMobile();
    
    // Update collapse icons
    document.querySelectorAll('[data-bs-toggle="collapse"]').forEach(function(element) {
        element.addEventListener('click', function() {
            setTimeout(function() {
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }, 350);
        });
    });
});

// Reinitialize feather icons periodically
setInterval(function() {
    if (typeof feather !== 'undefined') {
        feather.replace();
    }
}, 1000);

function onPriceSliderChangeMobile(which) {
    const minSlider = document.getElementById('priceRangeMinMobile');
    const maxSlider = document.getElementById('priceRangeMaxMobile');
    const minPrice = document.getElementById('minPriceMobile');
    const maxPrice = document.getElementById('maxPriceMobile');
    if (!minSlider || !maxSlider || !minPrice || !maxPrice) return;

    let minVal = Number(minSlider.value);
    let maxVal = Number(maxSlider.value);
    if (minVal > maxVal) {
        if (which === 'min') {
            maxVal = minVal;
            maxSlider.value = maxVal;
        } else {
            minVal = maxVal;
            minSlider.value = minVal;
        }
    }
    minPrice.value = minVal;
    maxPrice.value = maxVal;
}

function onPriceInputChangeMobile() {
    const minSlider = document.getElementById('priceRangeMinMobile');
    const maxSlider = document.getElementById('priceRangeMaxMobile');
    const minPrice = document.getElementById('minPriceMobile');
    const maxPrice = document.getElementById('maxPriceMobile');
    if (!minSlider || !maxSlider || !minPrice || !maxPrice) return;

    let minVal = Number(minPrice.value);
    let maxVal = Number(maxPrice.value);
    const boundMin = Number(minSlider.min);
    const boundMax = Number(minSlider.max);
    if (isNaN(minVal)) minVal = boundMin;
    if (isNaN(maxVal)) maxVal = boundMax;
    minVal = Math.max(boundMin, Math.min(minVal, boundMax));
    maxVal = Math.max(boundMin, Math.min(maxVal, boundMax));
    if (minVal > maxVal) maxVal = minVal;
    minPrice.value = minVal;
    maxPrice.value = maxVal;
    minSlider.value = minVal;
    maxSlider.value = maxVal;
}

function updatePriceValueMobile() {
    onPriceSliderChangeMobile('max');
}

function applyMobilePrice() {
    const mobileMin = document.getElementById('minPriceMobile');
    const mobileMax = document.getElementById('maxPriceMobile');
    const minPrice = document.getElementById('minPrice');
    const maxPrice = document.getElementById('maxPrice');
    const minSlider = document.getElementById('priceRangeMin');
    const maxSlider = document.getElementById('priceRangeMax');
    if (mobileMin && minPrice) minPrice.value = mobileMin.value;
    if (mobileMax && maxPrice) maxPrice.value = mobileMax.value;
    if (minSlider && mobileMin) minSlider.value = mobileMin.value;
    if (maxSlider && mobileMax) maxSlider.value = mobileMax.value;
    updatePriceLabels(minPrice ? minPrice.value : 0, maxPrice ? maxPrice.value : 0);
    submitForm();
}

function searchBrandsMobile() {
    const input = document.getElementById('brandSearchMobile');
    const filter = input.value.toLowerCase();
    const brandList = document.getElementById('brandListMobile');
    const brands = brandList.getElementsByClassName('brand-item-mobile');
    
    for (let i = 0; i < brands.length; i++) {
        const brandName = brands[i].getAttribute('data-brand-name');
        if (brandName.indexOf(filter) > -1) {
            brands[i].style.display = "";
        } else {
            brands[i].style.display = "none";
        }
    }
}

// Sync mobile filters with desktop on page load
document.addEventListener('DOMContentLoaded', function() {
    updatePriceValueMobile();
    
    // Sync desktop and mobile filter selections
    document.querySelectorAll('input[name="brands[]"]').forEach((checkbox, index) => {
        const mobileCheckbox = document.querySelectorAll('input[name="brands_mobile[]"]')[index];
        if (mobileCheckbox && checkbox.checked) {
            mobileCheckbox.checked = true;
        }
    });
});
</script>
@endsection