/**
 * PowerFit Gym - Dark Mode Functionality
 * This file handles the dark mode toggle for the website
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';
    
    // Get theme preference from localStorage
    const getStoredTheme = () => localStorage.getItem('theme');
    
    // Set theme preference in localStorage
    const setStoredTheme = (theme) => localStorage.setItem('theme', theme);

    // Get user's system preference
    const getPreferredTheme = () => {
        const storedTheme = getStoredTheme();
        if (storedTheme) {
            return storedTheme;
        }
        
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    };

    // Set theme on document and toggle checkbox
    const setTheme = (theme) => {
        document.documentElement.setAttribute('data-bs-theme', theme);
        
        // Update toggle checkbox
        const darkModeToggle = document.getElementById('darkModeToggle');
        if (darkModeToggle) {
            darkModeToggle.checked = theme === 'dark';
        }
        
        // Update sidebar toggle if exists
        const sidebarDarkModeToggle = document.getElementById('sidebarDarkModeToggle');
        if (sidebarDarkModeToggle) {
            sidebarDarkModeToggle.checked = theme === 'dark';
        }
        
        // Also update moon icon color
        updateMoonIcon(theme);
    };

    // Update moon icon based on theme
    const updateMoonIcon = (theme) => {
        const moonIcons = document.querySelectorAll('.fa-moon');
        const navbarthem = document.querySelector('.top-navbar');
        moonIcons.forEach(icon => {
            if (theme === 'dark') {
                icon.style.color = 'var(--bs-warning)';
                navbarthem.classList.add('bg-dark');
                navbarthem.classList.add('navbar-dark');
                navbarthem.classList.remove('bg-light');
                navbarthem.classList.remove('navbar-light');
            } else {
                icon.style.color = 'var(--bs-secondary)';
                navbarthem.classList.add('bg-light');
                navbarthem.classList.add('navbar-light');
                navbarthem.classList.remove('bg-dark');
                navbarthem.classList.remove('navbar-dark');
            }
        });
    };

    // Initial setup
    setTheme(getPreferredTheme());

    // Add event listener for the toggle
    const darkModeToggle = document.getElementById('darkModeToggle');
    if (darkModeToggle) {
        darkModeToggle.addEventListener('change', function() {
            const theme = this.checked ? 'dark' : 'light';
            setStoredTheme(theme);
            setTheme(theme);
        });
    }

    // Add event listener for sidebar toggle if exists
    const sidebarDarkModeToggle = document.getElementById('sidebarDarkModeToggle');
    if (sidebarDarkModeToggle) {
        sidebarDarkModeToggle.addEventListener('change', function() {
            const theme = this.checked ? 'dark' : 'light';
            setStoredTheme(theme);
            setTheme(theme);
        });
    }

    // Listen for system preference changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
        const storedTheme = getStoredTheme();
        if (!storedTheme) {
            setTheme(getPreferredTheme());
        }
    });

});
