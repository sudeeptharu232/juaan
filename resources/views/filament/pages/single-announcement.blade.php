@extends('home')
@section('content')
<main class="single-announcement-main">


    <!-- Announcement Details Section -->
    <section class="announcement-details-section">
        <span class="section-header"></span>
        <header class="section-header">
            <h2 class="section-title">Announcement Details</h2>
            <div class="section-divider"></div>
        </header>
        <div class="container">
            <!-- Announcement Image -->
            <!-- <div class="announcement-image-wrapper">
                        <img src="/placeholder.svg" alt="Announcement Image" class="announcement-detail-image" id="announcementImage">
                    </div> -->

            <!-- Announcement Information -->
            <div class="announcement-details-container">
                <div class="announcement-info-wrapper">
                    <div class="announcement-image-wrapper">
                        {{-- <img src="{{ asset('storage/'.$announcement['image']) }}" alt="Announcement Image"
                            class="announcement-detail-image" id="announcementImage"> --}}
                        <img id="announcementImage" class="announcement-detail-image"
                            src="{{ !empty($announcement['image']) ? asset('storage/' . $announcement['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                            alt="JUAAN Members Group Photo"
                            onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                    </div>
                    <h1 class="announcement-title-main" id="announcementTitle">{{ $announcement['title'] }}</h1>
                    <div class="announcement-meta-info">
                        <div class="announcement-date-display" id="announcementDate">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ \Carbon\Carbon::parse($announcement['date'])->format('F j, Y') }}</span>
                        </div>
                        <div class="announcement-time-display" id="announcementTime" style=""><i
                                class="fas fa-clock"></i>{{ \Carbon\Carbon::createFromFormat('H:i',
                            $announcement['from_time'])->format('g:i A') }}</div>
                        <div class="announcement-location-display" id="announcementLocation"><i
                                class="fas fa-map-marker-alt"></i> {{ $announcement['location'] ?? '' }}</div>
                        <div class="announcement-status-badge" id="announcementStatus">Active</div>
                    </div>
                    <div class="announcement-content" id="announcementContent">
                        <!-- Full announcement content will be loaded here -->
                        <p>{!! $announcement['description'] !!}</p>
                    </div>
                    <div class="announcement-actions">
                        <button class="action-btn share-btn" id="shareBtn">
                            <i class="fas fa-share-alt"></i>
                            Share Announcement
                        </button>
                        <a href="{{ asset('announcements') }}" class="action-btn back-btn">
                            <i class="fas fa-arrow-left"></i>
                            Back to Announcements
                        </a>
                    </div>
                </div>
            </div>


            <!-- Related Announcements Section -->
            <!-- <div class="related-announcements-section"> -->
            <!-- <h3 class="related-announcements-title">Other Announcements</h3> -->
            <!-- <div class="related-announcements-grid" id="relatedAnnouncements"> -->
            <!-- Related announcements will be loaded here -->
            <!-- </div> -->
            <!-- </div> -->
        </div>
    </section>
</main>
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