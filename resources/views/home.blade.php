<!DOCTYPE html>
<html lang="en" x-data="{openSidebarMenu: false, openSearchModal: false}">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CIGP</title>

  <link rel="stylesheet" href="{{ asset('frontend/assets/uikit.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/flexslider.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/lib.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/lineIcon.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/contact.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/mmenu.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/uikit.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/uikit.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/owl-carousel.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/fancybox.min.css') }}" />
  <link
    rel="stylesheet"
    href="{{ asset('frontend/assets/material-design-iconic-font.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/owl.carousel.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('frontend/assets/responsive.css') }}" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/material-design-iconic-font@2.2.0/dist/css/material-design-iconic-font.min.css">

  <!-- Font Awesome 6 Free CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwc9P2z3S8q+4eDgvZ0Xu5c2Q5x5xg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <style>
  /* Ensure the section background is white and content/text displays properly */
  .uk-section.partners-section {
      background-color: white !important;
  }

  /* Ensure the footer background is slightly grey */
  .site-footer {
      background-color: #f5f5f5 !important; /* Slightly grey */
  }

  /* Ensure the footer content and text display properly */
  .site-footer,
  .site-footer a,
  .site-footer h4,
  .footer-social a,
  .footer-last,
  .footer-last a {
      color: black !important; /* Ensure text is black */
      text-decoration: none; /* Remove underline from links */
  }

  /* Ensure the logo in the footer remains unchanged */
  .footer-col img {
      filter: none !important;
  }
</style>
</head>

<body
  :class="{'show__side--menu' : openSidebarMenu, 'search-menu--active':  openSearchModal}">
  <div @click="openSidebarMenu = !openSidebarMenu " class="black-layer"></div>
  <div
    @click="openSearchModal = !openSearchModal"
    class="black-layer--secondary"></div>
  <header id="masthead" class="header">
    <div class="uk-container uk-container-large">
        <div class="header__wrap">
            <div class="header-branding">
                <a href="#" class="site-logo">
                    <!-- <img src="{{ asset('frontend/assets/img/cigp-logo.png') }}" alt="CIGP" /> -->
                    {{-- <img src="{{ asset('frontend/assets/img/logos/PNG/Horizontal@4x.png') }}" alt="CIGP" /> --}}
        {{-- <img src="{{ ('/storage/'.$settings['header_logo']) }}" alt="CIGP" srcset=""> --}}
  @if(!empty($settings['header_logo']))
          
        <img src="{{ ('/storage/'.$settings['header_logo']) }}" alt="cigp"  srcset="">
        @else
        CIGP
        @endif  
                </a>
            </div>
            <!-- .site-branding -->

            <nav id="site-navigation" class="header-navigation">
                <div>
                    <ul>
                        <li><a href="/">Home</a></li>
                        <li><a href="/about">Who We Are</a></li>
                        <li><a href="/events">What we do</a></li>
                        <li><a href="/publication">Publications</a></li>
                        <li><a href="/news">News & Updates</a></li>
                        <li><a href="/contact">Contact </a></li>
                    </ul>
                </div>
            </nav>
            <div class="hamburger">
                <span
                    @click="openSidebarMenu = !openSidebarMenu"
                    uk-icon="icon:menu; ratio:1.6"
                    class="uk-icon"></span>
            </div>
            <!-- <a href="#" class="btn btn-primary"> Volunteer </a> -->
            <a
                href="javascript:void(0);"
                @click="openSearchModal = !openSearchModal"
                class="btn-search">
                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 25 25"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M11.6709 2.14404C16.6389 2.14404 20.6709 6.17604 20.6709 11.144C20.6709 16.112 16.6389 20.144 11.6709 20.144C6.7029 20.144 2.6709 16.112 2.6709 11.144C2.6709 6.17604 6.7029 2.14404 11.6709 2.14404ZM11.6709 18.144C15.5379 18.144 18.6709 15.011 18.6709 11.144C18.6709 7.27604 15.5379 4.14404 11.6709 4.14404C7.8029 4.14404 4.6709 7.27604 4.6709 11.144C4.6709 15.011 7.8029 18.144 11.6709 18.144ZM20.1559 18.215L22.9849 21.043L21.5699 22.458L18.7419 19.629L20.1559 18.215Z"
                        fill="black" />
                </svg>
            </a>
        </div>
    </div>
