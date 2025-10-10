@extends('home')
@section('content')

<main class="about-us-main">

    <section class="recent-news-section">

        <div class="container">

            <!-- Section Header -->
            <header class="section-header">
                <h2 class="section-title">{{ $newsData['banner_title'] ?? ''}}</h2>
                <div class="section-divider"></div>
            </header>

            <!-- News Grid -->
            <div class="news-grid" id="newsGrid">

                <!-- News articles will be dynamically loaded here -->
                @if(!empty($latestNews))
                @foreach($latestNews as $article)
                <div class="news-card" data-news-id="1">
                    <div class="news-image-container">

                        <img class="news-image"
                            src="{{ !empty($article['image']) ? asset('storage/' . $article['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                            alt="JUAAN Members Group Photo"
                            onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                        @if($article['date'])

                        <div class="news-date-badge">{{ \Carbon\Carbon::parse($article['date'])->format('F d, Y') }}
                        </div>
                        @endif
                    </div>
                    <div class="news-content">
                        <h3 class="news-title">{{ $article['title'] }}</h3>
                        <p class="news-description">{{ \Illuminate\Support\Str::limit(strip_tags($article['excerpt']),
                            100, '...') }}</p>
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
@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function() {
    let offset = 3; // initial 3 already loaded
    const loadMoreBtn = document.getElementById("loadMoreBtn");
    const newsGrid = document.getElementById("newsGrid");

    loadMoreBtn.addEventListener("click", function() {
        loadMoreBtn.disabled = true;
        loadMoreBtn.innerHTML = `<i class="fas fa-spinner fa-spin"></i> Loading...`;

        fetch(`/news/load-more?offset=${offset}`)
            .then(response => {
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(data => {
                if (data.articles && data.articles.length > 0) {
                    data.articles.forEach(article => {
                        const fromTime = article.from_time
                            ? new Date(`1970-01-01T${article.from_time}:00`).toLocaleTimeString([], {hour:'numeric', minute:'2-digit', hour12:true})
                            : '';
                        const toTime = article.to_time
                            ? new Date(`1970-01-01T${article.to_time}:00`).toLocaleTimeString([], {hour:'numeric', minute:'2-digit', hour12:true})
                            : '';
                        const times = fromTime && toTime ? `${fromTime} - ${toTime}` : fromTime || '';

                        const dateFormatted = article.date 
                            ? new Date(article.date).toLocaleDateString('en-US', {month:'long', day:'2-digit', year:'numeric'})
                            : '';

                        const card = `
                        <div class="news-card">
                            <div class="news-image-container">
                                <img src="/storage/${article.image}" alt="${article.title}" class="news-image">
                                ${dateFormatted ? `<div class="news-date-badge">${dateFormatted}</div>` : ''}
                            </div>
                            <div class="news-content">
                                <h3 class="news-title">${article.title}</h3>
                                <p class="news-description">${stripTags(article.excerpt).slice(0,100)}...</p>
                                <div class="news-meta">
                                    ${times ? `<div class="meta-item"><i class="fas fa-clock"></i><span>${times}</span></div>` : ''}
                                    ${article.location ? `<div class="meta-item"><i class="fas fa-map-marker-alt"></i><span>${article.location}</span></div>` : ''}
                                </div>
                                <div class="news-footer">
                                    <a href="/news/${article.slug}" class="read-more-btn">
                                        <span>Read More</span>
                                        <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>`;
                        newsGrid.insertAdjacentHTML('beforeend', card);
                    });

                    offset += data.articles.length;
                    loadMoreBtn.disabled = false;
                    loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More News`;
                } else {
                    loadMoreBtn.textContent = "No more news";
                    loadMoreBtn.disabled = true;
                }
            })
            .catch(err => {
                console.error(err);
                loadMoreBtn.disabled = false;
                loadMoreBtn.innerHTML = `<i class="fas fa-plus-circle"></i> Load More News`;
            });
    });

    function stripTags(str) {
        return str ? str.replace(/(<([^>]+)>)/gi, "") : "";
    }
});
</script>
@endsection

@endsection