<!-- Footer Start -->
<footer class="footer-main-block">
  <!-- Newsletter Section -->
  <div class="footer-newsletter-section bg-primary-gradient py-4">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 mb-3 mb-md-0">
          <div class="newsletter-content">
            <h4 class="text-white mb-2">
              <i data-feather="mail" class="feather-24 me-2"></i>
              {{__('Subscribe to Our Newsletter')}}
            </h4>
            <p class="text-white-50 mb-0">{{__('Get the latest updates on new products and upcoming sales')}}</p>
          </div>
        </div>
        <div class="col-lg-6 col-md-6">
          <form class="newsletter-form" action="#" method="POST">
            @csrf
            <div class="input-group newsletter-input-group">
              <input type="email" class="form-control" placeholder="{{__('Enter your email address')}}" required>
              <button class="btn btn-white" type="submit">
                <i data-feather="send" class="feather-18 me-2"></i>
                {{__('Subscribe')}}
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Main Footer Content -->
  <div class="footer-content-section bg-dark text-white py-5">
    <div class="container">
      <div class="row g-4">
        <!-- Company Info Column -->
        <div class="col-lg-4 col-md-6">
          <div class="footer-widget">
            <div class="footer-logo mb-4">
              @if($front_logo) 
                <a href="{{url('/')}}" title="{{$title}}">
                  <img src="{{url('images/genral/'.$front_logo)}}" class="img-fluid footer-logo-img" alt="{{$title}}" style="max-height: 60px; filter: brightness(0) invert(1);">
                </a>
              @endif
            </div>
            <div class="footer-description mb-4">
              <p class="text-white-75">{{ (optional(App\Footer::first())->content) ?: 'Global NextGen Medical Sciences — your trusted partner for quality medical diagnostics and supplies.' }}</p>
            </div>
            
            <!-- Contact Info -->
            <div class="footer-contact-info">
              @if(!empty($genrals_settings->address))
                <div class="contact-item d-flex align-items-start mb-3">
                  <i data-feather="map-pin" class="feather-18 me-3 mt-1 text-primary-light"></i>
                  <span class="text-white-75">{{$genrals_settings->address}}</span>
                </div>
              @endif

              @if(!empty($genrals_settings->mobile))
                <div class="contact-item d-flex align-items-center mb-3">
                  <i data-feather="phone" class="feather-18 me-3 text-primary-light"></i>
                  <a href="tel:{{$genrals_settings->mobile}}" class="text-white-75 text-decoration-none hover-primary-light">{{$genrals_settings->mobile}}</a>
                </div>
              @endif

              @if(!empty($genrals_settings->email))
                <div class="contact-item d-flex align-items-center mb-3">
                  <i data-feather="mail" class="feather-18 me-3 text-primary-light"></i>
                  <a href="mailto:{{$genrals_settings->email}}" class="text-white-75 text-decoration-none hover-primary-light">{{$genrals_settings->email}}</a>
                </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Quick Links Column -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-widget">
            <h5 class="footer-widget-title mb-4">{{ $footer3_widget->footer2 ?? __('Quick Links') }}</h5>
            <ul class="footer-links list-unstyled">
              @if(Auth::check())
                <li class="mb-2"><a href="{{url('profile')}}" title="My Account"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('My Account') }}</a></li>
                <li class="mb-2"><a href="{{url('order')}}" title="Order History"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Order History') }}</a></li>
              @endif
              <li class="mb-2"><a href="{{url('faq')}}" title="Faq"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __("FAQ's") }}</a></li>
              <li class="mb-2"><a href="{{ route('contact.us') }}" title="{{ __('ContactUs') }}"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Contact Us') }}</a></li>
              @if(isset($genrals_settings) && $genrals_settings['vendor_enable'] == 1)
                @if(Auth::check())
                  @if(Auth::user()->role_id != 'a' && !Auth::user()->store)
                    <li class="mb-2"><a href="{{ route('applyforseller') }}" title="{{ __('Apply for Seller Account') }}"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Become a Seller') }}</a></li>
                  @endif
                @else
                  <li class="mb-2"><a href="{{ route('applyforseller') }}" title="{{ __('Apply for Seller Account') }}"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Become a Seller') }}</a></li>
                @endif
              @endif
              <li class="mb-2"><a href="{{ route('hdesk') }}" title="{{ __('Help Center') }}"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Help Center') }}</a></li>
              <li class="mb-2"><a href="{{ route('track.order') }}" title="{{ __('Track Order') }}"><i data-feather="chevron-right" class="feather-14 me-1"></i>{{ __('Track Order') }}</a></li>
            </ul>
          </div>
        </div>

        <!-- Information Column -->
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-widget">
            <h5 class="footer-widget-title mb-4">{{ $footer3_widget->footer3 ?? __('Information') }}</h5>
            <ul class="footer-links list-unstyled">
              @foreach($widget3items as $foo)
                <li class="mb-2">
                  @php
                    $pageSlug = optional($foo->gotopage)->slug ?? (is_array($foo->gotopage ?? null) ? ($foo->gotopage['slug'] ?? null) : null);
                    $footerHref = ($foo->link_by == 'page' && $pageSlug)
                      ? route('page.slug', $pageSlug)
                      : (preg_match('#^https?://(localhost|127\.0\.0\.1)(/|$)#i', (string) $foo->url)
                          ? url(parse_url($foo->url, PHP_URL_PATH) ?: '/')
                          : ($foo->url ?: '#'));
                  @endphp
                  <a title="{{ $foo->title }}" href="{{ $footerHref }}">
                    <i data-feather="chevron-right" class="feather-14 me-1"></i>{{ $foo->title }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        </div>

        <!-- Customer Service Column -->
        <div class="col-lg-2 col-md-6 col-6 d-none">
          <div class="footer-widget">
            <h5 class="footer-widget-title mb-4">{{ $footer3_widget->footer4 ?? __('Customer Service') }}</h5>
            <ul class="footer-links list-unstyled">
              @foreach($widget4items as $foo)
                <li class="mb-2">
                  @php
                    $pageSlug = optional($foo->gotopage)->slug ?? (is_array($foo->gotopage ?? null) ? ($foo->gotopage['slug'] ?? null) : null);
                    $footerHref = ($foo->link_by == 'page' && $pageSlug)
                      ? route('page.slug', $pageSlug)
                      : (preg_match('#^https?://(localhost|127\.0\.0\.1)(/|$)#i', (string) $foo->url)
                          ? url(parse_url($foo->url, PHP_URL_PATH) ?: '/')
                          : ($foo->url ?: '#'));
                  @endphp
                  <a title="{{ $foo->title }}" href="{{ $footerHref }}">
                    <i data-feather="chevron-right" class="feather-14 me-1"></i>{{ $foo->title }}
                  </a>
                </li>
              @endforeach
            </ul>
          </div>
        </div>

        <!-- Social & App Links Column -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="footer-widget">
            <h5 class="footer-widget-title mb-4">{{__('Connect With Us')}}</h5>
            
            <!-- Social Links -->
            <div class="social-links mb-4">
              <ul class="list-unstyled d-flex flex-wrap gap-2">
                @foreach($socials as $social)
                  @if($social->url=='https://facebook.com' || $social->url=='http://facebook.com' || strpos($social->url, 'facebook.com') !== false)
                    <li>
                      <a target="_blank" href="{{$social->url}}" title="Facebook" class="social-icon facebook">
                        <i data-feather="facebook"></i>
                      </a>
                    </li>
                  @endif

                  @if($social->url=='https://twitter.com' || $social->url=='http://twitter.com' || strpos($social->url, 'twitter.com') !== false)
                    <li>
                      <a target="_blank" href="{{$social->url}}" title="Twitter" class="social-icon twitter">
                        <i data-feather="twitter"></i>
                      </a>
                    </li>
                  @endif

                  @if($social->url=='https://instagram.com' || $social->url=='http://instagram.com' || strpos($social->url, 'instagram.com') !== false)
                    <li>
                      <a target="_blank" href="{{$social->url}}" title="Instagram" class="social-icon instagram">
                        <i data-feather="instagram"></i>
                      </a>
                    </li>
                  @endif

                  @if($social->url=='https://youtube.com' || $social->url=='http://youtube.com' || strpos($social->url, 'youtube.com') !== false)
                    <li>
                      <a target="_blank" href="{{$social->url}}" title="Youtube" class="social-icon youtube">
                        <i data-feather="youtube"></i>
                      </a>
                    </li>
                  @endif

                  @if($social->url=='https://linkedin.com' || $social->url=='http://linkedin.com' || strpos($social->url, 'linkedin.com') !== false)
                    <li>
                      <a target="_blank" href="{{$social->url}}" title="LinkedIn" class="social-icon linkedin">
                        <i data-feather="linkedin"></i>
                      </a>
                    </li>
                  @endif
                @endforeach
              </ul>
            </div>

            {{-- App Links (hidden until real app store URLs are ready) --}}
            @if(false)
            <div class="app-download-links">
              <h6 class="text-white-75 mb-3 small">{{__('Download Our App')}}</h6>
              <ul class="list-unstyled d-flex flex-column gap-2">
                <li>
                  <a href="#" title="Google Play" class="app-link">
                    <img src="{{url('frontend/assets/images/app/google_play.png')}}" class="img-fluid" alt="Google Play" style="max-height: 40px;">
                  </a>
                </li>
                <li>
                  <a href="#" title="App Store" class="app-link">
                    <img src="{{url('frontend/assets/images/app/app_store.png')}}" class="img-fluid" alt="App Store" style="max-height: 40px;">
                  </a>
                </li>
              </ul>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Payment Methods & Trust Badges -->
  <div class="footer-features-section bg-dark-light py-4">
    <div class="container">
      <div class="row g-3 align-items-center">
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-feature-item d-flex align-items-center">
            <div class="feature-icon bg-primary-light rounded-circle d-flex align-items-center justify-content-center me-3">
              <i data-feather="truck" class="feather-20 text-primary"></i>
            </div>
            <div class="feature-content">
              <h6 class="text-white mb-0 small">{{__('Free Shipping')}}</h6>
              <p class="text-white-50 mb-0 small">{{__('On orders over INR 2000')}}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-feature-item d-flex align-items-center">
            <div class="feature-icon bg-primary-light rounded-circle d-flex align-items-center justify-content-center me-3">
              <i data-feather="shield" class="feather-20 text-primary"></i>
            </div>
            <div class="feature-content">
              <h6 class="text-white mb-0 small">{{__('Secure Payment')}}</h6>
              <p class="text-white-50 mb-0 small">{{__('100% Secure')}}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-feature-item d-flex align-items-center">
            <div class="feature-icon bg-primary-light rounded-circle d-flex align-items-center justify-content-center me-3">
              <i data-feather="refresh-cw" class="feather-20 text-primary"></i>
            </div>
            <div class="feature-content">
              <h6 class="text-white mb-0 small">{{__('Easy Returns')}}</h6>
              <p class="text-white-50 mb-0 small">{{__('30 Days Return')}}</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 col-6">
          <div class="footer-feature-item d-flex align-items-center">
            <div class="feature-icon bg-primary-light rounded-circle d-flex align-items-center justify-content-center me-3">
              <i data-feather="headphones" class="feather-20 text-primary"></i>
            </div>
            <div class="feature-content">
              <h6 class="text-white mb-0 small">{{__('24/7 Support')}}</h6>
              <p class="text-white-50 mb-0 small">{{__('Dedicated support')}}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Payment Methods Section -->
  <div class="footer-payment-section bg-dark-lighter py-3">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 mb-3 mb-md-0">
          <div class="payment-methods-title">
            <h6 class="text-white-75 mb-0 small">{{__('We Accept:')}}</h6>
          </div>
        </div>
        <div class="col-lg-6 col-md-6">
          <div class="payment-methods-icons d-flex flex-wrap gap-2 justify-content-md-end">
            @if(isset($Api_settings))
              @if($Api_settings->paypal_enable=='1')
                <a target="__blank" href="https://paypal.com" title="Paypal" class="payment-icon">
                  <img src="{{ url('images/payment/paypal.png') }}" class="img-fluid" alt="Paypal">
                </a>
              @endif
              @if($Api_settings->stripe_enable=='1')
                <a title="Stripe" target="__blank" href="https://stripe.com/" class="payment-icon">
                  <img src="{{ url('images/payment/stripe.png') }}" class="img-fluid" alt="Stripe">
                </a>
              @endif
              @if($Api_settings->braintree_enable=='1')
                <a title="Braintree" target="__blank" href="https://braintreepayments.com/" class="payment-icon">
                  <img src="{{ url('images/payment/braintree.png') }}" class="img-fluid" alt="Braintree">
                </a>
              @endif
              @if($Api_settings->paystack_enable=='1')
                <a title="Paystack" target="__blank" href="https://paystack.com/" class="payment-icon">
                  <img src="{{ url('images/payment/paystack.png') }}" class="img-fluid" alt="Paystack">
                </a>
              @endif
              @if($Api_settings->paytm_enable=='1')
                <a title="Paytm" target="__blank" href="https://paytm.com/" class="payment-icon">
                  <img src="{{ url('images/payment/paytm.png') }}" class="img-fluid" alt="Paytm">
                </a>
              @endif
              @if($Api_settings->razorpay=='1')
                <a title="Razorpay" target="__blank" href="https://razorpay.com/" class="payment-icon">
                  <img src="{{ url('images/payment/razorpay.png') }}" class="img-fluid" alt="Razorpay">
                </a>
              @endif
              @if($Api_settings->instamojo_enable=='1')
                <a title="Instamojo" target="__blank" href="https://instamojo.com/" class="payment-icon">
                  <img src="{{ url('images/payment/instamojo.png') }}" class="img-fluid" alt="Instamojo">
                </a>
              @endif
              <div class="payment-icon-placeholder">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='50' height='30' viewBox='0 0 50 30'%3E%3Crect width='50' height='30' rx='4' fill='%23fff'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='Arial' font-size='8' fill='%23666'%3EVISA%3C/text%3E%3C/svg%3E" alt="Visa">
              </div>
              <div class="payment-icon-placeholder">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='50' height='30' viewBox='0 0 50 30'%3E%3Crect width='50' height='30' rx='4' fill='%23fff'/%3E%3Ccircle cx='18' cy='15' r='8' fill='%23EB001B'/%3E%3Ccircle cx='32' cy='15' r='8' fill='%23F79E1B'/%3E%3C/svg%3E" alt="Mastercard">
              </div>
              <div class="payment-icon-placeholder">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='50' height='30' viewBox='0 0 50 30'%3E%3Crect width='50' height='30' rx='4' fill='%23016FD0'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' font-family='Arial' font-size='7' font-weight='bold' fill='%23fff'%3EAmerican%3C/text%3E%3C/svg%3E" alt="American Express">
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Copyright Section -->
  <div class="footer-copyright-section bg-dark-darker py-3 border-top border-secondary">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 col-md-6 text-center text-md-start mb-2 mb-md-0">
          <p class="mb-0 text-white-50 small">
            @if(isset($Copyright)) 
              {{ $Copyright }}
            @else
              © {{ date('Y') }} {{$title ?? 'Global NextGen Medical Sciences'}}. {{__('All Rights Reserved.')}}
            @endif
          </p>
        </div>
        <div class="col-lg-6 col-md-6 text-center text-md-end">
          <ul class="footer-bottom-links list-inline mb-0">
            <li class="list-inline-item"><a href="{{ route('page.slug', 'terms-conditions') }}" class="text-white-50 small">{{__('Terms & Conditions')}}</a></li>
            <li class="list-inline-item"><span class="text-white-50">|</span></li>
            <li class="list-inline-item"><a href="{{ route('page.slug', 'privacy-policy') }}" class="text-white-50 small">{{__('Privacy Policy')}}</a></li>
            <li class="list-inline-item"><span class="text-white-50">|</span></li>
            <li class="list-inline-item"><a href="{{ route('contact.us') }}" class="text-white-50 small">{{__('Contact')}}</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- Footer End -->

<!-- Complete Footer CSS -->
<style>
/* ========================================
   FOOTER VARIABLES
======================================== */
:root {
  --footer-bg-dark: #1a1a2e;
  --footer-bg-dark-light: #16213e;
  --footer-bg-dark-lighter: #0f1419;
  --footer-bg-dark-darker: #0a0e13;
  --footer-text-white: #ffffff;
  --footer-text-white-75: rgba(255, 255, 255, 0.75);
  --footer-text-white-50: rgba(255, 255, 255, 0.5);
  --footer-primary: #2d2c68;
  --footer-primary-light: #4a48a0;
  --footer-primary-lighter: rgba(45, 44, 104, 0.1);
  --footer-transition: all 0.3s ease;
}

/* ========================================
   NEWSLETTER SECTION
======================================== */
.footer-newsletter-section {
  background: linear-gradient(135deg, var(--footer-primary) 0%, var(--footer-primary-light) 100%);
  position: relative;
  overflow: hidden;
}

.footer-newsletter-section::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 40%;
  height: 200%;
  background: rgba(255, 255, 255, 0.05);
  transform: rotate(15deg);
}

