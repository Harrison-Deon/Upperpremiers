document.addEventListener('DOMContentLoaded', function() {
    const serviceBoxes = document.querySelectorAll('.service-box');
    const grid = document.getElementById('exam-services-grid');
    const navItems = document.querySelectorAll('.nav-item');
    const statNumbers = document.querySelectorAll('.stat-number');
    
    // Counter animation for stats
    function animateStats() {
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.round(current);
            }, 16);
        });
    }
    
    // Staggered animation for service boxes
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('animate-in');
                }, index * 100);
                
                // Animate stats when header comes into view
                if (entry.target.classList.contains('exam-services-header')) {
                    animateStats();
                }
            }
        });
    }, { 
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    // Observe header and service boxes
    const header = document.querySelector('.exam-services-header');
    if (header) observer.observe(header);
    serviceBoxes.forEach(box => observer.observe(box));
    
    // Filter functionality
    navItems.forEach(item => {
        item.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active state
            navItems.forEach(nav => nav.classList.remove('active'));
            this.classList.add('active');
            
            // Filter boxes
            serviceBoxes.forEach(box => {
                const category = box.getAttribute('data-category');
                
                if (filter === 'all' || category === filter) {
                    box.style.display = 'block';
                    setTimeout(() => {
                        box.classList.remove('hidden');
                    }, 50);
                } else {
                    box.classList.add('hidden');
                    setTimeout(() => {
                        box.style.display = 'none';
                    }, 500);
                }
            });
        });
    });
    
    // Enhanced hover effects without 3D
    serviceBoxes.forEach(box => {
        box.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
            this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.15)';
        });
        
        box.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 15px 40px rgba(0, 0, 0, 0.08)';
        });
    });
    
    // Add click effect to service boxes
    serviceBoxes.forEach(box => {
        box.addEventListener('click', function() {
            this.style.transform = 'scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-8px)';
            }, 150);
        });
    });
    
    // Mobile scroll enhancement
    if (window.innerWidth <= 768) {
        let isScrolling;
        
        grid.addEventListener('scroll', function() {
            // Clear timeout while scrolling
            window.clearTimeout(isScrolling);
            
            // Set timeout to run after scrolling ends
            isScrolling = setTimeout(function() {
                // Snap to nearest card
                const scrollLeft = grid.scrollLeft;
                const cardWidth = 320 + 24; // card width + gap
                const nearestCard = Math.round(scrollLeft / cardWidth);
                grid.scrollTo({
                    left: nearestCard * cardWidth,
                    behavior: 'smooth'
                });
            }, 100);
        });
        
        // Add swipe support for mobile
        let startX;
        let scrollLeft;
        
        grid.addEventListener('touchstart', function(e) {
            startX = e.touches[0].pageX - grid.offsetLeft;
            scrollLeft = grid.scrollLeft;
        });
        
        grid.addEventListener('touchmove', function(e) {
            if (!startX) return;
            const x = e.touches[0].pageX - grid.offsetLeft;
            const walk = (x - startX) * 2;
            grid.scrollLeft = scrollLeft - walk;
        });
        
        // Add scroll indicators for mobile
        const scrollHint = document.createElement('div');
        scrollHint.className = 'mobile-scroll-hint';
        scrollHint.innerHTML = '<i class="fas fa-arrow-right"></i> Swipe to see more services <i class="fas fa-arrow-left"></i>';
        grid.parentNode.insertBefore(scrollHint, grid.nextSibling);
        
        // Hide scroll hint after first interaction
        let hintHidden = false;
        grid.addEventListener('scroll', function() {
            if (!hintHidden) {
                setTimeout(() => {
                    scrollHint.style.opacity = '0';
                    setTimeout(() => {
                        scrollHint.style.display = 'none';
                    }, 500);
                }, 2000);
                hintHidden = true;
            }
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        // Reset any transforms on resize
        if (window.innerWidth <= 768) {
            serviceBoxes.forEach(box => {
                box.style.transform = '';
                box.style.boxShadow = '';
            });
        }
    });
    
    // Add floating shapes animation
    function animateShapes() {
        const shapes = document.querySelectorAll('.shape');
        shapes.forEach((shape, index) => {
            shape.style.animationDelay = `${index * 5}s`;
        });
    }
    
    animateShapes();
    
    // Add parallax effect to background shapes
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const shapes = document.querySelectorAll('.shape');
        
        shapes.forEach((shape, index) => {
            const speed = 0.3 + (index * 0.1);
            const yPos = -(scrolled * speed);
            shape.style.transform = `translateY(${yPos}px)`;
        });
    });
});