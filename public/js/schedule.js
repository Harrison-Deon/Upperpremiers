document.addEventListener('DOMContentLoaded', function() {
    // Add animation to features on scroll
    const features = document.querySelectorAll('.feature');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateX(10px)';
                }, index * 200);
            }
        });
    }, { threshold: 0.1 });
    
    features.forEach(feature => {
        feature.style.opacity = '0';
        feature.style.transform = 'translateX(30px)';
        feature.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(feature);
    });
    
    // WhatsApp button animation
    const whatsappButton = document.querySelector('.whatsapp-button');
    if (whatsappButton) {
        whatsappButton.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-3px) scale(1.02)';
        });
        
        whatsappButton.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-3px)';
        });
        
        // Click animation
        whatsappButton.addEventListener('mousedown', function() {
            this.style.transform = 'translateY(-1px) scale(0.98)';
        });
        
        whatsappButton.addEventListener('mouseup', function() {
            this.style.transform = 'translateY(-3px) scale(1.02)';
        });
    }
    
    // Add floating elements parallax
    window.addEventListener('mousemove', function(e) {
        const floatingElements = document.querySelectorAll('.floating-element');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        floatingElements.forEach((element, index) => {
            const speed = 0.5 + (index * 0.1);
            const xMove = (mouseX - 0.5) * 20 * speed;
            const yMove = (mouseY - 0.5) * 20 * speed;
            
            element.style.transform = `translate(${xMove}px, ${yMove}px)`;
        });
    });
});