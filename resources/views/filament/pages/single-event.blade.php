@extends('home')
@section('content')

<main class="single-event-main">
    <!-- Hero Section -->
    @php
    @endphp
    <!-- Event Details Section -->
    <section class="event-details-section">
        <span class="section-header"></span>
        <header class="section-header">
            <h2 class="section-title">Event Details</h2>
            <div class="section-divider"></div>
        </header>
        <div class="container">
            <div class="event-details-container">

                <!-- Event Information -->
                <div class="event-info-wrapper">
                    <!-- Event Image -->
                    <div class="event-image-wrapper">
                        {{-- <img src="{{ asset('storage/'.$event['image']) }}" alt="Event Image"
                            class="event-detail-image" id="eventImage"> --}}
                        <img id="eventImage" class="event-detail-image"
                            src="{{ !empty($news['image']) ? asset('storage/' . $news['image']) : asset('frontend/assets/images/juaan-logo.jpg') }}"
                            alt="JUAAN Members Group Photo"
                            onerror="this.src='{{ asset('frontend/assets/images/juaan-logo.jpg') }}';">
                        <div
                            class="event-status status-{{ isset($event['status']) ? \Illuminate\Support\Str::lower($event['status']) : '' }}">
                            {{ $event['status'] ?? '' }}
                        </div>
                    </div>
                    <h1 class="event-title-main" id="eventTitle">{{ $event['title'] ?? '' }}</h1>
                    <div class="event-meta-info">
                        <div class="event-date-display" id="eventDate">
                            <i class="fas fa-calendar-alt"></i>
                            <span>{{ \Carbon\Carbon::parse($event['date'])->format('F j, Y') }}</span>
                        </div>
                        <div class="event-time-display" id="eventTime">
                            <i class="fas fa-clock"></i>
                            <span>{{ \Carbon\Carbon::createFromFormat('H:i', $event['time'])->format('g:i A') }}</span>
                        </div>
                        <div class="event-location-display" id="eventLocation">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>{{ $event['location'] ?? '' }}</span>
                        </div>
                    </div>
                    <div class="event-description" id="eventDescription">
                        <p>{!! $event['description'] !!}</p>
                    </div>
                    <div class="event-content" id="eventContent">
                        <!-- Full event content will be loaded here -->
                    </div>
                    <!-- Action Buttons -->
                    <div class="event-actions">
                        <button class="action-btn share-btn" id="shareBtn">
                            <i class="fas fa-share-alt"></i>
                            Share Event
                        </button>
                        <a href="{{ asset('events') }}" class="action-btn back-btn">
                            <i class="fas fa-arrow-left"></i>
                            Back to Events
                        </a>
                    </div>
                </div>
            </div>

            <!-- Related Events Section -->
            <!-- <div class="related-events-section"> -->
            <!-- <h3 class="related-events-title">Other Events</h3> -->
            <!-- <div class="related-events-grid" id="relatedEvents"> -->
            <!-- Related events will be loaded here -->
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