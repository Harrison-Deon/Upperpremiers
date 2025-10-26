document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.getElementById('hamburger');
    const navLinks = document.getElementById('nav-links');
    const closeMenu = document.getElementById('close-menu');
    const navBackdrop = document.getElementById('nav-backdrop');
    const progressBar = document.getElementById('progress-bar');
    const navLinksItems = document.querySelectorAll('.nav-link');
    
    // Mobile menu toggle
    function toggleMenu() {
        navLinks.classList.toggle('active');
        hamburger.classList.toggle('active');
        document.body.style.overflow = navLinks.classList.contains('active') ? 'hidden' : '';
    }
    
    hamburger.addEventListener('click', toggleMenu);
    closeMenu.addEventListener('click', toggleMenu);
    navBackdrop.addEventListener('click', toggleMenu);
    
    // Close menu when link is clicked
    navLinksItems.forEach(link => {
        link.addEventListener('click', toggleMenu);
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const servicesDropdown = document.querySelector('.services-dropdown');
        if (!servicesDropdown.contains(event.target)) {
            const dropdownContent = document.querySelector('.dropdown-content');
            if (dropdownContent.style.display === 'grid') {
                dropdownContent.style.display = 'none';
            }
        }
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
        
        // Progress bar
        const windowHeight = window.innerHeight;
        const documentHeight = document.documentElement.scrollHeight - windowHeight;
        const scrollPercentage = (window.scrollY / documentHeight) * 100;
        progressBar.style.width = scrollPercentage + '%';
    });
    
    // Add scroll animation to navbar
    window.addEventListener('load', function() {
        const navbar = document.querySelector('.navbar');
        navbar.style.transform = 'translateY(-100%)';
        setTimeout(() => {
            navbar.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            navbar.style.transform = 'translateY(0)';
        }, 100);
    });
});