

    let currentSlide = 0;
    const slides = document.getElementById('slides');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = 3;

    function moveToSlide(slideIndex) {
      slides.style.transform = `translateX(-${slideIndex * 100}%)`;
      dots.forEach(dot => dot.classList.remove('active'));
      dots[slideIndex].classList.add('active');
      currentSlide = slideIndex;
    }

    function autoSlide() {
      currentSlide = (currentSlide + 1) % totalSlides;
      moveToSlide(currentSlide);
    }
    if (slides) { setInterval(autoSlide, 3000); }

    // Scroll navbar effect
    window.addEventListener('scroll', function() {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    document.addEventListener('DOMContentLoaded', () => {
      const imageDisplays = document.querySelectorAll('.split-slider-image-display img');
      const contentWrapper = document.querySelector('.split-slider-content-wrapper');
      const splitSliderContent = document.querySelector('.split-slider-content'); // The inner flex container for text
      const contentItems = document.querySelectorAll('.content-item');
      const prevArrow = document.querySelector('.prev-arrow');
      const nextArrow = document.querySelector('.next-arrow');

      let currentIndex = 0;
      const totalSlides = contentItems.length;
      let autoScrollInterval;

      // Function to update the slider's state (image and text)
      function showSlide(index) {
        // Update active image (fade in/out)
        imageDisplays.forEach((img, i) => {
          if (i === index) {
            img.classList.add('active');
          } else {
            img.classList.remove('active');
          }
        });

        // Calculate the horizontal offset for the split-slider-content
        // Each content-item takes 100% width of its parent .split-slider-content-wrapper
        // So, we translate by the wrapper's width * index
        if (contentWrapper && splitSliderContent) {
          const wrapperWidth = contentWrapper.offsetWidth;
          const offset = -index * wrapperWidth;
          splitSliderContent.style.transform = `translateX(${offset}px)`;
        }

        // Optional: Add/remove 'active' class for text content if needed
        contentItems.forEach((item, i) => {
          if (i === index) {
            item.classList.add('active');
          } else {
            item.classList.remove('active');
          }
        });
      }

      // Function to go to the next slide
      function nextSlide() {
        currentIndex = (currentIndex + 1) % totalSlides;
        showSlide(currentIndex);
      }

      // Function to go to the previous slide
      function prevSlide() {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
        showSlide(currentIndex);
      }

      // Start automatic scrolling
      function startAutoScroll() {
        stopAutoScroll();
        autoScrollInterval = setInterval(nextSlide, 3000); // Change slide every 3 seconds
      }

      // Stop automatic scrolling
      function stopAutoScroll() {
        clearInterval(autoScrollInterval);
      }

      // Event listeners for arrows
      if (nextArrow) nextArrow.addEventListener('click', () => {
        stopAutoScroll();
        nextSlide();
        startAutoScroll();
      });

      if (prevArrow) prevArrow.addEventListener('click', () => {
        stopAutoScroll();
        prevSlide();
        startAutoScroll();
      });

      // Handle window resize to adjust content positioning if width changes
      window.addEventListener('resize', () => {
        // Re-calculate offset based on new width to prevent misalignment
        showSlide(currentIndex);
      });

      // Initial display
      showSlide(currentIndex);
      startAutoScroll();
    });
    document.addEventListener('DOMContentLoaded', () => {
      // Testimonial Slider JS - Automatic Only
      const testimonialSliderWrapper = document.querySelector('.testimonial-slider-wrapper'); if(!testimonialSliderWrapper) return;
      const testimonialSlides = document.querySelectorAll('.testimonial-slide');
      const testimonialNavigationDots = document.querySelectorAll('.slider-navigation .dot'); // Still used for updating active dot

      let currentTestimonialIndex = 0;
      const totalTestimonialSlides = testimonialSlides.length;
      let autoTestimonialScrollInterval;

      function updateTestimonialSlider() {
        const offset = -currentTestimonialIndex * 100;
        testimonialSliderWrapper.style.transform = `translateX(${offset}%)`;
      }

      function updateTestimonialDots() {
        testimonialNavigationDots.forEach((dot, index) => {
          dot.classList.toggle('active', index === currentTestimonialIndex);
        });
      }

      function nextTestimonialSlide() {
        currentTestimonialIndex = (currentTestimonialIndex + 1) % totalTestimonialSlides;
        updateTestimonialSlider();
        updateTestimonialDots();
      }

      // Function to start auto-scrolling
      function startAutoTestimonialScroll() {
        // Clear any existing interval to ensure only one runs
        if (autoTestimonialScrollInterval) {
          clearInterval(autoTestimonialScrollInterval);
        }
        autoTestimonialScrollInterval = setInterval(nextTestimonialSlide, 3000); // Change every 3 seconds
      }

      // Initialize the testimonial slider and start auto-scrolling immediately
      updateTestimonialSlider();
      updateTestimonialDots();
      startAutoTestimonialScroll();
    });

    // Guard smooth-scroll to only intercept in-page anchors that exist
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('a[href^="#"]').forEach(link => {
        link.addEventListener('click', function(e) {
          const href = this.getAttribute('href');
          // Skip plain "#" or empty
          if (!href || href === '#') return;
          // Only intercept if target exists on the current page
          const target = document.querySelector(href);
          if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
          }
        });
      });
    });

    document.addEventListener("DOMContentLoaded", function () {
        if (typeof isLoggedIn !== 'undefined' && isLoggedIn) return;

            let modal = document.getElementById("authModal");
    let closeModal = document.getElementById("closeModal");
    if (!modal) return;
    let registerSection = document.getElementById("registerSection");
    let loginSection = document.getElementById("loginSection");

        function showModal(type) {
            modal.style.display = "block";
            if (type === "register") {
                registerSection.style.display = "block";
                loginSection.style.display = "none";
            } else {
                registerSection.style.display = "none";
                loginSection.style.display = "block";
            }
        }

        // If coming right after registration
        if (showLogin) {
            showModal("login");
            return; // stop other triggers
        }

        // Show registration on first click without blocking real navigation/actions
        document.addEventListener("click", function (e) {
            if (!isLoggedIn) {
                const anchor = e.target.closest('a');
                const href = anchor ? anchor.getAttribute('href') : '';
                const isExternalNav = anchor && href && !href.startsWith('#');
                const isFormSubmit = !!e.target.closest('button[type="submit"], input[type="submit"]');
                if (isExternalNav || isFormSubmit) {
                    return; // allow navigation and submissions
                }
                showModal("register");
            }
        }, { once: true });

        // Or after 15 seconds without click
        setTimeout(function () {
            if (!isLoggedIn) {
                showModal("register");
            }
        }, 15000);

        closeModal.onclick = function () {
            modal.style.display = "none";
        };
    });
