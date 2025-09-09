   function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      // Close mobile menu when clicking on a link
      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });

      // Smooth scrolling for anchor links
      document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
          e.preventDefault();
          const target = document.querySelector(this.getAttribute('href'));
          if (target) {
            target.scrollIntoView({
              behavior: 'smooth',
              block: 'start'
            });
          }
        });
      });
  
  
  
  function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });

       function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      function handleNomination() {
        alert('Thank you for your interest in nominating an alumni! Please send your nomination details to info@apunepal.org');
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });
       function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      function handleContactForm(event) {
        event.preventDefault();
        const formData = new FormData(event.target);
        const data = Object.fromEntries(formData);
        
        // Simulate form submission
        alert(`Thank you ${data.name}! Your message has been sent. We'll get back to you soon.`);
        event.target.reset();
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });
       function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      function switchTab(tabName) {
        // Update tab buttons
        document.getElementById('upcomingTab').classList.remove('active');
        document.getElementById('pastTab').classList.remove('active');
        document.getElementById(tabName + 'Tab').classList.add('active');
        
        // Update content visibility
        document.getElementById('upcomingEvents').classList.add('hidden');
        document.getElementById('pastEvents').classList.add('hidden');
        document.getElementById(tabName + 'Events').classList.remove('hidden');
        
        // Show/hide organize section only for upcoming events
        const organizeSection = document.getElementById('organizeSection');
        if (tabName === 'upcoming') {
          organizeSection.style.display = 'block';
        } else {
          organizeSection.style.display = 'none';
        }
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });

       function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      function handleFormSubmit(event) {
        event.preventDefault();
        
        // Collect form data
        const formData = new FormData(event.target);
        const data = {
          name: formData.get('name'),
          graduationYear: formData.get('graduationYear'),
          major: formData.get('major'),
          email: formData.get('email'),
          linkedin: formData.get('linkedin'),
          currentLocation: formData.get('currentLocation'),
          interests: formData.getAll('interests')
        };
        
        console.log('Form submitted:', data);
        
        // Show success page
        document.getElementById('joinPage').classList.add('hidden');
        document.getElementById('successPage').classList.remove('hidden');
        
        // Scroll to top
        window.scrollTo(0, 0);
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });
       function toggleMobileMenu() {
        const mobileMenu = document.getElementById('mobileMenu');
        mobileMenu.classList.toggle('active');
      }

      function handleNewsletterSignup(event) {
        event.preventDefault();
        const email = event.target.querySelector('input[type="email"]').value;
        alert(`Thank you for subscribing with email: ${email}`);
        event.target.reset();
      }

      document.querySelectorAll('.mobile-menu a').forEach(link => {
        link.addEventListener('click', () => {
          document.getElementById('mobileMenu').classList.remove('active');
        });
      });