/**
 * PowerFit Gym - Main JavaScript
 * This file contains general functionality for the website
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function(popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#') {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80, // Adjust for fixed navbar
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // Add active class to current nav item
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        const linkHref = link.getAttribute('href');
        if (linkHref === currentPage || (currentPage === '' && linkHref === 'index.html')) {
            link.classList.add('active');
            if (link.hasAttribute('aria-current')) {
                link.setAttribute('aria-current', 'page');
            }
        } else if (link.classList.contains('active') && link.getAttribute('href') !== '#') {
            link.classList.remove('active');
            if (link.hasAttribute('aria-current')) {
                link.removeAttribute('aria-current');
            }
        }
    });

    // Auto-hide navbar on scroll for mobile
    let lastScrollTop = 0;
    const navbar = document.querySelector('.navbar');
    
    if (navbar) {
        window.addEventListener('scroll', function() {
            const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            // Only apply for mobile screens
            if (window.innerWidth < 992) {
                if (currentScrollTop > lastScrollTop && currentScrollTop > 100) {
                    // Scrolling down
                    navbar.style.top = '-80px';
                } else {
                    // Scrolling up
                    navbar.style.top = '0';
                }
                lastScrollTop = currentScrollTop;
            } else {
                navbar.style.top = '0';
            }
        });
    }

    // Form validation setup
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            form.classList.add('was-validated');
        }, false);
    });

    // Animate elements on scroll
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    
    function checkIfInView() {
        const windowHeight = window.innerHeight;
        const windowTopPosition = window.scrollY;
        const windowBottomPosition = windowTopPosition + windowHeight;
        
        animateElements.forEach(function(element) {
            const elementHeight = element.offsetHeight;
            const elementTopPosition = element.offsetTop;
            const elementBottomPosition = elementTopPosition + elementHeight;
            
            // Check if element is in view
            if (
                (elementBottomPosition >= windowTopPosition) &&
                (elementTopPosition <= windowBottomPosition)
            ) {
                element.classList.add('animated');
            }
        });
    }
    
    // Run once on load
    checkIfInView();
    
    // Run on scroll
    window.addEventListener('scroll', checkIfInView);

    // Handle class filter buttons
    const filterButton = document.getElementById('filterButton');
    if (filterButton) {
        filterButton.addEventListener('click', function() {
            // Filter functionality would be implemented here
            // Since there's no backend, we'll just display a message
            alert('Filter functionality would be implemented with a backend.');
        });
    }

    // Initialize membership plan selection
    const membershipPlanSelect = document.getElementById('membershipPlan');
    if (membershipPlanSelect) {
        // When a user selects a membership plan, update UI or store choice
        membershipPlanSelect.addEventListener('change', function() {
            console.log('Selected plan:', this.value);
            // Additional actions could be implemented here
        });
    }
});
