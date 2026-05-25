<style>
    /* ===========================================
       FUTURISTIC EDTECH THEME VARIABLES
       =========================================== */
    :root {
        --sm-primary: #4f46e5;      /* Indigo */
        --sm-secondary: #0ea5e9;    /* Ocean Blue */
        --sm-accent: #8b5cf6;       /* Purple */
        --sm-dark: #0f172a;         /* Slate 900 */
        --sm-darker: #020617;       /* Slate 950 */
        --sm-light: #f8fafc;        /* Slate 50 */
        --sm-text-main: #334155;
        --sm-text-muted: #64748b;
    }

    /* Base Scoped Container */
    #quicklet-smart-lp {
        font-family: 'Inter', sans-serif;
        color: var(--sm-text-main);
        background-color: #ffffff;
        overflow-x: hidden;
    }

    #quicklet-smart-lp h1, 
    #quicklet-smart-lp h2, 
    #quicklet-smart-lp h3, 
    #quicklet-smart-lp h4,
    #quicklet-smart-lp .font-heading {
        font-family: 'Outfit', sans-serif;
    }

    #quicklet-smart-lp .sm-container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
    }

    #quicklet-smart-lp section {
        padding: 100px 0;
    }

    #quicklet-smart-lp .sm-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(79, 70, 229, 0.1);
        color: var(--sm-primary);
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        padding: 6px 16px;
        border-radius: 50px;
        margin-bottom: 24px;
        border: 1px solid rgba(79, 70, 229, 0.2);
    }

    #quicklet-smart-lp .sm-badge .pulse {
        width: 8px;
        height: 8px;
        background: var(--sm-primary);
        border-radius: 50%;
        box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7);
        animation: sm-pulse-dot 2s infinite;
    }

    @keyframes sm-pulse-dot {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(79, 70, 229, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
    }

    #quicklet-smart-lp .sm-section-header {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 60px auto;
    }

    #quicklet-smart-lp .sm-section-title {
        font-size: 2.8rem;
        font-weight: 800;
        color: var(--sm-dark);
        line-height: 1.2;
        margin-bottom: 20px;
        letter-spacing: -1px;
    }

    #quicklet-smart-lp .sm-section-lead {
        font-size: 1.15rem;
        color: var(--sm-text-muted);
        line-height: 1.7;
    }

    /* Buttons */
    #quicklet-smart-lp .sm-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        font-size: 1.05rem;
        font-weight: 600;
        padding: 16px 32px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
    }

    #quicklet-smart-lp .sm-btn-primary {
        background: linear-gradient(135deg, var(--sm-primary), var(--sm-accent));
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(79, 70, 229, 0.3);
    }

    #quicklet-smart-lp .sm-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
    }

    #quicklet-smart-lp .sm-btn-whatsapp {
        background: #25D366;
        color: #ffffff;
        box-shadow: 0 10px 25px rgba(37, 211, 102, 0.3);
    }

    #quicklet-smart-lp .sm-btn-whatsapp:hover {
        background: #1ebd58;
        transform: translateY(-2px);
        box-shadow: 0 15px 35px rgba(37, 211, 102, 0.4);
    }

    /* ===========================================
       HERO SECTION
       =========================================== */
    #quicklet-smart-lp .sm-hero {
        position: relative;
        padding: 120px 0 160px 0;
        background: var(--sm-darker);
        color: #ffffff;
        overflow: hidden;
    }

    #quicklet-smart-lp .sm-hero::before {
        content: '';
        position: absolute;
        top: -10%;
        right: -5%;
        width: 800px;
        height: 800px;
        background: radial-gradient(circle, rgba(79, 70, 229, 0.15) 0%, rgba(2, 6, 23, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }
    
    #quicklet-smart-lp .sm-hero::after {
        content: '';
        position: absolute;
        bottom: -20%;
        left: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(14, 165, 233, 0.15) 0%, rgba(2, 6, 23, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    #quicklet-smart-lp .sm-hero-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
        position: relative;
        z-index: 10;
    }

    #quicklet-smart-lp .sm-hero-content {
        padding-right: 30px;
    }

    #quicklet-smart-lp .sm-hero-title {
        font-size: 4rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 24px;
        letter-spacing: -1.5px;
        background: linear-gradient(135deg, #ffffff 30%, #94a3b8 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    #quicklet-smart-lp .sm-hero-lead {
        font-size: 1.25rem;
        color: #94a3b8;
        line-height: 1.6;
        margin-bottom: 40px;
        font-weight: 400;
    }

    #quicklet-smart-lp .sm-hero-actions {
        display: flex;
        gap: 20px;
    }

    #quicklet-smart-lp .sm-hero-visual {
        position: relative;
    }

    #quicklet-smart-lp .sm-dashboard-mock {
        position: relative;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.1);
        transform: perspective(1000px) rotateY(-5deg) rotateX(5deg);
        transition: transform 0.5s ease;
    }
    
    #quicklet-smart-lp .sm-dashboard-mock:hover {
        transform: perspective(1000px) rotateY(0deg) rotateX(0deg);
    }

    #quicklet-smart-lp .sm-mock-header {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }
    #quicklet-smart-lp .sm-mock-dot { width: 12px; height: 12px; border-radius: 50%; }
    #quicklet-smart-lp .sm-mock-dot:nth-child(1) { background: #ef4444; }
    #quicklet-smart-lp .sm-mock-dot:nth-child(2) { background: #f59e0b; }
    #quicklet-smart-lp .sm-mock-dot:nth-child(3) { background: #10b981; }

    #quicklet-smart-lp .sm-mock-body {
        aspect-ratio: 16/9;
        background: url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=2070&auto=format&fit=crop') center/cover;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    
    #quicklet-smart-lp .sm-mock-body::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.6), rgba(14, 165, 233, 0.6));
        opacity: 0.8;
    }

    #quicklet-smart-lp .sm-play-btn {
        width: 80px;
        height: 80px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255,255,255,0.5);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #ffffff;
        position: relative;
        z-index: 2;
        cursor: pointer;
        transition: transform 0.3s ease;
    }
    #quicklet-smart-lp .sm-play-btn:hover { transform: scale(1.1); }

    /* ===========================================
       PROBLEM VS SOLUTION
       =========================================== */
    #quicklet-smart-lp .sm-problem-sec {
        background: var(--sm-light);
        position: relative;
    }
    
    #quicklet-smart-lp .sm-vs-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin-top: 40px;
    }

    #quicklet-smart-lp .sm-vs-card {
        background: #ffffff;
        border-radius: 24px;
        padding: 50px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        border: 1px solid #e2e8f0;
    }

    #quicklet-smart-lp .sm-vs-card.problem {
        border-top: 6px solid #ef4444;
    }
    
    #quicklet-smart-lp .sm-vs-card.solution {
        border-top: 6px solid var(--sm-primary);
        box-shadow: 0 20px 50px rgba(79, 70, 229, 0.1);
        transform: translateY(-10px);
    }

    #quicklet-smart-lp .sm-vs-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 30px;
    }
    
    #quicklet-smart-lp .sm-vs-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    #quicklet-smart-lp .problem .sm-vs-icon { background: #fef2f2; color: #ef4444; }
    #quicklet-smart-lp .solution .sm-vs-icon { background: #eef2ff; color: var(--sm-primary); }

    #quicklet-smart-lp .sm-vs-title { font-size: 1.6rem; font-weight: 800; color: var(--sm-dark); }

    #quicklet-smart-lp .sm-vs-list { list-style: none; padding: 0; margin: 0; }
    #quicklet-smart-lp .sm-vs-list li {
        display: flex;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 24px;
        font-size: 1.05rem;
        line-height: 1.6;
    }
    #quicklet-smart-lp .sm-vs-list li:last-child { margin-bottom: 0; }
    
    #quicklet-smart-lp .problem .sm-vs-list li i { color: #ef4444; margin-top: 5px; }
    #quicklet-smart-lp .solution .sm-vs-list li i { color: var(--sm-primary); margin-top: 5px; }


    /* ===========================================
       WHAT WE PROVIDE (Bento Grid)
       =========================================== */
    #quicklet-smart-lp .sm-provide-sec {
        background: #ffffff;
    }

    #quicklet-smart-lp .sm-bento-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        grid-auto-rows: minmax(280px, auto);
        gap: 30px;
    }

    #quicklet-smart-lp .sm-bento-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 24px;
        padding: 40px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    #quicklet-smart-lp .sm-bento-item:hover {
        border-color: rgba(79, 70, 229, 0.3);
        box-shadow: 0 20px 40px rgba(79, 70, 229, 0.08);
        transform: translateY(-5px);
    }

    #quicklet-smart-lp .sm-bento-item.large { grid-column: span 2; background: linear-gradient(135deg, var(--sm-darker), var(--sm-dark)); color: #fff; }
    
    #quicklet-smart-lp .sm-bento-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        margin-bottom: 24px;
        background: #f8fafc;
        color: var(--sm-primary);
    }
    
    #quicklet-smart-lp .sm-bento-item.large .sm-bento-icon {
        background: rgba(255,255,255,0.1);
        color: #38bdf8;
    }

    #quicklet-smart-lp .sm-bento-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 16px;
        color: var(--sm-dark);
        letter-spacing: -0.5px;
    }
    #quicklet-smart-lp .sm-bento-item.large .sm-bento-title { color: #fff; }

    #quicklet-smart-lp .sm-bento-desc {
        font-size: 1rem;
        line-height: 1.6;
        color: var(--sm-text-muted);
    }
    #quicklet-smart-lp .sm-bento-item.large .sm-bento-desc { color: #94a3b8; }


    /* ===========================================
       BENEFITS SECTION
       =========================================== */
    #quicklet-smart-lp .sm-benefits-sec {
        background: var(--sm-light);
    }

    #quicklet-smart-lp .sm-benefits-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
    }

    #quicklet-smart-lp .sm-benefit-col {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 40px 30px;
        text-align: center;
    }
    
    #quicklet-smart-lp .sm-benefit-icon-wrapper {
        width: 80px;
        height: 80px;
        margin: 0 auto 24px auto;
        background: linear-gradient(135deg, #eef2ff, #f8fafc);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--sm-primary);
        box-shadow: 0 10px 20px rgba(0,0,0,0.02);
    }

    #quicklet-smart-lp .sm-benefit-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--sm-dark);
        margin-bottom: 24px;
        padding-bottom: 24px;
        border-bottom: 1px solid #e2e8f0;
    }

    #quicklet-smart-lp .sm-benefit-list {
        list-style: none;
        padding: 0;
        text-align: left;
    }

    #quicklet-smart-lp .sm-benefit-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
        font-size: 1rem;
        color: var(--sm-text-main);
        font-weight: 500;
    }
    #quicklet-smart-lp .sm-benefit-list li i { color: #10b981; }


    /* ===========================================
       DEMO PREVIEW SECTION
       =========================================== */
    #quicklet-smart-lp .sm-demo-sec {
        background: var(--sm-darker);
        color: #ffffff;
    }

    #quicklet-smart-lp .sm-demo-sec .sm-section-title { color: #ffffff; }
    #quicklet-smart-lp .sm-demo-sec .sm-section-lead { color: #94a3b8; }

    #quicklet-smart-lp .sm-demo-showcase {
        position: relative;
        max-width: 1000px;
        margin: 0 auto;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 30px 60px rgba(0,0,0,0.5);
        border: 1px solid rgba(255,255,255,0.1);
        aspect-ratio: 16/9;
        background: #000;
    }

    #quicklet-smart-lp .sm-demo-video-bg {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.6;
    }
    
    #quicklet-smart-lp .sm-demo-overlay {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgba(15, 23, 42, 0.4);
    }


    /* ===========================================
       CTA BANNER
       =========================================== */
    #quicklet-smart-lp .sm-cta-sec {
        padding: 120px 0;
        background: #ffffff;
    }

    #quicklet-smart-lp .sm-cta-box {
        background: linear-gradient(135deg, var(--sm-primary), var(--sm-accent));
        border-radius: 30px;
        padding: 80px 40px;
        text-align: center;
        color: #ffffff;
        box-shadow: 0 25px 50px rgba(79, 70, 229, 0.25);
        position: relative;
        overflow: hidden;
    }
    
    #quicklet-smart-lp .sm-cta-box::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
    }

    #quicklet-smart-lp .sm-cta-title {
        font-size: 3.5rem;
        font-weight: 900;
        line-height: 1.1;
        margin-bottom: 24px;
        position: relative;
        z-index: 2;
        letter-spacing: -1.5px;
    }

    #quicklet-smart-lp .sm-cta-lead {
        font-size: 1.25rem;
        color: rgba(255,255,255,0.9);
        max-width: 600px;
        margin: 0 auto 40px auto;
        position: relative;
        z-index: 2;
    }

    #quicklet-smart-lp .sm-cta-actions {
        display: flex;
        gap: 20px;
        justify-content: center;
        position: relative;
        z-index: 2;
    }
    
    #quicklet-smart-lp .sm-cta-box .sm-btn-primary {
        background: #ffffff;
        color: var(--sm-primary);
    }
    #quicklet-smart-lp .sm-cta-box .sm-btn-primary:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }

    /* ===========================================
       RESPONSIVE DESIGN
       =========================================== */
    @media (max-width: 1024px) {
        #quicklet-smart-lp .sm-hero-grid,
        #quicklet-smart-lp .sm-vs-grid {
            grid-template-columns: 1fr;
            text-align: center;
        }
        #quicklet-smart-lp .sm-hero-content { padding-right: 0; }
        #quicklet-smart-lp .sm-hero-actions { justify-content: center; }
        #quicklet-smart-lp .sm-hero-title { font-size: 3rem; }
        
        #quicklet-smart-lp .sm-bento-grid { grid-template-columns: 1fr 1fr; }
        #quicklet-smart-lp .sm-benefits-grid { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
        #quicklet-smart-lp .sm-bento-grid { grid-template-columns: 1fr; }
        #quicklet-smart-lp .sm-bento-item.large { grid-column: span 1; }
        #quicklet-smart-lp .sm-section-title { font-size: 2.2rem; }
        #quicklet-smart-lp .sm-hero-title { font-size: 2.5rem; }
        #quicklet-smart-lp .sm-cta-title { font-size: 2.5rem; }
        #quicklet-smart-lp .sm-hero-actions,
        #quicklet-smart-lp .sm-cta-actions { flex-direction: column; }
        #quicklet-smart-lp .sm-btn { width: 100%; }
        #quicklet-smart-lp .sm-vs-card { padding: 30px; }
    }
    </style>
