<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUAAN - सदस्यहरूको सशक्तिकरण र समुदायहरूको समृध्दी - नेपाल जापान सम्बन्धहरूमा मजबुती</title>
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/benefits.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/table-controls.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo-section">
                    <a href="">
                        <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="JUAAN Logo"
                            class="logo"></a>
                    <div class="org-info">
                        <!-- <h1>JUAAN</h1> -->
                        <p style="color:#2c5aa0; font-weight:bold;">{{ $settings['logo_text'] }}</p>
                    </div>
                </div>
                <nav class="navigation">
                    <ul class="nav-menu">
                        <li><a href="/">Home</a></li>
                        <li class="dropdown">
                            <a href="/about" class="dropdown-toggle">About Us <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="president-message">Message from President</a></li>
                                <li><a href="/about">About JUAAN</a></li>
                                <li><a href="/members">Members</a></li>
                                <li><a href="/past-president">Past Presidents</a></li>
                                <li class="dropdown">
                                    <!-- Main Executives Dropdown -->
                                    <a href="#executives" class="dropdown-toggle">Executives <i
                                            class="fas fa-chevron-down"></i></a>
                                    <ul class="dropdown-menu">
                                        <li><a href="/executive-members/2025-2027">Executive Committee 2025-2027</a>
                                        </li>
                                        <li><a href="/executive-members/2023-2025">Executive Committee 2023-2025</a>
                                        </li>
                                        <li><a href="/executive-members/2021-2023">Executive Committee 2021-2023</a>
                                        </li>
                                        <li><a href="/executive-members/2019-2021">Executive Committee 2019-2021</a>
                                        </li>

                                    </ul>
                                </li>

                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#news" class="dropdown-toggle">News <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="/news">News</a></li>
                                <li><a href="/events">Events</a></li>
                                <li><a href="/announcements">Announcements</a></li>
                            </ul>
                        </li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle">Resources <i class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="/document">Document</a></li>
                                <li><a href="/imanishi">Imanishi</a></li>
                            </ul>
                        </li>
                        <li><a href="/gallery">Gallery</a></li>
                        <li><a href="/member-benefits">Member Benefits</a></li>
                        <li><a href="/contact">Contact</a></li>
                        <li class="dropdown">
                            <a href="/login" class="dropdown-toggle">Login/Register <i
                                    class="fas fa-chevron-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="/login">Login</a></li>
                                <li><a href="/member-registration">Register</a></li>
                            </ul>
                        </li>
                    </ul>
                </nav>
                <div class="mobile-menu-toggle">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </header>
    @yield('content')
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>How to Find Us</h3>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> {{ $settings['address']??'' }}</p>
                        <p><i class="fas fa-phone"></i> {{ $settings['contact_number']?? '' }}</p>
                        <p><i class="fas fa-envelope"></i> {{ $settings['contact_email']?? '' }}</p>
                    </div>
                    <!-- <div class="map-placeholder">
                        <img src="/placeholder.svg?height=200&width=300" alt="Location Map">
                    </div> -->
                </div>
                <div class="footer-section">
                    <h3>{{ $settings['quick_links']['title'] }}</h3>
                    <ul class="footer-links">

                        @if(!empty($settings['quick_links']['links']))
                        @foreach ($settings['quick_links']['links'] as $link)
                        <li>
                            <a href="{{ $link['url'] }}"> {{ $link['label'] }} </a>
                        </li>
                        @endforeach
                        @endif
                    </ul>
                    {{-- <ul class="footer-links">
                        <li><a href="/announcements">Announcements</a></li>
                        <li><a href="/about-us">About Us</a></li>
                        <li><a href="/executive-members">Executive Committee 2025-2027</a></li>
                        <li><a href="/members">Members</a></li>
                        <li><a href="/contact">Contact</a></li>
                        <li><a href="/member-benefits">Member Benefits</a></li>
                    </ul> --}}
                </div>
                <div class="footer-section">
                    <h3>{{ $settings['resources_links']['title'] }}</h3>
                    <ul class="footer-links">
                        @if(!empty($settings['resources_links']['links']))
                        @foreach ($settings['resources_links']['links'] as $link)
                        <li>
                            <a href="{{ $link['url'] }}"> {{ $link['label'] }} </a>
                        </li>
                        @endforeach
                        @endif
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Follow Us</h3>
                    <div class="social-links">
                        @if(!empty($settings['social_links']))
                        @foreach ($settings['social_links'] ?? [] as $social)
                        <a href="{{ $social['url'] }}"><i
                                class="fab fa-{{ \Illuminate\Support\Str::lower($social['label']) }}"></i></a>
                        @endforeach
                        @endif
                        {{-- <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a> --}}
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 JUAAN - Japan University Alumni Association Nepal. All rights reserved.</p>
            </div>
        </div>
    </footer>
    @yield('scripts')
    @stack('login')

    <script src="{{ asset('frontend/assets/js/script.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/members.js') }}"></script>
    {{-- <script src="{{ asset('frontend/assets/js/single-event.js') }}"></script> --}}
    <script src="{{ asset('frontend/assets/js/past-president.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/executive-members.js') }}"></script>

</body>

</html>