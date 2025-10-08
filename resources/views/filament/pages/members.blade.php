@extends('home')

@section('content')
<main class="about-us-main">
  <!-- Hero Section -->
  <!-- <section class="hero-section">
            <div class="hero-background">
        <img src="/images/JUAAN_20220805173521.jpg" alt="JUAAN Members Group Photo" class="hero-image">
            <div class="hero-overlay"></div>
            </div>
            <div class="hero-content">
            <div class="container">
                <h1 class="hero-title">MEMBERS</h1>
            
                <nav class="breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb-list">
                    <li class="breadcrumb-item">
                    <a href="../index.php" class="breadcrumb-link">Home</a>
                    </li>
                    <li class="breadcrumb-separator">/</li>
                    <li class="breadcrumb-item current" aria-current="page">Members</li>
                </ol>
                </nav>
            </div>
            </div>
        </section> -->

  <section class="members-section">
    <div class="container">
      <!-- Section Header -->
      <header class="section-header">
        <div class="header-content">
          <div class="header-text">
            <h2 class="section-title">Our Alumni Network</h2>
            <p class="section-description">Connect with our distinguished alumni community from Japanese universities
            </p>
          </div>

        </div>

      </header>

      <!-- Members Table -->

      <div class="header-actions">
        <div class="filter-container">
          <select id="universityFilter" class="filter-select">
            <option value="">All Universities</option>
            <option value="University of Tokyo">University of Tokyo</option>
            <option value="Kyoto University">Kyoto University</option>
            <option value="Osaka University">Osaka University</option>
            <option value="Tohoku University">Tohoku University</option>
            <option value="Nagoya University">Nagoya University</option>
            <option value="Hokkaido University">Hokkaido University</option>
          </select>
        </div>
        <div class="search-container">
          <i class="fas fa-search search-icon"></i>
          <input type="text" id="memberSearch" class="search-input" placeholder="Search members">
        </div>
      </div>
      <div class="table-container">
        <div class="table-wrapper">
          <table class="members-table" id="membersTable">
            <thead>
              <tr>
                <th class="sortable" data-column="name">
                  Name <i class="fas fa-sort"></i>
                </th>
                <th class="sortable" data-column="designation">
                  Designation <i class="fas fa-sort"></i>
                </th>
                <th class="sortable" data-column="university">
                  University <i class="fas fa-sort"></i>
                </th>
                <th class="sortable" data-column="graduationYear">
                  Graduation <i class="fas fa-sort"></i>
                </th>
                <th>Email</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody id="membersTableBody">
              <tr style="opacity: 1; transform: translateY(0px); transition: opacity 0.3s, transform 0.3s;">

                @if (!$members->isEmpty())
                @foreach ($members as $member)
              <tr style="opacity: 1; transform: translateY(0px); transition: opacity 0.3s 0.05s, transform 0.3s 0.05s;">

                <td>
                  <div class="member-name">{{ $member->fullname }}</div>
                </td>
                <td>
                  <div class="member-designation">{{ $member->field_of_study ?? '' }}</div>
                </td>
                <td>
                  <div class="member-university">{{ $member->graduated_from ?? '' }}</div>
                </td>
                <td>{{ $member->degree_obtained ?? '' }}</td>
                <td>
                  <div class="member-email">{{ $member->email ?? '' }}</div>
                </td>
                <td>
                 
                  <button 
  class="view-btn" 
  data-fullname="{{ $member->fullname }}"
  data-field-of-study="{{ $member->field_of_study ?? '' }}"
  data-graduated-from="{{ $member->graduated_from ?? '' }}"
  data-degree="{{ $member->degree_obtained ?? '' }}"
  data-email="{{ $member->email ?? '' }}"
  data-phone="{{ $member->phone ?? '' }}"
  data-organization="{{ $member->organization ?? '' }}"
  data-image="{{ $member->image ?? '' }}"
  data-address="{{ $member->address ?? '' }}"
  data-occupation="{{ $member->occupation ?? '' }}"
  data-degree_obtained="{{ $member->degree_obtained ?? '' }}"
 data-joined="{{ $member->created_at ? $member->created_at->format('d F Y') : '' }}"

  data-image="{{ $member->image ?? '' }}"
  data-image="{{ $member->image ?? '' }}"
  data-description="{{ $member->about ?? '' }}">
  <i class="fas fa-eye"></i>
  <span>View User</span>
