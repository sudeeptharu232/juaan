// Single Announcement Page JavaScript
(function() {
  // Announcements data (copied from original script.js)
  const announcementsData = [
    {
      id: 1,
      title: "Japanese Government (MEXT) Scholarship for Teacher Training Program 2024",
      image: "https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400&h=250&fit=crop",
      date: "July 23, 2020",
      fullContent: `
          <p> Japanese Embassy has launched a new MEXT Scholarship program this year.
              This program is designed for current teachers at basic to higher secondary school and others to be trained in the education department of a Japanese university. It is not intended for the purpose of obtaining a degree.
              Participants can apply for courses that match their own expertise from a wide range of fields.
              https://www.mext.go.jp/content/20240109-mxt_kotokoku02-000033234-03.pdf
              The requirements are as follows and the application deadline is February 4th (sun), 2024. Please check the guidelines for details. Be under 35 years old.
              Graduated from a university or teacher training college
              Have worked as a teacher (at a basic to higher secondary school) for at least 5 years.
              Currently a teacher at a basic to higher secondary school or at a teacher training college (excluding universities).
              Must return to his/her former educational institution to continue teaching after completion of the scholarship.
          </p>`
    },
    {
      id: 2,
      title: "Annual Program 2022",
      image: "https://images.unsplash.com/photo-1586508653286-83fc0547b8a4?w=400&h=250&fit=crop",
      fullContent: ""
    },
    {
      id: 3,
      title: "Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal-Japan Relations",
      description: "A comprehensive dialogue series exploring Japan's foreign policy in the Reiwa era and its implications for Nepal-Japan bilateral relations",
      image: "https://images.unsplash.com/photo-1480796927426-f609979314bd?w=400&h=250&fit=crop",
      date: "May 24, 2019",
      time: "2:00 PM - 5:00 PM",
      location: "Kathmandu Hotel, Nepal",
      status: "completed",
      category: "International Relations",
      fullContent: `
          <p>JUAAN Organized Dialogue Series on Reiwa Era: Japan’s Foreign Policy and Nepal – Japan Relations on 24 May 2019 in Kathmandu as one of its regular activities to promote knowledge sharing ‘benkyokai’ on different topics related with two countries. </p>
      `
    }
  ];

  function initialize() {
    // Get announcement ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const announcementId = parseInt(urlParams.get('id'));
    if (announcementId) {
      loadAnnouncementDetails(announcementId);
      loadRelatedAnnouncements(announcementId);
    } else {
      showAnnouncementNotFound();
    }
    // Setup event listeners
    setupEventListeners();
  }

  // Load announcement details
  function loadAnnouncementDetails(announcementId) {
    // Find the announcement in the announcementsData array (this would typically come from a database)
    const announcement = announcementsData.find(a => a.id === announcementId);

    if (!announcement) {
      showAnnouncementNotFound();
      return;
    }
    
    // Update page title
    document.title = `${announcement.title} - JUAAN`;

    // Populate announcement details
    document.getElementById('announcementImage').src = announcement.image;
    document.getElementById('announcementImage').alt = announcement.title;
    document.getElementById('announcementTitle').textContent = announcement.title;
    // document.getElementById('announcementDescription').innerHTML = `<p>${announcement.description}</p>`;
    document.getElementById('announcementContent').innerHTML = announcement.fullContent;

    // Update meta information
    document.getElementById('announcementDate').innerHTML = `
        <i class="fas fa-calendar-alt"></i>
        <span>${announcement.date}</span>
    `;

    if (announcement.time) {
      document.getElementById('announcementTime').innerHTML = `
            <i class="fas fa-clock"></i>
            <span>${announcement.time}</span>
        `;
    } else {
      document.getElementById('announcementTime').style.display = 'none';
    }

    document.getElementById('announcementLocation').innerHTML = `
        <i class="fas fa-map-marker-alt"></i>
        <span>${announcement.location}</span>
    `;
    
    // Update status badge
    // const statusBadge = document.getElementById('announcementStatus');
    statusBadge.textContent = announcement.status.charAt(0).toUpperCase() + announcement.status.slice(1);
    statusBadge.className = `eannouncement-status-badge status-${announcement.status}`;
  }

  // Load related announcements (excluding current announcement)
  function loadRelatedAnnouncements(currentAnnouncementId) {
    const relatedAnnouncementsContainer = document.getElementById('relatedAnnouncements');
    const relatedAnnouncements = announcementsData.filter(announcement => announcement.id !== currentAnnouncementId).slice(0, 3);

    if (relatedAnnouncements.length === 0) {
      document.querySelector('.related-announcements-section').style.display = 'none';
      return;
    }

    relatedAnnouncements.forEach(announcement => {
      const announcementCard = createRelatedAnnouncementCard(announcement);
      relatedAnnouncementsContainer.appendChild(announcementCard);
    });
  }

  // Create related announcement card
  function createRelatedAnnouncementCard(announcement) {
    const card = document.createElement('div');
    card.className = 'related-announcement-card';

    card.innerHTML = `
        <div class="related-announcement-image">
            <img src="${announcement.image}" alt="${announcement.title}">
            <div class="related-announcement-date">${announcement.date}</div>
        </div>
        <div class="related-announcement-content">
            <h4 class="related-announcement-title">${announcement.title}</h4>
            <p class="related-announcement-description">${announcement.description.substring(0, 100)}...</p>
            <a href="single-announcement.php?id=${announcement.id}" class="related-announcement-link">
                Read More <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    `;
    
    return card;
  }

  // Show announcement not found message
  function showAnnouncementNotFound() {
    const container = document.querySelector('.announcement-details-container');
    container.innerHTML = `
        <div class="announcement-not-found">
            <div class="not-found-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2>Announcement Not Found</h2>
            <p>The announcement you're looking for doesn't exist or has been removed.</p>
            <a href="announcements.php" class="action-btn back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Announcements
            </a>
        </div>
    `;

    // Hide related announcements section
    document.querySelector('.related-announcements-section').style.display = 'none';
  }

  // Setup event listeners
  function setupEventListeners() {
    // Share button functionality
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
      shareBtn.addEventListener('click', function() {
        const announcementTitle = document.getElementById('announcementTitle').textContent;
        const announcementDescription = document.getElementById('announcementDescription').textContent;

        if (navigator.share) {
          navigator.share({
            title: announcementTitle,
            text: announcementDescription,
            url: window.location.href
          }).catch(err => console.log('Error sharing:', err));
        } else {
          // Fallback for browsers that don't support Web Share API
          navigator.clipboard.writeText(window.location.href).then(() => {
            // Create a temporary toast notification
            showToast('Announcement link copied to clipboard!');
          }).catch(err => {
            console.error('Could not copy text: ', err);
          });
        }
      });
    }
  }

  // Show toast notification
  function showToast(message) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.textContent = message;
    
    // Add to document
    document.body.appendChild(toast);
    
    // Show with animation
    setTimeout(() => {
      toast.classList.add('show');
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
      toast.classList.remove('show');
      setTimeout(() => {
        document.body.removeChild(toast);
      }, 300);
    }, 3000);
  }

  window.SingleAnnouncementPage = { initialize };
  if (document.querySelector('.announcement-details-container')) {
    initialize();
  }
})();
