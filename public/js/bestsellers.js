document.addEventListener('DOMContentLoaded', function() {
    const productCards = document.querySelectorAll('.product-card');
    const overlay = document.querySelector('.product-detail-overlay');
    const overlayBackdrop = document.querySelector('.overlay-backdrop');
    const closeBtn = document.querySelector('.close-overlay');

    // Utility to safely get textContent (returns empty string if element missing)
    const getText = (el) => (el ? el.textContent.trim() : '');

    productCards.forEach(card => {
        card.addEventListener('click', function (e) {
            // If you have interactive controls inside the card that should not trigger the overlay,
            // you can check e.target here. (This script intentionally opens for any click on the card.)

            // Grab data **only** from the DOM (Blade output)
            const imageEl = card.querySelector('.product-image');
            const titleEl = card.querySelector('.product-title');
            const descEl = card.querySelector('.product-description');
            const ratingTextEl = card.querySelector('.product-meta .rating-text');
            const priceEl = card.querySelector('.product-price');
            const badgeEl = card.querySelector('.product-badge');
            const featuresEls = card.querySelectorAll('.product-features .feature');

            // Set overlay image (if present)
            const overlayImage = document.getElementById('overlay-image');
            overlayImage.src = imageEl ? imageEl.src : '';

            // Title / description / rating / price
            document.getElementById('overlay-title').textContent = getText(titleEl);
            document.getElementById('overlay-description').textContent = getText(descEl);
            document.getElementById('overlay-rating').textContent = getText(ratingTextEl);
            document.getElementById('overlay-price').textContent = getText(priceEl);

            // Badge: copy text and badge-specific class (e.g. hot, new, popular, value)
            const badgeTarget = document.getElementById('overlay-badge');
            // Reset badge element class and content
            badgeTarget.className = 'overlay-badge';
            badgeTarget.textContent = '';
            if (badgeEl) {
                // copy visible text
                const badgeText = badgeEl.textContent.trim();
                badgeTarget.textContent = badgeText;

                // copy any extra class besides 'product-badge' so styling matches (first non-common class)
                const classes = Array.from(badgeEl.classList);
                classes.forEach(c => {
                    if (c !== 'product-badge') {
                        badgeTarget.classList.add(c);
                    }
                });
            }

            // Features: read existing feature spans inside the card and replicate them to overlay
            const featuresContainer = document.getElementById('overlay-features');
            featuresContainer.innerHTML = ''; // clear previous
            if (featuresEls && featuresEls.length) {
                featuresEls.forEach(fEl => {
                    const span = document.createElement('span');
                    span.className = 'feature';
                    span.textContent = fEl.textContent.trim();
                    featuresContainer.appendChild(span);
                });
            }

            // Show overlay
            overlay.classList.add('active');
            overlayBackdrop.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    function closeOverlay() {
        overlay.classList.remove('active');
        overlayBackdrop.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Close handlers
    if (closeBtn) closeBtn.addEventListener('click', closeOverlay);
    if (overlayBackdrop) overlayBackdrop.addEventListener('click', closeOverlay);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeOverlay();
        }
    });

    // Scroll animations (same behaviour as before)
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = `fadeUp 0.6s ease ${entry.target.dataset.delay || '0s'} forwards`;
            }
        });
    }, observerOptions);

    productCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.dataset.delay = `${index * 0.1}s`;
        observer.observe(card);
    });
});
