{{-- resources/views/components/share.blade.php --}}
@php
    // By default autoShow = true when the file is included.
    // $autoShowDelay is in seconds; default 0 (no delay = immediate open when autoShow=true)
    $autoShow = $autoShow ?? true;
    $autoShowDelay = $autoShowDelay ?? 0;
@endphp

<div id="share-modal" class="modal" aria-hidden="true" data-open="{{ $autoShow ? 'true' : 'false' }}" data-delay="{{ $autoShowDelay }}">
    <div class="modal-backdrop" id="share-modal-backdrop" tabindex="-1"></div>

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

    const backdrop = document.getElementById('share-modal-backdrop');
    const closeBtn = document.getElementById('share-modal-close');

    let timer = null;

    // helpers
    const isOpen = () => modal.classList.contains('open');
    const open = () => {
        if (isOpen()) return;
        modal.setAttribute('aria-hidden', 'false');
        // force reflow if needed then add class for transition
        modal.classList.add('open');
        document.documentElement.style.overflow = 'hidden'; // prevent body scroll when modal open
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
        document.documentElement.style.overflow = ''; // restore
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
    backdrop.addEventListener('click', close);

    // close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') close();
    });

})();
</script>

<link rel="stylesheet" href="{{ asset('css/share.css') }}">