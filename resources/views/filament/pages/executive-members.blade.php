@extends('home')

@section('content')
   <section class="members-section">
        <div class="container">
            <!-- Section Header -->
            <header class="section-header">
                <span class="section-header"></span>
                <h2 class="section-title">{{ $executives['title'] ?? ''}}</h2>
                <p class="section-description">{{ $executives['subtitle'] ?? ''}}</p>
                <div class="section-divider"></div>
            </header>

            <!-- Loading State -->
            <div class="loading-state" id="loadingState">
                <div class="loading-spinner"></div>
                <p>Loading executive members...</p>
            </div>

            <!-- Members Grid -->
            <div class="members-grid" id="membersGrid" style="display: none;">
                <!-- Members will be dynamically loaded here -->
            </div>
        </div>
    </section>

    <!-- Member Detail Modal -->
    <div class="modal-overlay" id="memberModal">
        <div class="modal-container">
            <div class="modal-header">
                <h2 class="modal-title">Member Details</h2>
                <button class="modal-close" id="modalClose" aria-label="Close modal">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="member-profile">
                    <div class="profile-image-container">
                        <img id="modalProfileImage" src="/placeholder.svg?height=150&width=150" alt="Profile Picture" class="profile-image">
                        <div class="profile-badge" id="modalBadge">Executive</div>
                    </div>
                    <div class="profile-info">
                        <h3 id="modalMemberName" class="member-name">Member Name</h3>
                        <p id="modalMemberDesignation" class="member-designation">Designation</p>
                        <div class="member-tenure">
                            <i class="fas fa-calendar-alt"></i>
                            <span id="modalTenure">2023 - 2025</span>
                        </div>
                    </div>
                </div>

                <div class="member-details">
                    <div class="detail-section contact-section">
                        <h4><i class="fas fa-address-card"></i> Contact Information</h4>
                        <div class="contact-grid">
                            <div class="contact-item">
                                <i class="fas fa-envelope"></i>
                                <div>
                                    <label>Email</label>
                                    <span id="modalMemberEmail">email@example.com</span>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-phone"></i>
                                <div>
                                    <label>Phone</label>
                                    <span id="modalMemberPhone">+977-1-234567</span>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <div>
                                    <label>Location</label>
                                    <span id="modalMemberLocation">Kathmandu, Nepal</span>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="fas fa-briefcase"></i>
                                <div>
                                    <label>Organization</label>
                                    <span id="modalMemberOrganization">Organization Name</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="detail-section background-section">
                        <h4><i class="fas fa-user-graduate"></i> Background & Experience</h4>
                        <div class="background-content">
                            <div class="background-item">
                                <strong>Education:</strong>
                                <span id="modalEducation">Educational background</span>
                            </div>
                            <div class="background-item">
                                <strong>Professional Experience:</strong>
                                <span id="modalExperience">Professional experience details</span>
                            </div>
                            <div class="background-item">
                                <strong>Specialization:</strong>
                                <span id="modalSpecialization">Area of expertise</span>
                            </div>
                        </div>
                    </div>

                    <div class="detail-section description-section">
                        <h4><i class="fas fa-info-circle"></i> About</h4>
                        <div class="description-content" id="modalDescription">
                            <p>Member description and background information will be displayed here.</p>
                        </div>
                    </div>

                    <div class="detail-section responsibilities-section">
                        <h4><i class="fas fa-tasks"></i> Key Responsibilities</h4>
                        <ul class="responsibilities-list" id="modalResponsibilities">
                            <li>Responsibility 1</li>
                            <li>Responsibility 2</li>
                            <li>Responsibility 3</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    <script>
            const storageBaseUrl = "{{ asset('storage') }}";

    // Pass the Laravel $executives array to JavaScript
    window.executivesData = @json(array_values($filteredMembers ?? []));
</script>
@endsection