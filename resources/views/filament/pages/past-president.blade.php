@extends('home')
@section('content')

<main class="main-content">


    <!-- Timeline Section -->
    <section class="timeline-section">
        <div class="container">
            <div class="timeline-header">
                <h3 class="timeline-title">{{ $presidents['title'] ?? ''}}</h3>
                <p class="timeline-subtitle">{{$presidents['subtitle'] ?? ''}}</p>
            </div>

            <div class="timeline-container" id="timelineContainer">
                <!-- Timeline items will be dynamically loaded here -->
            </div>
        </div>
    </section>

    <!-- Presidents Grid Section -->
    <section class="presidents-section">
        <div class="container">


            <!-- Loading State -->
            <div class="loading-state" id="loadingState">
                <div class="loading-spinner"></div>
                <p>Loading past presidents...</p>
            </div>

            <!-- Presidents Grid -->
            <div class="presidents-grid" id="presidentsGrid" style="display: none;">
                <!-- Presidents will be dynamically loaded here -->
            </div>
        </div>
    </section>


    <div class="modal-overlay" id="presidentModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title">President Details</h2>
                <button class="modal-close" id="modalClose" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="president-profile">
                    <div class="profile-image-container">
                        <img id="modalProfileImage" src="/placeholder.svg?height=200&width=200" alt="Profile Picture"
                            class="profile-image">
                        <div class="profile-badge" id="modalBadge">Past President</div>
                    </div>
                    <div class="profile-info">
                        <h3 id="modalPresidentName" class="president-name">President Name</h3>
                        <p id="modalPresidentTenure" class="president-tenure">Tenure Period</p>
                        <div class="president-details">
                            <div class="detail-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span id="modalEducation">Educational Background</span>
                            </div>
                            <div class="detail-item">
                                <i class="fas fa-briefcase"></i>
                                <span id="modalProfession">Professional Background</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="president-achievements">
                    <h4><i class="fas fa-trophy"></i> Key Achievements</h4>
                    <ul id="modalAchievements" class="achievements-list">
                        <!-- Achievements will be populated here -->
                    </ul>
                </div>

                <div class="president-description">
                    <h4><i class="fas fa-info-circle"></i> About</h4>
                    <div id="modalDescription" class="description-content">
                        <!-- Description will be populated here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
    // Pass PHP array to JS
  const pastPresidents = @json($presidents['presidents'] ?? []);
            const storageBaseUrl = "{{ asset('storage') }}";

    window.executivesData = @json(array_values($filteredMembers ?? []));

  console.log(pastPresidents)
</script>

@endsection