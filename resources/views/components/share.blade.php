{{-- resources/views/components/share.blade.php --}}
@php
    // By default autoShow = true when the file is included.
    // $autoShowDelay is in seconds; default 15 (open after 15s when autoShow=true)
    $autoShow = $autoShow ?? true;
    $autoShowDelay = $autoShowDelay ?? 40;
@endphp

<div id="share-modal" class="modal" aria-hidden="true" data-open="{{ $autoShow ? 'true' : 'false' }}" data-delay="{{ $autoShowDelay }}">
    <div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="share-title">
        <div class="modal-header">
            <div class="modal-icon">🎁</div>
            <button class="modal-close" id="share-modal-close" aria-label="Close modal">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 6L6 18M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="modal-content">
            <h2 id="share-title" class="modal-title">Unlock Instant Discounts with Your Phone Number</h2>
            <p class="modal-subtitle">Share your number and get personalized offers delivered straight to your phone</p>

            <div class="modal-body">
                @include('components.number')
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const modal = document.getElementById('share-modal');
    if (!modal) return;

    const closeBtn = document.getElementById('share-modal-close');

    let timer = null;

    // helpers
    const isOpen = () => modal.classList.contains('open');
    const open = () => {
        if (isOpen()) return;
        modal.setAttribute('aria-hidden', 'false');
        // force reflow if needed then add class for transition
        modal.classList.add('open');
    };
    const close = () => {
        if (!isOpen()) return;
        // clear pending timer so it won't re-open
        if (timer) {
            clearTimeout(timer);
            timer = null;
        }
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    };

    // Expose global open/close
    window.openShareModal = open;
    window.closeShareModal = close;

    // read auto and delay from data attributes (strings)
    const auto = modal.dataset.open === 'true';
    const delaySeconds = parseInt(modal.dataset.delay, 10) || 0;

    // auto-open logic: if auto=true and delay>0 open after delaySeconds, otherwise open immediately
    if (auto) {
        document.addEventListener('DOMContentLoaded', function () {
            if (delaySeconds > 0) {
                // set a timer to open after delaySeconds
                timer = setTimeout(function () {
                    open();
                    timer = null;
                }, delaySeconds * 1000);
            } else {
                open();
            }
        }, { once: true });
    }

    // open when .nav-cta is clicked
    document.addEventListener('click', function (e) {
        const target = e.target;
        if (!target) return;
        if (target.classList && target.classList.contains('nav-cta')) {
            e.preventDefault();
            // If we had a pending timer, clear it since user manually opened
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
            open();
            return;
        }
        // support clicking inside (children)
        const parent = target.closest && target.closest('.nav-cta');
        if (parent) {
            e.preventDefault();
            if (timer) {
                clearTimeout(timer);
                timer = null;
            }
            open();
        }
    });

    // close controls
    closeBtn.addEventListener('click', function (ev) {
        ev.stopPropagation();
        close();
    });

    // close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') close();
    });

})();
</script>

<style>
/* Modal base */
.modal {
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    z-index: 9999;
    padding: 20px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 360ms cubic-bezier(0.4, 0, 0.2, 1), visibility 360ms cubic-bezier(0.4, 0, 0.2, 1);
}

/* Panel */
.modal-panel {
    position: relative;
    max-width: 480px;
    width: 100%;
    max-height: 90vh;
    overflow: auto;
    background: linear-gradient(135deg, #fef7ed 0%, #fffbeb 100%);
    border-radius: 24px;
    padding: 0;
    box-shadow: 
        0 25px 50px -12px rgba(120, 53, 15, 0.25),
        0 0 0 1px rgba(120, 53, 15, 0.05),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    transform: translateY(12px) scale(0.97);
    opacity: 0;
    transition: all 400ms cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 2;
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
}

/* Modal header with icon and close button */
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 28px 28px 0 28px;
}

.modal-icon {
    font-size: 48px;
    line-height: 1;
    filter: drop-shadow(0 4px 8px rgba(120, 53, 15, 0.2));
}

/* Close button */
.modal-close {
    position: relative;
    border: none;
    background: rgba(120, 53, 15, 0.08);
    border-radius: 12px;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #78350f;
    transition: all 0.2s ease;
    backdrop-filter: blur(4px);
}

.modal-close:hover {
    background: rgba(120, 53, 15, 0.12);
    transform: scale(1.05);
}

.modal-close:active {
    transform: scale(0.95);
}

/* Modal content */
.modal-content {
    padding: 0 28px 28px 28px;
}

/* Title & subtitle */
.modal-title {
    margin: 16px 0 8px;
    font-size: 20px;
    font-weight: 400;
    line-height: 1.2;
    color: #78350f;
    text-align: center;
    letter-spacing: -0.01em;
}

.modal-subtitle {
    margin: 0 0 24px;
    font-size: 16px;
    color: #92400e;
    text-align: center;
    line-height: 1.5;
    opacity: 0.8;
}

.modal-body {
    font-size: 15px;
    color: #451a03;
}

/* When modal is open */
.modal.open {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
}

.modal.open .modal-panel {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Small screens */
@media (max-width: 480px) {
    .modal {
        padding: 16px;
    }
    
    .modal-panel {
        border-radius: 20px;
    }
    
    .modal-header {
        padding: 24px 24px 0 24px;
    }
    
    .modal-content {
        padding: 0 24px 24px 24px;
    }
    
    .modal-title {
        font-size: 24px;
    }
    
    .modal-icon {
        font-size: 40px;
    }
}

/* Animation for modal appearance */
@keyframes modalAppear {
    0% {
        opacity: 0;
        transform: translateY(12px) scale(0.97);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.modal.open .modal-panel {
    animation: modalAppear 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
