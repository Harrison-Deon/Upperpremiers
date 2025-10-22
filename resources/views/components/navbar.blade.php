<nav class="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <a href="/" class="logo-link">
                <div class="logo-wrapper">
                    <img src="{{ asset('images/ui.png') }}" alt="UpperPremiers Logo" class="logo-img">
                    <div class="logo-glow"></div>
                </div>
                <span class="logo-text">UpperPremiers</span>
            </a>
        </div>
        
        <div class="nav-links" id="nav-links">
            <div class="nav-backdrop" id="nav-backdrop"></div>
            <div class="nav-content">
                <div class="nav-header">
                    <div class="close-menu" id="close-menu">
                        <div class="close-icon">
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
                <div class="nav-links-grid">
                    <a href="/services" class="nav-link">
                        <span class="link-number">01</span>
                        <span class="link-text">Services</span>
                        <div class="link-hover"></div>
                    </a>
                    <a href="/about" class="nav-link">
                        <span class="link-number">02</span>
                        <span class="link-text">About</span>
                        <div class="link-hover"></div>
                    </a>
                    <a href="/reach" class="nav-link">
                        <span class="link-number">03</span>
                        <span class="link-text">Contact</span>
                        <div class="link-hover"></div>
                    </a>
                    <a href="/admin" class="nav-link">
                        <span class="link-number">04</span>
                        <span class="link-text">Signin</span>
                        <div class="link-hover"></div>
                    </a>
                </div>
                <div class="nav-footer">
                    <div class="nav-social">
                        <a href="https://www.facebook.com/profile.php?id=61575960873256" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://x.com/clint79011?t=3GdZNExoUA_PAMtBrXCfAw&s=09" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="https://www.facebook.com/profile.php?id=61575960873256" class="social-link"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="nav-actions">
            <p class="nav-cta">Subscribe</p>
            <div class="hamburger" id="hamburger">
                <div class="hamburger-inner">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="nav-progress">
        <div class="progress-bar" id="progress-bar"></div>
    </div>
</nav>

<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
<script src="{{ asset('js/navbar.js') }}"></script>