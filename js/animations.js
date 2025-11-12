/**
 * Wine K7 Custom Animations
 * Intersection Observer for scroll-triggered animations
 * 
 * @package Wine_K7_Child
 * @version 1.0.0
 */

(function() {
    'use strict';

    /**
     * Initialize Intersection Observer for scroll animations
     */
    function initScrollAnimations() {
        // Check if Intersection Observer is supported
        if (!('IntersectionObserver' in window)) {
            // Fallback: Show all elements immediately
            const elements = document.querySelectorAll('.animate-on-scroll');
            elements.forEach(el => {
                el.classList.add('animated');
                el.style.opacity = '1';
                el.style.transform = 'none';
            });
            console.log('IntersectionObserver not supported - showing all elements');
            return;
        }

        // Create observer with options
        const observerOptions = {
            root: null,
            rootMargin: '0px 0px -50px 0px', // Trigger slightly before element enters viewport
            threshold: 0.15 // Trigger when 15% of element is visible
        };

        // Callback function for observer
        const observerCallback = (entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Add animated class when element enters viewport
                    entry.target.classList.add('animated');
                    
                    // Unobserve after animation to improve performance
                    observer.unobserve(entry.target);
                }
            });
        };

        // Create the observer
        const observer = new IntersectionObserver(observerCallback, observerOptions);

        // Observe all elements with .animate-on-scroll class
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        
        if (animatedElements.length > 0) {
            console.log(`Found ${animatedElements.length} elements with .animate-on-scroll`);
            animatedElements.forEach(el => observer.observe(el));
        } else {
            console.log('No elements with .animate-on-scroll found');
        }
    }

    /**
     * Add stagger delay to animated elements
     */
    function addStaggerDelay() {
        const staggerGroups = document.querySelectorAll('[data-stagger]');
        
        staggerGroups.forEach(group => {
            const children = group.querySelectorAll('.animate-on-scroll');
            const delay = parseInt(group.dataset.stagger) || 100;
            
            children.forEach((child, index) => {
                child.style.animationDelay = `${index * delay}ms`;
            });
        });
    }

    /**
     * Smooth scroll for anchor links
     */
    function initSmoothScroll() {
        const links = document.querySelectorAll('a[href^="#"]');
        
        links.forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if href is just "#"
                if (href === '#') return;
                
                const target = document.querySelector(href);
                
                if (target) {
                    e.preventDefault();
                    
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Update URL without jumping
                    if (history.pushState) {
                        history.pushState(null, null, href);
                    }
                }
            });
        });
    }

    /**
     * Parallax effect for hero sections
     */
    function initParallax() {
        const parallaxElements = document.querySelectorAll('[data-parallax]');
        
        if (parallaxElements.length === 0) return;
        
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            
            parallaxElements.forEach(el => {
                const speed = parseFloat(el.dataset.parallax) || 0.5;
                const yPos = -(scrolled * speed);
                el.style.transform = `translateY(${yPos}px)`;
            });
        });
    }

    /**
     * Add hover effect to cards
     */
    function initCardHoverEffects() {
        const cards = document.querySelectorAll('.et_pb_module, .glass, .glass-dark');
        
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'var(--transition-all)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    }

    /**
     * Navbar scroll effect
     */
    function initNavbarScroll() {
        const navbar = document.querySelector('#main-header');
        
        if (!navbar) return;
        
        let lastScroll = 0;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
            
            // Hide navbar on scroll down, show on scroll up
            if (currentScroll > lastScroll && currentScroll > 500) {
                navbar.style.transform = 'translateY(-100%)';
            } else {
                navbar.style.transform = 'translateY(0)';
            }
            
            lastScroll = currentScroll;
        });
    }

    /**
     * Add loading animation to images
     */
    function initImageLoading() {
        const images = document.querySelectorAll('img[data-lazy]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.lazy;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        } else {
            // Fallback: Load all images immediately
            images.forEach(img => {
                img.src = img.dataset.lazy;
                img.classList.add('loaded');
            });
        }
    }

    /**
     * Counter animation for statistics
     */
    function initCounterAnimation() {
        const counters = document.querySelectorAll('[data-counter]');
        
        if (counters.length === 0) return;
        
        const animateCounter = (counter) => {
            const target = parseInt(counter.dataset.counter);
            const duration = parseInt(counter.dataset.duration) || 2000;
            const increment = target / (duration / 16); // 60fps
            let current = 0;
            
            const updateCounter = () => {
                current += increment;
                
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        };
        
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        });
        
        counters.forEach(counter => counterObserver.observe(counter));
    }

    /**
     * Initialize all animations when DOM is ready
     */
    function init() {
        console.log('Wine K7 Animations: Starting initialization...');
        
        initScrollAnimations();
        addStaggerDelay();
        initSmoothScroll();
        initParallax();
        initCardHoverEffects();
        initNavbarScroll();
        initImageLoading();
        initCounterAnimation();
        
        console.log('Wine K7 Animations: Initialization complete ✓');
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        // DOM already loaded
        init();
    }

    // Re-initialize on Divi Builder changes (if in Visual Builder)
    if (typeof window.ET_Builder !== 'undefined') {
        console.log('Divi Visual Builder detected - adding event listener');
        window.addEventListener('et_fb_init', function() {
            console.log('Divi Visual Builder initialized - re-running animations');
            setTimeout(init, 500); // Small delay to ensure DOM is updated
        });
    }
    
    // Also re-initialize when Divi modules are loaded dynamically
    document.addEventListener('et_pb_after_init_modules', function() {
        console.log('Divi modules loaded - re-running scroll animations');
        setTimeout(initScrollAnimations, 300);
    });

})();
