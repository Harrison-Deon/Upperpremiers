document.addEventListener('DOMContentLoaded', function() {
    // Initialize values interactions
    initValuesInteractions();
    
    // Initialize scroll animations
    initValuesAnimations();
});

function initValuesInteractions() {
    const valueItems = document.querySelectorAll('.value-item');
    const valueSpotlights = document.querySelectorAll('.value-spotlight');
    
    valueItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            const valueType = this.getAttribute('data-value');
            
            // Remove active class from all items
            valueItems.forEach(i => i.classList.remove('active'));
            valueSpotlights.forEach(s => s.classList.remove('active'));
            
            // Add active class to current item
            this.classList.add('active');
            
            // Activate corresponding spotlight
            const correspondingSpotlight = document.querySelector(`.value-spotlight[data-value="${valueType}"]`);
            if (correspondingSpotlight) {
                correspondingSpotlight.classList.add('active');
            }
        });
        
        // Add click effect
        item.addEventListener('click', function() {
            this.style.animation = 'valuePulse 0.6s ease';
            setTimeout(() => {
                this.style.animation = '';
            }, 600);
        });
    });
    
    // Add initial active state to first item
    if (valueItems.length > 0) {
        valueItems[0].classList.add('active');
        const firstValue = valueItems[0].getAttribute('data-value');
        const firstSpotlight = document.querySelector(`.value-spotlight[data-value="${firstValue}"]`);
        if (firstSpotlight) {
            firstSpotlight.classList.add('active');
        }
    }
}

function initValuesAnimations() {
    const valuesSection = document.querySelector('.values-section');
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.2
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Trigger value items animation
                const valueItems = document.querySelectorAll('.value-item');
                valueItems.forEach((item, index) => {
                    setTimeout(() => {
                        item.style.animation = `slideInRight 0.6s ease forwards`;
                    }, index * 200);
                });
                
                // Add hover effect to commitment card
                const commitmentCard = document.querySelector('.commitment-card');
                commitmentCard.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px)';
                    this.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.15)';
                });
                
                commitmentCard.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                    this.style.boxShadow = 'var(--shadow-strong)';
                });
            }
        });
    }, observerOptions);
    
    if (valuesSection) {
        observer.observe(valuesSection);
    }
    
    // Add CSS for value pulse animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes valuePulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.02);
            }
            100% {
                transform: scale(1);
            }
        }
    `;
    document.head.appendChild(style);
}