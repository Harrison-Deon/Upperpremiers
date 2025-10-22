<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upperpremiers</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <link rel="icon" type="image/png" href="{{ asset('images/ui.png') }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --beige-primary: #D7C0A9;
            --beige-light: #E9DCCD;
            --beige-dark: #B99976;
            --beige-darker: #9D7E5D;
            --blue-primary: #3498DB;
            --blue-light: #5DADE2;
            --blue-dark: #1A5276;
            --cream: #F9F5F0;
            --cream-light: #FFFCF7;
            --text-dark: #3A2D26;
            --text-light: #F8F9FA;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--cream-light);
            color: var(--text-dark);
            line-height: 1.7;
            overflow-x: hidden;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header Styles */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(215, 192, 169, 0.9) 0%, rgba(185, 153, 118, 0.9) 100%), 
                        url('https://images.unsplash.com/photo-1497366754035-f200968a6e72?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80') center/cover no-repeat;
            color: var(--text-dark);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
            padding: 0;
        }
        
        .hero::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="0,0 100,100 0,100" fill="rgba(255,255,255,0.15)"/></svg>');
            background-size: 100% 100%;
            opacity: 0.5;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            padding: 120px 0 80px;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            animation: fadeInUp 1.2s ease-out forwards;
        }
        
        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: 4.5rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.1);
            letter-spacing: 1px;
            color: #2C3E50;
        }
        
        .hero p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 30px;
            font-weight: 400;
            color: #3A2D26;
        }
        
        .divider {
            height: 5px;
            width: 150px;
            background: var(--blue-light);
            margin: 30px auto;
            transform: scaleX(0);
            animation: scaleIn 1s ease-out 0.5s forwards;
        }
        
        /* Section Styles */
        section {
            padding: 100px 0;
            position: relative;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            color: var(--beige-darker);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--blue-primary);
            border-radius: 2px;
        }
        
        .section-title p {
            max-width: 700px;
            margin: 25px auto 0;
            font-size: 1.1rem;
            opacity: 0.85;
        }
        
        .section-content {
            display: flex;
            flex-wrap: wrap;
            gap: 40px;
            justify-content: center;
        }
        
        .card {
            flex: 1;
            min-width: 300px;
            background: white;
            padding: 40px;
            box-shadow: var(--shadow);
            border-radius: 12px;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            border-top: 4px solid var(--beige-primary);
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        }
        
        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--blue-primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.6s ease;
        }
        
        .card:hover::before {
            transform: scaleX(1);
        }
        
        .card h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: var(--beige-darker);
            position: relative;
            padding-bottom: 15px;
        }
        
        .card h3::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--blue-primary);
            border-radius: 3px;
        }
        
        .card p {
            margin-bottom: 20px;
            color: #555;
        }
        
        .card-img {
            height: 180px;
            background-size: cover;
            background-position: center;
            margin: -40px -40px 30px -40px;
            border-radius: 12px 12px 0 0;
        }
        
        .icon {
            font-size: 3.5rem;
            margin-bottom: 25px;
            color: var(--beige-darker);
            display: inline-block;
        }
        
        /* Features Section */
        .features {
            background: linear-gradient(135deg, var(--beige-light) 0%, var(--beige-primary) 100%);
            color: var(--text-dark);
            position: relative;
            overflow: hidden;
        }
        
        .features::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 C50,100 50,0 100,100 L100,0 Z" fill="rgba(255,255,255,0.15)"/></svg>');
            background-size: 100% 100%;
            opacity: 0.3;
        }
        
        .features .section-title h2 {
            color: var(--text-dark);
        }
        
        .features .section-title h2::after {
            background: var(--blue-dark);
        }
        
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            position: relative;
            z-index: 2;
        }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.7);
            padding: 35px;
            text-align: center;
            border-radius: 12px;
            transition: var(--transition);
            box-shadow: var(--shadow);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin: 20px 0 15px;
            color: var(--beige-darker);
        }
        
        .feature-icon {
            font-size: 2.5rem;
            width: 80px;
            height: 80px;
            background: var(--blue-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border-radius: 50%;
            transition: var(--transition);
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            background: var(--beige-darker);
        }
        
        /* Testimonial Section */
        .testimonial {
            background: var(--cream-light);
            padding: 100px 0;
            position: relative;
        }
        
        .testimonial::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,80 Q50,100 0,80 Z" fill="rgba(215, 192, 169, 0.1)"/></svg>');
            background-size: 100% 100%;
        }
        
        .testimonial-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            padding: 60px;
            background: white;
            box-shadow: var(--shadow);
            position: relative;
            border-radius: 16px;
            border: 1px solid var(--beige-light);
        }
        
        .testimonial-content::before {
            content: "";
            position: absolute;
            top: 30px;
            left: 30px;
            font-size: 8rem;
            color: var(--beige-primary);
            opacity: 0.3;
            font-family: 'Playfair Display', serif;
            z-index: 0;
        }
        
        .testimonial-content p {
            font-size: 1.4rem;
            font-style: italic;
            margin-bottom: 30px;
            color: var(--text-dark);
            line-height: 1.8;
            position: relative;
            z-index: 1;
        }
        
        .student {
            font-weight: 400;
            color: var(--blue-dark);
            font-size: 1.2rem;
        }
        
        .student-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin: 0 auto 20px;
            border: 4px solid var(--beige-primary);
            overflow: hidden;
        }
        
        .student-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, var(--blue-dark) 0%, var(--blue-primary) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .stat-card {
            padding: 30px;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 400;
            margin-bottom: 10px;
            font-family: 'Playfair Display', serif;
            color: var(--beige-light);
        }
        
        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Call to Action */
        .cta {
            text-align: center;
            padding: 100px 0;
            background: linear-gradient(135deg, var(--beige-primary) 0%, var(--beige-darker) 100%);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .cta::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Q50,80 0,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: 100% 100%;
        }
        
        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            margin-bottom: 30px;
            position: relative;
            z-index: 2;
            text-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        
        .cta p {
            font-size: 1.3rem;
            max-width: 700px;
            margin: 0 auto 40px;
            opacity: 0.9;
            position: relative;
            z-index: 2;
        }
        
        .btn {
            display: inline-block;
            padding: 18px 45px;
            background: var(--blue-primary);
            color: white;
            font-weight: 400;
            text-decoration: none;
            font-size: 1.1rem;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
            transition: var(--transition);
            border: 2px solid var(--blue-primary);
            border-radius: 50px;
            position: relative;
            z-index: 2;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--blue-dark);
            z-index: -1;
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.6s ease;
        }
        
        .btn:hover {
            color: white;
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.25);
        }
        
        .btn:hover::before {
            transform: scaleX(1);
            transform-origin: left;
        }
        
        /* Footer */
        footer {
            background: var(--text-dark);
            color: var(--text-light);
            padding: 60px 0 30px;
            position: relative;
        }
        
        .footer-content {
            max-width: 1000px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            text-align: left;
        }
        
        .footer-column h3 {
            font-size: 1.4rem;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-column h3::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--beige-primary);
        }
        
        .footer-column p, .footer-column a {
            color: rgba(255,255,255,0.7);
            margin-bottom: 15px;
            display: block;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .footer-column a:hover {
            color: var(--beige-light);
            padding-left: 5px;
        }
        
        .social-icons {
            margin: 25px 0;
            display: flex;
            gap: 15px;
        }
        
        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 1.2rem;
            transition: var(--transition);
            border-radius: 50%;
        }
        
        .social-icons a:hover {
            background: var(--blue-primary);
            transform: translateY(-5px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 40px;
            margin-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }
        
        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                transform: scaleX(0);
            }
            to {
                transform: scaleX(1);
            }
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3.8rem;
            }
            
            .section-content {
                flex-direction: column;
                align-items: center;
            }
            
            .card {
                max-width: 600px;
                width: 100%;
            }
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title h2 {
                font-size: 2.3rem;
            }
            
            .cta h2 {
                font-size: 2.8rem;
            }
            
            .testimonial-content {
                padding: 40px 30px;
            }
            
            .testimonial-content p {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .card {
                padding: 30px 20px;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .stat-number {
                font-size: 2.8rem;
            }
            
            .cta h2 {
                font-size: 2.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <header class="hero">
        <div class="container hero-content">
            <i class="fas fa-graduation-cap icon" data-aos="zoom-in" data-aos-delay="300"></i>
            <h1 data-aos="fade-up" data-aos-delay="400">Academic Writing Excellence</h1>
            <div class="divider" data-aos="scale-x" data-aos-delay="600"></div>
            <p data-aos="fade-up" data-aos-delay="700">Master the art of scholarly communication and elevate your academic performance with Upperpremiers</p>
        </div>
    </header>
    
    <!-- What is Academic Writing -->
    <section class="academic-writing">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">What is Academic Writing?</h2>
                <p data-aos="fade-up" data-aos-delay="100">The foundation of scholarly communication that transforms your ideas into impactful knowledge</p>
            </div>
            <div class="section-content">
                <div class="card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1455390582262-044cdead277a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Formal Communication</h3>
                    <p>Academic writing is a formal style of writing used in universities and scholarly publications. It's characterized by evidence-based arguments, precise word choice, logical organization, and an impersonal tone.</p>
                    <p>This style of writing follows specific conventions for structure, tone, and citation that distinguish it from creative or personal writing.</p>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Purpose-Driven</h3>
                    <p>The primary purpose is to communicate research findings, theoretical arguments, and scholarly analysis to the academic community.</p>
                    <p>Academic writing serves to demonstrate knowledge, engage in scholarly conversation, and contribute new insights to a particular field of study.</p>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Structured Approach</h3>
                    <p>Academic writing follows clear organizational patterns such as IMRaD (Introduction, Methods, Results, and Discussion) in sciences or thesis-driven essays in humanities.</p>
                    <p>This structured approach ensures clarity, logical flow, and effective communication of complex ideas.</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- What Academic Writing Does -->
    <section class="purpose">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">What Academic Writing Does</h2>
                <p data-aos="fade-up" data-aos-delay="100">Beyond communication - building skills that shape your academic journey</p>
            </div>
            <div class="section-content">
                <div class="card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1581094794329-16b1a7779d5d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Develops Critical Thinking</h3>
                    <p>Academic writing cultivates analytical skills by requiring you to evaluate evidence, construct logical arguments, and consider multiple perspectives.</p>
                    <p>This process strengthens your ability to think critically about complex issues and present well-reasoned conclusions.</p>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1532094349884-543bc11b234d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Communicates Research</h3>
                    <p>It serves as the primary method for sharing scholarly research, theoretical frameworks, and academic discoveries with the wider academic community.</p>
                    <p>Through academic writing, knowledge is documented, preserved, and made accessible for future generations of scholars.</p>
                </div>
                <div class="card" data-aos="fade-up" data-aos-delay="400">
                    <div class="card-img" style="background-image: url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');"></div>
                    <h3>Demonstrates Mastery</h3>
                    <p>Academic writing showcases your understanding of subject matter, ability to synthesize information, and proficiency in disciplinary conventions.</p>
                    <p>It provides tangible evidence of your intellectual growth and academic achievements throughout your educational journey.</p>
                </div>
            </div>
        </div>
    </section>

    @include('components.share', ['autoShow' => true, 'autoShowDelay' => 10])
    @include('components.ai')
    
    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-number">92%</div>
                    <div class="stat-label">Grade Improvement</div>
                </div>
                <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-number">15K+</div>
                    <div class="stat-label">Students Helped</div>
                </div>
                <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Satisfaction Rate</div>
                </div>
                <div class="stat-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-number">50+</div>
                    <div class="stat-label">Subject Experts</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Upperpremiers Advantage -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2 data-aos="fade-up">How Upperpremiers Helps You Succeed</h2>
                <p data-aos="fade-up" data-aos-delay="100">Our comprehensive approach to academic excellence</p>
            </div>
            <div class="features-grid">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3>Expert Guidance</h3>
                    <p>Our tutors are PhD-qualified specialists who provide personalized feedback on structure, argumentation, and academic style.</p>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <h3>Exam-Focused Resources</h3>
                    <p>Access our comprehensive library of discipline-specific writing templates, sample essays, and exam preparation materials.</p>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Skill Development</h3>
                    <p>We don't just edit - we teach. Our workshops develop essential academic writing skills that transfer across all subjects.</p>
                </div>
                <div class="feature-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>Proven Results</h3>
                    <p>92% of our students improve by at least one grade classification within 8 weeks of working with our tutors.</p>
                </div>
            </div>
        </div>
    </section>

    
    <!-- Call to Action -->
    <section class="cta">
        <div class="container">
            <h2 data-aos="fade-up">Ready to Excel in Your Exams?</h2>
            <p data-aos="fade-up" data-aos-delay="100">Join thousands of successful students who have transformed their academic writing with Upperpremiers</p>
            <a href="https://wa.me/14038797808" class="btn" data-aos="fade-up" data-aos-delay="200">Start Your Success Journey Today</a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Upperpremiers</h3>
                    <p>Transforming academic writing since 2010. We help students achieve their highest potential through personalized coaching and expert guidance.</p>
                    <div class="social-icons">
                        <a href="https://www.facebook.com/profile.php?id=61575960873256"><i class="fab fa-facebook-f"></i></a>
                        <a href=" https://x.com/clint79011?t=3GdZNExoUA_PAMtBrXCfAw&s=09 "><i class="fab fa-twitter"></i></a>
                        <a href="https://www.threads.com/@proctoredexamhelp"><i class="fab fa-instagram"></i></a>
                        <a href="www.linkedin.com/in/academic-expert-4b497b204 "><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.reddit.com/r/OnlineExamsExperts/comments/1meevi6/online_proctored_exams/?utm_source=share&utm_medium=web3x&utm_name=web3xcss&utm_term=1&utm_content=share_button " target="_blank" rel="noopener"><i class="fab fa-reddit-alien"></i></a>
                        <a href="https://www.tiktok.com/@upper_premier?_t=ZM-8yZqBrmBTW9&_r=1 " target="_blank" rel="noopener"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <p><i class="fas fa-phone"></i>  +13213042850</p>
                    <p><i class="fas fa-envelope"></i> info@upperpremiers.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9AM - 6PM</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2023 Upperpremiers. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        // Initialize AOS for scroll animations
        AOS.init({
            duration: 1000,
            once: true,
            easing: 'ease-out-quart'
        });
        
        // Simple animation trigger on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card, .feature-card');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });
            
            cards.forEach(card => {
                observer.observe(card);
            });
        });
    </script>
</body>
</html>