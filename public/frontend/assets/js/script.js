// Mobile Menu Toggle
(function() {
  document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    const dropdowns = document.querySelectorAll('.dropdown');

    // Mobile menu toggle
    if (mobileMenuToggle && navMenu) {
      mobileMenuToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        navMenu.classList.toggle('active');
        mobileMenuToggle.classList.toggle('active');
        dropdowns.forEach((dropdown) => {
          dropdown.classList.remove('active');
        });
      });
    }

    // Handle dropdown functionality
    dropdownToggles.forEach((toggle) => {
      toggle.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        const dropdown = this.closest('.dropdown');
        if (window.innerWidth <= 768) {
          // Close other dropdowns at the same level
          const parentDropdown = dropdown.parentElement.closest('.dropdown');
          const siblingsSelector = parentDropdown ? 
            '.dropdown-menu > li > .dropdown' : 
            '.nav-menu > li > .dropdown';
          
          document.querySelectorAll(siblingsSelector).forEach((d) => {
            if (d !== dropdown) {
              d.classList.remove('active');
            }
          });
          dropdown.classList.toggle('active');
        }
      });
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.navigation')) {
        navMenu.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
        dropdowns.forEach((dropdown) => {
          dropdown.classList.remove('active');
        });
      }
    });

    // Handle window resize
    window.addEventListener('resize', () => {
      if (window.innerWidth > 768) {
        navMenu.classList.remove('active');
        mobileMenuToggle.classList.remove('active');
        dropdowns.forEach((dropdown) => {
          dropdown.classList.remove('active');
        });
      }
    });

    // Close dropdowns when clicking on dropdown menu items
    const dropdownLinks = document.querySelectorAll('.dropdown-menu a');
    dropdownLinks.forEach((link) => {
      link.addEventListener('click', function () {
        if (window.innerWidth <= 768) {
          const dropdown = this.closest('.dropdown');
          dropdown.classList.remove('active');
          setTimeout(() => {
            navMenu.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
          }, 300);
        }
      });
    });

    // Image Slider Functionality (shared/global)
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const prevBtn = document.querySelector('.prev-btn');
    const nextBtn = document.querySelector('.next-btn');
    let currentSlide = 0;
    let slideInterval;

    function showSlide(index) {
      slides.forEach((slide) => slide.classList.remove('active'));
      dots.forEach((dot) => dot.classList.remove('active'));
      if (slides[index] && dots[index]) {
        slides[index].classList.add('active');
        dots[index].classList.add('active');
      }
      currentSlide = index;
    }

    function nextSlide() {
      currentSlide = (currentSlide + 1) % slides.length;
      showSlide(currentSlide);
    }

    function prevSlide() {
      currentSlide = (currentSlide - 1 + slides.length) % slides.length;
      showSlide(currentSlide);
    }

    function startSlideShow() {
      slideInterval = setInterval(nextSlide, 5000);
    }

    function stopSlideShow() {
      clearInterval(slideInterval);
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        stopSlideShow();
        nextSlide();
        startSlideShow();
      });
    }
    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        stopSlideShow();
        prevSlide();
        startSlideShow();
      });
    }
    dots.forEach((dot, index) => {
      dot.addEventListener('click', function () {
        stopSlideShow();
        showSlide(index);
        startSlideShow();
      });
    });
    const sliderContainer = document.querySelector('.hero-slider');
    if (sliderContainer) {
      sliderContainer.addEventListener('mouseenter', stopSlideShow);
      sliderContainer.addEventListener('mouseleave', startSlideShow);
    }
    if (slides.length > 0) {
      startSlideShow();
    }

    // Smooth scrolling for navigation links
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach((link) => {
      link.addEventListener('click', function (e) {
        const targetId = this.getAttribute('href');
        if (targetId.length > 1 && document.querySelector(targetId)) {
          e.preventDefault();
          const targetSection = document.querySelector(targetId);
          const headerHeight = document.querySelector('.header').offsetHeight;
          const targetPosition = targetSection.offsetTop - headerHeight;
          window.scrollTo({ top: targetPosition, behavior: 'smooth' });
        }
      });
    });

    // Gallery lightbox functionality (shared/global)
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach((item) => {
      item.addEventListener('click', function () {
        const img = this.querySelector('img');
        if (img) {
          const lightbox = document.createElement('div');
          lightbox.className = 'lightbox-overlay';
          lightbox.innerHTML = `
            <div class="lightbox-content">
              <img src="${img.src}" alt="${img.alt}">
              <button class="lightbox-close">&times;</button>
            </div>
          `;
          lightbox.style.cssText = 'position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.9);display:flex;align-items:center;justify-content:center;z-index:2000;opacity:0;transition:opacity 0.3s ease;';
          const lightboxContent = lightbox.querySelector('.lightbox-content');
          lightboxContent.style.cssText = 'position:relative;max-width:90%;max-height:90%;';
          const lightboxImg = lightbox.querySelector('img');
          lightboxImg.style.cssText = 'max-width:100%;max-height:100%;object-fit:contain;';
          const closeBtn = lightbox.querySelector('.lightbox-close');
          closeBtn.style.cssText = 'position:absolute;top:-40px;right:-40px;background:none;border:none;color:white;font-size:2rem;cursor:pointer;width:40px;height:40px;display:flex;align-items:center;justify-content:center;';
          document.body.appendChild(lightbox);
          setTimeout(() => { lightbox.style.opacity = '1'; }, 10);
          function closeLightbox() {
            lightbox.style.opacity = '0';
            setTimeout(() => { document.body.removeChild(lightbox); }, 300);
          }
          closeBtn.addEventListener('click', closeLightbox);
          lightbox.addEventListener('click', function (e) {
            if (e.target === lightbox) { closeLightbox(); }
          });
          document.addEventListener('keydown', function escListener(e) {
            if (e.key === 'Escape') { closeLightbox(); document.removeEventListener('keydown', escListener); }
          });
        }
      });
    });

    // Header scroll effect (shared/global)
    let lastScrollTop = 0;
    const header = document.querySelector('.header');
    window.addEventListener('scroll', function () {
      const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
      if (scrollTop > lastScrollTop && scrollTop > 100) {
        header.style.transform = 'translateY(-100%)';
      } else {
        header.style.transform = 'translateY(0)';
      }
      lastScrollTop = scrollTop;
    });

    // Google Maps functionality (shared/global)
    window.openInGoogleMaps = function () {
      const lat = 27.6977;
      const lng = 85.3140;
      const url = `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
      window.open(url, '_blank');
    };
    const mapIframe = document.querySelector('.google-map');
    if (mapIframe) {
      mapIframe.addEventListener('load', function () {
        this.style.opacity = '1';
      });
      mapIframe.style.opacity = '0';
      mapIframe.style.transition = 'opacity 0.5s ease';
    }
    const mapButton = document.querySelector('.map-button');
    if (mapButton) {
      mapButton.addEventListener('click', function () {
        console.log('Google Maps external link clicked');
      });
    }
    // Responsive image loading optimization (shared/global)
    const officeImage = document.querySelector('.office-image');
    if (officeImage) {
      officeImage.addEventListener('load', function () {
        this.style.opacity = '1';
      });
      officeImage.style.opacity = '0';
      officeImage.style.transition = 'opacity 0.5s ease';
    }
  });
})();

// Add scroll-based animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
const animatedElements = document.querySelectorAll('.news-item, .event-item, .announcement-item, .gallery-item, .access-card');
animatedElements.forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    observer.observe(el);
});