</head>
<body>

    <!-- ==========================================
       SITE HEADER 
       ========================================== -->
    

    <div id="quicklet-smart-lp">
        
        <!-- ==========================================
           1. HERO SECTION
           ========================================== -->
        <section class="sm-hero">
            <div class="sm-container">
                <div class="sm-hero-grid">
                    <div class="sm-hero-content">
                        <div class="sm-badge">
                            <span class="pulse"></span> Core Brand Positioning
                        </div>
                        <h1 class="sm-hero-title font-heading">
                            Smart Board Se Nahi, Smart Content Se Banti Hai Smart School
                        </h1>
                        <p class="sm-hero-lead">
                            Transform your school with Premium Animated Digital Content Solutions designed for Schools, Coaching Institutes, and JEE & NEET Classes.
                        </p>
                        <div class="sm-hero-actions">
                            <a href="#demo" class="sm-btn sm-btn-primary">
                                <i class="fa-solid fa-calendar-check"></i> Book Free Demo
                            </a>
                            <a href="https://wa.me/9163681973" class="sm-btn sm-btn-whatsapp">
                                <i class="fa-brands fa-whatsapp"></i> WhatsApp Now
                            </a>
                        </div>
                    </div>
                    
                    <div class="sm-hero-visual">
                        <div class="sm-dashboard-mock">
                            <div class="sm-mock-header">
                                <div class="sm-mock-dot"></div>
                                <div class="sm-mock-dot"></div>
                                <div class="sm-mock-dot"></div>
                            </div>
                            <div class="sm-mock-body">
                                <div class="sm-play-btn"><i class="fa-solid fa-play"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           2. PROBLEM -> SOLUTION SECTION
           ========================================== -->
        <section class="sm-problem-sec">
            <div class="sm-container">
                <div class="sm-section-header">
                    <h2 class="sm-section-title font-heading">Sirf Smart Board Lagane Se Classroom Smart Nahi Banta</h2>
                    <p class="sm-section-lead">Installing hardware is just step one. Without engaging digital content, traditional teaching methods fail to capture student interest in the digital age.</p>
                </div>
                
                <div class="sm-vs-grid">
                    <!-- Problem Card -->
                    <div class="sm-vs-card problem">
                        <div class="sm-vs-header">
                            <div class="sm-vs-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                            <h3 class="sm-vs-title font-heading">The Reality</h3>
                        </div>
                        <ul class="sm-vs-list">
                            <li><i class="fa-solid fa-xmark"></i> Students lose focus quickly with static slides.</li>
                            <li><i class="fa-solid fa-xmark"></i> Traditional teaching feels boring and uninspiring.</li>
                            <li><i class="fa-solid fa-xmark"></i> Teachers spend too much time preparing materials.</li>
                            <li><i class="fa-solid fa-xmark"></i> Complex science & math concepts are hard to visualize.</li>
                        </ul>
                    </div>
                    
                    <!-- Solution Card -->
                    <div class="sm-vs-card solution">
                        <div class="sm-vs-header">
                            <div class="sm-vs-icon"><i class="fa-solid fa-check-double"></i></div>
                            <h3 class="sm-vs-title font-heading">The Quicklet Solution</h3>
                        </div>
                        <ul class="sm-vs-list">
                            <li><i class="fa-solid fa-check"></i> Highly engaging <b>Animated Learning Videos</b>.</li>
                            <li><i class="fa-solid fa-check"></i> Stunning <b>Visual Explanations</b> & Mind Maps.</li>
                            <li><i class="fa-solid fa-check"></i> <b>Ready-made Teaching Materials</b> that save time.</li>
                            <li><i class="fa-solid fa-check"></i> A truly <b>Interactive Smart Classroom Experience</b>.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           3. WHAT WE PROVIDE (Bento Grid)
           ========================================== -->
        <section class="sm-provide-sec">
            <div class="sm-container">
                <div class="sm-section-header">
                    <h2 class="sm-section-title font-heading">Premium EdTech Solutions</h2>
                    <p class="sm-section-lead">Everything you need to upgrade your institute's academic delivery, perfectly organized in one powerful digital ecosystem.</p>
                </div>
                
                <div class="sm-bento-grid">
                    <div class="sm-bento-item large">
                        <div class="sm-bento-icon"><i class="fa-solid fa-film"></i></div>
                        <h3 class="sm-bento-title font-heading">Animated Educational Videos</h3>
                        <p class="sm-bento-desc">Cinema-quality 2D/3D animations that bring complex theories to life. Watch student retention skyrocket as they visually experience every concept.</p>
                    </div>
                    
                    <div class="sm-bento-item">
                        <div class="sm-bento-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                        <h3 class="sm-bento-title font-heading">Smart PPT Slides</h3>
                        <p class="sm-bento-desc">Fully editable, visually rich PowerPoint presentations designed specifically for modern smart boards.</p>
                    </div>
                    
                    <div class="sm-bento-item">
                        <div class="sm-bento-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3 class="sm-bento-title font-heading">Mind Maps</h3>
                        <p class="sm-bento-desc">Strategic visual frameworks that help students memorize entire chapters at a single glance.</p>
                    </div>
                    
                    <div class="sm-bento-item">
                        <div class="sm-bento-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        <h3 class="sm-bento-title font-heading">JEE & NEET Support</h3>
                        <p class="sm-bento-desc">Advanced competitive exam content mapped strictly to the latest NTA curriculum guidelines.</p>
                    </div>
                    
                    <div class="sm-bento-item">
                        <div class="sm-bento-icon"><i class="fa-solid fa-school"></i></div>
                        <h3 class="sm-bento-title font-heading">Nursery to Class 12</h3>
                        <p class="sm-bento-desc">Comprehensive content coverage across all subjects for CBSE, ICSE, and State Boards.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           4. BENEFITS SECTION
           ========================================== -->
        <section class="sm-benefits-sec">
            <div class="sm-container">
                <div class="sm-section-header">
                    <h2 class="sm-section-title font-heading">Value at Every Level</h2>
                    <p class="sm-section-lead">Our digital solutions aren't just for students. Quicklet creates a cascading effect of growth for your entire educational institution.</p>
                </div>
                
                <div class="sm-benefits-grid">
                    <div class="sm-benefit-col">
                        <div class="sm-benefit-icon-wrapper"><i class="fa-solid fa-users"></i></div>
                        <h3 class="sm-benefit-title font-heading">For Students</h3>
                        <ul class="sm-benefit-list">
                            <li><i class="fa-solid fa-circle-check"></i> Better understanding of topics</li>
                            <li><i class="fa-solid fa-circle-check"></i> Visual concept clarity</li>
                            <li><i class="fa-solid fa-circle-check"></i> Higher classroom engagement</li>
                            <li><i class="fa-solid fa-circle-check"></i> Exponentially more retention</li>
                        </ul>
                    </div>
                    
                    <div class="sm-benefit-col">
                        <div class="sm-benefit-icon-wrapper"><i class="fa-solid fa-person-chalkboard"></i></div>
                        <h3 class="sm-benefit-title font-heading">For Teachers</h3>
                        <ul class="sm-benefit-list">
                            <li><i class="fa-solid fa-circle-check"></i> Saves hours of prep time</li>
                            <li><i class="fa-solid fa-circle-check"></i> Easier concept explanation</li>
                            <li><i class="fa-solid fa-circle-check"></i> Highly professional delivery</li>
                            <li><i class="fa-solid fa-circle-check"></i> Reduced teaching fatigue</li>
                        </ul>
                    </div>
                    
                    <div class="sm-benefit-col">
                        <div class="sm-benefit-icon-wrapper"><i class="fa-solid fa-building-columns"></i></div>
                        <h3 class="sm-benefit-title font-heading">For Schools</h3>
                        <ul class="sm-benefit-list">
                            <li><i class="fa-solid fa-circle-check"></i> Modern brand positioning</li>
                            <li><i class="fa-solid fa-circle-check"></i> Premium classroom experience</li>
                            <li><i class="fa-solid fa-circle-check"></i> Massive competitive advantage</li>
                            <li><i class="fa-solid fa-circle-check"></i> Improved academic results</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           5. DEMO PREVIEW SECTION
           ========================================== -->
        <section id="demo" class="sm-demo-sec">
            <div class="sm-container">
                <div class="sm-section-header">
                    <h2 class="sm-section-title font-heading">See The Magic In Action</h2>
                    <p class="sm-section-lead">Experience the exact quality of animations and interactive content your students will see every day.</p>
                </div>
                
                <div class="sm-demo-showcase">
                    <!-- Placeholder for video, using Unsplash image as cover -->
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=2132&auto=format&fit=crop" class="sm-demo-video-bg" alt="Classroom Transformation">
                    <div class="sm-demo-overlay">
                        <div class="sm-play-btn"><i class="fa-solid fa-play"></i></div>
                        <h3 class="font-heading" style="font-size: 1.5rem; margin-top: 20px;">Watch Full Demo Video</h3>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           6. CTA BANNER
           ========================================== -->
        <section class="sm-cta-sec">
            <div class="sm-container">
                <div class="sm-cta-box">
                    <h2 class="sm-cta-title font-heading">Give Your Students a Learning Experience They’ll Never Forget.</h2>
                    <p class="sm-cta-lead">Upgrade your school's digital infrastructure today. Contact our team to view the complete content package.</p>
                    
                    <div class="sm-cta-actions">
                        <a href="#" class="sm-btn sm-btn-primary">
                            <i class="fa-solid fa-calendar-check"></i> Schedule Free Demo
                        </a>
                        <a href="https://wa.me/9163681973" class="sm-btn sm-btn-whatsapp">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp Now
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
    </div>
