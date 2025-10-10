@extends('home')
@section( 'content')
<!-- Hero Section -->

<div class="hero-slider-rounded-container">
    <section class="hero-slider">
        <div class="slider-container">
            @if(!empty($homepage_banners))
            @foreach ($homepage_banners as $index=>$banner)
            <div class="slide {{ $index === 0 ? 'active' : '' }}">
               
                <img class="hero-image"
                    src="{{ !empty($banner['image']) ? asset('storage/' . $banner['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="JUAAN Members Group Photo"
                    onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                <div class="card-content">
                    <div class="slide-content">
                        <h2>{{ $banner['title'] ?? ''}}</h2>
                        <p style="color: white">{{ $banner['description'] ?? ''}}
                        </p>
                    </div>
                </div>
            </div>
             @endforeach
                @endif
            <div class="slider-controls">
                <button class="prev-btn"><i class="fas fa-chevron-left"></i></button>
                <button class="next-btn"><i class="fas fa-chevron-right"></i></button>
            </div>
            <div class="slider-dots">
                <span class="dot active" data-slide="0"></span>
                <span class="dot" data-slide="1"></span>
                <span class="dot" data-slide="2"></span>
            </div>
    </section>
</div>



<!-- Quick Access Section -->
<section class="quick-access ">
    <div class="container">
        <h2 class="quick-access-title text-align:center">Quick Access</h2>
        <div class="quick-access-grid">
            <div class="access-card">
                <img src="{{ !empty($message['image']) ? asset('storage/' . $message['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="About Us" onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                <div class="card-content">
                    <h3>{{ $message['main_title'] }}</h3>
                    <p>{!! \Illuminate\Support\Str::limit(preg_replace('/<h[1-6][^>]*>.*?<\/h[1-6]>/', '',
                                $message['body']), 200, '...') !!}</p>
                    <a href="/president-message" class="btn-primary">Learn More</a>
                </div>
            </div>
            @php
            // dd($message)
            @endphp
            <div class="access-card">
                <img src="{{ !empty($about['banner_image']) ? asset('storage/' . $about['banner_image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="About Us" onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                <div class="card-content">
                    <h3>{{ $about['banner_title'] }}</h3>
                    <p>{!! \Illuminate\Support\Str::limit(preg_replace('/<h[1-6][^>]*>.*?<\/h[1-6]>/', '',
                                $about['about_content']), 100, '...') !!}</p>
                    <a href="{{ asset('about') }}" class="btn-primary">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent News -->
<section class="recent-news">
    <div class="container">
        @if(!empty($news))
        <div class="section-header">

            <h2 class="section-title">Recent News</h2>
            <!-- <a href="#news" class="view-all-btn">View All News</a> -->
        </div>
        <div class="news-grid">

            @foreach ($news as $news)
            <article class="news-item">
                <img src="{{ !empty($news['image']) ? asset('storage/' . $news['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="About Us" onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                <div class="news-content">
                    <span class="news-date">{{ \Carbon\Carbon::parse($news['date'])->format('F j, Y') }}</span>
                    <h3 style="color: white">{{ $news['title'] }}</h3>
                    <p style="color:white">{{ \Illuminate\Support\Str::limit($news['excerpt'], 100, '...') }}</p>
                    <a href="#" class="read-more">Read More</a>
                </div>
            </article>
            @endforeach




        </div>
        <div class="view-all-buttons ">
            <a href="{{ asset('news') }}" class="view-all-btn">View All News</a>
        </div>
        @endif


    </div>
</section>

<!-- Recent Events -->
<section class="recent-events">
    <div class="container">
        @if(!empty($events))

        <div class="section-header">
            <h2 class="home-recent-section-title">Recent Events</h2>
            <!-- <a href="#events" class="view-all-btn">View All Events</a> -->
        </div>
        <div class="events-grid">
            {{-- <div class="event-item">
                <div class="event-content">
                    <h3>Cultural Exchange Program</h3>
                    <p>Join us for an evening of cultural exchange ...</p>
                    <span class="event-location"><i class="fas fa-map-marker-alt"></i> Kathmandu, Nepal</span>
                </div>
            </div> --}}
            @foreach ($events as $event)
            <div class="event-item">
                <div class="event-content">
                    <h3>{{ $event['title'] }}</h3>
                    <p>{!! \Illuminate\Support\Str::limit(preg_replace('/<h[1-6][^>]*>.*?<\/h[1-6]>/', '',
                                $event['description']), 100, '...') !!}</p>
                    <span class="event-location"><i class="fas fa-map-marker-alt"></i> Lalitpur, Nepal</span>
                </div>
            </div>
            @endforeach




        </div>
        <div class="view-all-buttons-home-events">
            <a href="{{ asset('events') }}" class="view-all-btn-home-events">View All Events</a>
        </div>
        @endif

    </div>
</section>



<!-- Recently Uploaded -->
<section class="recently-uploaded">
    <div class="container">
        @if(!empty($galleries))

        <div class="section-header">
            <h2 class="section-title">Recently Uploaded</h2>
            <!-- <a href="#gallery" class="view-all-btn">View Gallery</a> -->
        </div>
        <div class="gallery-grid">
            @foreach ($galleries as $gallery)

            <div class="gallery-item">
                <img src="{{ !empty($gallery['image']) ? asset('storage/' . $gallery['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="{{ $gallery['alt'] }}"
                    onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            @endforeach


        </div>
        <div class="view-all-buttons">
            <a href="/gallery" class="view-all-btn">View Gallery</a>
        </div>
        @endif

    </div>
</section>

@endsection