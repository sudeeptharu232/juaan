// Past Presidents Page JavaScript
(function() {
  // DOM Elements
  let presidentsGrid, timelineContainer, presidentModal, modalClose, loadingState;

  function cacheDom() {
    presidentsGrid = document.getElementById("presidentsGrid");
    timelineContainer = document.getElementById("timelineContainer");
    presidentModal = document.getElementById("presidentModal");
    modalClose = document.getElementById("modalClose");
    loadingState = document.getElementById("loadingState");
  }

  function initializePastPresidentsPage() {
    cacheDom();
    showLoadingState();
    setTimeout(() => {
      hideLoadingState();
      loadPastPresidents();
      loadTimeline();
      setupEventListeners();
      setupMobileMenu();
      setupScrollAnimations();
    }, 1500);
  }

  // Past Presidents Data
//  const pastPresidents = @json($presidents['presidents'] ?? []);

  // Load and display past presidents
  function loadPastPresidents() {
    const presidents = getAllPastPresidents()
    console.log('ooooooo',presidents)

    presidentsGrid.innerHTML = ""

    presidents.forEach((president, index) => {

      const presidentCard = createPresidentCard(president, index)
      // console.log('sjdfew'.president)
      presidentsGrid.appendChild(presidentCard)
    })
  }

  //open president modal
  function openPresidentModal(slug) {
   console.log("Opening modal for slug:", slug);

    const presidents = getAllPastPresidents()

  const president = presidents.find(p => p.slug === slug);
  console

  if (!president) {
    console.warn("President not found for slug:", slug);
    return;
  }
    // Populate modal content
    // 
    // populateModalContent(president)
    //  document.getElementById("modalPresidentImage").src = president.image || "/placeholder.svg";
  // document.getElementById("modalPresidentImage").alt = president.name || "President Image";
 const achievements = document.getElementById("modalAchievements");
    achievements.innerHTML = president.achievements
      .map((achievement) => `<li>${achievement.achievement}</li>`)
      .join("");
  document.getElementById("modalPresidentName").innerHTML = president.name || "";
document.getElementById("modalPresidentTenure").innerHTML =
  `Tenure: ${president.start_year ?? 'N/A'} - ${president.end_year ?? 'Present'}`;

  document.getElementById("modalEducation").innerHTML = president.education
    ? ` ${president.education}`
    : "";
  document.getElementById("modalProfession").innerHTML = president.profession
    ? ` ${president.profession}`
    : "";
  document.getElementById("modalDescription").innerHTML = president.description || "";
    document.getElementById("modalProfileImage").src = `${storageBaseUrl}/${president.image}`;

    // Show modal
    presidentModal.classList.add("active")
    document.body.style.overflow = "hidden"
    document.body.style.opacity = 1
    // presidentModal.style.display = "flex"

    // Focus management for accessibility
    setTimeout(() => {
      modalClose.focus()
    }, 100)

    
  }

  // Close president modal
  function closePresidentModal() {
    presidentModal.classList.remove("active")
    document.body.style.overflow = "auto"

    // Return focus to the card that opened the modal
    const activeCard = document.querySelector(".member-card:focus")
    if (activeCard) {
      activeCard.focus()
    }
  }

  // Setup mobile menu
  function setupMobileMenu() {
    const mobileMenuToggle = document.getElementById("mobileMenuToggle")
    const navMenu = document.querySelector(".nav-menu")

    if (mobileMenuToggle && navMenu) {
      mobileMenuToggle.addEventListener("click", () => {
        navMenu.classList.toggle("active")
        mobileMenuToggle.classList.toggle("active")
      })

      // Close menu when clicking outside
      document.addEventListener("click", (e) => {
        if (!mobileMenuToggle.contains(e.target) && !navMenu.contains(e.target)) {
          navMenu.classList.remove("active")
          mobileMenuToggle.classList.remove("active")
        }
      })
    }
  }

  // Setup scroll animations
  function setupScrollAnimations() {
    const observerOptions = {
      threshold: 0.1,
      rootMargin: "0px 0px -50px 0px",
    }

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = "1"
          entry.target.style.transform = "translateY(0)"
        }
      })
    }, observerOptions)

    // Observe member cards
    const memberCards = document.querySelectorAll(".member-card")
    memberCards.forEach((card, index) => {
      card.style.opacity = "0"
      card.style.transform = "translateY(30px)"
      card.style.transition = `opacity 0.6s ease ${index * 0.1}s, transform 0.6s ease ${index * 0.1}s`
      observer.observe(card)
    })
  }

  // Make functions globally accessible
  window.openPresidentModal = openPresidentModal
  window.closePresidentModal = closePresidentModal

  // Create president card HTML
  function createPresidentCard(president, index) {
    console.log(president.slug)
    const card = document.createElement("div")
    card.className = "president-card"
    card.setAttribute("data-president-id", president.slug)
    card.style.animationDelay = `${index * 0.1}s`

    card.innerHTML = `
        <div class="president-image-container">
            <img src="${president.image}" alt="${president.name}" class="president-image" loading="lazy">
            <div class="president-badge">Past President</div>
        </div>
        <div class="president-info">
            <h3>${president.name}</h3>
            <p class="tenure">${president.start_year}-${president.end_year}</p>
            <p class="brief">${president.brief}</p>
            <div class="view-details">
                <span>View Details</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
    `
    // Add click event listener
    card.addEventListener("click", () => openPresidentModal(president.slug))

    // Add keyboard accessibility
    card.setAttribute("tabindex", "0")
    card.setAttribute("role", "button")
    card.setAttribute("aria-label", `View details for ${president.name}, President ${president.tenure}`)

    card.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault()
        openPresidentModal(president.slug)
      }
    })

    return card
  }

  // Load timeline
  function loadTimeline() {
    const presidents = getAllPastPresidents()

    timelineContainer.innerHTML = ""

    presidents.forEach((president, index) => {
      const timelineItem = createTimelineItem(president, index)
      timelineContainer.appendChild(timelineItem)
    })
  }

  // Create timeline item HTML
  function createTimelineItem(president, index) {
    const item = document.createElement("div")
    item.className = "timeline-item"
    item.style.animationDelay = `${index * 0.2}s`
    console.log(president.start_year)

    const startYear = president.start_year
const truncatedDescription = president.description
    ? (president.description.length > 400 
        ? president.description.substring(0, 350) + "..." 
        : president.description)
    : "";
    item.innerHTML = `
        <div class="timeline-content">
            <h4 class="timeline-president">${president.name}</h4>
            <p class="timeline-tenure">President (${president.tenure})</p>
            <p class="timeline-description">${truncatedDescription}</p>
        </div>
        <div class="timeline-year">${startYear}</div>
    `

    // Add click event listener
    item.addEventListener("click", () => openPresidentModal(president.slug))

    return item
  }


  function showLoadingState() {
    if (loadingState) {
      loadingState.style.display = "block"
    }
  }

  function hideLoadingState() {
    if (loadingState) {
      loadingState.style.display = "none"
    }
  }

  //Setup Event Listeners
  function setupEventListeners() {
    // Modal close events
    modalClose.addEventListener("click", closePresidentModal)
    presidentModal.addEventListener("click", (e) => {
      if (e.target === presidentModal) {
        closePresidentModal()
      }
    })

    // Keyboard events
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && presidentModal.classList.contains("active")) {
        closePresidentModal()
      }
    })

    // Prevent modal close when clicking inside modal content
    document.querySelector(".modal-container").addEventListener("click", (e) => {
      e.stopPropagation()
    })
  }



  // Function to get president by ID
  function getPastPresidentById(slug) {
      const presidents = pastPresidents || [];
  return presidents.find(p => p.slug === slug);
  }

  // Function to get all past presidents
  function getAllPastPresidents() {
    decodeURI(pastPresidents)
    return pastPresidents
  }

  // Function to get presidents by tenure period
  function getPresidentsByTenure(startYear, endYear) {
    return pastPresidents.filter((president) => {
      const tenureStart = Number.parseInt(president.years.split("-")[0])
      const tenureEnd = Number.parseInt(president.years.split("-")[1])
      return tenureStart >= startYear && tenureEnd <= endYear
    })
  }

  // Export for use in other files
  if (typeof module !== "undefined" && module.exports) {
    module.exports = { pastPresidents, getPastPresidentById, getAllPastPresidents, getPresidentsByTenure }
  }

  // Auto-initialize if on past presidents page
  if (document.getElementById("presidentsGrid")) {
    initializePastPresidentsPage();
  }
})();
