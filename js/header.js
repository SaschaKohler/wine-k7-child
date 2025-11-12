/**
 * Wine K7 Header JavaScript
 * Handles mobile menu toggle and scroll effects
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {
        
        // ============================================
        // MOBILE MENU TOGGLE
        // ============================================
        
        const mobileToggle = document.getElementById('wk7-mobile-toggle');
        const mobileNav = document.getElementById('wk7-mobile-nav');
        
        if (mobileToggle && mobileNav) {
            mobileToggle.addEventListener('click', function() {
                // Toggle active class
                mobileToggle.classList.toggle('active');
                mobileNav.classList.toggle('active');
            });
            
            // Close menu when clicking on a link
            const mobileLinks = mobileNav.querySelectorAll('a');
            mobileLinks.forEach(function(link) {
                link.addEventListener('click', function() {
                    mobileToggle.classList.remove('active');
                    mobileNav.classList.remove('active');
                });
            });
            
            // Close menu on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobileNav.classList.contains('active')) {
                    mobileToggle.classList.remove('active');
                    mobileNav.classList.remove('active');
                }
            });
        }
        
        // ============================================
        // SCROLL EFFECTS
        // ============================================
        
        const header = document.getElementById('wk7-header');
        let lastScroll = 0;
        
        if (header) {
            window.addEventListener('scroll', function() {
                const currentScroll = window.pageYOffset;
                
                // Add scrolled class when scrolled down
                if (currentScroll > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
                
                lastScroll = currentScroll;
            });
        }
        
        // ============================================
        // SMOOTH SCROLL FOR ANCHOR LINKS
        // ============================================
        
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                // Skip if href is just "#"
                if (href === '#') {
                    return;
                }
                
                const target = document.querySelector(href);
                
                if (target) {
                    e.preventDefault();
                    
                    // Get header height for offset
                    const headerHeight = header ? header.offsetHeight : 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
        
        // ============================================
        // ACTIVE MENU ITEM ON SCROLL
        // ============================================
        
        const sections = document.querySelectorAll('section[id]');
        const navLinks = document.querySelectorAll('.wk7-nav-menu a, .wk7-mobile-menu a');
        
        if (sections.length > 0 && navLinks.length > 0) {
            window.addEventListener('scroll', function() {
                let current = '';
                const scrollPosition = window.pageYOffset + 200; // Offset for better UX
                
                sections.forEach(function(section) {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                        current = section.getAttribute('id');
                    }
                });
                
                navLinks.forEach(function(link) {
                    const parent = link.parentElement;
                    parent.classList.remove('current-menu-item');
                    
                    if (link.getAttribute('href') === '#' + current) {
                        parent.classList.add('current-menu-item');
                    }
                });
            });
        }
        
    });
    
})();
