/**
 * Karunesh Remedies - Premium JavaScript
 * Smooth animations and interactions
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize all components
    initPageLoader();
    initMobileMenu();
    initCarousel();
    initServicesCarousel();
    initManufacturingCarousel();
    initApisCarousel();
    initNavScroll();
    initCounterAnimation();
    initSmoothScroll();
    initAOS();
    
    console.log('✓ All components initialized');
});

// Page Loader
function initPageLoader() {
    const loader = document.getElementById('page-loader');
    if (loader) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                loader.style.opacity = '0';
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 500);
            }, 300);
        });
    }
}

// Mobile Menu with Slide Animation
function initMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = mobileMenuBtn?.querySelector('.menu-icon');
    const closeIcon = mobileMenuBtn?.querySelector('.close-icon');
    
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function() {
            const isOpen = !mobileMenu.classList.contains('hidden');
            
            if (isOpen) {
                // Close menu
                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 500);
                menuIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');
            } else {
                // Open menu
                mobileMenu.classList.remove('hidden');
                setTimeout(() => {
                    mobileMenu.style.maxHeight = '500px';
                    mobileMenu.style.opacity = '1';
                }, 10);
                menuIcon?.classList.add('hidden');
                closeIcon?.classList.remove('hidden');
            }
        });
        
        // Close menu when a link is clicked
        const menuLinks = mobileMenu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.style.maxHeight = '0';
                mobileMenu.style.opacity = '0';
                setTimeout(() => {
                    mobileMenu.classList.add('hidden');
                }, 500);
                menuIcon?.classList.remove('hidden');
                closeIcon?.classList.add('hidden');
            });
        });
    }
}

// Navigation Scroll Effects
function initNavScroll() {
    const nav = document.getElementById('main-nav');
    if (!nav) return;
    
    let lastScroll = 0;
    const scrollThreshold = 100;
    
    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;
        
        // Add/remove scrolled class
        if (currentScroll > scrollThreshold) {
            nav.classList.add('nav-scrolled');
            nav.style.boxShadow = '0 4px 30px rgba(0,0,0,0.1)';
        } else {
            nav.classList.remove('nav-scrolled');
            nav.style.boxShadow = '0 1px 3px rgba(0,0,0,0.05)';
        }
        
        // Hide/show nav on scroll direction
        if (currentScroll > lastScroll && currentScroll > 300) {
            // Scrolling down - hide nav
            nav.style.transform = 'translateY(-100%)';
        } else {
            // Scrolling up - show nav
            nav.style.transform = 'translateY(0)';
        }
        
        lastScroll = currentScroll;
    });
}

// Counter Animation
function initCounterAnimation() {
    const counters = document.querySelectorAll('.counter');
    if (counters.length === 0) return;
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const start = 0;
        const startTime = performance.now();
        
        const updateCounter = (currentTime) => {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function for smooth animation
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = Math.floor(start + (target - start) * easeOutQuart);
            
            counter.textContent = current;
            
            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        requestAnimationFrame(updateCounter);
    };
    
    // Use Intersection Observer to trigger animation when visible
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    counters.forEach(counter => observer.observe(counter));
}

// Initialize AOS (Animate on Scroll)
function initAOS() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
            delay: 0,
        });
        console.log('✓ AOS initialized');
    } else {
        console.warn('AOS library not loaded');
    }
}

// Smooth Scroll
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const navHeight = document.getElementById('main-nav')?.offsetHeight || 0;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - navHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// Premium Carousel with Ken Burns Effect
function initCarousel() {
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    const carouselContainer = document.querySelector('.hero-carousel');
    
    if (!slides || slides.length === 0) {
        return;
    }
    
    console.log('✓ Carousel initialized with ' + slides.length + ' slides');
    
    let currentSlide = 0;
    let autoplayInterval = null;
    let isAnimating = false;
    
    // Get title and description elements
    const titleElement = document.getElementById('carousel-title');
    const descriptionElement = document.getElementById('carousel-description');
    
    // Update slide display with Ken Burns effect
    function updateSlide() {
        slides.forEach((slide, index) => {
            const img = slide.querySelector('img');
            
            if (index === currentSlide) {
                slide.classList.add('opacity-100');
                slide.classList.remove('opacity-0');
                slide.style.zIndex = '1';
                
                // Ken Burns effect - zoom animation
                if (img) {
                    img.style.transform = 'scale(1)';
                    img.style.transition = 'transform 8s ease-out';
                    setTimeout(() => {
                        img.style.transform = 'scale(1.1)';
                    }, 50);
                }
                
                // Update title and description with fade effect
                if (titleElement && descriptionElement) {
                    const newTitle = slide.dataset.title;
                    const newDescription = slide.dataset.description;
                    
                    if (newTitle && newDescription) {
                        // Fade out
                        titleElement.style.opacity = '0';
                        descriptionElement.style.opacity = '0';
                        titleElement.style.transition = 'opacity 0.3s ease-out';
                        descriptionElement.style.transition = 'opacity 0.3s ease-out';
                        
                        // Update content and fade in
                        setTimeout(() => {
                            // Parse title and update HTML structure
                            const words = newTitle.split(' ');
                            if (words.length >= 2) {
                                const firstWord = words[0];
                                const middleWords = words.slice(1, -1).join(' ');
                                const lastWord = words[words.length - 1];
                                
                                titleElement.innerHTML = `
                                    <span class="block">${firstWord}</span>
                                    <span class="block gradient-text bg-gradient-to-r from-cyan-300 via-brand-primary to-blue-300 bg-clip-text text-transparent">${middleWords}</span>
                                    <span class="block">${lastWord}</span>
                                `;
                            } else {
                                titleElement.innerHTML = `<span class="block">${newTitle}</span>`;
                            }
                            
                            descriptionElement.textContent = newDescription;
                            
                            // Fade in
                            titleElement.style.opacity = '1';
                            descriptionElement.style.opacity = '1';
                        }, 300);
                    }
                }
            } else {
                slide.classList.add('opacity-0');
                slide.classList.remove('opacity-100');
                slide.style.zIndex = '0';
                
                // Reset zoom
                if (img) {
                    img.style.transform = 'scale(1)';
                    img.style.transition = 'none';
                }
            }
        });
        
        // Update dots - modern bar style
        dots.forEach((dot, index) => {
            if (index === currentSlide) {
                dot.classList.add('opacity-100');
                dot.classList.remove('opacity-40');
                dot.style.width = '48px';
            } else {
                dot.classList.add('opacity-40');
                dot.classList.remove('opacity-100');
                dot.style.width = '32px';
            }
        });
        
        isAnimating = true;
        setTimeout(() => {
            isAnimating = false;
        }, 800);
    }
    
    // Go to next slide
    function nextSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to previous slide
    function prevSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to specific slide
    function goToSlide(index) {
        if (isAnimating || index === currentSlide) return;
        currentSlide = index;
        updateSlide();
        resetAutoplay();
    }
    
    // Start autoplay
    function startAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 3000); // 3 seconds auto slide duration
    }
    
    // Reset autoplay timer
    function resetAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        startAutoplay();
    }
    
    // Stop autoplay
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }
    }
    
    // Add event listeners to navigation buttons
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
        });
    }
    
    // Add event listeners to dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            goToSlide(index);
        });
    });
    
    // Pause on hover, resume on mouse leave
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            stopAutoplay();
        });
        
        carouselContainer.addEventListener('mouseleave', () => {
            startAutoplay();
        });
    }
    
    // Touch/Swipe support
    let touchStartX = 0;
    let touchEndX = 0;
    
    if (carouselContainer) {
        carouselContainer.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        carouselContainer.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
    }
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const diff = touchStartX - touchEndX;
        
        if (Math.abs(diff) > swipeThreshold) {
            if (diff > 0) {
                nextSlide(); // Swipe left - next
            } else {
                prevSlide(); // Swipe right - previous
            }
        }
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') {
            nextSlide();
        } else if (e.key === 'ArrowLeft') {
            prevSlide();
        }
    });
    
    // Initialize
    updateSlide();
    startAutoplay();
    console.log('✓ Carousel ready!');
}

// Parallax Effect for elements with data-parallax
function initParallax() {
    const parallaxElements = document.querySelectorAll('[data-parallax]');
    
    if (parallaxElements.length === 0) return;
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        
        parallaxElements.forEach(el => {
            const speed = parseFloat(el.dataset.parallax) || 0.5;
            const yPos = -(scrolled * speed);
            el.style.transform = `translate3d(0, ${yPos}px, 0)`;
        });
    });
}

// Intersection Observer for fade-in animations (fallback for no AOS)
function initScrollAnimations() {
    const animatedElements = document.querySelectorAll('[data-animate]');
    
    if (animatedElements.length === 0) return;
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
                observer.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    animatedElements.forEach(el => observer.observe(el));
}

// Services Carousel for Manufacturing Page
function initServicesCarousel() {
    const slides = document.querySelectorAll('.services-carousel-slide');
    const dots = document.querySelectorAll('.services-carousel-dot');
    const prevBtn = document.querySelector('.services-carousel-prev');
    const nextBtn = document.querySelector('.services-carousel-next');
    
    if (!slides || slides.length === 0) {
        return;
    }
    
    console.log('✓ Services carousel initialized with ' + slides.length + ' slides');
    
    let currentSlide = 0;
    let autoplayInterval = null;
    let isAnimating = false;
    
    // Update slide display
    function updateSlide() {
        slides.forEach((slide, index) => {
            if (index === currentSlide) {
                slide.classList.add('opacity-100');
                slide.classList.remove('opacity-0');
                slide.style.zIndex = '1';
                slide.style.transition = 'opacity 0.5s ease-in-out';
            } else {
                slide.classList.add('opacity-0');
                slide.classList.remove('opacity-100');
                slide.style.zIndex = '0';
                slide.style.transition = 'opacity 0.5s ease-in-out';
            }
        });
        
        // Update dots
        dots.forEach((dot, index) => {
            if (index === currentSlide) {
                dot.classList.add('opacity-100');
                dot.classList.remove('opacity-40');
                dot.style.transform = 'scale(1.3)';
            } else {
                dot.classList.add('opacity-40');
                dot.classList.remove('opacity-100');
                dot.style.transform = 'scale(1)';
            }
        });
        
        isAnimating = true;
        setTimeout(() => {
            isAnimating = false;
        }, 500);
    }
    
    // Go to next slide
    function nextSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to previous slide
    function prevSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to specific slide
    function goToSlide(index) {
        if (isAnimating || index === currentSlide) return;
        currentSlide = index;
        updateSlide();
        resetAutoplay();
    }
    
    // Start autoplay
    function startAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 3000); // 3 seconds for services carousel
    }
    
    // Reset autoplay timer
    function resetAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        startAutoplay();
    }
    
    // Stop autoplay
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }
    }
    
    // Add event listeners to navigation buttons
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
        });
    }
    
    // Add event listeners to dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            goToSlide(index);
        });
    });
    
    // Pause on hover
    const carouselContainer = document.querySelector('.services-carousel-slide')?.parentElement?.parentElement;
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            stopAutoplay();
        });
        
        carouselContainer.addEventListener('mouseleave', () => {
            startAutoplay();
        });
    }
    
    // Initialize
    updateSlide();
    startAutoplay();
    console.log('✓ Services carousel ready!');
}

// Manufacturing Carousel
function initManufacturingCarousel() {
    const wrapper = document.querySelector('.manufacturing-carousel-wrapper');
    const slides = document.querySelectorAll('.manufacturing-carousel-slide');
    const prevBtn = document.querySelector('.manufacturing-carousel-prev');
    const nextBtn = document.querySelector('.manufacturing-carousel-next');
    
    if (!slides || slides.length === 0 || !wrapper) {
        return;
    }
    
    console.log('✓ Manufacturing carousel initialized with ' + slides.length + ' slides');
    
    let currentSlide = 0;
    let autoplayInterval = null;
    let isAnimating = false;
    
    // Update slide display with sliding animation
    function updateSlide() {
        if (isAnimating) return;
        
        isAnimating = true;
        const offset = currentSlide * -100;
        wrapper.style.transform = `translateX(${offset}%)`;
        
        setTimeout(() => {
            isAnimating = false;
        }, 700); // Match the transition duration
    }
    
    // Go to next slide
    function nextSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to previous slide
    function prevSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Start autoplay
    function startAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 4000); // 4 seconds for manufacturing carousel
    }
    
    // Reset autoplay timer
    function resetAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        startAutoplay();
    }
    
    // Stop autoplay
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }
    }
    
    // Add event listeners to navigation buttons
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
        });
    }
    
    // Pause on hover
    const carouselContainer = wrapper.parentElement;
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            stopAutoplay();
        });
        
        carouselContainer.addEventListener('mouseleave', () => {
            startAutoplay();
        });
    }
    
    // Initialize
    updateSlide();
    startAutoplay();
    console.log('✓ Manufacturing carousel ready with sliding animation!');
}

// APIs Intermediates Carousel
function initApisCarousel() {
    const wrapper = document.querySelector('.apis-carousel-wrapper');
    const slides = document.querySelectorAll('.apis-carousel-slide');
    const prevBtn = document.querySelector('.apis-carousel-prev');
    const nextBtn = document.querySelector('.apis-carousel-next');
    
    if (!slides || slides.length === 0 || !wrapper) {
        return;
    }
    
    console.log('✓ APIs carousel initialized with ' + slides.length + ' slides');
    
    let currentSlide = 0;
    let autoplayInterval = null;
    let isAnimating = false;
    
    // Update slide display with sliding animation
    function updateSlide() {
        if (isAnimating) return;
        
        isAnimating = true;
        const offset = currentSlide * -100;
        wrapper.style.transform = `translateX(${offset}%)`;
        
        setTimeout(() => {
            isAnimating = false;
        }, 700); // Match the transition duration
    }
    
    // Go to next slide
    function nextSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide + 1) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Go to previous slide
    function prevSlide() {
        if (isAnimating) return;
        currentSlide = (currentSlide - 1 + slides.length) % slides.length;
        updateSlide();
        resetAutoplay();
    }
    
    // Start autoplay
    function startAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        autoplayInterval = setInterval(() => {
            nextSlide();
        }, 4500); // 4.5 seconds for APIs carousel
    }
    
    // Reset autoplay timer
    function resetAutoplay() {
        if (autoplayInterval) clearInterval(autoplayInterval);
        startAutoplay();
    }
    
    // Stop autoplay
    function stopAutoplay() {
        if (autoplayInterval) {
            clearInterval(autoplayInterval);
            autoplayInterval = null;
        }
    }
    
    // Add event listeners to navigation buttons
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            nextSlide();
        });
    }
    
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            prevSlide();
        });
    }
    
    // Pause on hover
    const carouselContainer = wrapper.parentElement;
    if (carouselContainer) {
        carouselContainer.addEventListener('mouseenter', () => {
            stopAutoplay();
        });
        
        carouselContainer.addEventListener('mouseleave', () => {
            startAutoplay();
        });
    }
    
    // Initialize
    updateSlide();
    startAutoplay();
    console.log('✓ APIs carousel ready with sliding animation!');
}
