document.addEventListener('DOMContentLoaded', function() {
    const track = document.getElementById('slider-track');
    const slides = document.querySelectorAll('.slider-slide');
    const dotsContainer = document.getElementById('slider-dots');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    
    let currentSlide = 0;
    const slideCount = slides.length;
    
    // Create dots
    slides.forEach((_, index) => {
        const dot = document.createElement('div');
        dot.className = 'slider-dot';
        if (index === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(index));
        dotsContainer.appendChild(dot);
    });
    
    const dots = document.querySelectorAll('.slider-dot');
    
    // Update slider position
    function updateSlider() {
        const slideWidth = slides[0].getBoundingClientRect().width + 32; // width + gap
        track.style.transform = `translateX(-${currentSlide * slideWidth}px)`;
        
        // Update dots
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentSlide);
        });
    }
    
    // Navigation functions
    function goToSlide(slideIndex) {
        currentSlide = slideIndex;
        if (currentSlide >= slideCount) currentSlide = 0;
        if (currentSlide < 0) currentSlide = slideCount - 1;
        updateSlider();
    }
    
    function nextSlide() {
        goToSlide(currentSlide + 1);
    }
    
    function prevSlide() {
        goToSlide(currentSlide - 1);
    }
    
    // Event listeners
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Auto-slide
    let autoSlide = setInterval(nextSlide, 5000);
    
    // Pause auto-slide on hover
    const slider = document.querySelector('.slider-container');
    slider.addEventListener('mouseenter', () => {
        clearInterval(autoSlide);
    });
    
    slider.addEventListener('mouseleave', () => {
        autoSlide = setInterval(nextSlide, 5000);
    });
    
    // Counter animation for stats
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statNumber = entry.target;
                let target = parseFloat(statNumber.getAttribute('data-count'));
                const isDecimal = target % 1 !== 0;
                const duration = 2000;
                const step = target / (duration / 16);
                let current = 0;
                
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    statNumber.textContent = isDecimal ? current.toFixed(1) : Math.round(current);
                }, 16);
                
                observer.unobserve(statNumber);
            }
        });
    }, { threshold: 0.5 });
    
    statNumbers.forEach(stat => {
        observer.observe(stat);
    });
    
    // Handle window resize
    window.addEventListener('resize', updateSlider);
});



// ===== Image modal preview logic (improved: prevents hover flicker + preloads images) =====
(function() {
    const modal = document.getElementById('image-modal');
    const modalImg = document.getElementById('image-modal-img');
    const modalClose = document.getElementById('image-modal-close');
    const modalBackdrop = document.getElementById('image-modal-backdrop');

    let pinned = false;     // true when opened via click/tap (so hover won't auto-close)
    let hideTimeout = null;

    // Preload all full images to avoid first-load flash
    const thumbs = Array.from(document.querySelectorAll('.slide-thumb'));
    thumbs.forEach(thumb => {
        const src = thumb.getAttribute('data-full');
        if (src) {
            const preload = new Image();
            preload.src = src;
        }
    });

    function showModal(src, options = {}) {
        if (!src) return;
        pinned = !!options.pinned;

        // If hover-preview (not pinned) we must NOT let the modal capture pointer events
        // so it won't produce a mouseleave on the thumbnail (that's the flicker cause).
        modal.style.pointerEvents = pinned ? 'auto' : 'none';

        // set src and reveal modal
        modalImg.src = src;
        modal.setAttribute('aria-hidden', 'false');

        // show/hide close button depending on pinned state (close only relevant when pinned)
        modalClose.style.display = pinned ? 'block' : 'none';

        // focus only for pinned (keyboard accessibility)
        if (pinned) modalClose.focus();
    }

    function hideModal() {
        pinned = false;
        modal.setAttribute('aria-hidden', 'true');

        // restore pointer events to default (so when hidden, it can be clicked next time)
        modal.style.pointerEvents = 'auto';

        // clear any pending hide timers
        if (hideTimeout) {
            clearTimeout(hideTimeout);
            hideTimeout = null;
        }

        // remove src shortly after hiding to avoid sudden flicker on some browsers
        // (give the hide transition a moment)
        setTimeout(() => { modalImg.src = ''; }, 220);
    }

    // close handlers (only act when pinned)
    modalClose.addEventListener('click', () => {
        if (!pinned) return;
        hideModal();
    });
    modalBackdrop.addEventListener('click', () => {
        if (!pinned) return;
        hideModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.getAttribute('aria-hidden') === 'false' && pinned) {
            hideModal();
        }
    });

    // attach to thumbs
    thumbs.forEach(thumb => {
        const full = thumb.getAttribute('data-full');
        if (!full) return;

        // mouse hover: show preview (not pinned)
        thumb.addEventListener('mouseenter', () => {
            // if already pinned via tap, don't override
            if (pinned) return;
            if (hideTimeout) { clearTimeout(hideTimeout); hideTimeout = null; }
            showModal(full, { pinned: false });
        });

        // mouse leave: hide after short delay if not pinned
        thumb.addEventListener('mouseleave', () => {
            if (pinned) return;
            // small delay so quick accidental leaves don't flicker
            hideTimeout = setTimeout(() => {
                hideModal();
            }, 220);
        });

        // support keyboard activation (Enter/Space)
        thumb.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                // pinned by keyboard activation
                showModal(full, { pinned: true });
            }
        });

        // click / touch: toggle pinned modal open
        thumb.addEventListener('click', (e) => {
            e.preventDefault();
            if (modal.getAttribute('aria-hidden') === 'false' && pinned && modalImg.src === full) {
                hideModal();
            } else {
                showModal(full, { pinned: true });
            }
        });

        // for touch devices, provide touchstart quick open
        thumb.addEventListener('touchstart', (e) => {
            // treat as tap: open pinned
            showModal(full, { pinned: true });
        }, {passive: true});
    });

})();
