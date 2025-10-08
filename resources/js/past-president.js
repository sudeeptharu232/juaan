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
  const pastPresidents = [
    {
      id: 1,
      name: "Dr. Sunil Babu Shrestha",
      tenure: "2023-2025",
      years: "2023-2025",
      image: "../images/president.png?height=200&width=200",
      education: "Doctor of Engineering, Environmental Development Engineering, Osaka Sangyo University, Osaka, Japan.",
      profession: ["Past affiliations:",
        "• National Project Development Expert (NPDE) & Project Development Officer (PDO), Public Private Partnership for Urban Environment (PPPUE/ UNDP-GoN), 2005-2009",
        "• Member, National Planning Commission (NPC), 2009, 2015-2018",
        "• Vice-Chancellor, Nepal Academy of Science and Technology (NAST), 2019-20"
      ],
      brief:
        "Founding President who established JUAAN's foundational structure and vision for Nepal-Japan educational cooperation.",
      description: `Dr. Bishnu Prasad Lamichhane served as the founding President of JUAAN from 1998 to 2001, playing a pivotal role in establishing the organization's foundational structure and vision. As a distinguished engineer with a Ph.D. from Tokyo Institute of Technology, he brought extensive expertise in infrastructure development and project management.

    During his tenure as Director General of the Department of Roads, Dr. Lamichhane was instrumental in modernizing Nepal's transportation infrastructure. His leadership at JUAAN focused on creating strong institutional frameworks and establishing meaningful partnerships between Nepali and Japanese educational institutions.

    His vision for JUAAN emphasized the importance of knowledge transfer, cultural exchange, and professional development opportunities for Nepali students and professionals. Under his leadership, JUAAN established its core mission of strengthening Nepal-Japan relations through education and professional collaboration.`,
      achievements: [
        "Established JUAAN's foundational constitution and organizational structure",
        "Created the first formal network of Japanese university alumni in Nepal",
        "Initiated scholarship programs for Nepali students to study in Japan",
        "Established partnerships with major Japanese universities and institutions",
        "Launched the first Nepal-Japan educational exchange programs",
      ],
    },
    {
      id: 2,
      name: "Dr. Prabin Shrestha",
      tenure: "2021 - 2023",
      years: "2021-2023",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Medical Sciences, University of Tokyo (1992)",
      profession: "Former Vice-Chancellor, Tribhuvan University",
      brief: "Expanded JUAAN's academic programs and strengthened research collaborations between Nepal and Japan.",
      description: `Prof. Dr. Ram Kantha Makaju Shrestha served as JUAAN's second President from 2001 to 2004, bringing his extensive academic leadership and medical expertise to the organization. With a Ph.D. in Medical Sciences from the University of Tokyo, he significantly expanded JUAAN's academic programs and research initiatives.

    As the former Vice-Chancellor of Tribhuvan University, Prof. Shrestha understood the importance of international academic collaboration. His presidency focused on strengthening research partnerships between Nepali and Japanese institutions, particularly in the fields of medicine, public health, and medical education.

    Under his leadership, JUAAN established several key research collaboration programs and expanded its membership base significantly. He was instrumental in creating sustainable funding mechanisms for student exchange programs and research grants.`,
      achievements: [
        "Expanded JUAAN membership from 50 to over 150 active members",
        "Established medical research collaboration programs with Japanese universities",
        "Created the JUAAN Research Grant Program for young researchers",
        "Organized the first Nepal-Japan Medical Conference in Kathmandu",
        "Developed sustainable funding mechanisms for educational programs",
      ],
    },
    {
      id: 3,
      name: "Dr. Prem Prasad Paudel",
      tenure: "2019 - 2021",
      years: "2019-2021",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Agricultural Sciences, Kyoto University (1989)",
      profession: "Former Secretary, Ministry of Agriculture",
      brief: "Focused on agricultural development and rural technology transfer programs between Nepal and Japan.",
      description: `Dr. Prem Prasad Paudel served as JUAAN's third President from 2019 to 2021, bringing his expertise in agricultural sciences and rural development. With a Ph.D. from Kyoto University, he focused on leveraging Japanese agricultural technologies and practices to address Nepal's food security challenges.

    As the former Secretary of the Ministry of Agriculture, Dr. Paudel had deep understanding of Nepal's agricultural sector and its development needs. His presidency emphasized practical applications of Japanese agricultural innovations in the Nepali context, particularly in sustainable farming practices and rural technology transfer.

    Under his leadership, JUAAN established several agricultural demonstration projects and farmer training programs. He was particularly successful in creating partnerships with Japanese agricultural research institutions and securing funding for rural development initiatives.`,
      achievements: [
        "Launched the Nepal-Japan Agricultural Technology Transfer Program",
        "Established 5 agricultural demonstration farms across Nepal",
        "Created farmer training programs benefiting over 1,000 rural families",
        "Secured funding for rural irrigation and farming equipment projects",
        "Organized annual agricultural technology seminars and workshops",
      ],
    },
    {
      id: 4,
      name: "Prof. Dr. Rohit Pokharel",
      tenure: "2015 - 2017",
      years: "2015-2017",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Environmental Sciences, Hokkaido University (1994)",
      profession: "Former Director, Department of Environment",
      brief: "Pioneered environmental conservation programs and climate change research initiatives.",
      description: `Prof. Dr. Rohit Pokharel served as JUAAN's fourth President from 2015 to 2017, bringing his expertise in environmental sciences and conservation. With a Ph.D. from Hokkaido University, he pioneered JUAAN's involvement in environmental conservation and climate change research.

    As the former Director of the Department of Environment, Prof. Pokharel understood the critical environmental challenges facing Nepal. His presidency focused on leveraging Japanese expertise in environmental technology and conservation practices to address Nepal's environmental concerns.

    Under his leadership, JUAAN established several environmental research programs and conservation initiatives. He was instrumental in creating partnerships with Japanese environmental organizations and securing funding for climate change adaptation projects in Nepal.`,
      achievements: [
        "Established the Nepal-Japan Environmental Research Consortium",
        "Launched climate change adaptation projects in 3 districts",
        "Created environmental monitoring programs in collaboration with Japanese institutions",
        "Organized the first Nepal-Japan Environmental Conference",
        "Secured funding for renewable energy demonstration projects",
      ],
    },
    {
      id: 5,
      name: "Dr. Rameshwar Pokharel",
      tenure: "2011 - 2013",
      years: "2011-2013",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Economics, Waseda University (1996)",
      profession: "Former Joint Secretary, Ministry of Finance",
      brief: "Strengthened economic cooperation and established business development programs.",
      description: `Dr. Rameshwar Pokharel served as JUAAN's fifth President from 2015 to 2017, bringing his expertise in economics and public policy. With a Ph.D. from Waseda University, he focused on strengthening economic cooperation and business development programs between Nepal and Japan.

    As the former Joint Secretary of the Ministry of Finance, Dr. Pokharel had extensive experience in economic policy and international cooperation. His presidency emphasized creating opportunities for Nepali businesses to learn from Japanese business practices and establishing trade promotion initiatives.

    Under his leadership, JUAAN expanded its focus beyond education to include economic cooperation and business development. He was successful in creating partnerships with Japanese business organizations and establishing programs for entrepreneurship development.`,
      achievements: [
        "Established the Nepal-Japan Business Development Program",
        "Created entrepreneurship training programs for young professionals",
        "Organized annual Nepal-Japan Trade and Investment Seminars",
        "Facilitated business partnerships between Nepali and Japanese companies",
        "Launched the JUAAN Business Incubation Center",
      ],
    },
    {
      id: 6,
      name: "Keshab Shrestha",
      tenure: "2009 - 2011",
      years: "2009-2011",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Information Technology, University of Tokyo (1998)",
      profession: "Former Director, Department of Information Technology",
      brief: "Modernized JUAAN's operations and established digital platforms for member engagement.",
      description: `Keshab Shrestha served as JUAAN's sixth President from 2009 to 2011, bringing his expertise in information technology and digital transformation. With a Ph.D. from the University of Tokyo, he focused on modernizing JUAAN's operations and establishing digital platforms for better member engagement.

    As the former Director of the Department of Information Technology, Dr. Shrestha understood the importance of technology in organizational development. His presidency emphasized leveraging digital technologies to improve JUAAN's services and expand its reach to alumni across Nepal and Japan.

    Under his leadership, JUAAN underwent significant digital transformation, including the development of online platforms for member services, digital archives, and virtual events. He was instrumental in creating JUAAN's first comprehensive database of Japanese university alumni in Nepal.`,
      achievements: [
        "Launched JUAAN's first official website and online member portal",
        "Established digital archives of JUAAN's history and activities",
        "Created online platforms for virtual events and webinars",
        "Developed the comprehensive JUAAN Alumni Database",
        "Introduced digital membership services and online payments",
      ],
    },
    {
      id: 7,
      name: "Bal Parajuli",
      tenure: "2007 - 2009",
      years: "2007-2009",
      image: "/placeholder.svg?height=200&width=200",
      education: "Ph.D. in Civil Engineering, Kyoto University (1993)",
      profession: "Former Chief Engineer, Department of Urban Development",
      brief: "Led post-earthquake reconstruction efforts and infrastructure development programs.",
      description: `Bal Parajuli served as JUAAN's seventh President from 2007 to 2009, during a critical period following Nepal's devastating earthquakes. With a Ph.D. in Civil Engineering from Kyoto University, he led JUAAN's efforts in post-earthquake reconstruction and infrastructure development programs.

    As the former Chief Engineer of the Department of Urban Development, Bal Parajuli had extensive experience in urban planning and infrastructure development. His presidency focused on leveraging Japanese expertise in earthquake-resistant construction and disaster management to support Nepal's reconstruction efforts.

    Under his leadership, JUAAN played a significant role in post-earthquake reconstruction activities, providing technical expertise and facilitating partnerships with Japanese organizations involved in disaster recovery and infrastructure development.`,
      achievements: [
        "Led JUAAN's post-earthquake reconstruction support programs",
        "Established partnerships with Japanese disaster management organizations",
        "Created technical training programs for earthquake-resistant construction",
        "Facilitated Japanese technical assistance for infrastructure projects",
        "Organized disaster preparedness and management workshops",
      ],
    },
    {
      id: 8,
      name: "Harendra B Barua",
      tenure: "1995 - 2001",
      years: "1995-2001",
      image: "../images/president.png?height=200&width=200",
      education: "Ph.D. in Mechanical Engineering, Tohoku University (2001)",
      profession: "Former Director, Alternative Energy Promotion Centre",
      brief: "Promoted renewable energy initiatives and sustainable development programs.",
      description: `Harendra B Barua served as JUAAN's eighth President from 1995 to 2001, bringing his expertise in mechanical engineering and renewable energy. With a Ph.D. from Tohoku University, he focused on promoting renewable energy initiatives and sustainable development programs.

    As the former Director of the Alternative Energy Promotion Centre, Harendra B Barua had extensive experience in renewable energy development and promotion. His presidency emphasized leveraging Japanese expertise in clean energy technologies to support Nepal's sustainable development goals.

    Under his leadership, JUAAN established several renewable energy demonstration projects and training programs. He was instrumental in creating partnerships with Japanese clean energy companies and research institutions, facilitating technology transfer and capacity building in the renewable energy sector.`,
      achievements: [
        "Established the Nepal-Japan Renewable Energy Partnership Program",
        "Created solar energy training programs for rural communities",
        "Facilitated technology transfer for micro-hydro power projects",
        "Organized annual clean energy technology seminars",
        "Secured funding for renewable energy demonstration projects in 10 districts",
      ],
    },
  ]

  // Load and display past presidents
  function loadPastPresidents() {
    const presidents = getAllPastPresidents()

    presidentsGrid.innerHTML = ""

    presidents.forEach((president, index) => {
      const presidentCard = createPresidentCard(president, index)
      presidentsGrid.appendChild(presidentCard)
    })
  }

  //open president modal
  function openPresidentModal(presidentId) {
    const president = getPastPresidentById(presidentId)
    if (!president) return

    // Populate modal content
    // 
    // populateModalContent(president)

    // Show modal
    presidentModal.classList.add("active")
    document.body.style.overflow = "hidden"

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
    const card = document.createElement("div")
    card.className = "president-card"
    card.setAttribute("data-president-id", president.id)
    card.style.animationDelay = `${index * 0.1}s`

    card.innerHTML = `
        <div class="president-image-container">
            <img src="${president.image}" alt="${president.name}" class="president-image" loading="lazy">
            <div class="president-badge">Past President</div>
        </div>
        <div class="president-info">
            <h3>${president.name}</h3>
            <p class="tenure">${president.tenure}</p>
            <p class="brief">${president.brief}</p>
            <div class="view-details">
                <span>View Details</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
    `

    // Add click event listener
    card.addEventListener("click", () => openPresidentModal(president.id))

    // Add keyboard accessibility
    card.setAttribute("tabindex", "0")
    card.setAttribute("role", "button")
    card.setAttribute("aria-label", `View details for ${president.name}, President ${president.tenure}`)

    card.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault()
        openPresidentModal(president.id)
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

    const startYear = president.years.split("-")[0]

    item.innerHTML = `
        <div class="timeline-content">
            <h4 class="timeline-president">${president.name}</h4>
            <p class="timeline-tenure">President (${president.tenure})</p>
            <p class="timeline-description">${president.brief}</p>
        </div>
        <div class="timeline-year">${startYear}</div>
    `

    // Add click event listener
    item.addEventListener("click", () => openPresidentModal(president.id))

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
  function getPastPresidentById(id) {
    return pastPresidents.find((president) => president.id === id)
  }

  // Function to get all past presidents
  function getAllPastPresidents() {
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
