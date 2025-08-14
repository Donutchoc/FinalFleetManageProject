<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FleetFusion | Advanced Fleet Management</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0a192f;
            --secondary: #112240;
            --accent: #64ffda;
            --text: #ccd6f6;
            --text-light: #8892b0;
            --card: #112240;
            --highlight: rgba(100, 255, 218, 0.1);
            --nav-bg: rgba(10, 25, 47, 0.98);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, var(--primary) 0%, #020c1b 100%);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        header {
            background: var(--nav-bg);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 20px rgba(2, 12, 27, 0.7);
            border-bottom: 1px solid rgba(100, 255, 218, 0.1);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .logo:hover {
            transform: translateY(-3px);
        }

        .logo i {
            color: var(--accent);
        }

        .nav-links {
            display: flex;
            gap: 35px;
            align-items: center;
        }

        .nav-links a {
            color: var(--text-light);
            text-decoration: none;
            font-size: 1.05rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            padding: 8px 0;
        }

        .nav-links a:hover {
            color: var(--accent);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent);
            transition: width 0.3s ease;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-btn {
            padding: 12px 28px;
            border-radius: 6px;
            font-size: 1.05rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            outline: none;
        }

        .sign-in-btn {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .sign-in-btn:hover {
            background: var(--highlight);
            transform: translateY(-3px);
        }

        .demo-btn {
            background: var(--accent);
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(100, 255, 218, 0.3);
            margin-left: 15px;
        }

        .demo-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(100, 255, 218, 0.4);
        }

        /* Hero Section - New Structure */
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 100px;
            position: relative;
            overflow: hidden;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content {
            z-index: 2;
            position: relative;
        }

        .hero h1 {
            font-size: 3.8rem;
            margin-bottom: 25px;
            line-height: 1.15;
            background: linear-gradient(to right, var(--accent), #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: fadeInUp 1s ease;
        }

        .hero p {
            font-size: 1.3rem;
            color: var(--text-light);
            margin-bottom: 40px;
            animation: fadeInUp 1s ease 0.2s forwards;
            opacity: 0;
        }

        .hero-btns {
            display: flex;
            gap: 20px;
            animation: fadeInUp 1s ease 0.4s forwards;
            opacity: 0;
        }

        .btn {
            padding: 16px 40px;
            border-radius: 6px;
            font-size: 1.15rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
            outline: none;
        }

        .btn-primary {
            background: var(--accent);
            color: var(--primary);
            box-shadow: 0 4px 15px rgba(100, 255, 218, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(100, 255, 218, 0.4);
        }

        .btn-secondary {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .btn-secondary:hover {
            background: var(--highlight);
            transform: translateY(-3px);
        }

        .hero-image-container {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: float 8s ease-in-out infinite;
            height: 500px;
        }

        .hero-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .hero-image-container:hover .hero-image {
            transform: scale(1.05);
        }

        /* Stats Section - New Layout */
        .stats {
            background: var(--secondary);
            padding: 80px 0;
            position: relative;
            border-radius: 20px;
            margin: 100px 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .stat-card {
            background: rgba(17, 34, 64, 0.7);
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(100, 255, 218, 0.1);
        }

        .stat-card:hover {
            transform: translateY(-10px);
            background: rgba(17, 34, 64, 0.9);
            box-shadow: 0 15px 35px rgba(2, 12, 27, 0.7);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .stat-label {
            font-size: 1.2rem;
            color: var(--text-light);
        }

        /* Features Section - New Structure */
        .section {
            padding: 120px 0;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 80px;
            position: relative;
        }

        .section-title h2 {
            font-size: 3rem;
            display: inline-block;
            margin-bottom: 25px;
            position: relative;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent);
            border-radius: 2px;
        }

        .section-title p {
            max-width: 700px;
            margin: 0 auto;
            color: var(--text-light);
            font-size: 1.25rem;
            line-height: 1.8;
        }

        .features-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 60px;
        }

        .feature-block {
            display: flex;
            gap: 30px;
        }

        .feature-icon {
            min-width: 80px;
            height: 80px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--accent);
            transition: all 0.3s ease;
        }

        .feature-block:hover .feature-icon {
            background: var(--accent);
            color: var(--primary);
            transform: rotate(10deg) scale(1.1);
        }

        .feature-content {
            flex: 1;
        }

        .feature-content h3 {
            font-size: 1.8rem;
            margin-bottom: 20px;
            color: #fff;
        }

        .feature-content p {
            color: var(--text-light);
            margin-bottom: 20px;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .feature-list {
            list-style: none;
            margin-top: 15px;
        }

        .feature-list li {
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            font-size: 1.05rem;
        }

        .feature-list li::before {
            content: '✓';
            color: var(--accent);
            font-weight: bold;
            margin-right: 12px;
            font-size: 1.2rem;
        }

        /* Technology Section - New Layout */
        .tech-section {
            background: rgba(17, 34, 64, 0.5);
            padding: 100px 0;
            position: relative;
            border-radius: 20px;
        }

        .tech-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .tech-content {
            padding: 30px;
        }

        .tech-stack {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-top: 40px;
        }

        .tech-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 20px;
            background: rgba(10, 25, 47, 0.5);
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .tech-item:hover {
            transform: translateY(-5px);
            background: rgba(10, 25, 47, 0.8);
            box-shadow: 0 10px 30px rgba(2, 12, 27, 0.7);
        }

        .tech-icon {
            width: 70px;
            height: 70px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            transition: all 0.3s ease;
        }

        .tech-item:hover .tech-icon {
            background: var(--accent);
            color: var(--primary);
        }

        .tech-text h4 {
            font-size: 1.3rem;
            margin-bottom: 8px;
            color: #fff;
        }

        .tech-text p {
            color: var(--text-light);
            font-size: 1rem;
        }

        .tech-image {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            animation: float 8s ease-in-out infinite;
            height: 500px;
        }

        .tech-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Methodology Section - New Design */
        .methodology {
            padding: 100px 0;
        }

        .timeline {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            width: 4px;
            background: var(--accent);
            left: 50%;
            margin-left: -2px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 80px;
            width: 100%;
        }

        .timeline-item:nth-child(odd) {
            padding-right: calc(50% + 40px);
            text-align: right;
        }

        .timeline-item:nth-child(even) {
            padding-left: calc(50% + 40px);
            text-align: left;
        }

        .timeline-content {
            background: var(--card);
            border-radius: 15px;
            padding: 30px;
            position: relative;
            box-shadow: 0 10px 30px rgba(2, 12, 27, 0.5);
            border: 1px solid rgba(100, 255, 218, 0.1);
            transition: all 0.3s ease;
        }

        .timeline-content:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(2, 12, 27, 0.7);
        }

        .timeline-content h3 {
            font-size: 1.8rem;
            margin-bottom: 15px;
            color: var(--accent);
        }

        .timeline-content p {
            color: var(--text-light);
            line-height: 1.8;
        }

        .timeline-content::before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: var(--accent);
            border-radius: 50%;
            top: 40px;
        }

        .timeline-item:nth-child(odd) .timeline-content::before {
            right: -50px;
        }

        .timeline-item:nth-child(even) .timeline-content::before {
            left: -50px;
        }

        /* CTA Section */
        .cta {
            background: linear-gradient(135deg, #0d2540 0%, #071a33 100%);
            padding: 120px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            margin: 100px 0;
        }

        .cta-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
            margin: 0 auto;
        }

        .cta h2 {
            font-size: 3.5rem;
            margin-bottom: 30px;
            color: #fff;
        }

        .cta p {
            font-size: 1.3rem;
            color: var(--text-light);
            margin-bottom: 50px;
            line-height: 1.8;
        }

        .cta-btns {
            display: flex;
            gap: 25px;
            justify-content: center;
        }

        /* Footer */
        footer {
            background: var(--secondary);
            padding: 100px 0 40px;
            position: relative;
            border-radius: 20px 20px 0 0;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 50px;
            margin-bottom: 60px;
        }

        .footer-column h3 {
            font-size: 1.6rem;
            margin-bottom: 30px;
            position: relative;
            display: inline-block;
            color: #fff;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--accent);
        }

        .footer-column p, .footer-column a {
            color: var(--text-light);
            margin-bottom: 18px;
            display: block;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }

        .footer-column a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 18px;
            margin-top: 25px;
        }

        .social-links a {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent);
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .social-links a:hover {
            transform: translateY(-5px);
            background: var(--accent);
            color: var(--primary);
        }

        .copyright {
            text-align: center;
            padding-top: 40px;
            border-top: 1px solid rgba(100, 255, 218, 0.1);
            color: var(--text-light);
            font-size: 1rem;
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
            100% {
                transform: translateY(0px);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero-grid, .tech-container {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            
            .hero-image-container {
                height: 400px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .timeline::before {
                left: 30px;
            }
            
            .timeline-item:nth-child(odd),
            .timeline-item:nth-child(even) {
                padding: 0;
                padding-left: 70px;
                text-align: left;
            }
            
            .timeline-content::before {
                left: -50px !important;
            }
        }

        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3rem;
            }
            
            .features-container {
                grid-template-columns: 1fr;
            }
            
            .tech-stack {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .hero-btns, .cta-btns {
                flex-direction: column;
                align-items: center;
            }
            
            .btn {
                width: 100%;
                max-width: 300px;
            }
            
            .nav-links {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .cta h2 {
                font-size: 2.2rem;
            }
            
            .hero-image-container {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container nav-container">
            <a href="#" class="logo">
                <i class="fas fa-truck-moving"></i>
                <span>FleetFusion</span>
            </a>
            
            <nav class="nav-links">
                <a href="#features">Features</a>
                <a href="#technology">Technology</a>
                <a href="#solutions">Solutions</a>
                <a href="#resources">Resources</a>
                <a href="#pricing">Pricing</a>
            </nav>
            
            <div>
                <a href="/register" class="nav-btn sign-in-btn">Sign up</a>
                <a href="/login" class="nav-btn demo-btn">login</a>
            </div>
        </div>
    </header>

    <!-- Hero Section - New Structure -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <h1>Transform Your Fleet Operations</h1>
                    <p>Advanced fleet management solution with real-time tracking, maintenance scheduling, and comprehensive analytics.</p>
                    <div class="hero-btns">
                        <a href="/register" class="btn btn-primary" style="padding: 16px 50px; font-size: 1.2rem; animation: pulse 2s infinite; box-shadow: 0 4px 15px rgba(100, 255, 218, 0.3);">Start Your Free Trial</a>
                    </div>
                </div>
                
                <div class="hero-image-container">
                    <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=2070&auto=format&fit=crop" alt="Fleet Management" class="hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section - New Layout -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Uptime Reliability</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">45%</div>
                    <div class="stat-label">Cost Reduction</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Real-time Tracking</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Vehicles Managed</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section - New Structure -->
    <section id="features" class="section">
        <div class="container">
            <div class="section-title">
                <h2>Powerful Fleet Management Features</h2>
                <p>Streamline your operations with our comprehensive suite of tools designed specifically for fleet managers</p>
            </div>
            
            <div class="features-container">
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Vehicle Management</h3>
                        <p>Centralized control of your entire fleet with detailed vehicle information and tracking.</p>
                        <ul class="feature-list">
                            <li>Real-time vehicle status monitoring</li>
                            <li>Automated registration and documentation</li>
                            <li>Fuel efficiency tracking</li>
                            <li>Assignment history and logs</li>
                        </ul>
                    </div>
                </div>
                
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Route Optimization</h3>
                        <p>Intelligent routing algorithms to reduce fuel costs and improve delivery times.</p>
                        <ul class="feature-list">
                            <li>Dynamic route planning</li>
                            <li>Traffic pattern analysis</li>
                            <li>Turn-by-turn navigation</li>
                            <li>Geofencing capabilities</li>
                        </ul>
                    </div>
                </div>
                
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Maintenance Control</h3>
                        <p>Prevent breakdowns with proactive maintenance planning and automated alerts.</p>
                        <ul class="feature-list">
                            <li>Automated service reminders</li>
                            <li>Maintenance history tracking</li>
                            <li>Predictive maintenance alerts</li>
                            <li>Cost analysis and reporting</li>
                        </ul>
                    </div>
                </div>
                
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Performance Analytics</h3>
                        <p>Gain valuable insights with comprehensive reports and visual dashboards.</p>
                        <ul class="feature-list">
                            <li>Customizable reporting</li>
                            <li>Driver performance scoring</li>
                            <li>Fuel consumption analysis</li>
                            <li>Operational efficiency metrics</li>
                        </ul>
                    </div>
                </div>
                
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Security & Compliance</h3>
                        <p>Ensure safety and regulatory compliance with advanced monitoring tools.</p>
                        <ul class="feature-list">
                            <li>Driver behavior monitoring</li>
                            <li>Compliance reporting</li>
                            <li>Incident logging</li>
                            <li>Safety scorecards</li>
                        </ul>
                    </div>
                </div>
                
                <div class="feature-block">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h3>Mobile Accessibility</h3>
                        <p>Manage your fleet on-the-go with our powerful mobile applications.</p>
                        <ul class="feature-list">
                            <li>Driver mobile app</li>
                            <li>Manager dashboard</li>
                            <li>Real-time notifications</li>
                            <li>Document scanning</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Technology Section - New Layout -->
    <section id="technology" class="tech-section">
        <div class="container">
            <div class="tech-container">
                <div class="tech-content">
                    <div class="section-title" style="text-align: left; margin-bottom: 50px;">
                        <h2>Advanced Technology Stack</h2>
                        <p>Built with cutting-edge technologies for maximum performance and reliability</p>
                    </div>
                    
                    <div class="tech-stack">
                        <div class="tech-item">
                            <div class="tech-icon">
                                <i class="fab fa-java"></i>
                            </div>
                            <div class="tech-text">
                                <h4>Java Swing</h4>
                                <p>Robust desktop application framework</p>
                            </div>
                        </div>
                        
                        <div class="tech-item">
                            <div class="tech-icon">
                                <i class="fab fa-php"></i>
                            </div>
                            <div class="tech-text">
                                <h4>PHP</h4>
                                <p>Powerful backend processing</p>
                            </div>
                        </div>
                        
                        <div class="tech-item">
                            <div class="tech-icon">
                                <i class="fas fa-database"></i>
                            </div>
                            <div class="tech-text">
                                <h4>MySQL</h4>
                                <p>Relational database management</p>
                            </div>
                        </div>
                        
                        <div class="tech-item">
                            <div class="tech-icon">
                                <i class="fab fa-aws"></i>
                            </div>
                            <div class="tech-text">
                                <h4>AWS</h4>
                                <p>Cloud infrastructure and hosting</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="tech-image">
                    <img src="https://images.unsplash.com/photo-1558346490-a72e53ae2d4f?q=80&w=2070&auto=format&fit=crop" alt="Technology">
                </div>
            </div>
        </div>
    </section>

    <!-- Methodology Section - New Design -->
    <section id="solutions" class="methodology">
        <div class="container">
            <div class="section-title">
                <h2>Our Development Process</h2>
                <p>Structured approach following industry best practices for quality delivery</p>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Requirement Analysis</h3>
                        <p>Comprehensive stakeholder interviews to define functional and non-functional requirements. We work closely with clients to understand their unique fleet management challenges.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>System Design</h3>
                        <p>Creating architecture, database schema, and UI designs for both web and desktop. Our modular design ensures scalability and future enhancements.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Agile Development</h3>
                        <p>Iterative development with continuous feedback and quality assurance. We follow sprints to deliver incremental improvements.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-content">
                        <h3>Testing & Deployment</h3>
                        <p>Rigorous testing protocols followed by seamless deployment. We ensure system stability before launch.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="pricing" class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Transform Your Fleet Operations?</h2>
                <p>Join thousands of companies that have optimized their fleet management with our powerful solution. Reduce costs, improve efficiency, and gain real-time visibility into your operations.</p>
                <div class="cta-btns">
                    <a href="#" class="btn btn-primary">Get Started</a>
                    <a href="#" class="btn btn-secondary">Schedule a Demo</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="resources">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>FleetFusion</h3>
                    <p>Advanced Fleet Management System designed to optimize vehicle operations and reduce costs for organizations worldwide.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Solutions</h3>
                    <a href="#">Logistics Management</a>
                    <a href="#">Field Service Operations</a>
                    <a href="#">Delivery Services</a>
                    <a href="#">Transportation Companies</a>
                    <a href="#">Construction Fleets</a>
                </div>
                <div class="footer-column">
                    <h3>Resources</h3>
                    <a href="#">Documentation</a>
                    <a href="#">API Reference</a>
                    <a href="#">Help Center</a>
                    <a href="#">Blog</a>
                    <a href="#">Case Studies</a>
                </div>
                <div class="footer-column">
                    <h3>Company</h3>
                    <a href="#">About Us</a>
                    <a href="#">Careers</a>
                    <a href="#">Contact Us</a>
                    <a href="#">Partners</a>
                    <a href="#">Legal</a>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 FleetFusion. All rights reserved. | Developed by Nirmal Madawa Weliwatta</p>
            </div>
        </div>
    </footer>

    <script>
        // Animation on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const featureBlocks = document.querySelectorAll('.feature-block');
            const techItems = document.querySelectorAll('.tech-item');
            const timelineItems = document.querySelectorAll('.timeline-content');
            
            // Add animation delay to each feature block
            featureBlocks.forEach((block, index) => {
                block.style.animationDelay = `${index * 0.1}s`;
            });
            
            // Add animation delay to each tech item
            techItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.2}s`;
            });
            
            // Add animation delay to each timeline item
            timelineItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.2}s`;
            });
            
            // Navigation scroll effect
            window.addEventListener('scroll', function() {
                const header = document.querySelector('header');
                if (window.scrollY > 100) {
                    header.style.boxShadow = '0 5px 25px rgba(2, 12, 27, 0.9)';
                    header.style.background = 'rgba(10, 25, 47, 0.98)';
                } else {
                    header.style.boxShadow = '0 4px 20px rgba(2, 12, 27, 0.7)';
                    header.style.background = 'rgba(10, 25, 47, 0.9)';
                }
            });
        });
    </script>
</body>
</html>