const eventsList = [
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
            <p>An invitation to online BENKYOKAI program on "COVID-19 PANDEMIC: AN OVERVIEW" by Dr.Prabin Shrestha, scheduled on 23 July, 2020 (Thursday) 6:00 pm.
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
            <p>Speakers: Please refer attached flyer JUAAN is organizing a webinar with the theme of "Handling COVID-19: Facts, Understanding, and Ways Forward". Details are provided hereunder.</p>
            `
    },
    {
        id: 3,
        title: "Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal-Japan Relations",
        description: "A comprehensive dialogue series exploring Japan's foreign policy in the Reiwa era and its implications for Nepal-Japan bilateral relations",
        image: "/placeholder.svg?height=250&width=400",
        date: "May 24, 2019",
        location: "Kathmandu",
        status: "completed",
        fullContent: `
            <p>JUAAN Organized Dialogue Series on Reiwa Era: Japan's Foreign Policy and Nepal - Japan Relations on 24 May 2019 in Kathmandu as one of its regular activities to promote knowledge sharing 'benkyokai' on different topics related with two countries. </p>
        `
    }
];

// Helper to get query parameter
function getQueryParam(param) {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

// Render event details
function renderEvent(event) {
    const article = document.getElementById('eventArticle');
    if (!event) {
        article.innerHTML = '<p>Event not found.</p>';
        return;
    }
    article.innerHTML = `
        <div class="event-single-header">
            <img src="${event.image}" alt="${event.title}" class="event-single-image">
            <div class="event-single-meta">
                <span class="event-single-date"><i class="fas fa-calendar"></i> ${event.date}${event.time ? ' at ' + event.time : ''}</span>
                <span class="event-single-location"><i class="fas fa-map-marker-alt"></i> ${event.location}</span>
            </div>
            <h1 class="event-single-title">${event.title}</h1>
        </div>
        <div class="event-single-content">
            <p class="event-single-description">${event.description}</p>
            <div class="event-single-full-content">${event.fullContent}</div>
        </div>
    `;
}

// Render related events (excluding the current one)
function renderRelatedEvents(currentId) {
    const relatedGrid = document.getElementById('relatedEventsGrid');
    const related = eventsList.filter(e => e.id !== currentId).slice(0, 3);
    relatedGrid.innerHTML = related.map(event => `
        <div class="event-card">
            <div class="event-image-container">
                <img src="${event.image}" alt="${event.title}" class="event-image">
                <div class="event-date-badge">${event.date}</div>
                <div class="event-status status-${event.status}">${event.status.charAt(0).toUpperCase() + event.status.slice(1)}</div>
            </div>
            <div class="event-content">
                <h3 class="event-title">${event.title}</h3>
                <p class="event-description">${event.description}</p>
                <div class="event-meta">
                    <div class="meta-item">
                        <i class="fas fa-clock"></i>
                        <span>${event.time || ''}</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>${event.location}</span>
                    </div>
                </div>
                <div class="event-footer">
                    <button class="read-more-btn" onclick="window.location.href='events-single.php?id=${event.id}'">
                        <span>Read More</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </div>
            </div>
        </div>
    `).join('');
}

// On page load
window.addEventListener('DOMContentLoaded', function() {
    const eventId = parseInt(getQueryParam('id'), 10);
    const event = eventsList.find(e => e.id === eventId);
    renderEvent(event);
    renderRelatedEvents(eventId);
}); 