.newsletter-content h4 {
  font-weight: 700;
  display: flex;
  align-items: center;
}

.newsletter-input-group {
  border-radius: 50px;
  overflow: hidden;
  background: white;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
}

.newsletter-input-group .form-control {
  border: none;
  padding: 1rem 1.5rem;
  font-size: 14px;
}

.newsletter-input-group .form-control:focus {
  box-shadow: none;
  outline: none;
}

.newsletter-input-group .btn-white {
  background: var(--footer-primary);
  color: white;
  border: none;
  padding: 1rem 2rem;
  font-weight: 600;
  border-radius: 0 50px 50px 0;
  transition: var(--footer-transition);
  white-space: nowrap;
}

.newsletter-input-group .btn-white:hover {
  background: var(--footer-primary-light);
  transform: translateX(-2px);
}

/* ========================================
   MAIN FOOTER CONTENT
======================================== */
.footer-content-section {
  background: var(--footer-bg-dark);
}

.footer-widget-title {
  color: var(--footer-text-white);
  font-weight: 700;
  font-size: 16px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  position: relative;
  padding-bottom: 0.75rem;
}

.footer-widget-title::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: 0;
  width: 40px;
  height: 3px;
  background: var(--footer-primary-light);
  border-radius: 2px;
}

.footer-logo-img {
  transition: var(--footer-transition);
}

