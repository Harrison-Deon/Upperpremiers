// js/store.js
// Enhanced Store Component (scoped counter fix)
class StoreComponent {
    constructor() {
        this.component = document.getElementById('storeComponent');
        this.initialized = false;
        this.scrollPosition = 0;
        this.init();
    }

    init() {
        if (!this.component || this.initialized) return;
        
        this.setupIntersectionObserver();
        this.setupEventListeners();
        this.animateOnLoad();
        this.startCounterAnimations(); // now scoped to this.component
        this.setupSmoothAnimations();
        this.initialized = true;
        
        console.log('Store Component initialized successfully');
    }

    setupIntersectionObserver() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.handleElementInView(entry.target);
                }
            });
        }, observerOptions);

        // Observe all animatable elements inside the component
        const elementsToObserve = [
            '.store-card',
            '.feature-card',
            '.icon-container',
            '.feature-highlight',
            '.quick-stat',
            '.trust-badge'
        ];

        elementsToObserve.forEach(selector => {
            this.component.querySelectorAll(selector).forEach(el => {
                this.observer.observe(el);
            });
        });
    }

    handleElementInView(element) {
        element.classList.add('animate-in');
        
        if (element.classList.contains('feature-card')) {
            this.animateFeatureCard(element);
        } else if (element.classList.contains('quick-stat')) {
            this.animateQuickStat(element);
        }
    }

    setupEventListeners() {
        // Enhanced button interactions
        const primaryBtn = this.component.querySelector('.primary-btn');
        const secondaryBtn = this.component.querySelector('.secondary-btn');
        
        [primaryBtn, secondaryBtn].forEach(btn => {
            if (btn) {
                btn.addEventListener('click', this.handleButtonClick.bind(this));
                btn.addEventListener('mouseenter', this.handleButtonHover.bind(this));
                btn.addEventListener('mouseleave', this.handleButtonLeave.bind(this));
            }
        });

        // Feature card interactions
        this.component.querySelectorAll('.feature-card').forEach(card => {
            card.addEventListener('click', this.handleFeatureCardClick.bind(this));
            card.addEventListener('mouseenter', this.handleFeatureCardHover.bind(this));
            card.addEventListener('mouseleave', this.handleFeatureCardLeave.bind(this));
        });

        // Service icon interactions
        this.component.querySelectorAll('.icon-container').forEach(icon => {
            icon.addEventListener('click', this.handleIconClick.bind(this));
        });

        // Quick stat interactions
        this.component.querySelectorAll('.quick-stat').forEach(stat => {
            stat.addEventListener('mouseenter', this.handleQuickStatHover.bind(this));
        });

        // Keyboard navigation (global but acts on focused element inside or outside)
        document.addEventListener('keydown', this.handleKeyboardNavigation.bind(this));
    }

    handleButtonClick(e) {
        // allow keyboard-triggered events to not break the ripple
        const event = e || window.event;

        const btn = e.currentTarget;
        const isPrimary = btn.classList.contains('primary-btn');

        // create ripple (if the event doesn't have clientX/clientY, provide center coords)
        const fakeEvent = {
            clientX: event.clientX || (btn.getBoundingClientRect().left + btn.offsetWidth / 2),
            clientY: event.clientY || (btn.getBoundingClientRect().top + btn.offsetHeight / 2)
        };
        this.createRippleEffect(btn, fakeEvent);

        // button press animation
        btn.style.transform = 'scale(0.95)';

        // capture href (if anchor) so we can navigate after animation
        const href = (btn.tagName && btn.tagName.toLowerCase() === 'a') ? btn.getAttribute('href') : null;
        const target = (btn.tagName && btn.tagName.toLowerCase() === 'a') ? btn.getAttribute('target') : null;

        // Only prevent default if we will handle navigation programmatically.
        // That way plain anchors not intended to be animated will still behave normally.
        if (href) e.preventDefault();

        setTimeout(() => {
            btn.style.transform = '';

            const message = isPrimary ? 'Exploring our services...' : 'Scheduling your demo...';
            this.showSuccessMessage(message);

            // after showing success message, navigate if href exists
            setTimeout(() => {
                if (href) {
                    // if external link (starts with http or //) or target="_blank" -> open in new tab/window
                    const isExternal = /^https?:\/\//i.test(href) || href.startsWith('//') || target === '_blank';
                    if (isExternal) {
                        window.open(href, target || '_blank');
                    } else {
                        // safe client-side navigation
                        window.location.assign(href);
                    }
                } else {
                    console.log('Action complete (no navigation).');
                }
            }, 600); // slight delay to let the success message animate in
        }, 300);
    }

    createRippleEffect(button, event) {
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = (event.clientX || (rect.left + rect.width/2)) - rect.left - size / 2;
        const y = (event.clientY || (rect.top + rect.height/2)) - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: ${button.classList.contains('primary-btn') 
                ? 'rgba(255, 255, 255, 0.6)' 
                : 'rgba(139, 69, 19, 0.2)'};
            transform: scale(0);
            animation: ripple 0.6s linear;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            pointer-events: none;
        `;
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    handleButtonHover(e) {
        const btn = e.currentTarget;
        btn.style.transform = 'translateY(-2px) scale(1.02)';
    }

    handleButtonLeave(e) {
        const btn = e.currentTarget;
        btn.style.transform = '';
    }

    handleFeatureCardClick(e) {
        const card = e.currentTarget;
        const feature = card.getAttribute('data-feature');
        
        // Press animation
        card.style.transform = 'scale(0.95)';
        
        setTimeout(() => {
            card.style.transform = '';
            
            // Show feature details
            this.showFeatureDetails(feature);
        }, 200);
    }

    handleFeatureCardHover(e) {
        const card = e.currentTarget;
        card.style.zIndex = '10';
    }

    handleFeatureCardLeave(e) {
        const card = e.currentTarget;
        card.style.zIndex = '';
    }

    handleIconClick(e) {
        const iconContainer = e.currentTarget.closest('.icon-container');
        if (iconContainer) {
            // Bounce animation
            iconContainer.style.transform = 'scale(1.1)';
            setTimeout(() => {
                iconContainer.style.transform = '';
            }, 300);
            
            const tooltip = iconContainer.getAttribute('data-tooltip');
            this.showQuickMessage(`${tooltip} selected`);
        }
    }

    handleQuickStatHover(e) {
        const stat = e.currentTarget;
        stat.style.transform = 'translateY(-5px) scale(1.05)';
    }

    handleKeyboardNavigation(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            const focused = document.activeElement;
            if (!focused) return;
            if (focused.classList && (
                focused.classList.contains('store-btn') || 
                focused.classList.contains('feature-card') ||
                focused.classList.contains('icon-container')
            )) {
                e.preventDefault();
                focused.click();
            }
        }
    }

    animateOnLoad() {
        // Stagger animation for feature cards
        this.component.querySelectorAll('.feature-card').forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Animate title words with cascade effect
        this.component.querySelectorAll('.title-word').forEach((word, index) => {
            word.style.animationDelay = `${index * 0.1}s`;
        });

        // Animate service icons
        this.component.querySelectorAll('.icon-container').forEach((icon, index) => {
            icon.style.animationDelay = `${index * 0.2}s`;
        });
    }

    // ------------------------------
    // COUNTER: Scoped & Robust
    // ------------------------------
    startCounterAnimations() {
        // Only target stat-number elements that live inside this component
        const statNumbers = this.component ? this.component.querySelectorAll('.stat-number') : [];

        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    this.animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach(stat => counterObserver.observe(stat));
    }

    animateCounter(element) {
        // Accept data-target OR data-count (support decimals)
        const raw = element.getAttribute('data-target') || element.getAttribute('data-count') || element.textContent || '0';
        // Remove commas and plus signs if present, allow decimal point
        const sanitized = String(raw).replace(/\+/g, '').replace(/,/g, '').trim();
        const target = parseFloat(sanitized);

        if (isNaN(target)) {
            // nothing to animate — keep existing content (or set to 0)
            // element.textContent = element.textContent || '0';
            return;
        }

        const duration = 2000;
        const frameTime = 16; // ~60fps
        const steps = Math.max(1, Math.round(duration / frameTime));
        const increment = target / steps;
        let current = 0;
        const isDecimal = Math.abs(target % 1) > 0;
        const decimalPlaces = isDecimal ? 1 : 0;

        // If the element already contains formatted text (like "10K+"), we will override it with the numeric value.
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }

            if (isDecimal) {
                element.textContent = current.toFixed(decimalPlaces);
            } else {
                // integer: display with locale separators
                element.textContent = Math.round(current).toLocaleString();
            }
        }, frameTime);
    }

    animateFeatureCard(card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        
        setTimeout(() => {
            card.style.transition = 'all 0.6s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100);
    }

    animateQuickStat(stat) {
        stat.style.opacity = '0';
        stat.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            stat.style.transition = 'all 0.4s ease';
            stat.style.opacity = '1';
            stat.style.transform = 'translateY(0)';
        }, 50);
    }

    setupSmoothAnimations() {
        // Add smooth scrolling for anchor links inside the document
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    }

    showSuccessMessage(message) {
        this.showMessage(message, '#8b4513');
    }

    showQuickMessage(message) {
        this.showMessage(message, '#a0522d', 1500);
    }

    // ------------------------------
    // Notifications disabled below
    // ------------------------------
    // Replaced implementation to prevent DOM notification boxes (top-right)
    showMessage(message, backgroundColor, duration = 3000) {
        // Notifications are disabled to prevent top-right boxes.
        // If you want them back later, restore the previous DOM-creation code here.
        console.log('StoreComponent message suppressed:', message);
    }

    showFeatureDetails(feature) {
        const details = {
            performance: 'High-performance computers with latest specifications',
            security: 'Secure testing environment with monitoring',
            quality: 'Premium quality materials and printing'
        };
        
        this.showQuickMessage(details[feature] || 'Feature details');
    }

    // Utility method to refresh animations
    refresh() {
        this.startCounterAnimations();
    }

    // Cleanup method
    destroy() {
        if (this.observer) {
            this.observer.disconnect();
        }
        this.initialized = false;
    }
}

// Add CSS for ripple effect and animations (kept unchanged)
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .feature-card.animate-in {
        animation: fadeInUp 0.6s ease forwards;
    }
    
    .icon-container.animate-in {
        animation: bounceIn 0.5s ease forwards;
    }
    
    @keyframes bounceIn {
        0% {
            opacity: 0;
            transform: scale(0.3);
        }
        50% {
            opacity: 1;
            transform: scale(1.05);
        }
        100% {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .quick-stat.animate-in {
        animation: slideInUp 0.4s ease forwards;
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(style);

// Initialize when DOM is ready (scoped initialization)
document.addEventListener('DOMContentLoaded', function() {
    // Add loading class to body
    document.body.classList.add('store-component-loading');
    
    // Only initialize if the store component exists on the page
    if (document.getElementById('storeComponent')) {
        window.storeComponent = new StoreComponent();

        // Remove loading class after initialization
        setTimeout(() => {
            document.body.classList.remove('store-component-loading');
            document.body.classList.add('store-component-loaded');
        }, 500);
    } else {
        // if store component is not present, just remove loading class
        document.body.classList.remove('store-component-loading');
    }
});

// Export for module usage if required
if (typeof module !== 'undefined' && module.exports) {
    module.exports = StoreComponent;
}