</header>

<div class="responsive--nav" id="menu">
    <div class="nav__inner">
        <nav class="menu--mobile nav__menu">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">Who We Are</a></li>
                <li><a href="#">What we do</a></li>
                <li><a href="#">Publications</a></li>
                <li><a href="#">Contact </a></li>
            </ul>
        </nav>
    </div>
</div>

  <!-- #masthead -->
  @yield('content')
  <!-- #main -->

<!-- Section with white background -->
<section class="uk-section partners-section fx-slider">
  <div class="uk-container">
      <div class="uk-grid uk-grid-medium" data-uk-grid>
          <div class="uk-width-1-3@m">
              <div class="main-title-wrap partner-wrap-title">
                  <h2 class="partner-title">{{ $settings['international_agencies']['title'] ?? 'International Agencies' }}</h2>
              </div>
              <div class="partners__slider">
                  <div class="owl-carousel owl-theme">
                    @if(!empty($settings['international_agencies']['items']))
                    @foreach ($settings['international_agencies']['items'] as $icon)
                        
                    <div>
                        <div class="partners-col">
                            <img src="{{ asset('/storage/'.$icon['icon']) }}" alt="laerdal_logo" />
                        </div>
                    </div>
                    @endforeach
                        
                    @endif
                      {{-- <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="grandChallenges-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/monivent-logo.png') }}"
                                  alt="monivent-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/University-of-Calgary.png') }}"
                                  alt="University-of-Calgary" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/familjen-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div> --}}
                  </div>
              </div>
          </div>
        
          <div class="uk-width-1-3@m">
              <div class="main-title-wrap partner-wrap-title">
                  <h2 class="partner-title">{{ $settings['policy_think_tank']['title'] ?? 'Policy Tank' }} </h2>
              </div>
              <div class="partners__slider">
                  <div class="owl-carousel owl-theme">
                     @if(!empty($settings['policy_think_tank']['items']))
                    @foreach ($settings['policy_think_tank']['items'] as $icon)
                    
                    <div>
                        <div class="partners-col">
                            <img src="{{ asset('storage/'.$icon['icon']) }}" alt="laerdal_logo" />
                        </div>
                    </div>
                    @endforeach
                    @endif
                      {{-- <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="grandChallenges-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/monivent-logo.png') }}"
                                  alt="monivent-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/University-of-Calgary.png') }}"
                                  alt="University-of-Calgary" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/familjen-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div> --}}
                  </div>
              </div>
          </div>
          <div class="uk-width-1-3@m">
              <div class="main-title-wrap partner-wrap-title">
                  <h2 class="partner-title">{{$settings['strategic_partners']['title'] ?? 'Strategic Partners'}}</h2>
              </div>
              <div class="partners__slider">
                  <div class="owl-carousel owl-theme">
                       @if(!empty($settings['strategic_partners']['items']))
                    @foreach ($settings['strategic_partners']['items'] as $icon)
                    <div>
                        <div class="partners-col">
                            <img src="{{ asset('/storage/'.$icon['icon']) }}" alt="laerdal_logo" />
                        </div>
                    </div>
                    
                    @endforeach
                    @endif
                      {{-- <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="grandChallenges-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/monivent-logo.png') }}"
                                  alt="monivent-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/University-of-Calgary.png') }}"
                                  alt="University-of-Calgary" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/familjen-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div>
                      <div>
                          <div class="partners-col">
                              <img
                                  src="{{ asset('frontend/assets/img/grandChallenges-logo.png') }}"
                                  alt="familjen-logo" />
                          </div>
                      </div> --}}
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>

<!-- Footer with slightly grey background -->
<footer id="colophon" class="site-footer uk-section-small">
  <div class="uk-container">
      <div class="uk-grid uk-grid-medium" uk-grid>
          <div class="uk-width-2-5@m">
              <div class="footer-col">
                  {{-- <img src="{{ asset('frontend/assets/img/logos/PNG/Slogan Down@4x.png') }}" alt="footer logo" /> --}}
