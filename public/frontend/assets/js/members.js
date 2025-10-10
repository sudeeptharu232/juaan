// Members Page JavaScript - Simplified for Laravel Integration

// Modal open function - MUST be global
function openMemberModal2(button) {
  console.log('Modal function called!', button);
  
  // Get modal element
  const modal = document.getElementById('memberModal');
  
  if (!modal) {
    console.error('Modal element not found!');
    return;
  }
  
  console.log('Button dataset:', button.dataset);
  
  // Get data attributes from the clicked button
  const fullname = button.dataset.fullname || 'N/A';
  const fieldOfStudy = button.dataset.fieldOfStudy || 'N/A';
  const graduatedFrom = button.dataset.graduatedFrom || 'N/A';
  const degree = button.dataset.degree || 'N/A';
  const email = button.dataset.email || 'N/A';
  const phone = button.dataset.phone || 'N/A';
  const image = button.dataset.image || 'N/A';
  const joined = button.dataset.joined || 'N/A';
  const degree_obtained = button.dataset.degree_obtained || 'N/A';
  const address = button.dataset.address || 'N/A';
  const organization = button.dataset.organization || 'N/A';
  const description = button.dataset.description || 'N/A';
  const occupation = button.dataset.occupation || 'N/A';
  const membership_type = button.dataset.membership_type || 'N/A';

  console.log('Data extracted:', { fullname, email, phone, image,joined });

  // Populate modal fields safely
  const setElementText = (id, value) => {
    const element = document.getElementById(id);
    if (element) {
      element.textContent = value;
      console.log(`Set ${id} to:`, value);
    } else {
      console.warn(`Element ${id} not found`);
    }
  };
const profileImage = document.getElementById('modalProfileImage');
  profileImage.src = `storage/${image}`;
  setElementText('modalMemberName', fullname);
  setElementText('modalMemberDesignation', fieldOfStudy);
  setElementText('modalUniversity', graduatedFrom);
  setElementText('modalDegree', degree);
  setElementText('modalMemberEmail', email);
  setElementText('modalMemberPhone', phone);
  setElementText('modalCommitteeRoles', membership_type);
  setElementText('modalGraduationYear', degree_obtained);
  setElementText('modalMemberLocation', address);
  setElementText('modalOrganization', organization);
  setElementText('modalMemberSince', joined);
  setElementText('modalSpecialization', occupation);
  setElementText('modalContributions', description);
  setElementText('modalFieldOfStudy', fieldOfStudy);

  // Show modal
  modal.style.display = 'flex';
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
  
  console.log('Modal should now be visible');
}

// Close modal function
function closeMemberModal() {
  const modal = document.getElementById('memberModal');
  if (modal) {
    modal.style.display = 'none';
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
  }
}

// Initialize page functionality
function initializeMembersPage() {
  console.log('Initializing members page...');
  
  // Cache DOM elements
  const memberModal = document.getElementById("memberModal");
  const modalClose = document.getElementById("modalClose");
  const memberSearch = document.getElementById("memberSearch");
  const universityFilter = document.getElementById("universityFilter");
  const noResults = document.getElementById("noResults");
  const loadingState = document.getElementById("loadingState");

  // Hide loading state
  if (loadingState) {
    loadingState.style.display = "none";
  }

  // Setup modal close events
  if (modalClose) {
    modalClose.addEventListener("click", closeMemberModal);
    console.log('Modal close button listener added');
  }

  if (memberModal) {
    memberModal.addEventListener("click", (e) => {
      if (e.target === memberModal) {
        closeMemberModal();
      }
    });
  }

  // Escape key to close modal
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && memberModal && memberModal.classList.contains("active")) {
      closeMemberModal();
    }
  });

  // Setup search functionality
  if (memberSearch) {
    memberSearch.addEventListener("input", debounce(handleSearchAndFilter, 300));
  }

  // Setup filter functionality
  if (universityFilter) {
    universityFilter.addEventListener("change", handleSearchAndFilter);
  }

  // Setup sorting
  setupTableSorting();
  
  // Setup view button listeners with event delegation
  setupViewButtons();
  
  console.log('Members page initialized');
}

// Setup view button listeners
function setupViewButtons() {
  const tbody = document.getElementById('membersTableBody');
  if (!tbody) return;
  
  // Use event delegation on the tbody
  tbody.addEventListener('click', function(e) {
    // Find if a view button was clicked
    const viewBtn = e.target.closest('.view-btn');
    if (viewBtn) {
      e.preventDefault();
      e.stopPropagation();
      openMemberModal2(viewBtn);
    }
  });
  
  console.log('View button listeners added');
}

