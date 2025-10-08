// Executive Members Page JavaScript
(function() {
  // DOM Elements
  let membersGrid, memberModal, modalClose, loadingState;

  function cacheDom() {
    membersGrid = document.getElementById("membersGrid");
    memberModal = document.getElementById("memberModal");
    modalClose = document.getElementById("modalClose");
    loadingState = document.getElementById("loadingState");
  }

  function initializeExecutivePage() {
    cacheDom();
    showLoadingState();
    setTimeout(() => {
      hideLoadingState();
      loadExecutiveMembers();
      setupEventListeners();
      setupMobileMenu();
    }, 1500);
  }

  function loadExecutiveMembers() {
    const members = getAllExecutiveMembers();
    membersGrid.innerHTML = "";
    members.forEach((member, index) => {
      const memberCard = createMemberCard(member, index);
      membersGrid.appendChild(memberCard);
    });
    setupScrollAnimations();
  }

  function createMemberCard(member, index) {
    const card = document.createElement("div");
    card.className = "member-card";
    card.setAttribute("data-member-id", member.id);
    card.style.animationDelay = `${index * 0.1}s`;
    let badgeText = "Executive";
    if (member.designation.toLowerCase().includes("president")) {
      badgeText = "Leadership";
    } else if (member.designation.toLowerCase().includes("secretary")) {
      badgeText = "Administration";
    } else if (member.designation.toLowerCase().includes("treasurer")) {
      badgeText = "Finance";
    }
    card.innerHTML = `
      <div class="member-image-container">
        <img src="${member.image}" alt="${member.name}" class="member-image" loading="lazy">
        <div class="member-badge">${badgeText}</div>
      </div>
      <div class="member-info">
        <h3>${member.name}</h3>
        <p>${member.designation}</p>
        <div class="view-details">
          <span>View Details</span>
          <i class="fas fa-arrow-right"></i>
        </div>
      </div>
    `;
    card.addEventListener("click", () => openMemberModal(member.id));
    card.setAttribute("tabindex", "0");
    card.setAttribute("role", "button");
    card.setAttribute("aria-label", `View details for ${member.name}, ${member.designation}`);
    card.addEventListener("keydown", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        openMemberModal(member.id);
      }
    });
    return card;
  }

  function openMemberModal(memberId) {
    const member = getExecutiveMemberById(memberId);
    if (!member) return;
    populateModalContent(member);
    memberModal.classList.add("active");
    document.body.style.overflow = "hidden";
    setTimeout(() => { modalClose.focus(); }, 100);
    console.log(`Executive member modal opened: ${member.name}`);
  }

  function populateModalContent(member) {
    document.getElementById("modalProfileImage").src = member.image;
    document.getElementById("modalProfileImage").alt = `${member.name} Profile Picture`;
    document.getElementById("modalMemberName").textContent = member.name;
    document.getElementById("modalMemberDesignation").textContent = member.designation;
    let badgeText = "Executive Member";
    if (member.designation.toLowerCase().includes("president")) {
      badgeText = "Leadership Team";
    } else if (member.designation.toLowerCase().includes("secretary")) {
      badgeText = "Administration";
    } else if (member.designation.toLowerCase().includes("treasurer")) {
      badgeText = "Finance Team";
    }
    document.getElementById("modalBadge").textContent = badgeText;
    document.getElementById("modalMemberEmail").textContent = member.email;
    document.getElementById("modalMemberPhone").textContent = member.phone;
    document.getElementById("modalMemberLocation").textContent = member.location;
    document.getElementById("modalMemberOrganization").textContent = member.organization;
    document.getElementById("modalEducation").textContent = member.education;
    document.getElementById("modalExperience").textContent = member.experience;
    document.getElementById("modalSpecialization").textContent = member.specialization;
    const descriptionElement = document.getElementById("modalDescription");
    descriptionElement.innerHTML = member.description
      .split("\n\n")
      .map((paragraph) => `<p>${paragraph.trim()}</p>`)
      .join("");
    const responsibilitiesList = document.getElementById("modalResponsibilities");
    responsibilitiesList.innerHTML = member.responsibilities
      .map((responsibility) => `<li>${responsibility}</li>`)
      .join("");
  }

  function closeMemberModal() {
    memberModal.classList.remove("active");
    document.body.style.overflow = "auto";
    const activeCard = document.querySelector(".member-card:focus");
    if (activeCard) {
      activeCard.focus();
    }
  }

  function showLoadingState() {
    loadingState.style.display = "block";
    membersGrid.style.display = "none";
  }

  function hideLoadingState() {
    loadingState.style.display = "none";
    membersGrid.style.display = "grid";
  }

  function setupEventListeners() {
    modalClose.addEventListener("click", closeMemberModal);
    memberModal.addEventListener("click", (e) => {
      if (e.target === memberModal) {
        closeMemberModal();
      }
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && memberModal.classList.contains("active")) {
        closeMemberModal();
      }
    });
  }

  function setupMobileMenu() {
    // If you have mobile menu logic specific to executive members page, add here
  }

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

  // Handle window resize
  let resizeTimer;
  window.addEventListener("resize", () => {
    clearTimeout(resizeTimer)
    resizeTimer = setTimeout(() => {
      // Adjust modal position if open
      if (memberModal.classList.contains("active")) {
        const modalContainer = document.querySelector(".modal-container")
        modalContainer.style.maxHeight = "90vh"
      }
    }, 250)
  })

  // Handle network status
  window.addEventListener("online", () => {
    console.log("Network connection restored")
  })

  window.addEventListener("offline", () => {
    console.log("Network connection lost")
  })

  // Smooth scrolling for anchor links
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault()
      const target = document.querySelector(this.getAttribute("href"))
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        })
      }
    })
  })

  // Print functionality
  function printExecutiveList() {
    window.print()
  }

  // Export functionality
  function exportExecutivesToPDF() {
    // This would integrate with a PDF library in a real implementation
    alert("PDF export functionality would be implemented here")
  }

  // Search functionality (if needed in future)
  function searchExecutiveMembers(searchTerm) {
    const members = getAllExecutiveMembers()
    return members.filter(
      (member) =>
        member.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        member.designation.toLowerCase().includes(searchTerm.toLowerCase()) ||
        member.organization.toLowerCase().includes(searchTerm.toLowerCase()),
    )
  }

  // Dummy data and helpers (should be replaced with real data)
  function getAllExecutiveMembers() {
    // Dummy implementation
    return [
      {
        id: 1,
        name: "John Doe",
        designation: "President",
        image: "/images/president.png",
        email: "john@example.com",
        phone: "123-456-7890",
        location: "New York",
        organization: "JUAAN",
        education: "Bachelor's in Business",
        experience: "10 years in leadership",
        specialization: "Corporate Strategy",
        description:
          "John Doe is the President of JUAAN. He has over 10 years of experience in corporate strategy and leadership.",
        responsibilities: ["Oversee company operations", "Set strategic direction"],
      },
      {
        id: 2,
        name: "Jane Smith",
        designation: "Secretary",
        image: "jane.jpg",
        email: "jane@example.com",
        phone: "098-765-4321",
        location: "Los Angeles",
        organization: "JUAAN",
        education: "Master's in Administration",
        experience: "8 years in administration",
        specialization: "Office Management",
        description:
          "Jane Smith is the Secretary of JUAAN. She specializes in office management and has 8 years of experience.",
        responsibilities: ["Manage office operations", "Handle correspondence"],
      },
      {
        id: 3,
        name: "Mike Johnson",
        designation: "Treasurer",
        image: "mike.jpg",
        email: "mike@example.com",
        phone: "555-555-5555",
        location: "Chicago",
        organization: "JUAAN",
        education: "PhD in Finance",
        experience: "12 years in finance",
        specialization: "Financial Planning",
        description:
          "Mike Johnson is the Treasurer of JUAAN. He has a PhD in Finance and over 12 years of experience in financial planning.",
        responsibilities: ["Manage company finances", "Prepare financial reports"],
      },
    ]
  }
  function getExecutiveMemberById(memberId) {
    const members = getAllExecutiveMembers()
    return members.find((member) => member.id === memberId)
  }

  // Expose only what is needed globally
  window.ExecutiveMembersPage = {
    initializeExecutivePage,
    openMemberModal,
    closeMemberModal
  };

  // Auto-initialize if on executive members page
  if (document.getElementById("membersGrid")) {
    initializeExecutivePage();
  }
})();

