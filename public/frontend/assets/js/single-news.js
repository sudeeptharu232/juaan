// Single news Page JavaScript
(function() {
  // News data (copied from original script.js)
  const newsData = [
    {
      id: 1,
      title: "JUAAN Seminar 2024",
      image: "https://images.unsplash.com/photo-1584036561566-baf8f5f1b144?w=400&h=250&fit=crop",
      date: "November 23, 2024",
      fullContent: `
          <h1>JUAAN Seminar Explores Climate Change and Disaster Management</h1>
          <p>Kathmandu, Nepal — On November 23, 2024, the Japanese Universities Alumni Association, Nepal (JUAAN), organized a compelling seminar titled “Addressing Climate Change and Natural Disasters: Lessons from Japan and Nepal“ at Hotel Royal Singi. This initiative brought together experts to address the urgent issue of climate-induced disasters and explore cross-national strategies for resilience.</p>
          <h2>Keynote and Highlights</h2>
          <p>The seminar opened with remarks by JUAAN President Dr. Sunil Babu Shrestha and Chief Guest H.E. Yutaka Kikuta, the Ambassador of Japan to Nepal. A keynote presentation by Dr. Vishnu Pandey, former General Secretary of JUAAN, set the stage with an in-depth analysis of the increasing frequency and severity of water-induced disasters in Nepal and Japan.</p>
          <p>Dr. Pandey highlighted significant events, including the 2024 Thame flood and record-breaking rainfall in Nepal, alongside Japan’s advanced disaster response strategies like its “River Basin Disaster Resilience” model. He emphasized the necessity for collaborative learning and action to mitigate climate risks.</p>
          <h2>Panel Discussion</h2>
          <p>Moderated by Prof. Dr. Taranidhi Bhattarai, the seminar featured an interactive panel discussion with experts:</p>
          <ul>
              <li>Dr. Indira Kandel: Discussed data-driven insights into escalating climate risks.</li>
              <li>Dr. Prem Paudel: Focused on policy and financing mechanisms addressing climate change.</li>
              <li>Dr. Bal Bahadur Parajuli: Explored preparedness and response bottlenecks.</li>
              <li>Dr. Dinesh Devkota: Addressed institutional challenges in disaster management.</li>
          </ul>
          <p>The dialogue underscored the importance of policy coherence, institutional capacity, and international cooperation in adapting to climate challenges.</p>
          <h2>Impact and Conclusion</h2>
          <p>The seminar concluded with a vote of thanks by JUAAN Vice President Dr. Hom Nath Chalise, followed by a networking session. Over 35 participants, including policymakers, academics, and practitioners, exchanged ideas on building sustainable and resilient systems to confront the challenges posed by climate change.</p>
          <p>This initiative reaffirms JUAAN’s commitment to fostering knowledge-sharing platforms that inspire actionable solutions for a safer, more sustainable future.</p>
      `
    },
    {
      id: 2,
      title: "जापान अध्ययन गर्न जाने नेपाली विद्यार्थी बढिरहेकोमा सञ्चार मन्त्री शर्माद्वारा खुसी व्यक्त",
      image: "https://images.unsplash.com/photo-1586508653286-83fc0547b8a4?w=400&h=250&fit=crop",
      fullContent: `
          <h1>जापान अध्ययन गर्न जाने नेपाली विद्यार्थी बढिरहेकोमा सञ्चार मन्त्री शर्माद्वारा खुसी व्यक्त</h1>
          <p>ललितपुर । जापानमा विभिन्न विषयमा उच्च शिक्षा हासिल गरि स्वदेश फर्केका नेपाली विद्यार्थीहरुको संस्था ‘जापानिज युनिर्भसिटीज एलुम्नाई एशोसियसन नेपाल’ (जुआन) स्थापनाको ५० वर्षको वार्षिक कार्यक्रम सम्पन्न भएको छ ।
          <p>गत वर्ष विभिन्न विषयमा उच्च शिक्षा अध्ययनको लागि १६ हजार नेपाली विद्यार्थी जापान गएको पनि उनले बताईन । जापान नेपालको असल मित्र मात्र नभई प्रमुख दातृराष्ट्र भएको पनि मन्त्री शर्माले उल्लेख गरीन् ।
              कार्यक्रममा नेपालका लागि जापानी राजदूत किकुता युताकाले नेपाल र जापानबीचको कुटनैतिक सम्वन्ध सन् १९५६ मा स्थापना भएतापनि नेपाली विद्यार्थी जापानमा पढ्न जान थालेको भने १ सय २२ वर्ष पुरा भएकोमा खुसी व्यक्त गरे । 
              सन् १९५८ देखि जापान सरकारले नेपाली विद्यार्थीलाई उच्च शिक्षाको लागि छात्रवृत्ति दिएर जापानमा पढ्न लैजान थालेको पनि राजदूत किकुताले स्मंरण गराए ।</p>
          <p>जापानले नेपाललाई गर्दै आएको आर्थिक तथा प्राविधिक सहयोग केवल सहयोग मात्र नभई यो नेपालको उज्ज्वल भविष्यको लागि जापानी लगानी भएको पनि राजदूत किकुताले प्रष्ट पारे ।</p>
          <p>कार्यक्रममा जुआन स्थापनाको ५० वर्षसम्म भए गरेका मुख्य गतिविधि समेटिएको स्मारिकाको मन्त्री शर्मा र जापानी राजदूत किकुताले संयुक्तरुपमा ल्यापटपबाट डिजिटल्ली विमोचन गरे ।</p>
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
    // Get news ID from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const newsId = parseInt(urlParams.get('id'));
    if (newsId) {
      loadNewsDetails(newsId);
      loadRelatedNews(newsId);
    } else {
      shownewsNotFound();
    }
    // Setup event listeners
    setupEventListeners();
  }

  // Load news details
  function loadNewsDetails(newsId) {
    // Find the news in the newsData array (this would typically come from a database)
    const news = newsData.find(e => e.id === newsId);
    
    if (!news) {
      shownewsNotFound();
      return;
    }
    
    // Update page title
    document.title = `${news.title} - JUAAN`;
    
    // Populate news details
    document.getElementById('newsImage').src = news.image;
    document.getElementById('newsImage').alt = news.title;
    document.getElementById('newsTitle').textContent = news.title;
    // document.getElementById('newsDescription').innerHTML = `<p>${news.description}</p>`;
    document.getElementById('newsContent').innerHTML = news.fullContent;
    
    // Update meta information
    document.getElementById('newsDate').innerHTML = `
        <i class="fas fa-calendar-alt"></i>
        <span>${news.date}</span>
    `;
    
    if (news.time) {
      document.getElementById('newsTime').innerHTML = `
            <i class="fas fa-clock"></i>
            <span>${news.time}</span>
        `;
    } else {
      document.getElementById('newsTime').style.display = 'none';
    }
    
    document.getElementById('newsLocation').innerHTML = `
        <i class="fas fa-map-marker-alt"></i>
        <span>${news.location}</span>
    `;
    
    // Update status badge
    // const statusBadge = document.getElementById('newsStatus');
    statusBadge.textContent = news.status.charAt(0).toUpperCase() + news.status.slice(1);
    statusBadge.className = `news-status-badge status-${news.status}`;
  }

  // Load related news (excluding current news)
  function loadRelatedNews(currentNewsId) {
    const relatedNewsContainer = document.getElementById('relatedNews');
    const relatedNews = newsData.filter(news => news.id !== currentNewsId).slice(0, 3);

    if (relatedNews.length === 0) {
      document.querySelector('.related-news-section').style.display = 'none';
      return;
    }

    relatedNews.forEach(news => {
      const newsCard = createRelatedNewsCard(news);
      relatedNewsContainer.appendChild(newsCard);
    });
  }

  // Create related news card
  function createRelatedNewsCard(news) {
    const card = document.createElement('div');
    card.className = 'related-news-card';
    
    card.innerHTML = `
        <div class="related-news-image">
            <img src="${news.image}" alt="${news.title}">
            <div class="related-news-date">${news.date}</div>
        </div>
        <div class="related-news-content">
            <h4 class="related-news-title">${news.title}</h4>
            <p class="related-news-description">${news.description.substring(0, 100)}...</p>
            <a href="single-news.php?id=${news.id}" class="related-news-link">
                Read More <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    `;
    
    return card;
  }

  // Show news not found message
  function shownewsNotFound() {
    const container = document.querySelector('.news-details-container');
    container.innerHTML = `
        <div class="news-not-found">
            <div class="not-found-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2>news Not Found</h2>
            <p>The news you're looking for doesn't exist or has been removed.</p>
            <a href="news.php" class="action-btn back-btn">
                <i class="fas fa-arrow-left"></i>
                Back to news
            </a>
        </div>
    `;

    // Hide related news section
    document.querySelector('.related-news-section').style.display = 'none';
  }

  // Setup news listeners
  function setupNewsListeners() {
    // Share button functionality
    const shareBtn = document.getElementById('shareBtn');
    if (shareBtn) {
      shareBtn.addnewsListener('click', function() {
        const newsTitle = document.getElementById('newsTitle').textContent;
        const newsDescription = document.getElementById('newsDescription').textContent;
        
        if (navigator.share) {
          navigator.share({
            title: newsTitle,
            text: newsDescription,
            url: window.location.href
          }).catch(err => console.log('Error sharing:', err));
        } else {
          // Fallback for browsers that don't support Web Share API
          navigator.clipboard.writeText(window.location.href).then(() => {
            // Create a temporary toast notification
            showToast('news link copied to clipboard!');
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

  window.SingleNewsPage = { initialize };
  if (document.querySelector('.news-details-container')) {
    initialize();
  }
})();
