@extends('home')
@section('content')
<main class="about-us-main">
    <!-- Hero Section -->

    <section class="recent-announcements-section">
        <div class="container">

            <!-- Section Header -->
            <header class="section-header">
                <h2 class="section-title">{{ $announcementData['hero_title']?? '' }}</h2>
                <div class="section-divider"></div>
            </header>

            <!-- Announcements Grid -->
            <div class="announcements-grid" id="announcementsGrid">
             
                @if(!empty($latestannouncements))
                @foreach ($latestannouncements as $announcement)
                    
                <div class="announcement-card" data-announcement-id="3">
                    <div class="announcement-image-container">
                       <img class="hero-image"
                    src="{{ !empty($announcement['image']) ? asset('storage/' . $announcement['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                    alt="JUAAN Members Group Photo"
                    onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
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
@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    let offset = 3; // initial 3 already loaded
    const loadMoreBtn = document.getElementById("loadMoreBtn");
    const announcementsGrid = document.getElementById("announcementsGrid");

    loadMoreBtn.addEventListener("click", function() {
        loadMoreBtn.disabled = true;
        loadMoreBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading...`;

        fetch(`/announcements/load-more?offset=${offset}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.announcements && data.announcements.length > 0) {
                    data.announcements.forEach(announcement => {
                        const fromTime = announcement.from_time
                            ? new Date(`1970-01-01T${announcement.from_time}:00`).toLocaleTimeString([], {hour:'numeric', minute:'2-digit', hour12:true})
                            : '';
                        const toTime = announcement.to_time
                            ? new Date(`1970-01-01T${announcement.to_time}:00`).toLocaleTimeString([], {hour:'numeric', minute:'2-digit', hour12:true})
                            : '';
                        const times = fromTime && toTime ? `${fromTime} - ${toTime}` : fromTime || '';

                        const card = `
                        <div class="announcement-card">
                            <div class="announcement-image-container">
                                <img src="/storage/${announcement.image}" alt="${announcement.title}" class="announcement-image">
                                <div class="announcement-date-badge">${new Date(announcement.date).toLocaleDateString('en-US', { month:'long', day:'2-digit', year:'numeric' })}</div>
                            </div>
                            <div class="announcement-content">
                                <h3 class="announcement-title">${announcement.title}</h3>
                                <p class="announcement-description">${stripTags(announcement.description).slice(0,100)}...</p>
                                <div class="announcement-meta">
                                    ${times ? `<div class="meta-item"><i class="fas fa-clock"></i><span>${times}</span></div>` : ''}
                                    ${announcement.location ? `<div class="meta-item"><i class="fas fa-map-marker-alt"></i><span>${announcement.location}</span></div>` : ''}
                                </div>
                                <div class="announcement-footer">
                                    <a href="/announcement/${announcement.slug}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>`;
                        announcementsGrid.insertAdjacentHTML('beforeend', card);
                    });

                    offset += data.announcements.length;
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More Announcements`;
                } else {
                    loadMoreBtn.textContent = "No more announcements";
                    loadMoreBtn.disabled = true;
                }
            })
            .catch(err => {
                console.error(err);
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More Announcements`;
            });
    });

    // helper to strip HTML tags
    function stripTags(str) {
        return str ? str.replace(/(<([^>]+)>)/gi, "") : "";
    }
});
</script>
@endsection

@endsection