.footer-logo-img:hover {
  opacity: 0.8;
  transform: translateY(-2px);
}

.footer-description p {
  line-height: 1.8;
  font-size: 14px;
}

/* Contact Info */
.footer-contact-info .contact-item {
  transition: var(--footer-transition);
}

.footer-contact-info .contact-item:hover {
  transform: translateX(5px);
}

.text-white-75 {
  color: var(--footer-text-white-75) !important;
}

.text-white-50 {
  color: var(--footer-text-white-50) !important;
}

.text-primary-light {
  color: var(--footer-primary-light) !important;
}

.hover-primary-light:hover {
  color: var(--footer-primary-light) !important;
}

/* Footer Links */
.footer-links {
  margin: 0;
  padding: 0;
}

.footer-links li {
  transition: var(--footer-transition);
}

.footer-links li:hover {
  transform: translateX(5px);
}

.footer-links a {
  color: var(--footer-text-white-75);
  text-decoration: none;
  display: flex;
  align-items: center;
  font-size: 14px;
  transition: var(--footer-transition);
}

.footer-links a:hover {
  color: var(--footer-text-white);
}

.footer-links a i {
  transition: var(--footer-transition);
}

.footer-links a:hover i {
  color: var(--footer-primary-light);
}

/* Social Links */
.social-links ul {
  margin: 0;
  padding: 0;
}

