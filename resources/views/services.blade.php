<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UpperPremiers</title>
    <link rel="icon" type="image/png" href="{{ asset('images/ui.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        /* Global Styles and CSS Variables */
        :root {
            --primary-cream: #fefbf0;
            --secondary-cream: #f5f0e1;
            --accent-gold: #d4af37;
            --accent-dark: #b8941f;
            --text-dark: #2c3e50;
            --text-light: #7f8c8d;
            --white: #ffffff;
            --black: #000000;
            --transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            --gradient: linear-gradient(135deg, var(--primary-cream) 0%, var(--secondary-cream) 100%);
            --gold-gradient: linear-gradient(135deg, var(--accent-gold) 0%, var(--accent-dark) 100%);
            --shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 30px 60px rgba(0, 0, 0, 0.15);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--text-dark);
            overflow-x: hidden;
            background: var(--gradient);
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        section {
            position: relative;
        }
        
        /* Loading Screen Styles */
        .loading-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--gradient);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            transition: opacity 0.8s ease, visibility 0.8s ease;
        }
        
        .loading-screen.hidden {
            opacity: 0;
            visibility: hidden;
        }
        
        .loading-logo {
            margin-bottom: 2rem;
            text-align: center;
        }
        
        .loading-logo img {
            height: 80px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.1));
            animation: logoPulse 2s ease-in-out infinite;
        }
        
        .loading-content {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .loading-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            background: var(--gold-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .loading-subtitle {
            font-size: 1.1rem;
            color: var(--text-light);
            margin-bottom: 2rem;
        }
        
        .loading-progress {
            width: 200px;
            height: 4px;
            background: rgba(212, 175, 55, 0.2);
            border-radius: 2px;
            overflow: hidden;
            position: relative;
        }
        
        .loading-progress-bar {
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            background: var(--gold-gradient);
            width: 0%;
            transition: width 0.3s ease;
            box-shadow: 0 0 10px var(--accent-gold);
        }
        
        .loading-stats {
            display: flex;
            gap: 2rem;
            margin-top: 2rem;
            opacity: 0;
            animation: fadeIn 0.5s ease 1s forwards;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-number {
            display: block;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 0.25rem;
        }
        
        .stat-label {
            display: block;
            font-size: 0.8rem;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .loading-particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }
        
        /* Utility Classes */
        .section-badge {
            display: inline-block;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            margin-bottom: 1.5rem;
        }
        
        .section-badge span {
            color: var(--accent-gold);
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .section-title {
            font-size: 3.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 1rem;
            line-height: 1.2;
        }
        
        .section-subtitle {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            line-height: 1.6;
        }
        
        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        
        .cta-button.primary {
            background: var(--gold-gradient);
            color: var(--white);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }
        
        /* Animations */
        @keyframes logoPulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.05);
                opacity: 0.8;
            }
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes particleFloat {
            0% {
                transform: translate(0, 0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translate(var(--tx, 100px), var(--ty, -100px)) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Loading Screen -->
    <div class="loading-screen" id="loading-screen">
        <div class="loading-particles" id="loading-particles"></div>
        
        <div class="loading-logo">
            <img src="{{ asset('images/ui.png') }}" alt="UpperPremiers Logo">
        </div>
        
        <div class="loading-content">
            <h1 class="loading-title">UpperPremiers</h1>
            <p class="loading-subtitle">Premium Academic Services</p>
            
            <div class="loading-progress">
                <div class="loading-progress-bar" id="loading-progress"></div>
            </div>
            
            <div class="loading-stats">
                <div class="stat">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Success Rate</span>
                </div>
                <div class="stat">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Expert Tutors</span>
                </div>
                <div class="stat">
                    <span class="stat-number">24/7</span>
                    <span class="stat-label">Support</span>
                </div>
            </div>
        </div>
    </div>
    
    @include('components.navbar')
    
    @include('components.heroservice')
    @include('components.schedule')
    @include('components.proctoring')
    @include('components.academic')
    @include('components.whatsapp-link')
    @include('components.footer')
    @include('components.ai')
    @include('components.share', ['autoShow' => true, 'autoShowDelay' => 10])
    
    <script>
        // Loading screen functionality
        document.addEventListener('DOMContentLoaded', function() {
            const loadingScreen = document.getElementById('loading-screen');
            const loadingProgress = document.getElementById('loading-progress');
            const loadingParticles = document.getElementById('loading-particles');
            
            // Create particles for loading screen
            function createParticles() {
                const particleCount = 15;
                
                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.className = 'particle';
                    
                    const size = Math.random() * 6 + 2;
                    const posX = Math.random() * 100;
                    const posY = Math.random() * 100;
                    const duration = Math.random() * 3 + 2;
                    const delay = Math.random() * 2;
                    const tx = (Math.random() - 0.5) * 200;
                    const ty = (Math.random() - 0.5) * 200;
                    
                    particle.style.cssText = `
                        position: absolute;
                        width: ${size}px;
                        height: ${size}px;
                        background: var(--accent-gold);
                        border-radius: 50%;
                        left: ${posX}%;
                        top: ${posY}%;
                        opacity: 0;
                        animation: particleFloat ${duration}s ease-in-out infinite;
                        animation-delay: ${delay}s;
                        --tx: ${tx}px;
                        --ty: ${ty}px;
                        filter: blur(${size / 2}px);
                    `;
                    
                    loadingParticles.appendChild(particle);
                }
            }
            
            // Simulate loading progress
            function simulateLoading() {
                let progress = 0;
                const interval = setInterval(() => {
                    progress += Math.random() * 10;
                    if (progress >= 100) {
                        progress = 100;
                        clearInterval(interval);
                        
                        // Hide loading screen after completion
                        setTimeout(() => {
                            loadingScreen.classList.add('hidden');
                            
                            // Remove loading screen from DOM after transition
                            setTimeout(() => {
                                loadingScreen.style.display = 'none';
                            }, 800);
                        }, 500);
                    }
                    loadingProgress.style.width = progress + '%';
                }, 200);
            }
            
            // Initialize loading screen
            createParticles();
            simulateLoading();
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>