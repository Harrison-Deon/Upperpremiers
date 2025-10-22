document.addEventListener('DOMContentLoaded', function() {
    // Initialize footer animations
    initFooterAnimations();
    
    // Initialize back to top button
    initBackToTop();
    
    // Initialize intersection observer for scroll animations
    initScrollAnimations();
    
    // Initialize social link effects
    initSocialEffects();
});

function initFooterAnimations() {
    // Add staggered animation to columns
    const columns = document.querySelectorAll('.column');
    columns.forEach((column, index) => {
        column.style.opacity = '0';
        column.style.transform = 'translateY(20px)';
        column.style.transition = `opacity 0.5s ease ${index * 0.1}s, transform 0.5s ease ${index * 0.1}s`;
    });
    
    // Add animation to left section
    const leftSection = document.querySelector('.footer-left');
    leftSection.style.opacity = '0';
    leftSection.style.transform = 'translateX(-20px)';
    leftSection.style.transition = 'opacity 0.6s ease 0.2s, transform 0.6s ease 0.2s';
    
    // Animate background elements
    const bgElements = document.querySelectorAll('.bg-circle, .bg-shape');
    bgElements.forEach((el, index) => {
        el.style.opacity = '0';
        setTimeout(() => {
            el.style.transition = 'opacity 1s ease';
            el.style.opacity = '0.05';
        }, 500 + index * 200);
    });
}

function initScrollAnimations() {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate footer content when it comes into view
                const leftSection = document.querySelector('.footer-left');
                const columns = document.querySelectorAll('.column');
                
                leftSection.style.opacity = '1';
                leftSection.style.transform = 'translateX(0)';
                
                columns.forEach(column => {
                    column.style.opacity = '1';
                    column.style.transform = 'translateY(0)';
                });
                
                // Add hover effect to columns after they appear
                setTimeout(() => {
                    columns.forEach(column => {
                        column.addEventListener('mouseenter', function() {
                            this.style.transform = 'translateY(-5px)';
                            this.style.transition = 'transform 0.3s ease';
                        });
                        
                        column.addEventListener('mouseleave', function() {
                            this.style.transform = 'translateY(0)';
                        });
                    });
                }, 1000);
            }
        });
    }, observerOptions);
    
    const footer = document.querySelector('.footer');
    if (footer) {
        observer.observe(footer);
    }
}

function initBackToTop() {
    const backToTopBtn = document.querySelector('.back-to-top');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.classList.add('active');
        } else {
            backToTopBtn.classList.remove('active');
        }
    });
    
    backToTopBtn.addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

function initSocialEffects() {
    const socialLinks = document.querySelectorAll('.social-link');
    
    // Add ripple effect to social links
    socialLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Create ripple element
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            this.appendChild(ripple);
            
            setTimeout(() => {
                ripple.remove();
            }, 600);
        });
        
        // Add magnetic effect
        link.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const deltaX = (x - centerX) / centerX * 5;
            const deltaY = (y - centerY) / centerY * 5;
            
            this.style.transform = `translate(${deltaX}px, ${deltaY}px)`;
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.transform = 'translate(0, 0)';
        });
    });
    
    // Add CSS for ripple effect
    const style = document.createElement('style');
    style.textContent = `
        .ripple {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            pointer-events: none;
        }
        
        @keyframes ripple-animation {
            to {
                transform: scale(2.5);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
}

// Additional utility function for smooth scrolling to sections
function smoothScrollTo(target) {
    const element = document.querySelector(target);
    if (element) {
        window.scrollTo({
            top: element.offsetTop,
            behavior: 'smooth'
        });
    }
}

// Add click handlers for footer links to demonstrate smooth scrolling
document.addEventListener('DOMContentLoaded', function() {
    const footerLinks = document.querySelectorAll('.column-link, .footer-legal a');
    
    footerLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // If it's an internal link (starts with #), prevent default and scroll
            if (href && href.startsWith('#')) {
                e.preventDefault();
                smoothScrollTo(href);
            }
        });
    });
});