.social-icon {
  width: 40px;
  height: 40px;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(255, 255, 255, 0.1);
  color: var(--footer-text-white);
  text-decoration: none;
  transition: var(--footer-transition);
  backdrop-filter: blur(10px);
}

.social-icon:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
}

.social-icon.facebook:hover {
  background: #3b5998;
  color: white;
}

.social-icon.twitter:hover {
  background: #1da1f2;
  color: white;
}

.social-icon.instagram:hover {
  background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
  color: white;
}

.social-icon.youtube:hover {
  background: #ff0000;
  color: white;
}

.social-icon.linkedin:hover {
  background: #0077b5;
  color: white;
}

/* App Links */
.app-link {
  display: inline-block;
  transition: var(--footer-transition);
}

.app-link:hover {
  transform: translateY(-2px);
  opacity: 0.9;
}

.app-link img {
  border-radius: 8px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

/* ========================================
   FOOTER FEATURES SECTION
======================================== */
.footer-features-section {
  background: var(--footer-bg-dark-light);
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.footer-feature-item {
  transition: var(--footer-transition);
}

.footer-feature-item:hover {
  transform: translateY(-2px);
}

.feature-icon {
  width: 50px;
  height: 50px;
  flex-shrink: 0;
  transition: var(--footer-transition);
}
.feature-icon svg{
  color: #fff !important;
}
.bg-primary-light {
  background: var(--footer-primary-lighter) !important;
}

.footer-feature-item:hover .feature-icon {
  background: var(--footer-primary-light) !important;
  transform: scale(1.1);
}

.footer-feature-item:hover .feature-icon i {
  color: white !important;
}

.feature-content h6 {
  font-weight: 600;
  font-size: 14px;
}

.feature-content p {
  font-size: 12px;
  line-height: 1.4;
}

/* ========================================
   PAYMENT METHODS SECTION
======================================== */
.footer-payment-section {
  background: var(--footer-bg-dark-lighter);
}

.payment-methods-icons {
  display: flex;
  flex-wrap: wrap;
  gap: 0.75rem;
}

.payment-icon,
.payment-icon-placeholder {
  display: inline-block;
  transition: var(--footer-transition);
  opacity: 0.8;
}

.payment-icon:hover,
.payment-icon-placeholder:hover {
  opacity: 1;
  transform: translateY(-2px);
}

.payment-icon img,
.payment-icon-placeholder img {
  height: 30px;
  width: auto;
  max-width: 60px;
  object-fit: contain;
  background: white;
  padding: 5px 8px;
  border-radius: 6px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

/* ========================================
   COPYRIGHT SECTION
======================================== */
.footer-copyright-section {
  background: var(--footer-bg-dark-darker);
}

.footer-bottom-links {
  margin: 0;
  padding: 0;
}

.footer-bottom-links a {
  transition: var(--footer-transition);
  text-decoration: none;
}

.footer-bottom-links a:hover {
  color: var(--footer-primary-light) !important;
}

/* ========================================
   FEATHER ICONS
======================================== */
.feather-14 { width: 14px; height: 14px; }
.feather-16 { width: 16px; height: 16px; }
.feather-18 { width: 18px; height: 18px; }
.feather-20 { width: 20px; height: 20px; }
.feather-24 { width: 24px; height: 24px; }

/* ========================================
   RESPONSIVE STYLES
======================================== */
@media (max-width: 991.98px) {
  .newsletter-content h4 {
    font-size: 20px;
  }
  
  .newsletter-content p {
    font-size: 13px;
  }
  
  .newsletter-input-group .form-control {
    padding: 0.875rem 1.25rem;
    font-size: 13px;
  }
  
  .newsletter-input-group .btn-white {
    padding: 0.875rem 1.5rem;
    font-size: 13px;
  }
  
  .footer-widget-title {
    font-size: 15px;
  }
  
  .footer-content-section {
    padding: 3rem 0 !important;
  }
}

@media (max-width: 767.98px) {
  .newsletter-content {
    text-align: center;
  }
  
  .newsletter-content h4 {
    font-size: 18px;
    justify-content: center;
  }
  
  .newsletter-input-group .btn-white {
    padding: 0.875rem 1.25rem;
  }
  
  .newsletter-input-group .btn-white span {
    display: none;
  }
  
  .footer-logo {
    text-align: center;
    margin-bottom: 1.5rem;
  }
  
  .footer-description {
    text-align: center;
  }
  
  .footer-contact-info .contact-item {
    justify-content: center;
  }
  
  .footer-widget {
    text-align: center;
    margin-bottom: 2rem;
  }
  
  .footer-widget-title::after {
    left: 50%;
    transform: translateX(-50%);
  }
  
  .footer-links a {
    justify-content: center;
  }
  
  .social-links ul {
    justify-content: center;
  }
  
  .app-download-links {
    text-align: center;
  }
  
  .footer-feature-item {
    justify-content: center;
  }
  
  .feature-content {
    text-align: left;
  }
  
  .payment-methods-icons {
    justify-content: center !important;
  }
  
  .footer-bottom-links {
    text-align: center !important;
  }
}

@media (max-width: 575.98px) {
  .newsletter-input-group .form-control {
    padding: 0.75rem 1rem;
    font-size: 12px;
  }
  
  .newsletter-input-group .btn-white {
    padding: 0.75rem 1rem;
  }
  
  .feature-icon {
    width: 40px;
    height: 40px;
  }
  
  .feature-icon i {
    width: 16px;
    height: 16px;
  }
  
  .feature-content h6 {
    font-size: 12px;
  }
  
  .feature-content p {
    font-size: 10px;
  }
  
  .footer-copyright-section p,
  .footer-bottom-links {
    font-size: 11px;
  }
}

/* ========================================
   ANIMATIONS
======================================== */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.footer-widget {
  animation: fadeInUp 0.6s ease-out;
}

/* ========================================
   DARK MODE BACKGROUNDS
======================================== */
.bg-dark {
  background-color: var(--footer-bg-dark) !important;
}

.bg-dark-light {
  background-color: var(--footer-bg-dark-light) !important;
}

.bg-dark-lighter {
  background-color: var(--footer-bg-dark-lighter) !important;
}

.bg-dark-darker {
  background-color: var(--footer-bg-dark-darker) !important;
}

.bg-primary-gradient {
  background: linear-gradient(135deg, var(--footer-primary) 0%, var(--footer-primary-light) 100%);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
  // Initialize Feather Icons
  if (typeof feather !== 'undefined') {
    feather.replace();
  }
  
  // Newsletter form submission
  const newsletterForm = document.querySelector('.newsletter-form');
  if (newsletterForm) {
    newsletterForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const email = this.querySelector('input[type="email"]').value;
      
      // Add your newsletter subscription logic here
      console.log('Newsletter subscription:', email);
      
      // Show success message (you can customize this)
      alert('Thank you for subscribing!');
      this.reset();
    });
  }
  
  // Smooth scroll for footer links
  document.querySelectorAll('.footer-links a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        target.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });
});
</script>