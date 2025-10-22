document.addEventListener('DOMContentLoaded', function() {
    const contactCards = document.querySelectorAll('.contact-card');
    
    // Staggered animation for contact cards
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('animate-in');
                }, index * 150);
            }
        });
    }, { 
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    contactCards.forEach(card => {
        observer.observe(card);
    });
    
    // Live chat trigger
    const chatTrigger = document.getElementById('chat-trigger');
    if (chatTrigger) {
        chatTrigger.addEventListener('click', function() {
            // Simulate chat opening
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Connecting...</span>';
            
            setTimeout(() => {
                // Show success message
                const successMsg = document.createElement('div');
                successMsg.innerHTML = `
                    <div style="position: fixed; top: 20px; right: 20px; background: #4CAF50; color: white; padding: 1rem 1.5rem; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); z-index: 10000; animation: slideInRight 0.5s ease;">
                        <i class="fas fa-check-circle"></i> Chat connected! Our team will assist you shortly.
                    </div>
                `;
                document.body.appendChild(successMsg);
                
                setTimeout(() => {
                    successMsg.style.animation = 'slideOutRight 0.5s ease';
                    setTimeout(() => {
                        document.body.removeChild(successMsg);
                    }, 500);
                }, 3000);
                
                // Reset button
                chatTrigger.innerHTML = '<i class="fas fa-comments"></i><span>Start Live Chat</span><div class="pulse-dot"></div>';
            }, 2000);
        });
    }
    
    // Add 3D tilt effect to contact cards
    contactCards.forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const cardRect = this.getBoundingClientRect();
            const x = e.clientX - cardRect.left;
            const y = e.clientY - cardRect.top;
            
            const centerX = cardRect.width / 2;
            const centerY = cardRect.height / 2;
            
            const angleY = (x - centerX) / 25;
            const angleX = (centerY - y) / 25;
            
            this.style.transform = `perspective(1000px) rotateX(${angleX}deg) rotateY(${angleY}deg) translateY(-10px)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateY(-10px)';
        });
    });
    
    // Add CSS for animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
});