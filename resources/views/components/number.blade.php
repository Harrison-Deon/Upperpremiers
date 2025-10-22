{{-- resources/views/number.blade.php --}}
<link rel="stylesheet" href="{{ asset('css/number.css') }}">

<div class="number-form-wrapper">
    <div class="form-decoration">
        <div class="decoration-circle circle-1"></div>
        <div class="decoration-circle circle-2"></div>
        <div class="decoration-circle circle-3"></div>
    </div>

    {{-- If user is logged in, we will use their email automatically --}}
    @php $userEmail = auth()->check() ? auth()->user()->email : null; @endphp

    <form id="phone-form" class="phone-form" method="POST" action="{{ route('subscribe.phone') }}">
        @csrf

        <div class="form-fields">
            {{-- If guest, show email input; if logged in, include hidden email to satisfy DB constraint --}}
            @if($userEmail)
                <input type="hidden" name="email" value="{{ $userEmail }}">
            @else
                <label class="field">
                    <span class="label-text">Email Address</span>
                    <div class="input-container">
                        <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        <input type="email" name="email" id="email" placeholder="you@example.com" required>
                    </div>
                </label>
            @endif

            <label class="field">
                <span class="label-text">Phone Number</span>
                <div class="input-container">
                    <svg class="input-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                    </svg>
                    <input type="tel" name="phone" id="phone" placeholder="+1 (555) 123-4567" required>
                </div>
                <small class="hint">We'll text you exclusive discounts – no spam, promise!</small>
            </label>
        </div>

        <div class="form-actions">
            <button type="submit" id="phone-submit" class="btn-primary">
                <span class="btn-text">Send My Discount</span>
                <div class="btn-loader">
                    <div class="loader-dot"></div>
                    <div class="loader-dot"></div>
                    <div class="loader-dot"></div>
                </div>
            </button>
        </div>

        <p id="phone-form-msg" class="form-msg" aria-live="polite"></p>
    </form>
</div>

{{-- Toast that will appear at bottom-right on successful submission --}}
<div id="phone-toast" class="phone-toast" aria-hidden="true">
    <div class="toast-content">
        <div class="toast-icon">🎉</div>
        <div class="toast-text">
            <strong>Success!</strong>
            <span>We've saved your number</span>
        </div>
        <button id="phone-toast-close" class="toast-close" aria-label="Close">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 6L6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('phone-form');
    const submitBtn = document.getElementById('phone-submit');
    const btnText = submitBtn.querySelector('.btn-text');
    const btnLoader = submitBtn.querySelector('.btn-loader');
    const msgEl = document.getElementById('phone-form-msg');

    const toast = document.getElementById('phone-toast');
    const toastClose = document.getElementById('phone-toast-close');
    let toastTimer = null;

    // helper to show toast for 3 seconds with smooth transition
    function showToast(message = 'Saved successfully') {
        // set message if provided
        const textEl = toast.querySelector('.toast-text span');
        if (message) textEl.textContent = message;

        toast.setAttribute('aria-hidden', 'false');
        toast.classList.add('phone-toast--visible');

        // clear existing timer
        if (toastTimer) {
            clearTimeout(toastTimer);
            toastTimer = null;
        }

        // hide after 3 seconds
        toastTimer = setTimeout(() => {
            hideToast();
            toastTimer = null;
        }, 3000);
    }

    function hideToast() {
        toast.classList.remove('phone-toast--visible');
        // wait for CSS transition then set aria-hidden (not strictly necessary)
        toast.addEventListener('transitionend', function handler() {
            toast.setAttribute('aria-hidden', 'true');
            toast.removeEventListener('transitionend', handler);
        });
    }

    // manual close
    toastClose.addEventListener('click', () => {
        if (toastTimer) {
            clearTimeout(toastTimer);
            toastTimer = null;
        }
        hideToast();
    });

    // helper: simple form validation
    function validateForm(data) {
        // phone: ensure at least 7 digits, allow + and spaces and dashes
        const phone = data.get('phone') || '';
        const phoneDigits = phone.replace(/\D/g, '');
        if (phoneDigits.length < 7) {
            return 'Please enter a valid phone number.';
        }
        // email presence is required by DB, but server will also validate
        const email = data.get('email') || '';
        if (!email) {
            return 'Please provide your email.';
        }
        return null;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        msgEl.textContent = '';

        const formData = new FormData(form);
        const clientValidationError = validateForm(formData);
        if (clientValidationError) {
            msgEl.textContent = clientValidationError;
            msgEl.classList.add('error');
            return;
        }

        // show loading state
        submitBtn.disabled = true;
        btnText.style.opacity = '0.5';
        btnLoader.style.display = 'flex';

        // send AJAX request
        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(async (res) => {
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                // show server side validation error message if present
                const err = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Submission failed');
                throw new Error(err);
            }
            return data;
        })
        .then((data) => {
            // success: clear the phone input (but keep email)
            const phoneInput = document.getElementById('phone');
            if (phoneInput) phoneInput.value = '';
            msgEl.textContent = '';
            msgEl.classList.remove('error');

            // show toast with a nice message
            showToast(data.message || "We've saved your number!");

        })
        .catch((err) => {
            msgEl.textContent = err.message || 'An error occurred. Please try again.';
            msgEl.classList.add('error');
        })
        .finally(() => {
            submitBtn.disabled = false;
            btnText.style.opacity = '1';
            btnLoader.style.display = 'none';
        });
    });
})();
</script>