// Accessibility enhancements
function enhanceAccessibility() {
  // Add skip link for keyboard users
  const skipLink = document.createElement("a")
  skipLink.href = "#main-content"
  skipLink.textContent = "Skip to main content"
  skipLink.className = "skip-link"
  skipLink.style.cssText = `
    position: absolute;
    top: -40px;
    left: 6px;
    background: #2c5aa0;
    color: white;
    padding: 8px;
    text-decoration: none;
    border-radius: 4px;
    z-index: 10000;
    transition: top 0.3s;
  `

  skipLink.addEventListener("focus", () => {
    skipLink.style.top = "6px"
  })

  skipLink.addEventListener("blur", () => {
    skipLink.style.top = "-40px"
  })

  document.body.insertBefore(skipLink, document.body.firstChild)

  // Add main content landmark
  const membersSection = document.querySelector(".members-section")
  if (membersSection) {
    membersSection.id = "main-content"
    membersSection.setAttribute("role", "main")
  }
}

// Initialize accessibility enhancements
enhanceAccessibility()

// Service worker registration (for future PWA features)
if ("serviceWorker" in navigator) {
  window.addEventListener("load", () => {
    // Service worker would be registered here in a production environment
    console.log("Service worker support detected")
  })
}

// Export functions for testing (if needed)
if (typeof module !== "undefined" && module.exports) {
  module.exports = {
    initializeExecutivePage,
    openMemberModal,
    closeMemberModal,
    searchExecutiveMembers,
    printExecutiveList,
  }
}
