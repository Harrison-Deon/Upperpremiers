document.addEventListener('DOMContentLoaded', function() {
    // Create particles for background
    function createParticles() {
        const container = document.getElementById('admin-particles');
        const particleCount = 20;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            const size = Math.random() * 4 + 2;
            const posX = Math.random() * 100;
            const posY = Math.random() * 100;
            const duration = Math.random() * 15 + 10;
            const delay = Math.random() * 5;
            
            particle.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                background: var(--primary-blue);
                border-radius: 50%;
                left: ${posX}%;
                top: ${posY}%;
                opacity: ${Math.random() * 0.2 + 0.1};
                animation: particleFloat ${duration}s linear infinite;
                animation-delay: ${delay}s;
                filter: blur(${size / 2}px);
            `;
            
            container.appendChild(particle);
        }
        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes particleFloat {
                0% {
                    transform: translate(0, 0) rotate(0deg);
                }
                25% {
                    transform: translate(${Math.random() * 80 - 40}px, ${Math.random() * 80 - 40}px) rotate(90deg);
                }
                50% {
                    transform: translate(${Math.random() * 80 - 40}px, ${Math.random() * 80 - 40}px) rotate(180deg);
                }
                75% {
                    transform: translate(${Math.random() * 80 - 40}px, ${Math.random() * 80 - 40}px) rotate(270deg);
                }
                100% {
                    transform: translate(0, 0) rotate(360deg);
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    // Initialize particles
    createParticles();
    
    // Password strength indicator
    const passwordInput = document.getElementById('create-password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strengthBar = this.parentElement.querySelector('.strength-bar');
            const strengthText = this.parentElement.querySelector('.strength-text');
            const password = this.value;
            
            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            if (/[^A-Za-z0-9]/.test(password)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            
            if (strength < 50) {
                strengthBar.style.background = 'var(--accent-red)';
                strengthText.textContent = 'Weak password';
            } else if (strength < 75) {
                strengthBar.style.background = 'var(--accent-gold)';
                strengthText.textContent = 'Moderate password';
            } else {
                strengthBar.style.background = 'var(--accent-green)';
                strengthText.textContent = 'Strong password';
            }
        });
    }
    
    // Form input animations
    const formInputs = document.querySelectorAll('.form-input');
    formInputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.admin-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
    
    // Add loading state to form submission
    const forms = document.querySelectorAll('.admin-form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('.admin-btn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Processing...</span>';
                submitBtn.disabled = true;
            }
        });
    });
});