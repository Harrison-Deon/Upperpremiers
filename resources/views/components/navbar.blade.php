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
                    <a href="/" class="nav-link">
                        <span class="link-number">00</span>
                        <span class="link-text">Home</span>
                        <div class="link-hover"></div>
                    </a>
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
            <a href="/" class="nav-home">Home</a>
            <a href="/onpaper" class="nav-home">Store</a>
            <div class="services-dropdown">
                <a href="#" class="nav-services">Services</a>
                <div class="dropdown-content">
                    <div class="dropdown-column">
                        <h4>Exam Help</h4>
                        <a href="/examhelp/">Take my TEAS 7 Exams</a>
                        <a href="/examhelp/">Take my HESI A2 EXAMS</a>
                        <a href="/examhelp/">Take my Proctored exams</a>
                        <a href="/examhelp/">Take my Nursing exams</a>
                        <a href="/examhelp/">Take My Online Exam</a>
                        <a href="/examhelp/">Take My Online Test</a>
                        <a href="/examhelp/">Take My Proctored Exam</a>
                        <a href="/examhelp/">Take My GED Test</a>
                        <a href="/examhelp/">Take My GMAT Exam</a>
                        <a href="/examhelp/">Take My GRE Test</a>
                        <a href="/examhelp/">Take My ATI Teas Exams</a>
                        <a href="/examhelp/">Take My PMP Exam</a>
                        <a href="/examhelp/">Take My TOEFL Exam</a>
                        <a href="/examhelp/">Take My HESI Exam</a>
                        <a href="/examhelp/">WGU Proctored Exams</a>
                        <a href="/examhelp/">Straightliner Proctored Exams</a>
                        <a href="/examhelp/">Sophia Proctored Exams</a>
                    </div>
                    <div class="dropdown-column">
                        <h4>Academic Support</h4>
                        <a href="/academicsupport/">Online Classes</a>
                        <a href="/academicsupport/">Online Assignments</a>
                        <a href="/academicsupport/">Canvas</a>
                        <a href="/academicsupport/">Straighterliner Courses</a>
                        <a href="/academicsupport/">Sophia Courses</a>
                        <a href="/academicsupport/">WGU Online Classes</a>
                        <a href="/academicsupport/">Chamberlain Online Classes</a>
                        <a href="/academicsupport/">BSN to MSN Flexpath Support</a>
                        <a href="/academicsupport/">Studydotcom Classes</a>
                        <a href="/academicsupport/">Modernstates.org</a>
                        <a href="/academicsupport/">Coursera.com</a>
                    </div>
                    <div class="dropdown-column">
                        <h4>Proctoring Exams</h4>
                        <a href="/proctoringexams/">RESPONDUS LOCKDOWN</a>
                        <a href="/proctoringexams/">ProctorIO+SEB</a>
                        <a href="/proctoringexams/">Examplify</a>
                        <a href="/proctoringexams/">Honorlock</a>
                        <a href="/proctoringexams/">Pearson VUE</a>
                        <a href="/proctoringexams/">ProctorU</a>
                        <a href="/proctoringexams/">Think Exam Proctor</a>
                        <a href="/proctoringexams/">GED Proctor</a>
                        <a href="/proctoringexams/">TEAS Proctor</a>
                        <a href="/proctoringexams/">GRE Proctor</a>
                        <a href="/proctoringexams/">LSAT Proctor</a>
                        <a href="/proctoringexams/">GMAT Proctor</a>
                        <a href="/proctoringexams/">TOEFL Home</a>
                        <a href="/proctoringexams/">PSI Secure</a>
                        <a href="/proctoringexams/">ETS Exam Proctor</a>
                        <a href="/proctoringexams/">AMP Proctor</a>
                        <a href="/proctoringexams/">EXAMITY</a>
                    </div>
                </div>
            </div>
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