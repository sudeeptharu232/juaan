@extends('home')
@section('content')
 <main class="about-us-main">
 

    <section class="recent-events-section">
        <div class="container">
            
            <!-- Section Header -->
            <header class="section-header">
                <h2 class="section-title">{{ $eventsData['banner_title'] }}</h2>
                <div class="section-divider"></div>
            </header>

            <!-- Events Grid -->
            <div class="events-grid" id="eventsGrid">
                <!-- Events will be dynamically loaded here -->
                @if(!empty($latestEvents))
                    @foreach ($latestEvents as $event)
                        
                    <div class="event-card observed" data-event-id="1" style="opacity: 1; transform: translateY(0px); transition: opacity 0.6s, transform 0.6s;">
                        <div class="event-image-container">
                            <img src="{{ ('storage/'.$event['image']) }}" alt="COVID-19 PANDEMIC: AN OVERVIEW" class="event-image">
                            <div class="event-date-badge">{{ \Carbon\Carbon::parse($event['date'])->format('F d, Y') }}</div>
                            <div class="event-status status-{{ \Illuminate\Support\Str::lower($event['status']) }}">{{ $event['status'] ?? '' }}</div>
                        </div>
                        <div class="event-content">
                            <h3 class="event-title">{{ $event['title'] }}</h3>
                            <p class="event-description">{{ \Illuminate\Support\Str::limit(strip_tags($event['description']), 100, '...') }}</p>
                            <div class="event-meta">
                                <div class="meta-item">
                                    <i class="fas fa-clock"></i>
                                    <span>@if(!empty($event['time']))
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $event['time'])->format('g:i A')
                                    }}
                                    @endif</span>
                                </div>
                                <div class="meta-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $event['location'] ?? '' }}</span>
                                </div>
                            </div>
                            <div class="event-footer">
                                <a href="{{ route('event.single', ['slug' => $event['slug']]) }}" class="read-more-btn">
                                    <span>Read More</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
               
            </div>

            <!-- Load More Button -->
            <div class="load-more-section">
                <button class="load-more-btn" id="loadMoreBtn">
                    <i class="fas fa-plus-circle"></i>
                    Load More Events
                </button>
            </div>

        </div>
    </section>
 
    </main>

@endsection