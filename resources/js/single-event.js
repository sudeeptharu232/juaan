// Single Event Page JavaScript
(function() {
  // Events data (copied from original script.js)
  const eventsData = [
    {
      id: 1,
      title: "COVID-19 PANDEMIC: AN OVERVIEW",
      description: "An invitation to online BENKYOKAI program on COVID-19 PANDEMIC: AN OVERVIEW by Dr.Prabin Shrestha",
      image: "/placeholder.svg?height=250&width=400",
      date: "July 23, 2020",
      time: "6:00 PM",
      location: "Online Webinar",
      status: "completed",
      fullContent: `
          <p>An invitation to online BENKYOKAI program on “COVID-19 PANDEMIC: AN OVERVIEW” by Dr.Prabin Shrestha, scheduled on 23 July, 2020 (Thursday) 6:00 pm.
          Zoom Meeting ID: 670 1324 1793 (no password required) </p>`
    },
    {
      id: 2,
      title: "Handling COVID-19: Facts, Understanding, and Ways Forward",
      description: "JUAAN is organizing a webinar with the theme of Handling COVID-19: Facts, Understanding, and Ways Forward",
      image: "/placeholder.svg?height=250&width=400",
      date: "May 25, 2020",
      time: "7:00 PM - 8:00 PM",
      location: "Zoom Meeting",
      status: "completed",
      fullContent: `
          <p>Speakers: Please refer attached flyer JUAAN is organizing a webinar with the theme of “Handling COVID-19: Facts, Understanding, and Ways Forward”. Details are provided hereunder.</p>
      `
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
    // Get event ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const eventId = parseInt(urlParams.get('id'));
    if (eventId) {
      loadEventDetails(eventId);
      loadRelatedEvents(eventId);
    } else {
      showEventNotFound();
    }
    // Setup event listeners
    setupEventListeners();
  }

  // Load event details
  function loadEventDetails(eventId) {
    // Find the event in the eventsData array (this would typically come from a database)
    const event = eventsData.find(e => e.id === eventId);
    
    if (!event) {
      showEventNotFound();
      return;
    }
    
    // Update page title
    document.title = `${event.title} - JUAAN`;
    
    // Populate event details
    document.getElementById('eventImage').src = event.image;
    document.getElementById('eventImage').alt = event.title;
    document.getElementById('eventTitle').textContent = event.title;
    document.getElementById('eventDescription').innerHTML = `<p>${event.description}</p>`;
    document.getElementById('eventContent').innerHTML = event.fullContent;
    
    // Update meta information
    document.getElementById('eventDate').innerHTML = `
        <i class="fas fa-calendar-alt"></i>
        <span>${event.date}</span>
    `;
    
    if (event.time) {
      document.getElementById('eventTime').innerHTML = `
            <i class="fas fa-clock"></i>
            <span>${event.time}</span>
        `;
    } else {
      document.getElementById('eventTime').style.display = 'none';
    }
    
    document.getElementById('eventLocation').innerHTML = `
        <i class="fas fa-map-marker-alt"></i>
        <span>${event.location}</span>
    `;
    
    // Update status badge
    const statusBadge = document.getElementById('eventStatus');
    statusBadge.textContent = event.status.charAt(0).toUpperCase() + event.status.slice(1);
    statusBadge.className = `event-status-badge status-${event.status}`;
  }

  // Load related events (excluding current event)
  function loadRelatedEvents(currentEventId) {
    const relatedEventsContainer = document.getElementById('relatedEvents');
    const relatedEvents = eventsData.filter(event => event.id !== currentEventId).slice(0, 3);
    
    if (relatedEvents.length === 0) {
      document.querySelector('.related-events-section').style.display = 'none';
      return;
    }
    
    relatedEvents.forEach(event => {
      const eventCard = createRelatedEventCard(event);
      relatedEventsContainer.appendChild(eventCard);
    });
  }

  // Create related event card
  function createRelatedEventCard(event) {
    const card = document.createElement('div');
    card.className = 'related-event-card';
    
    card.innerHTML = `
        <div class="related-event-image">
            <img src="${event.image}" alt="${event.title}">
            <div class="related-event-date">${event.date}</div>
        </div>
        <div class="related-event-content">
            <h4 class="related-event-title">${event.title}</h4>
            <p class="related-event-description">${event.description.substring(0, 100)}...</p>
            <a href="single-event.php?id=${event.id}" class="related-event-link">
                Read More <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    `;
    
    return card;
  }

  // Show event not found message
  function showEventNotFound() {
    const container = document.querySelector('.event-details-container');
    container.innerHTML = `
        <div class="event-not-found">
            <div class="not-found-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2>Event Not Found</h2>
            <p>The event you're looking for doesn't exist or has been removed.</p>
            <a href="events.php" class="action-btn back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to Events
            </a>
        </div>
    `;
    
    // Hide related events section
    document.querySelector('.related-events-section').style.display = 'none';
  }

  // Setup event listeners
  function setupEventListeners() {
    // Share button functionality
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
      shareBtn.addEventListener('click', function() {
        const eventTitle = document.getElementById('eventTitle').textContent;
        const eventDescription = document.getElementById('eventDescription').textContent;
        
        if (navigator.share) {
          navigator.share({
            title: eventTitle,
            text: eventDescription,
            url: window.location.href
          }).catch(err => console.log('Error sharing:', err));
        } else {
          // Fallback for browsers that don't support Web Share API
          navigator.clipboard.writeText(window.location.href).then(() => {
            // Create a temporary toast notification
            showToast('Event link copied to clipboard!');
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

  window.SingleEventPage = { initialize };
  if (document.querySelector('.event-details-container')) {
    initialize();
  }
})();
