@extends('home')
@section('content')

<section class="news-details-section">
    <span class="section-header"></span>
    <header class="section-header">
        <h2 class="section-title">News Details</h2>
        <div class="section-divider"></div>
    </header>
    <div class="container">
        <div class="news-details-container">
            <!-- News Information -->
            <div class="news-info-wrapper">
                <div class="news-image-wrapper">
                    {{-- <img src="{{ asset('storage/'.$news['image']) }}" alt="News Image" class="news-detail-image"
                        id="newsImage"> --}}
                    <img id="newsImage" class="news-detail-image"
                        src="{{ !empty($news['image']) ? asset('storage/' . $news['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                        alt="JUAAN Members Group Photo"
                        onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                </div>
                <div class="news-meta-info">
                    <div class="news-date-display" id="newsDate">
                        <i class="fas fa-calendar-alt"></i>
                        <span>{{ \Carbon\Carbon::parse($news['date'])->format('F j, Y') }}</span>
                    </div>
                </div>

                <h1 class="news-title-main" id="newsTitle">{{ $news['title'] ?? '' }}</h1>

                <div class="news-description" id="newsDescription">
                    <p>{!! $news['excerpt'] !!}</p>
                </div>

                <div class="news-content" id="newsContent">
                    <!-- Full news content will be loaded here -->

                </div>

                <!-- Action Buttons -->
                <div class="news-actions">
                    <button class="action-btn share-btn" id="shareBtn">
                        <i class="fas fa-share-alt"></i>
                        Share News
                    </button>
                    <a href="{{ asset('news') }}" class="action-btn back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Back to News
                    </a>
                </div>
            </div>
        </div>

        <!-- Related News Section -->
        <!-- <div class="related-news-section"> -->
        <!-- <h3 class="related-news-title">Other News</h3> -->
        <!-- <div class="related-news-grid" id="relatedNews"> -->
        <!-- Related news will be loaded here -->
        <!-- </div> -->
        <!-- </div> -->
    </div>
</section>
@section('scripts')
<script>
    document.getElementById('shareBtn').addEventListener('click', async () => {
    const shareData = {
        title: document.title, // You can customize this
        text: 'Check out this announcement!',
        url: window.location.href // Current page URL
    };

    if (navigator.share) {
        try {
            await navigator.share(shareData);
            console.log('Event shared successfully!');
        } catch (err) {
            console.error('Error sharing:', err);
        }
    } else {
        // Fallback: copy URL to clipboard
        try {
            await navigator.clipboard.writeText(shareData.url);
            alert('URL copied to clipboard!');
        } catch (err) {
            alert('Could not copy URL. Please copy manually.');
            console.error(err);
        }
    }
});

</script>

@endsection

@endsection