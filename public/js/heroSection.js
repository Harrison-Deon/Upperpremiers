document.addEventListener('DOMContentLoaded', function() {
    // Create particles for background
    function createParticles() {
        const container = document.getElementById('hero-particles');
        const particleCount = 30;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle';
            
            // Random properties
            const size = Math.random() * 6 + 2;
            const posX = Math.random() * 100;
            const posY = Math.random() * 100;
            const duration = Math.random() * 20 + 10;
            const delay = Math.random() * 5;
            
            particle.style.cssText = `
                position: absolute;
                width: ${size}px;
                height: ${size}px;
                background: var(--accent-gold);
                border-radius: 50%;
                left: ${posX}%;
                top: ${posY}%;
                opacity: ${Math.random() * 0.3 + 0.1};
                animation: particleFloat ${duration}s linear infinite;
                animation-delay: ${delay}s;
                filter: blur(${size / 2}px);
            `;
            
            container.appendChild(particle);
        }
        
        // Add CSS for particle animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes particleFloat {
                0% {
                    transform: translate(0, 0) rotate(0deg);
                }
                25% {
                    transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(90deg);
                }
                50% {
                    transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(180deg);
                }
                75% {
                    transform: translate(${Math.random() * 100 - 50}px, ${Math.random() * 100 - 50}px) rotate(270deg);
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
    
    // Scroll to section
    const exploreLink = document.querySelector('.explore-link');
    if (exploreLink) {
        exploreLink.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-scroll');
            const target = document.getElementById(targetId);
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    }
    
    // Parallax effect
    window.addEventListener('scroll', function() {
        const scrolled = window.pageYOffset;
        const hero = document.getElementById('hero');
        const visual = document.querySelector('.hero-visual');
        
        if (hero && visual) {
            const speed = 0.5;
            const yPos = -(scrolled * speed);
            visual.style.transform = `translateY(${yPos}px)`;
        }
    });
    
    // Add intersection observer for animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-in');
            }
        });
    }, { threshold: 0.1 });
    
    // Observe elements
    const elementsToObserve = document.querySelectorAll('.hero-content > *');
    elementsToObserve.forEach(el => {
        observer.observe(el);
    });
});






// public/js/heroSection.js
(function () {
    'use strict';

    // helper to get CSRF token from meta or cookie
    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta) return meta.getAttribute('content');

        // fallback to XSRF-TOKEN cookie (Laravel default)
        const match = document.cookie.match(new RegExp('(^|; )XSRF-TOKEN=([^;]*)'));
        if (match) {
            // cookie value is URL-encoded
            try {
                return decodeURIComponent(match[2]);
            } catch (e) {
                return match[2];
            }
        }
        return null;
    }

    function isValidEmail(email) {
        // simple email regex for client-side validation
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const input = document.querySelector('.hero-input');
        const button = document.querySelector('.hero-button');

        if (!input || !button) return;

        // create a small inline message element (non-invasive)
        let msgEl = document.createElement('div');
        msgEl.style.fontSize = '13px';
        msgEl.style.color = '#dc2626';
        msgEl.style.marginTop = '8px';
        input.parentNode.appendChild(msgEl);

        button.addEventListener('click', function (e) {
            e.preventDefault();
            msgEl.textContent = '';

            const email = input.value && input.value.trim();

            if (!email) {
                msgEl.textContent = 'Please enter your email.';
                return;
            }
            if (!isValidEmail(email)) {
                msgEl.textContent = 'Please enter a valid email address.';
                return;
            }

            // disable the button while sending
            const prevHTML = button.innerHTML;
            button.setAttribute('disabled', 'disabled');
            button.style.opacity = '0.7';
            button.style.pointerEvents = 'none';

            const token = getCsrfToken();

            fetch('/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    ...(token ? {'X-CSRF-TOKEN': token} : {}),
                },
                body: JSON.stringify({ email: email })
            })
            .then(async (res) => {
                const json = await res.json().catch(() => ({}));

                if (!res.ok) {
                    // show first error
                    const first = (json.errors && json.errors[0]) || json.message || 'Submission failed';
                    msgEl.textContent = first;
                    return;
                }

                if (json.success && json.html) {
                    // append server rendered success partial
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = json.html;
                    document.body.appendChild(wrapper);

                    // clear input and show success message briefly
                    input.value = '';
                } else if (json.success) {
                    // fallback message
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = '<div style="position:fixed;right:20px;bottom:20px;background:#0ea5a4;color:white;padding:12px;border-radius:8px;z-index:99999;">Subscribed</div>';
                    document.body.appendChild(wrapper);
                    setTimeout(() => wrapper.remove(), 4000);
                    input.value = '';
                } else {
                    const first = (json.errors && json.errors[0]) || 'Submission failed';
                    msgEl.textContent = first;
                }
            })
            .catch((err) => {
                msgEl.textContent = 'Network error — please try again.';
                console.error(err);
            })
            .finally(() => {
                button.removeAttribute('disabled');
                button.style.opacity = '';
                button.style.pointerEvents = '';
                button.innerHTML = prevHTML;
            });
        });
    });
})();
