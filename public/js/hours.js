document.addEventListener('DOMContentLoaded', function() {
    const scheduleItems = document.querySelectorAll('.schedule-item');
    
    // Staggered animation for schedule items
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry, index) => {
            if (entry.isIntersecting) {
                setTimeout(() => {
                    entry.target.classList.add('animate-in');
                }, index * 200);
            }
        });
    }, { 
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    scheduleItems.forEach(item => {
        observer.observe(item);
    });
    
    // Update availability status based on current time
    function updateAvailabilityStatus() {
        const now = new Date();
        const day = now.getDay(); // 0 = Sunday, 1 = Monday, etc.
        const hour = now.getHours();
        
        const statusElements = document.querySelectorAll('.status');
        
        statusElements.forEach(status => {
            const isAvailable = checkAvailability(day, hour);
            
            if (isAvailable) {
                status.className = 'status available';
                status.innerHTML = '<i class="fas fa-check-circle"></i><span>Available Now</span>';
            } else {
                status.className = 'status unavailable';
                status.innerHTML = '<i class="fas fa-clock"></i><span>Check Hours</span>';
            }
        });
    }
    
    function checkAvailability(day, hour) {
        // Monday - Friday: 8 AM - 11 PM
        if (day >= 1 && day <= 5) {
            return hour >= 8 && hour < 23;
        }
        // Saturday: 9 AM - 6 PM
        else if (day === 6) {
            return hour >= 9 && hour < 18;
        }
        // Sunday: 12 PM - 5 PM
        else if (day === 0) {
            return hour >= 12 && hour < 17;
        }
        return false;
    }
    
    // Initialize availability status
    updateAvailabilityStatus();
    
    // Update status every minute
    setInterval(updateAvailabilityStatus, 60000);
    
    // Add click effect to emergency buttons
    const emergencyButtons = document.querySelectorAll('.emergency-button');
    emergencyButtons.forEach(button => {
        button.addEventListener('click', function() {
            this.style.transform = 'translateY(-1px) scale(0.98)';
            setTimeout(() => {
                this.style.transform = 'translateY(-3px)';
            }, 150);
        });
    });
    
    // Add hover effect to time slots
    const timeSlots = document.querySelectorAll('.time-slot');
    timeSlots.forEach(slot => {
        slot.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px) scale(1.02)';
        });
        
        slot.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(5px)';
        });
    });
});