@if(!empty($settings['footer_logo']))
          
        <img src="{{ ('/storage/'.$settings['footer_logo']) }}" alt="cigp"  srcset="">
        @else
        CIGP
        @endif  
                  <p>
                      <i class="zmdi zmdi-pin"></i>
                      {{ $settings['address'] }}
                  </p>
                  <p>
                      <i class="zmdi zmdi-phone"></i>
                      <strong>Tel: </strong>
                      <a href="callto:+01-4529130">{{ $settings['contact_number'] }}</a>
                  </p>
                  <p>
                      <i class="zmdi zmdi-email"></i>
                      <strong> Email: </strong>
                      {{ $settings['contact_email'] }}
                  </p>
              </div>
          </div>

          <div class="uk-width-expand@m uk-text-right">
              <div
                  class="uk-grid uk-grid-large uk-child-width-1-3@m uk-child-width-1-3@s"
                  uk-grid>
                  <div class="footer-col uk-text-left">
                      <h4 class="footer-heading">{{ $settings['quick_links']['title'] ?? '' }}</h4>
                      <ul>
                        @if(!empty($settings['quick_links']['links']))
                            @foreach ($settings['quick_links']['links'] as $link)
                                <li>
                              <a href="{{ $link['url'] }}"> {{ $link['label'] }} </a>
                          </li>
                            @endforeach
                        @endif
                          {{-- <li>
                              <a href="#"> Home </a>
                          </li>
                          <li>
                              <a href="#"> About Us </a>
                          </li>
                          <li>
                              <a href="#"> Executive Members </a>
                          </li>
                          <li>
                              <a href="#"> Contact </a>
                          </li> --}}
                      </ul>
                  </div>
                  <div class="footer-col uk-text-left">
                      <h4 class="footer-heading">{{ $settings['resources_links']['title'] ?? '' }}</h4>
                      <ul>
                         @if(!empty($settings['resources_links']['links']))
                            @foreach ($settings['resources_links']['links'] as $link)
                                <li>
                              <a href="{{ $link['url'] }}"> {{ $link['label'] }} </a>
                          </li>
                            @endforeach
                        @endif
                          {{-- <li>
                              <a href="#"> Career </a>
                          </li>
                          <li>
                              <a href="#"> Publications </a>
                          </li>
                          <li>
                              <a href="#"> Events </a>
                          </li>
                          <li>
                              <a href="#"> Gallery </a>
                          </li> --}}
                      </ul>
                  </div>
                  <div class="footer-col uk-text-left">
                      <h4 class="footer-heading">{{ $settings['social_links']['title'] ?? 'Connect With Us' }}</h4>
                      <div class="footer-social">
                        <ul>
                            <li>
                            @foreach ($settings['social_links'] ?? [] as $social)
            <a href="{{ $social['url'] ?? '#' }}" aria-label="{{ $social['label'] ?? '' }}">
              @if(!empty($social['icon']) )
                <img src="{{ asset('/storage/' . ($social['icon'] ?? '')) }}" alt="{{ $social['label'] ?? '' }}" width="24"
                height="24">
              @else
            {{ $social['label'] }}
              @endif
            </a>
            @endforeach
                            </li>
                          {{-- <li>
                              <a href="#" class="zmdi zmdi-facebook"></a>
                          </li>

                          <li>
                              <a href="#" class="zmdi zmdi-twitter"></a>
                          </li>
                          <li>
                              <a href="#" class="zmdi zmdi-instagram"></a>
                          </li> --}}
                        </ul>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
  <div class="footer-last">
      <div class="uk-container">
          <div class="uk-flex uk-flex-middle uk-flex-between uk-flex-wrap">
              <p>
                  <a href="#"> Privacy Policy </a>
                  <a href="#"> Terms & Condition </a>
                  <a href="#"> Sitemap </a>
              </p>
              <p>© 2025 Centre for Innovative Governance Practices (CIGP) | All Rights Reserved.</p>
          </div>
      </div>
  </div>
</footer>
  <script src="{{ asset('frontend/assets/js/jquery-3.6.3.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.8.2/dist/alpine.min.js"></script>
  <script src="{{ asset('frontend/assets/js/jquery.flexslider.js') }}"></script>
  <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/js/fancybox.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/js/uikit.min.js') }}"></script>
  <script src="{{ asset('frontend/assets/js/main.js') }}"></script>
</body>

</html>