// Search and filter handler
function handleSearchAndFilter() {
  const memberSearch = document.getElementById("memberSearch");
  const universityFilter = document.getElementById("universityFilter");
  const noResults = document.getElementById("noResults");

  const searchTerm = memberSearch ? memberSearch.value.toLowerCase().trim() : "";
  const universityValue = universityFilter ? universityFilter.value.toLowerCase().trim() : "";

  const tbody = document.getElementById("membersTableBody");
  if (!tbody) return;

  const rows = tbody.querySelectorAll("tr");
  let visibleCount = 0;

  rows.forEach(row => {
    const name = row.querySelector(".member-name")?.textContent.toLowerCase() || "";
    const designation = row.querySelector(".member-designation")?.textContent.toLowerCase() || "";
    const university = row.querySelector(".member-university")?.textContent.toLowerCase().trim() || "";
    const email = row.querySelector(".member-email")?.textContent.toLowerCase() || "";

    const matchesSearch = !searchTerm || 
      name.includes(searchTerm) || 
      designation.includes(searchTerm) || 
      university.includes(searchTerm) || 
      email.includes(searchTerm);

    // ✅ FIX: case-insensitive and trimmed comparison
    const matchesUniversity = !universityValue || university === universityValue;

    if (matchesSearch && matchesUniversity) {
      row.style.display = "";
      visibleCount++;
    } else {
      row.style.display = "none";
    }
  });

  // Show/hide "No results" message
  const tableWrapper = document.querySelector(".table-wrapper");
  if (visibleCount === 0) {
    if (noResults) noResults.style.display = "block";
    if (tableWrapper) tableWrapper.style.display = "none";
  } else {
    if (noResults) noResults.style.display = "none";
    if (tableWrapper) tableWrapper.style.display = "block";
  }

  // Update pagination info
  const paginationInfo = document.getElementById("paginationInfo");
  if (paginationInfo) {
    const total = rows.length;
    paginationInfo.textContent = `Showing ${visibleCount} of ${total} members`;
  }
}


// Setup table sorting
function setupTableSorting() {
  document.querySelectorAll(".sortable").forEach((header) => {
    header.addEventListener("click", () => {
      const column = header.getAttribute("data-column");
      handleSort(column, header);
    });
  });
}

// Sort handler
function handleSort(column, header) {
  const table = document.getElementById("membersTable");
  if (!table) return;
  
  const tbody = table.querySelector("tbody");
  const rows = Array.from(tbody.querySelectorAll("tr"));
  
  // Determine sort direction
  const isAscending = header.classList.contains("asc");
  const direction = isAscending ? "desc" : "asc";
  
  // Remove all sort classes
  document.querySelectorAll(".sortable").forEach((h) => {
    h.classList.remove("asc", "desc");
  });
  
  // Add current sort class
  header.classList.add(direction);
  
  // Sort rows
  rows.sort((a, b) => {
    let aValue, bValue;
    
    switch(column) {
      case "name":
        aValue = a.querySelector(".member-name")?.textContent || "";
        bValue = b.querySelector(".member-name")?.textContent || "";
        break;
      case "designation":
        aValue = a.querySelector(".member-designation")?.textContent || "";
        bValue = b.querySelector(".member-designation")?.textContent || "";
        break;
      case "university":
        aValue = a.querySelector(".member-university")?.textContent || "";
        bValue = b.querySelector(".member-university")?.textContent || "";
        break;
      case "graduationYear":
        aValue = a.cells[3]?.textContent || "";
        bValue = b.cells[3]?.textContent || "";
        break;
      default:
        return 0;
    }
    
    if (direction === "asc") {
      return aValue.localeCompare(bValue);
    } else {
      return bValue.localeCompare(aValue);
    }
  });
  
  // Reappend sorted rows
  rows.forEach(row => tbody.appendChild(row));
}

// Debounce utility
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

// Auto-initialize when DOM is ready
if (document.readyState === "loading") {
  document.addEventListener("DOMContentLoaded", initializeMembersPage);
} else {
  initializeMembersPage();
}

// Test that function is accessible
console.log('openMemberModal2 function defined:', typeof openMemberModal2);