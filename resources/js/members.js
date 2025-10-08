// Members Page JavaScript
(function() {
  // Members data (moved from script.js)
  const membersData = [
    {
      id: 1,
      name: "Dr. Rajesh Kumar Shrestha",
      designation: "Senior Research Scientist",
      university: "University of Tokyo",
      graduationYear: "2015",
      email: "rajesh.shrestha@exame.com",
      phone: "+977-1-4567890",
      location: "Kathmandu, Nepal",
      profileImage: "../images/president.png?height=120&width=120",
      degree: "Ph.D. in Computer Science",
      fieldOfStudy: "Artificial Intelligence",
      currentPosition: "Senior Research Scientist",
      organization: "Nepal Academy of Science and Technology",
      experience: "8 years",
      specialization: "Machine Learning, Natural Language Processing",
      memberSince: "2016",
      committeeRoles: "Technical Committee Member, Research Coordinator",
      contributions: "Organized 5 technical workshops, Published 15 research papers",
    },
    {
      id: 2,
      name: "Ms. Sita Devi Poudel",
      designation: "Environmental Engineer",
      university: "Kyoto University",
      graduationYear: "2018",
      email: "sita.poudel@example.com",
      phone: "+977-1-4567891",
      location: "Pokhara, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.Sc. in Environmental Engineering",
      fieldOfStudy: "Water Resource Management",
      currentPosition: "Environmental Engineer",
      organization: "Department of Water Supply and Sewerage",
      experience: "5 years",
      specialization: "Water Treatment, Environmental Impact Assessment",
      memberSince: "2019",
      committeeRoles: "Environmental Committee Chair",
      contributions: "Led 3 environmental projects, Conducted 10 awareness programs",
    },
    {
      id: 3,
      name: "Mr. Arjun Bahadur Thapa",
      designation: "Software Architect",
      university: "Osaka University",
      graduationYear: "2012",
      email: "arjun.thapa@example.com",
      phone: "+977-1-4567892",
      location: "Lalitpur, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.Eng. in Information Technology",
      fieldOfStudy: "Software Engineering",
      currentPosition: "Software Architect",
      organization: "Leapfrog Technology Inc.",
      experience: "11 years",
      specialization: "Cloud Computing, Microservices Architecture",
      memberSince: "2013",
      committeeRoles: "IT Committee Head, Website Administrator",
      contributions: "Developed JUAAN website, Mentored 20+ junior developers",
    },
    {
      id: 4,
      name: "Dr. Kamala Sharma Adhikari",
      designation: "Medical Doctor",
      university: "Tohoku University",
      graduationYear: "2010",
      email: "kamala.adhikari@example.com",
      phone: "+977-1-4567893",
      location: "Chitwan, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.D. in Internal Medicine",
      fieldOfStudy: "Cardiology",
      currentPosition: "Consultant Cardiologist",
      organization: "Chitwan Medical College",
      experience: "13 years",
      specialization: "Interventional Cardiology, Heart Disease Prevention",
      memberSince: "2011",
      committeeRoles: "Health Committee Coordinator",
      contributions: "Organized 8 health camps, Trained 50+ medical professionals",
    },
    {
      id: 5,
      name: "Mr. Bikash Raj Pandey",
      designation: "Civil Engineer",
      university: "Nagoya University",
      graduationYear: "2016",
      email: "bikash.pandey@example.com",
      phone: "+977-1-4567894",
      location: "Biratnagar, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.Eng. in Civil Engineering",
      fieldOfStudy: "Structural Engineering",
      currentPosition: "Project Manager",
      organization: "Department of Roads",
      experience: "7 years",
      specialization: "Bridge Design, Earthquake Resistant Structures",
      memberSince: "2017",
      committeeRoles: "Infrastructure Development Committee",
      contributions: "Supervised 12 bridge projects, Conducted 6 technical seminars",
    },
    {
      id: 6,
      name: "Ms. Sunita Maharjan",
      designation: "Business Analyst",
      university: "Hokkaido University",
      graduationYear: "2019",
      email: "sunita.maharjan@example.com",
      phone: "+977-1-4567895",
      location: "Bhaktapur, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "MBA in International Business",
      fieldOfStudy: "Business Administration",
      currentPosition: "Senior Business Analyst",
      organization: "Nabil Bank Limited",
      experience: "4 years",
      specialization: "Financial Analysis, Market Research",
      memberSince: "2020",
      committeeRoles: "Finance Committee Member",
      contributions: "Prepared 5 financial reports, Organized 3 business workshops",
    },
    {
      id: 7,
      name: "Dr. Ramesh Chandra Khanal",
      designation: "Agricultural Scientist",
      university: "University of Tokyo",
      graduationYear: "2014",
      email: "ramesh.khanal@example.com",
      phone: "+977-1-4567896",
      location: "Janakpur, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "Ph.D. in Agricultural Sciences",
      fieldOfStudy: "Crop Science",
      currentPosition: "Senior Agricultural Scientist",
      organization: "Nepal Agricultural Research Council",
      experience: "9 years",
      specialization: "Rice Breeding, Sustainable Agriculture",
      memberSince: "2015",
      committeeRoles: "Agriculture Committee Chair",
      contributions: "Developed 3 new rice varieties, Published 20 research papers",
    },
    {
      id: 8,
      name: "Ms. Gita Kumari Rai",
      designation: "Education Specialist",
      university: "Kyoto University",
      graduationYear: "2017",
      email: "gita.rai@example.com",
      phone: "+977-1-4567897",
      location: "Dharan, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.Ed. in Educational Psychology",
      fieldOfStudy: "Educational Development",
      currentPosition: "Education Program Manager",
      organization: "Save the Children Nepal",
      experience: "6 years",
      specialization: "Child Psychology, Curriculum Development",
      memberSince: "2018",
      committeeRoles: "Education Committee Member",
      contributions: "Implemented 4 education programs, Trained 100+ teachers",
    },
    {
      id: 9,
      name: "Mr. Dipak Kumar Limbu",
      designation: "Mechanical Engineer",
      university: "Osaka University",
      graduationYear: "2013",
      email: "dipak.limbu@example.com",
      phone: "+977-1-4567898",
      location: "Ilam, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "M.Eng. in Mechanical Engineering",
      fieldOfStudy: "Renewable Energy Systems",
      currentPosition: "Senior Mechanical Engineer",
      organization: "Alternative Energy Promotion Centre",
      experience: "10 years",
      specialization: "Solar Energy, Wind Power Systems",
      memberSince: "2014",
      committeeRoles: "Energy Committee Coordinator",
      contributions: "Installed 25 solar systems, Conducted 15 energy audits",
    },
    {
      id: 10,
      name: "Dr. Laxmi Devi Joshi",
      designation: "Biotechnologist",
      university: "Tohoku University",
      graduationYear: "2011",
      email: "laxmi.joshi@example.com",
      phone: "+977-1-4567899",
      location: "Nepalgunj, Nepal",
      profileImage: "/placeholder.svg?height=120&width=120",
      degree: "Ph.D. in Biotechnology",
      fieldOfStudy: "Molecular Biology",
      currentPosition: "Research Director",
      organization: "Nepal Biotechnology Association",
      experience: "12 years",
      specialization: "Genetic Engineering, Bioinformatics",
      memberSince: "2012",
      committeeRoles: "Research Committee Head",
      contributions: "Led 8 research projects, Mentored 30+ researchers",
    }
  ];

  // State
  let currentMembers = [];
  let currentPage = 1;
  const membersPerPage = 10;
  let currentSort = { column: "name", direction: "asc" };

  // DOM Elements
  let membersTableBody, memberModal, modalClose, memberSearch, universityFilter, loadingState, noResults, paginationInfo, paginationNumbers, prevBtn, nextBtn;

  function cacheDom() {
    membersTableBody = document.getElementById("membersTableBody");
    memberModal = document.getElementById("memberModal");
    modalClose = document.getElementById("modalClose");
    memberSearch = document.getElementById("memberSearch");
    universityFilter = document.getElementById("universityFilter");
    loadingState = document.getElementById("loadingState");
    noResults = document.getElementById("noResults");
    paginationInfo = document.getElementById("paginationInfo");
    paginationNumbers = document.getElementById("paginationNumbers");
    prevBtn = document.getElementById("prevBtn");
    nextBtn = document.getElementById("nextBtn");
  }

  function initializeMembersPage() {
    cacheDom();
    showLoadingState();
    setTimeout(() => {
      hideLoadingState();
      currentMembers = [...membersData];
      loadMembers();
      setupEventListeners();
      setupMobileMenu();
    }, 1000);
  }

  function loadMembers() {
    const startIndex = (currentPage - 1) * membersPerPage;
    const endIndex = startIndex + membersPerPage;
    const membersToShow = currentMembers.slice(startIndex, endIndex);
    if (membersToShow.length === 0 && currentMembers.length > 0) {
      currentPage = 1;
      loadMembers();
      return;
    }
    membersTableBody.innerHTML = "";
    if (currentMembers.length === 0) {
      showNoResults();
      return;
    }
    hideNoResults();
    membersToShow.forEach((member) => {
      const row = createMemberRow(member);
      membersTableBody.appendChild(row);
    });
    updatePagination();
    setupTableAnimations();
  }

  function createMemberRow(member) {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td><div class="member-name">${member.name}</div></td>
      <td><div class="member-designation">${member.designation}</div></td>
      <td><div class="member-university">${member.university}</div></td>
      <td>${member.graduationYear}</td>
      <td><div class="member-email">${member.email}</div></td>
      <td><button class="view-btn" onclick="MembersPage.openMemberModal(${member.id})" aria-label="View ${member.name} details"><i class="fas fa-eye"></i><span>View User</span></button></td>
    `;
    return row;
  }

  function openMemberModal(memberId) {
    const member = getMemberById(memberId);
    if (!member) return;
    document.getElementById("modalProfileImage").src = member.profileImage;
    document.getElementById("modalProfileImage").alt = `${member.name} Profile Picture`;
    document.getElementById("modalMemberName").textContent = member.name;
    document.getElementById("modalMemberDesignation").textContent = member.designation;
    document.getElementById("modalMemberEmail").textContent = member.email;
    document.getElementById("modalMemberPhone").textContent = member.phone;
    document.getElementById("modalMemberLocation").textContent = member.location;
    document.getElementById("modalUniversity").textContent = member.university;
    document.getElementById("modalDegree").textContent = member.degree;
    document.getElementById("modalFieldOfStudy").textContent = member.fieldOfStudy;
    document.getElementById("modalGraduationYear").textContent = member.graduationYear;
    document.getElementById("modalCurrentPosition").textContent = member.currentPosition;
    document.getElementById("modalOrganization").textContent = member.organization;
    document.getElementById("modalExperience").textContent = member.experience;
    document.getElementById("modalSpecialization").textContent = member.specialization;
    document.getElementById("modalMemberSince").textContent = member.memberSince;
    document.getElementById("modalCommitteeRoles").textContent = member.committeeRoles;
    document.getElementById("modalContributions").textContent = member.contributions;
    memberModal.classList.add("active");
    document.body.style.overflow = "hidden";
    setTimeout(() => { modalClose.focus(); }, 100);
  }

  function closeMemberModal() {
    memberModal.classList.remove("active");
    document.body.style.overflow = "auto";
  }

  function handleSearch() {
    const searchTerm = memberSearch.value.trim();
    const universityFilterValue = universityFilter.value;
    currentMembers = filterMembers(searchTerm, universityFilterValue);
    currentPage = 1;
    loadMembers();
  }

  function handleSort(column) {
    const sortHeader = document.querySelector(`[data-column="${column}"]`);
    const currentDirection = sortHeader.classList.contains("asc") ? "desc" : "asc";
    document.querySelectorAll(".sortable").forEach((header) => {
      header.classList.remove("asc", "desc");
    });
    sortHeader.classList.add(currentDirection);
    currentSort = { column, direction: currentDirection };
    currentMembers = sortMembers(currentMembers, column, currentDirection);
    currentPage = 1;
    loadMembers();
  }

  function updatePagination() {
    const totalMembers = currentMembers.length;
    const totalPages = Math.ceil(totalMembers / membersPerPage);
    const startIndex = (currentPage - 1) * membersPerPage + 1;
    const endIndex = Math.min(currentPage * membersPerPage, totalMembers);
    paginationInfo.textContent = `Showing ${startIndex}-${endIndex} of ${totalMembers} members`;
    prevBtn.disabled = currentPage === 1;
    nextBtn.disabled = currentPage === totalPages || totalPages === 0;
    generatePageNumbers(totalPages);
  }

  function generatePageNumbers(totalPages) {
    paginationNumbers.innerHTML = "";
    if (totalPages <= 1) return;
    const maxVisiblePages = 5;
    let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
    const endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
    if (endPage - startPage < maxVisiblePages - 1) {
      startPage = Math.max(1, endPage - maxVisiblePages + 1);
    }
    for (let i = startPage; i <= endPage; i++) {
      const pageBtn = document.createElement("button");
      pageBtn.className = `page-number ${i === currentPage ? "active" : ""}`;
      pageBtn.textContent = i;
      pageBtn.addEventListener("click", () => goToPage(i));
      paginationNumbers.appendChild(pageBtn);
    }
  }

  function goToPage(page) {
    currentPage = page;
    loadMembers();
  }

  function goToPreviousPage() {
    if (currentPage > 1) {
      currentPage--;
      loadMembers();
    }
  }

  function goToNextPage() {
    const totalPages = Math.ceil(currentMembers.length / membersPerPage);
    if (currentPage < totalPages) {
      currentPage++;
      loadMembers();
    }
  }

  function showLoadingState() {
    loadingState.style.display = "block";
    document.querySelector(".table-wrapper").style.display = "none";
    noResults.style.display = "none";
  }

  function hideLoadingState() {
    loadingState.style.display = "none";
    document.querySelector(".table-wrapper").style.display = "block";
  }

  function showNoResults() {
    noResults.style.display = "block";
    document.querySelector(".table-wrapper").style.display = "none";
  }

  function hideNoResults() {
    noResults.style.display = "none";
    document.querySelector(".table-wrapper").style.display = "block";
  }

  function setupEventListeners() {
    memberSearch.addEventListener("input", debounce(handleSearch, 300));
    universityFilter.addEventListener("change", handleSearch);
    document.querySelectorAll(".sortable").forEach((header) => {
      header.addEventListener("click", () => {
        const column = header.getAttribute("data-column");
        handleSort(column);
      });
    });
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
    prevBtn.addEventListener("click", goToPreviousPage);
    nextBtn.addEventListener("click", goToNextPage);
    document.querySelector(".contact-btn").addEventListener("click", () => {
      const memberEmail = document.getElementById("modalMemberEmail").textContent;
      window.location.href = `mailto:${memberEmail}`;
    });
    document.querySelector(".connect-btn").addEventListener("click", () => {
      alert("Connect functionality would be implemented here");
    });
  }

  function setupMobileMenu() {
    // If you have mobile menu logic specific to members page, add here
  }

  function setupTableAnimations() {
    const rows = document.querySelectorAll(".members-table tbody tr");
    rows.forEach((row, index) => {
      row.style.opacity = "0";
      row.style.transform = "translateY(20px)";
      row.style.transition = `opacity 0.3s ease ${index * 0.05}s, transform 0.3s ease ${index * 0.05}s`;
      setTimeout(() => {
        row.style.opacity = "1";
        row.style.transform = "translateY(0)";
      }, 50);
    });
  }

  function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
      const later = () => {
        clearTimeout(timeout);
        func(...args);
      };
      clearTimeout(timeout);
      timeout = setTimeout(later, wait);
    };
  }

  function getMemberById(id) {
    return membersData.find((member) => member.id === id);
  }

  function filterMembers(searchTerm, universityFilterValue) {
    return membersData.filter((member) => {
      const matchesSearch =
        member.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        member.designation.toLowerCase().includes(searchTerm.toLowerCase()) ||
        member.university.toLowerCase().includes(searchTerm.toLowerCase()) ||
        member.email.toLowerCase().includes(searchTerm.toLowerCase());
      const matchesUniversity = universityFilterValue === "" || member.university === universityFilterValue;
      return matchesSearch && matchesUniversity;
    });
  }

  function sortMembers(members, column, direction) {
    return members.sort((a, b) => {
      if (a[column] < b[column]) return direction === "asc" ? -1 : 1;
      if (a[column] > b[column]) return direction === "asc" ? 1 : -1;
      return 0;
    });
  }

  // Expose only what is needed globally
  window.MembersPage = {
    initializeMembersPage,
    openMemberModal,
    closeMemberModal
  };

  // Auto-initialize if on members page
  if (document.getElementById("membersTableBody")) {
    initializeMembersPage();
  }
})();
