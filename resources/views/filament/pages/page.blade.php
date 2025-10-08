@extends('home')
@section( 'content')
<!-- Hero Section -->

<div class="hero-slider-rounded-container">
    <section class="hero-slider">
        <div class="slider-container">
            @if(!empty($homepage_banners))
                @foreach ($homepage_banners as $banner)
                     <div class="slide">
                <img src="{{ asset('storage/'.$banner['image']) }}" alt="JUAAN Members Group Photo"
                    class="hero-image">
                <div class="slide-content">
                    <h2>{{ $banner['title'] }}</h2>
                    <p>{{ $banner['description'] }}
                    </p>
                </div>
            </div>
                @endforeach
            @endif
           
           
        </div>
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
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="Executive Committee">
                <div class="card-content">
                    <h3>Executive Committee</h3>
                    <p>Meet our dedicated leadership team working to strengthen Japan-Nepal educational ties.</p>
                    <a href="./pages/executive-members.php" class="btn-primary">Learn More</a>
                </div>
            </div>
            <div class="access-card">
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="About Us">
                <div class="card-content">
                    <h3>About JUAAN</h3>
                    <p>Discover our mission, vision, and commitment to fostering academic excellence and cultural
                        exchange.</p>
                    <a href="./pages/about-us.php" class="btn-primary">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Recent News -->
<section class="recent-news">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Recent News</h2>
            <!-- <a href="#news" class="view-all-btn">View All News</a> -->
        </div>
        <div class="news-grid">
            @if(!empty($news))
            @foreach ($news as $news)
            <article class="news-item">
                <img src="{{ asset('storage/'.$news['image']) }}" alt="News 3">
                <div class="news-content">
                    <span class="news-date">{{ \Carbon\Carbon::parse($news['date'])->format('F j, Y') }}</span>
                    <h3>{{ $news['title'] }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($news['excerpt'], 100, '...') }}</p>
                    <a href="#" class="read-more">Read More</a>
                </div>
            </article>
            @endforeach



            @endif

        </div>
        <div class="view-all-buttons ">
            <a href="/pages/news.php" class="view-all-btn">View All News</a>
        </div>

    </div>
</section>

<!-- Recent Events -->
<section class="recent-events">
    <div class="container">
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
            @if(!empty($events))
            @foreach ($events as $event)
            <div class="event-item">
                <div class="event-content">
                    <h3>{{ $event['title'] }}</h3>
                    <p>{{ \Illuminate\Support\Str::limit($event['description'], 100, '...') }}</p>
                    <span class="event-location"><i class="fas fa-map-marker-alt"></i> Lalitpur, Nepal</span>
                </div>
            </div>
            @endforeach



            @endif

        </div>
        <div class="view-all-buttons-home-events">
            <a href="pages/events.php" class="view-all-btn-home-events">View All Events</a>
        </div>
    </div>
</section>



<!-- Recently Uploaded -->
<section class="recently-uploaded">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Recently Uploaded</h2>
            <!-- <a href="#gallery" class="view-all-btn">View Gallery</a> -->
        </div>
        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="JUAAN Members Group Photo"
                    class="hero-image">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="JUAAN Members Group Photo"
                    class="hero-image">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="JUAAN Members Group Photo"
                    class="hero-image">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
            <div class="gallery-item">
                <img src="{{ asset('frontend/assets/images/juaan-logo.jpg') }}" alt="JUAAN Members Group Photo"
                    class="hero-image">
                <div class="gallery-overlay">
                    <i class="fas fa-search-plus"></i>
                </div>
            </div>
        </div>
        <div class="view-all-buttons">
            <a href="/pages/gallery.php" class="view-all-btn">View Gallery</a>
        </div>
    </div>
</section>

@endsection