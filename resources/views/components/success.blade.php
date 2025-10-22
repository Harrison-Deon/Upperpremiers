{{-- resources/views/components/success.blade.php --}}
<link rel="stylesheet" href="{{ asset('css/success.css') }}">

<div id="subscribe-success" class="subscribe-success">
    <div class="success-icon">✓</div>
    <div class="success-text">
        <div class="success-title">Success</div>
        <div class="success-message">{{ $message ?? 'Subscription saved.' }}</div>
    </div>
    <!-- Inline onclick so the close works even when this partial is inserted via innerHTML -->
    <button class="success-close" aria-label="Close" onclick="(function(el){ el = document.getElementById('subscribe-success'); if(el && el.parentNode) el.parentNode.removeChild(el); })(this);">&times;</button>
</div>

<script>
    // When this partial is appended to the DOM, attach a click handler for close
    (function () {
        const el = document.getElementById('subscribe-success');
        if (!el) return;
        const btn = el.querySelector('.success-close');
        if (btn) {
            btn.addEventListener('click', () => {
                el.remove();
            });
        }
        // optionally auto remove after 6s
        setTimeout(() => {
            if (el.parentNode) el.remove();
        }, 6000);
    })();
</script>
