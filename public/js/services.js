document.addEventListener('DOMContentLoaded', function() {
    const serviceCards = document.querySelectorAll('.service-card');
    
    // Intersection Observer for staggered animation
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('animate-in');
                }, index * 200);
            }
        });
    }, { 
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    serviceCards.forEach(card => {
        observer.observe(card);
    });
    
    // 3D tilt removed: no mousemove / mouseleave handlers.
    // Hover behaviour is handled purely by CSS (.service-card:hover)

    // Service card click effect — quick scale feedback that preserves CSS hover
    serviceCards.forEach(card => {
        card.addEventListener('click', function() {
            // add a temporary class for tactile feedback
            this.classList.add('clicked');
            setTimeout(() => {
                this.classList.remove('clicked');
            }, 150);
        });
    });
});
