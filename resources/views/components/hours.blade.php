<section class="operating-hours">
    <div class="hours-background">
        <div class="background-image">
            <img src="{{ asset('images/n.png') }}" alt="Operating Hours">
        </div>
        <div class="background-overlay"></div>
        <div class="hours-pattern"></div>
        <div class="hours-glow"></div>
    </div>
    
    <div class="hours-container">
        <div class="hours-visual">
            <div class="visual-container">
                <div class="main-image-wrapper">
                    <img src="{{ asset('images/cf.png') }}" alt="Support Availability" class="main-image">
                    <div class="image-glow"></div>
                    <div class="time-indicator indicator-1">
                        <div class="indicator-content">
                            <i class="fas fa-sun"></i>
                            <span>Morning Support</span>
                        </div>
                        <div class="indicator-glow"></div>
                    </div>
                    <div class="time-indicator indicator-2">
                        <div class="indicator-content">
                            <i class="fas fa-moon"></i>
                            <span>Evening Support</span>
                        </div>
                        <div class="indicator-glow"></div>
                    </div>
                </div>
                
                <div class="urgent-support">
                    <div class="urgent-content">
                        <i class="fas fa-life-ring"></i>
                        <span>24/7 Urgent Support Available</span>
                    </div>
                    <div class="urgent-glow"></div>
                </div>
            </div>
        </div>
        
        <div class="hours-content">
            <div class="content-header">
                <div class="section-badge">
                    <span>Support Hours</span>
                </div>
                <h2 class="section-title">Always Here When You Need Us</h2>
                <p class="section-subtitle">Flexible support options to match your schedule</p>
            </div>
            
            <div class="hours-schedule">
                <div class="schedule-grid">
                    <div class="schedule-item">
                        <div class="day-header">
                            <h3>Monday - Friday</h3>
                            <div class="time-badge">
                                <i class="fas fa-clock"></i>
                                <span>Extended Hours</span>
                            </div>
                        </div>
                        <div class="time-slots">
                            <div class="time-slot">
                                <span class="period">Morning</span>
                                <span class="time">8:00 AM - 12:00 PM</span>
                            </div>
                            <div class="time-slot">
                                <span class="period">Afternoon</span>
                                <span class="time">1:00 PM - 6:00 PM</span>
                            </div>
                            <div class="time-slot">
                                <span class="period">Evening</span>
                                <span class="time">7:00 PM - 11:00 PM</span>
                            </div>
                        </div>
                        <div class="availability">
                            <div class="status available">
                                <i class="fas fa-check-circle"></i>
                                <span>Available Now</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="schedule-item">
                        <div class="day-header">
                            <h3>Saturday</h3>
                            <div class="time-badge">
                                <i class="fas fa-weekend"></i>
                                <span>Weekend Support</span>
                            </div>
                        </div>
                        <div class="time-slots">
                            <div class="time-slot">
                                <span class="period">Morning</span>
                                <span class="time">9:00 AM - 1:00 PM</span>
                            </div>
                            <div class="time-slot">
                                <span class="period">Afternoon</span>
                                <span class="time">2:00 PM - 6:00 PM</span>
                            </div>
                        </div>
                        <div class="availability">
                            <div class="status available">
                                <i class="fas fa-check-circle"></i>
                                <span>Available Now</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="schedule-item">
                        <div class="day-header">
                            <h3>Sunday</h3>
                            <div class="time-badge">
                                <i class="fas fa-calendar-alt"></i>
                                <span>Limited Hours</span>
                            </div>
                        </div>
                        <div class="time-slots">
                            <div class="time-slot">
                                <span class="period">Afternoon</span>
                                <span class="time">12:00 PM - 5:00 PM</span>
                            </div>
                        </div>
                        <div class="availability">
                            <div class="status available">
                                <i class="fas fa-check-circle"></i>
                                <span>Available Now</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="hours-notice">
                <div class="notice-content">
                    <div class="notice-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="notice-text">
                        <h4>Emergency Support Available 24/7</h4>
                        <p>We're available to assist you during these hours. For urgent matters outside these hours, please use our emergency contact options.</p>
                    </div>
                </div>
                <div class="emergency-actions">
                    <a href="tel:+14038797808" class="emergency-button">
                        <i class="fas fa-phone"></i>
                        <span>Emergency Call</span>
                    </a>
                    <a href="https://wa.me/14038797808" class="emergency-button whatsapp" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                        <span>Urgent WhatsApp</span>
                    </a>
                </div>
            </div>
            
            <div class="timezone-info">
                <div class="timezone-content">
                    <i class="fas fa-globe-americas"></i>
                    <span>All times are in Eastern Time (ET)</span>
                </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="{{ asset('css/hours.css') }}">
<script src="{{ asset('js/hours.js') }}"></script>