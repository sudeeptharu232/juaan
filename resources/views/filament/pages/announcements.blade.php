@extends('home')
@section('content')
<main class="about-us-main">
    <!-- Hero Section -->

    <section class="recent-announcements-section">
        <div class="container">

            <!-- Section Header -->
            <header class="section-header">
                <h2 class="section-title">{{ $announcementData['hero_title'] }}</h2>
                <div class="section-divider"></div>
            </header>

            <!-- Announcements Grid -->
            <div class="announcements-grid" id="announcementsGrid">
                <!-- Announcements will be dynamically loaded here -->
                {{-- <div class="announcement-card" data-announcement-id="1">
                    <div class="announcement-image-container">
                        <img src="https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400&amp;h=250&amp;fit=crop"
                            alt="Japanese Government (MEXT) Scholarship for Teacher Training Program 2024"
                            class="announcement-image">
                        <div class="announcement-date-badge">July 23, 2020</div>
                    </div>
                    <div class="announcement-content">
                        <h3 class="announcement-title">Japanese Government (MEXT) Scholarship for Teacher Training
                            Program 2024</h3>
                        <p class="announcement-description"></p>
                        <div class="announcement-meta">


                        </div>
                        <div class="announcement-footer">
                            <a href="single-announcement.php?id=1" class="read-more-btn">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div> --}}
                {{-- <div class="announcement-card" data-announcement-id="2">
                    <div class="announcement-image-container">
                        <img src="images/MEXT.jpg" alt="Annual Program 2022" class="announcement-image">
                        <div class="announcement-date-badge"></div>
                    </div>
                    <div class="announcement-content">
                        <h3 class="announcement-title">Annual Program 2022</h3>
                        <p class="announcement-description"></p>
                        <div class="announcement-meta">

                        </div>
                        <div class="announcement-footer">
                            <a href="single-announcement.php?id=2" class="read-more-btn">
                                <span>Read More</span>
                                <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div> --}}
                @if(!empty($latestannouncements))
                @foreach ($latestannouncements as $announcement)
                    
                <div class="announcement-card" data-announcement-id="3">
                    <div class="announcement-image-container">
                        <img src="{{ ('storage/'.$announcement['image']) }}"
                            alt="Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal-Japan Relations"
                            class="announcement-image">
                        <div class="announcement-date-badge">{{ \Carbon\Carbon::parse($announcement['date'])->format('F d, Y') }}</div>
                    </div>
                    <div class="announcement-content">
                        <h3 class="announcement-title">{{$announcement['title']}}</h3>
                        <p class="announcement-description">{{ \Illuminate\Support\Str::limit(strip_tags($announcement['description']), 100, '...') }}</p>
                        <div class="announcement-meta">
                            <div class="meta-item">
                                <i class="fas fa-clock"></i>
                                <span>  @if(!empty($announcement['from_time']))
                                    {{ \Carbon\Carbon::createFromFormat('H:i', $announcement['from_time'])->format('g:i A')
                                    }}
                                    @endif

                                    @if(!empty($announcement['to_time']))
                                    - {{ \Carbon\Carbon::createFromFormat('H:i', $announcement['to_time'])->format('g:i A')
                                    }}
                                    @endif</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>{{ $announcement['location'] }}</span>
                            </div>
                        </div>
                        <div class="announcement-footer">
                            <a href="{{ route('announcement.single', ['slug' => $announcement['slug']]) }}" class="read-more-btn">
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
                    Load More Announcements
                </button>
            </div>

        </div>
    </section>

</main>
@endsection