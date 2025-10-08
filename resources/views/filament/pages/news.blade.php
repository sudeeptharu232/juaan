@extends('home')
@section('content')

<main class="about-us-main">

    <section class="recent-news-section">

        <div class="container">

            <!-- Section Header -->
            <header class="section-header">
                <h2 class="section-title">{{ $newsData['banner_title'] }}</h2>
                <div class="section-divider"></div>
            </header>

            <!-- News Grid -->
            <div class="news-grid" id="newsGrid">

                <!-- News articles will be dynamically loaded here -->
                @if(!empty($latestNews))
                @foreach($latestNews as $article)
                <div class="news-card" data-news-id="1">
                    <div class="news-image-container">
                        <img src="{{ asset('storage/'.$article['image']) }}" alt="JUAAN Seminar 2024"
                            class="news-image">
                        @if($article['date'])

                        <div class="news-date-badge">{{ \Carbon\Carbon::parse($article['date'])->format('F d, Y') }}
                        </div>
                        @endif
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">{{ $article['title'] }}</h3>
                        <p class="news-description">{{ \Illuminate\Support\Str::limit(strip_tags($article['excerpt']), 100, '...') }}</p>
                        <div class="news-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>
                                    @if(!empty($article['from_time']))
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $article['from_time'])->format('g:i A')
                                    }}
                                    @endif

                                    @if(!empty($article['to_time']))
                                    - {{ \Carbon\Carbon::createFromFormat('H:i', $article['to_time'])->format('g:i A')
                                    }}
                                    @endif
                                </span>
                            </div>

                            @if(!empty($article['location']))

                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $article['location'] }}</span>
                            </div>
                            @endif

                        </div>
                        <div class="news-footer">
                            <a href="{{ route('news.single', ['slug' => $article['slug']]) }}" class="read-more-btn">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
                {{-- <div class="news-card" data-news-id="2">
                    <div class="news-image-container">
                        <img src="/images/juaan.jpg"
                            alt="जापान अध्ययन गर्न जाने नेपाली विद्यार्थी बढिरहेकोमा सञ्चार मन्त्री शर्माद्वारा खुसी व्यक्त"
                            class="news-image">
                        <div class="news-date-badge"></div>
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">जापान अध्ययन गर्न जाने नेपाली विद्यार्थी बढिरहेकोमा सञ्चार मन्त्री
                            शर्माद्वारा खुसी व्यक्त</h3>
                        <p class="news-description"></p>
                        <div class="news-meta">


                        </div>
                        <div class="news-footer">
                            <a href="single-news.php?id=2" class="read-more-btn">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="news-card" data-news-id="3">
                    <div class="news-image-container">
                        <img src="https://images.unsplash.com/photo-1480796927426-f609979314bd?w=400&amp;h=250&amp;fit=crop"
                            alt="Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal-Japan Relations"
                            class="news-image">
                        <div class="news-date-badge">May 24, 2019</div>
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal-Japan
                            Relations</h3>
                        <p class="news-description">A comprehensive dialogue series exploring Japan's foreign policy in
                            the Reiwa era and its implications for Nepal-Japan bilateral relations</p>
                        <div class="news-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>2:00 PM - 5:00 PM</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>Kathmandu Hotel, Nepal</span>
                            </div>
                        </div>
                        <div class="news-footer">
                            <a href="single-news.php?id=3" class="read-more-btn">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div> --}}

            </div>

            <!-- Load More Button -->
            <div class="load-more-section">
                <button class="load-more-btn" id="loadMoreBtn">
                    <i class="fas fa-plus-circle"></i>
                    Load More News
                </button>
            </div>

        </div>
    </section>

</main>

@endsection