</button>
                </td>
              </tr>

              @endforeach

              @endif


            </tbody>
          </table>
        </div>

        <!-- No Results Message -->
        <div class="no-results" id="noResults" style="display: none;">
          <i class="fas fa-search"></i>
          <h3>No members found</h3>
          <p>Try adjusting your search criteria or filters</p>
        </div>

        <!-- Loading State -->
        <div class="loading-state" id="loadingState">
          <div class="loading-spinner"></div>
          <p>Loading members...</p>
        </div>
      </div>

      <!-- Pagination -->
      <div class="pagination-container">
        <div class="pagination-info">
          <span id="paginationInfo">Showing 1-10 of 25 members</span>
        </div>
        <div class="pagination-controls">
          <button class="pagination-btn" id="prevBtn" disabled>
            <i class="fas fa-chevron-left"></i>
            Previous
          </button>
          <div class="pagination-numbers" id="paginationNumbers">
            <!-- Page numbers will be generated here -->
          </div>
          <button class="pagination-btn" id="nextBtn">
            Next
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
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
            <img id="modalProfileImage" src="/placeholder.svg?height=120&width=120" alt="Profile Picture"
              class="profile-image">
            <div class="profile-badge" id="modalBadge" style="display:none;"></div>
          </div>
          <div class="profile-info">
            <h3 id="modalMemberName" class="member-name">Member Name</h3>
            <p id="modalMemberDesignation" class="member-designation">Designation</p>
            <div class="member-tenure" style="display:none;">
              <i class="fas fa-calendar-alt"></i>
              <span id="modalTenure"></span>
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
              <div class="contact-item" >
                <i class="fas fa-briefcase"></i>
                <div>
                  <label>Organization</label>
                  <span id="modalOrganization">Organization Name</span>
                </div>
              </div>
            </div>
          </div>

          <div class="detail-section background-section">
            <h4><i class="fas fa-user-graduate"></i> Background & Experience</h4>
            <div class="background-content">
              <div class="background-item">
                <strong>Education:</strong>
                <span id="modalDegree">Degree Program</span>
              </div>
              <div class="background-item">
                <strong>Field of Study:</strong>
                <span id="modalFieldOfStudy">Field</span>
              </div>
              <div class="background-item">
                <strong>University:</strong>
                <span id="modalUniversity">University Name</span>
              </div>
              <div class="background-item">
                <strong>Graduation Year:</strong>
                <span id="modalGraduationYear">Year</span>
              </div>
              <div class="background-item">
                <strong>Professional Experience:</strong>
                <span id="modalExperience">Years of experience</span>
              </div>
              <div class="background-item">
                <strong>Specialization:</strong>
                <span id="modalSpecialization">Area of expertise</span>
              </div>
              <div class="background-item">
                <strong>Current Position:</strong>
                <span id="modalCurrentPosition">Position</span>
              </div>
            </div>
          </div>

          <div class="detail-section description-section">
            <h4><i class="fas fa-info-circle"></i> About</h4>
            <div class="description-content" id="modalDescription">
              <p id="modalContributions">Contributions and background information will be displayed here.</p>
            </div>
          </div>

          <div class="detail-section responsibilities-section">
            <h4><i class="fas fa-tasks"></i> JUAAN Involvement</h4>
            <ul class="responsibilities-list" id="modalResponsibilities">
              <li><strong>Member Since:</strong> <span id="modalMemberSince">Year</span></li>
              <li><strong>Committee Roles:</strong> <span id="modalCommitteeRoles">Roles</span></li>
              <li><strong>Contributions:</strong> <span id="modalContributions">Contributions</span></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

</main>
<script>
  function openMemberModal2(button){
console.log('fkjasd,as');
  }
</script>
@endsection