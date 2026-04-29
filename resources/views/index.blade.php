<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Fitpulse | Ignite Your Fitness Journey</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- AOS Animation Library (Scroll Animation) -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SweetAlert2 for better notifications -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        /* Copy all your existing CSS styles here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #0a0a0a;
            color: #f0f0f0;
            line-height: 1.5;
            overflow-x: hidden;
        }

        /* Gym theme background */
        .gym-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 30%, #111, #020202);
            z-index: -2;
        }

        .gym-bg::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background-image: repeating-linear-gradient(45deg, rgba(255, 69, 0, 0.02) 0px, rgba(255, 69, 0, 0.02) 2px, transparent 2px, transparent 8px);
            pointer-events: none;
        }

        /* Animated grain texture */
        .grain {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzMDAiIGhlaWdodD0iMzAwIj48ZmlsdGVyIGlkPSJmIj48ZmVUdXJidWxlbmNlIHR5cGU9ImZyYWN0YWxOb2lzZSIgYmFzZUZyZXF1ZW5jeT0iLjUiIG51bU9jdGF2ZXM9IjIiLz48L2ZpbHRlcj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWx0ZXI9InVybCgjZikiIG9wYWNpdHk9IjAuMDYiLz48L3N2Zz4=');
            opacity: 0.2;
            pointer-events: none;
            z-index: -1;
        }

        /* Navbar Enhanced Glassmorphism */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2.5rem;
            background: rgba(8, 8, 12, 0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 70, 30, 0.5);
            position: sticky;
            top: 0;
            z-index: 100;
            transition: all 0.3s ease;
        }
        .logo {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        .nav-links {
            display: flex;
            gap: 1.2rem;
        }
        .nav-btn {
            background: rgba(20, 20, 30, 0.8);
            border: 1px solid #ff5e3a;
            padding: 0.6rem 1.5rem;
            border-radius: 2.5rem;
            font-weight: 700;
            color: #ffaa80;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
            font-size: 0.9rem;
            backdrop-filter: blur(4px);
        }
        .nav-btn i { margin-right: 6px; }
        .nav-btn:hover {
            background: #ff3a2f;
            color: white;
            border-color: #ff3a2f;
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(255, 58, 47, 0.3);
        }
        .nav-btn-primary {
            background: linear-gradient(95deg, #ff4d2e, #d93b1f);
            border: none;
            color: white;
            box-shadow: 0 4px 10px rgba(255, 60, 30, 0.4);
        }
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 2rem 2rem 3rem;
            position: relative;
            z-index: 2;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            margin-bottom: 3rem;
            padding: 1rem 0 2rem;
            border-bottom: 2px solid rgba(255, 70, 30, 0.3);
        }
        .hero h1 {
            font-size: 4.2rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ff7e3a, #ff3a2f, #ffb347);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        .hero-tagline { font-size: 1.3rem; margin-top: 0.8rem; color: #ddd; }
        .hero-badge {
            display: inline-block;
            background: rgba(255, 70, 30, 0.2);
            backdrop-filter: blur(8px);
            padding: 0.5rem 1.2rem;
            border-radius: 40px;
            font-size: 0.9rem;
            margin-top: 1.2rem;
            border: 1px solid #ff5e3a;
        }
        .cta-grid {
            display: flex;
            gap: 1.2rem;
            justify-content: center;
            margin: 2rem 0 1rem;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: linear-gradient(95deg, #ff4d2e, #d93b1f);
            border: none;
            padding: 14px 36px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 8px 20px rgba(255, 60, 30, 0.4);
        }
        .btn-outline {
            background: transparent;
            border: 1.5px solid #ff5e3a;
            padding: 12px 32px;
            border-radius: 50px;
            font-weight: 600;
            color: #ffaa80;
            transition: 0.3s;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary:hover { transform: scale(1.02); box-shadow: 0 12px 28px rgba(255, 60, 30, 0.6); }
        .btn-outline:hover { background: #ff3a2f20; color: white; border-color: #ff3a2f; transform: translateY(-2px);}

        /* Features */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 2rem;
            margin: 4rem 0;
        }
        .feature-card {
            background: rgba(20, 20, 25, 0.75);
            backdrop-filter: blur(8px);
            border-radius: 2rem;
            padding: 1.8rem;
            text-align: center;
            border: 1px solid rgba(255, 70, 30, 0.4);
            transition: all 0.3s ease;
        }
        .feature-card:hover { transform: translateY(-8px); border-color: #ff5a2e; }
        .feature-icon { font-size: 2.8rem; color: #ff5e3a; margin-bottom: 1rem; }

        /* About Fitness */
        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin: 4rem 0;
            background: rgba(10, 10, 15, 0.7);
            backdrop-filter: blur(12px);
            border-radius: 2.5rem;
            border: 1px solid rgba(255, 70, 30, 0.3);
            overflow: hidden;
        }
        .about-text { padding: 2rem 2rem 2rem 2.5rem; }
        .about-text h2 { font-size: 2.2rem; margin-bottom: 1rem; background: linear-gradient(120deg, #ffb085, #ff5e3a); background-clip: text; -webkit-background-clip: text; color: transparent; }
        .about-stats { display: flex; gap: 1.5rem; margin-top: 1.8rem; flex-wrap: wrap; }
        .stat-badge { background: #1a1a22; border-radius: 2rem; padding: 0.6rem 1.2rem; border-left: 3px solid #ff5e3a; }
        .about-image { background: linear-gradient(145deg, #2a1a12, #0f0f14); display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 1rem; padding: 2rem; }

        /* Get Started */
        .getstarted {
            margin: 5rem 0;
            text-align: center;
            background: linear-gradient(135deg, #13131c, #07070c);
            border-radius: 3rem;
            padding: 3rem 2rem;
            border: 1px solid #ff5e3a60;
        }
        .steps { display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; margin: 2rem 0; }
        .step { background: rgba(0,0,0,0.55); border-radius: 2rem; padding: 1.5rem; width: 230px; backdrop-filter: blur(4px); transition: 0.25s; }
        .step-number { width: 52px; height: 52px; background: #ff4d2e; border-radius: 60px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.6rem; margin: 0 auto 1rem; }

        /* Developer Section - Team of 4 */
        .dev-section {
            margin-top: 3rem;
            padding: 2.5rem;
            background: rgba(0,0,0,0.6);
            backdrop-filter: blur(12px);
            border-radius: 2rem;
            text-align: center;
            border-top: 2px solid #ff5e3a;
        }
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 2rem;
            margin: 2rem 0 1rem;
        }
        .team-member {
            background: rgba(20, 20, 28, 0.8);
            border-radius: 1.5rem;
            padding: 1.5rem 1rem;
            transition: 0.25s;
            border: 1px solid rgba(255, 94, 58, 0.3);
        }
        .team-member:hover { transform: translateY(-5px); border-color: #ff5e3a; box-shadow: 0 10px 20px rgba(255, 60, 30, 0.2);}
        .member-avatar {
            width: 85px;
            height: 85px;
            background: linear-gradient(145deg, #ff5722, #b62b0c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 1rem;
            box-shadow: 0 0 12px #ff5722;
        }
        .member-name { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.3rem; }
        .member-role { font-size: 0.85rem; color: #ffaa80; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.6rem; }
        .member-bio { font-size: 0.8rem; color: #bbb; padding: 0 0.5rem; }
        .social-icons a { color: #ffa07a; margin: 0 6px; font-size: 1.2rem; transition: 0.2s; display: inline-block; }
        .social-icons a:hover { color: #ff3a2f; transform: translateY(-2px);}

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            backdrop-filter: blur(12px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        .modal-content {
            background: #111118;
            border-radius: 2rem;
            max-width: 440px;
            width: 90%;
            padding: 2rem;
            border: 1px solid #ff5e3a;
            box-shadow: 0 30px 50px rgba(0,0,0,0.7);
            animation: fadeUp 0.4s ease;
        }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(40px);} to { opacity: 1; transform: translateY(0);} }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.8rem; }
        .modal-header h3 { font-size: 2rem; font-weight: 800; background: linear-gradient(135deg, #ffaa80, #ff5e3a); background-clip: text; -webkit-background-clip: text; color: transparent; }
        .close-modal { font-size: 2rem; cursor: pointer; color: #ff8866; }
        .close-modal:hover { color: #ff3a2f; transform: scale(1.1);}
        .modal input {
            width: 100%;
            margin-bottom: 1.3rem;
            background: #1e1e28;
            border: 1px solid #3a2a28;
            border-radius: 1.2rem;
            padding: 14px 18px;
            color: white;
        }
        .modal input:focus { outline: none; border-color: #ff5e3a; }
        .modal button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(95deg, #ff4d2e, #d93b1f);
            border: none;
            border-radius: 2rem;
            font-weight: 800;
            color: white;
            cursor: pointer;
        }
        .modal-footer { text-align: center; margin-top: 1.2rem; font-size: 0.85rem; }
        .switch-auth { color: #ffaa80; cursor: pointer; font-weight: 700; text-decoration: underline; }
        .error-msg { color: #ff7760; font-size: 0.8rem; display: none; }

        /* Success Toast Message */
        .success-toast {
            position: fixed;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, #00b09b, #96c93d);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            z-index: 1001;
            animation: slideIn 0.3s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        @media (max-width: 860px) {
            .about-container { grid-template-columns: 1fr; }
            .hero h1 { font-size: 2.5rem; }
            .navbar { padding: 0.8rem 1.2rem; }
        }
    </style>
</head>
<body>
<div class="gym-bg"></div>
<div class="grain"></div>

<!-- Navbar -->
<div class="navbar">
    <div class="logo"><i class="fas fa-dumbbell"></i> FITPULSE</div>
    <div class="nav-links">
        <button class="nav-btn" id="loginNavBtn"><i class="fas fa-sign-in-alt"></i> Login</button>
        <button class="nav-btn nav-btn-primary" id="signupNavBtn"><i class="fas fa-user-plus"></i> Sign Up</button>
    </div>
</div>

<div class="container">
    <!-- Hero -->
    <div class="hero" data-aos="fade-down">
        <h1>UNLEASH YOUR BEST</h1>
        <div class="hero-tagline">Train with purpose • Elevate your fitness • Join the revolution</div>
        <div class="hero-badge"><i class="fas fa-bolt"></i> Science-backed • Community Driven • Zero Excuses</div>
        <div class="cta-grid">
            <button id="getStartedHeroBtn" class="btn-primary"><i class="fas fa-rocket"></i> GET STARTED TODAY</button>
            <a href="#about-fitness" class="btn-outline"><i class="fas fa-heartbeat"></i> ABOUT FITNESS</a>
        </div>
    </div>

    <!-- Features -->
    <div class="features">
        <div class="feature-card" data-aos="fade-up" data-aos-delay="100"><div class="feature-icon"><i class="fas fa-chart-line"></i></div><h3>Track Progress</h3><p>Set goals, monitor gains, and visualize your transformation journey.</p></div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="200"><div class="feature-icon"><i class="fas fa-apple-alt"></i></div><h3>Nutrition Insights</h3><p>Fuel your body with expert tips and balanced meal guidance.</p></div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="300"><div class="feature-icon"><i class="fas fa-users"></i></div><h3>Community Drive</h3><p>Connect with athletes, share wins, and stay accountable.</p></div>
        <div class="feature-card" data-aos="fade-up" data-aos-delay="400"><div class="feature-icon"><i class="fas fa-brain"></i></div><h3>Mindset Mastery</h3><p>Mental resilience training to break through every barrier.</p></div>
    </div>

    <!-- About Fitness -->
    <div id="about-fitness" class="about-container" data-aos="fade-right">
        <div class="about-text">
            <h2><i class="fas fa-heartbeat"></i> About Fitness: More Than Muscles</h2>
            <p>Fitness is the harmony of strength, endurance, flexibility, and mental grit. At Fitpulse, we believe true fitness transforms lives — not just appearance, but energy, confidence, and longevity. Whether you're a beginner or elite athlete, consistent training rewires your biology and unlocks human potential.</p>
            <p>Modern science shows that exercise boosts cognitive function, reduces stress, and adds years to your life. Compound movements, cardiovascular health, and recovery are pillars of a sustainable practice.</p>
            <div class="about-stats">
                <div class="stat-badge"><i class="fas fa-check-circle"></i> 80% improved mood</div>
                <div class="stat-badge"><i class="fas fa-dumbbell"></i> Strength adapts daily</div>
                <div class="stat-badge"><i class="fas fa-heart"></i> Heart health +40%</div>
            </div>
        </div>
        <div class="about-image" data-aos="fade-left">
            <i class="fas fa-fist-raised"></i>
            <i class="fas fa-running"></i>
            <i class="fas fa-smile-wink"></i>
            <p style="font-weight: 600;">"The body achieves what the mind believes."</p>
        </div>
    </div>

    <!-- Get Started -->
    <div id="get-started" class="getstarted" data-aos="zoom-in">
        <h2><i class="fas fa-play-circle"></i> Start Your Fitness Journey</h2>
        <p style="margin-bottom: 1rem;">Join thousands transforming their lives — simple steps, massive impact.</p>
        <div class="steps">
            <div class="step" data-aos="flip-up" data-aos-delay="100"><div class="step-number">1</div><i class="fas fa-clipboard-list" style="font-size: 2rem; color:#ff5e3a;"></i><h3>Define Your Goal</h3><small>Weight loss, muscle gain, or athletic performance</small></div>
            <div class="step" data-aos="flip-up" data-aos-delay="200"><div class="step-number">2</div><i class="fas fa-calendar-week" style="font-size: 2rem; color:#ff5e3a;"></i><h3>Plan Workouts</h3><small>3-5 sessions weekly, mix strength & cardio</small></div>
            <div class="step" data-aos="flip-up" data-aos-delay="300"><div class="step-number">3</div><i class="fas fa-chart-simple" style="font-size: 2rem; color:#ff5e3a;"></i><h3>Track & Adapt</h3><small>Measure progress & adjust intensity</small></div>
            <div class="step" data-aos="flip-up" data-aos-delay="400"><div class="step-number">4</div><i class="fas fa-hand-peace" style="font-size: 2rem; color:#ff5e3a;"></i><h3>Recover & Thrive</h3><small>Sleep, nutrition, mobility matter</small></div>
        </div>
        <div class="cta-big">
            <button id="getStartedSectionBtn" class="btn-primary" style="background: #ff3a2f;"><i class="fas fa-dumbbell"></i> COMMIT TO YOURSELF</button>
        </div>
    </div>

    <!-- DEVELOPER SECTION: TEAM OF 4 with roles -->
    <div class="dev-section" data-aos="fade-up">
        <h2 style="font-size: 2rem; margin-bottom: 1rem;"><i class="fas fa-users"></i> THE FITPULSE TEAM</h2>
        <p style="margin-bottom: 1.5rem;">Passionate creators, engineers, and fitness advocates building your transformation hub.</p>
        <div class="team-grid">
            <div class="team-member" data-aos="zoom-in" data-aos-delay="100">
                <div class="member-avatar"><i class="fas fa-code"></i></div>
                <div class="member-name">ROSE ANN BERNABE</div>
                <div class="member-role">Lead Developer</div>
                <div class="member-bio">Full-stack engineer & iron addict. Builds the core tracking engine & intelligent coaching algorithms.</div>
                <div class="social-icons"><a href="#"><i class="fab fa-github"></i></a><a href="#"><i class="fab fa-linkedin"></i></a></div>
            </div>
            <div class="team-member" data-aos="zoom-in" data-aos-delay="200">
                <div class="member-avatar"><i class="fas fa-dumbbell"></i></div>
                <div class="member-name">RIANNE CRISTOPHER AGUILAR</div>
                <div class="member-role">Database Administrator</div>
                <div class="member-bio">Exercise physiologist & former athlete. Designs workout protocols & recovery strategies.</div>
                <div class="social-icons"><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fas fa-envelope"></i></a></div>
            </div>
            <div class="team-member" data-aos="zoom-in" data-aos-delay="300">
                <div class="member-avatar"><i class="fas fa-palette"></i></div>
                <div class="member-name">JEZREL ACEBRON</div>
                <div class="member-role">UX/UI & Creative Director</div>
                <div class="member-bio">Crafts immersive gym-themed interfaces & smooth animations to fuel motivation.</div>
                <div class="social-icons"><a href="#"><i class="fab fa-behance"></i></a><a href="#"><i class="fab fa-dribbble"></i></a></div>
            </div>
            <div class="team-member" data-aos="zoom-in" data-aos-delay="400">
                <div class="member-avatar"><i class="fas fa-chart-line"></i></div>
                <div class="member-name">MATT ANDREI BELANO</div>
                <div class="member-role">Data & Performance Analyst</div>
                <div class="member-bio">Translates workout data into actionable insights & personalized growth metrics.</div>
                <div class="social-icons"><a href="#"><i class="fab fa-github"></i></a><a href="#"><i class="fab fa-twitter"></i></a></div>
            </div>
        </div>
        <div style="margin-top: 2rem; border-top: 1px solid #ff5e3a40; padding-top: 1rem;">
            <i class="fas fa-envelope"></i> team@fitpulse.com &nbsp;|&nbsp; <i class="fas fa-globe"></i> www.fitpulse.com
        </div>
        <p style="margin-top: 1rem; font-size: 0.8rem;"><i class="fas fa-copyright"></i> 2026 Fitpulse — Built by a global team of fitness coders</p>
    </div>
    <footer style="text-align:center; margin-top:2rem; font-size:0.8rem;"><i class="fas fa-dumbbell"></i> Stronger together, every rep counts</footer>
</div>

<!-- MODAL SIGNUP / LOGIN -->
<div id="authModal" class="modal">
    <div class="modal-content">
        <div class="modal-header"><h3 id="modalTitle">Sign Up</h3><span class="close-modal">&times;</span></div>
        <div id="modalBody">
            <input type="text" id="authName" placeholder="Full Name *">
            <input type="email" id="authEmail" placeholder="Email Address *">
            <input type="password" id="authPassword" placeholder="Password *">
            <div id="authError" class="error-msg"></div>
            <button id="submitAuthBtn"><i class="fas fa-user-plus"></i> Create Account</button>
            <div class="modal-footer">
                <span id="toggleAuthText">Already have an account? <span class="switch-auth" id="switchAuthBtn">Login</span></span>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ once: false, offset: 80, duration: 700 });

    // Modal Logic
    const modal = document.getElementById('authModal');
    const modalTitle = document.getElementById('modalTitle');
    const submitBtn = document.getElementById('submitAuthBtn');
    const authName = document.getElementById('authName');
    const authEmail = document.getElementById('authEmail');
    const authPassword = document.getElementById('authPassword');
    const authError = document.getElementById('authError');
    const toggleTextSpan = document.getElementById('toggleAuthText');
    let isLoginMode = false;

    function updateModalUI() {
        if(isLoginMode) {
            modalTitle.innerText = 'Login to Fitpulse';
            submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i> Login Now';
            toggleTextSpan.innerHTML = `Don't have an account? <span class="switch-auth" id="switchAuthBtn">Sign Up</span>`;
            authName.style.display = 'none';
            const newSwitch = document.getElementById('switchAuthBtn');
            if(newSwitch) newSwitch.addEventListener('click', () => { isLoginMode = false; updateModalUI(); });
        } else {
            modalTitle.innerText = 'Create Your Account';
            submitBtn.innerHTML = '<i class="fas fa-user-plus"></i> Sign Up & Start';
            toggleTextSpan.innerHTML = `Already have an account? <span class="switch-auth" id="switchAuthBtn">Login</span>`;
            authName.style.display = 'block';
            const newSwitch = document.getElementById('switchAuthBtn');
            if(newSwitch) newSwitch.addEventListener('click', () => { isLoginMode = true; updateModalUI(); });
        }
        authError.style.display = 'none';
    }

    function closeModal() { 
        modal.style.display = 'none';
        if (!isLoginMode) {
            authEmail.value = '';
        }
    }
    
    function openModal(mode = false, autoEmail = null) { 
        isLoginMode = mode; 
        updateModalUI(); 
        modal.style.display = 'flex';
        authError.style.display = 'none';
        authName.value = '';
        authPassword.value = '';
        
        if (autoEmail) {
            authEmail.value = autoEmail;
        } else {
            authEmail.value = '';
        }
    }

   async function handleAuthSubmit() {
    const email = authEmail.value.trim();
    const password = authPassword.value.trim();
    
    authError.style.display = 'none';
    authError.innerText = '';
    
    if(!email || !password) {
        authError.innerText = "⚠️ Email and password required!";
        authError.style.display = 'block';
        return;
    }
    
    // Handle SIGNUP
    if(!isLoginMode) {
        const name = authName.value.trim();
        if(!name) {
            authError.innerText = "⚠️ Full name required!";
            authError.style.display = 'block';
            return;
        }
        
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
        submitBtn.disabled = true;
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const response = await fetch('/signup', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    full_name: name,
                    email: email,
                    password: password
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Account Created!',
                    text: result.message,
                    background: '#111118',
                    color: '#fff',
                    confirmButtonColor: '#ff4d2e',
                    timer: 2000,
                    timerProgressBar: true
                });
                
                closeModal();
                
                setTimeout(() => {
                    openModal(true, email);
                    
                    Swal.fire({
                        icon: 'info',
                        title: 'Almost There!',
                        text: 'Please login to continue your fitness journey.',
                        background: '#111118',
                        color: '#fff',
                        confirmButtonColor: '#ff4d2e',
                        timer: 3000,
                        timerProgressBar: true
                    });
                }, 500);
                
            } else {
                if (result.errors && result.errors.length > 0) {
                    authError.innerText = result.errors.join('\n');
                    authError.style.display = 'block';
                } else {
                    authError.innerText = result.message || 'Failed to create account. Please try again.';
                    authError.style.display = 'block';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            authError.innerText = 'Connection error. Please check your network and try again.';
            authError.style.display = 'block';
        } finally {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
        }
    } 
    // Handle LOGIN
    else {
        const originalBtnText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
        submitBtn.disabled = true;
        
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            });
            
            const result = await response.json();
            
            if (result.success) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Login Successful!',
                    text: result.message,
                    background: '#111118',
                    color: '#fff',
                    confirmButtonColor: '#ff4d2e',
                    timer: 1500,
                    timerProgressBar: true
                });
                
                // Redirect to dashboard
                window.location.href = result.redirect;
                
            } else {
                if (result.errors && result.errors.length > 0) {
                    authError.innerText = result.errors.join('\n');
                    authError.style.display = 'block';
                } else {
                    authError.innerText = 'Invalid email or password. Please try again.';
                    authError.style.display = 'block';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            authError.innerText = 'Connection error. Please check your network and try again.';
            authError.style.display = 'block';
        } finally {
            submitBtn.innerHTML = originalBtnText;
            submitBtn.disabled = false;
        }
    }
}

    // Event Listeners
    document.getElementById('signupNavBtn').addEventListener('click', () => openModal(false));
    document.getElementById('loginNavBtn').addEventListener('click', () => openModal(true));
    document.getElementById('getStartedHeroBtn').addEventListener('click', () => openModal(false));
    document.getElementById('getStartedSectionBtn').addEventListener('click', () => openModal(false));
    document.querySelector('.close-modal').addEventListener('click', closeModal);
    window.addEventListener('click', (e) => { if(e.target === modal) closeModal(); });
    submitBtn.addEventListener('click', handleAuthSubmit);
    
    // Enter key submission
    const inputs = [authEmail, authPassword, authName];
    inputs.forEach(inp => {
        if(inp) {
            inp.addEventListener('keypress', (e) => {
                if(e.key === 'Enter') handleAuthSubmit();
            });
        }
    });

    // Smooth scroll for about link
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const targetId = this.getAttribute('href');
            if(targetId === "#" || targetId === "") return;
            const target = document.querySelector(targetId);
            if(target) { 
                e.preventDefault(); 
                target.scrollIntoView({ behavior: 'smooth' }); 
            }
        });
    });
</script>
</body>
</html>