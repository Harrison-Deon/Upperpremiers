document.addEventListener('DOMContentLoaded', function() {
    // Infinite scroll for client logos
    const showcaseTrack = document.getElementById('showcase-track');
    const slides = document.querySelectorAll('.showcase-slide');
    
    // Duplicate slides for seamless infinite scroll
    slides.forEach(slide => {
        const clone = slide.cloneNode(true);
        showcaseTrack.appendChild(clone);
    });
    
    // Pause animation on hover
    showcaseTrack.addEventListener('mouseenter', () => {
        showcaseTrack.style.animationPlayState = 'paused';
    });
    
    showcaseTrack.addEventListener('mouseleave', () => {
        showcaseTrack.style.animationPlayState = 'running';
    });
    
    // Counter animation for stats
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumber = entry.target;
                const target = parseInt(statNumber.getAttribute('data-count'));
                const suffix = statNumber.textContent.includes('%') ? '%' : '';
                const duration = 2500; // 2.5 seconds
                const step = target / (duration / 16); // 60fps
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    statNumber.textContent = Math.round(current) + suffix;
                }, 16);
                
                observer.unobserve(statNumber);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(stat => {
        observer.observe(stat);
    });
    
    // Add parallax effect to background
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const clientsSection = document.querySelector('.clients');
        const pattern = document.querySelector('.clients-pattern');
        
        if (clientsSection && pattern) {
            const rect = clientsSection.getBoundingClientRect();
            if (rect.top < window.innerHeight && rect.bottom > 0) {
                const speed = 0.3;
                const yPos = -(scrolled * speed);
                pattern.style.transform = `translateY(${yPos}px)`;
            }
        }
    });
});