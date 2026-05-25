<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quicklet - Commerce Teacher Toolkit (Digital Edition)</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Premium Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Main Custom CSS of the Quicklet Site -->
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>

    <!-- ==========================================
       SITE HEADER (Quicklet Theme Navigation)
       ========================================== -->
    <header class="site-header">
        <div class="header-left-purple"></div>
        
        <div class="header-logo-area">
            <a href="/Quicklet/" class="logo-link">
                <img src="assets/images/logo/quicklet-logo.png" alt="Quicklet Logo" class="logo-img">
            </a>
        </div>
        
        <div class="header-right-purple">
            <nav class="header-nav">
                <a href="/Quicklet/" class="nav-link">Home</a>
                <a href="/Quicklet/about" class="nav-link">About</a>
                <div class="nav-item-dropdown">
                    <a href="#" class="nav-link active-dropdown">
                        Our Editable Content
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </a>
                </div>
                <a href="/Quicklet/contact" class="nav-link">Contact Us</a>
                <a href="/Quicklet/test-series" class="nav-link">Test Series</a>
            </nav>
            
            <div class="header-cart-area">
                <a href="/Quicklet/cart" class="cart-btn desktop-cart">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <path d="M16 10a4 4 0 0 1-8 0"></path>
                    </svg>
                    <span class="cart-badge">0</span>
                </a>
                
                <button class="mobile-menu-btn" onclick="toggleMobileMenu()">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Off-Canvas Mobile Menu -->
    <div class="mobile-offcanvas" id="mobileMenu">
        <div class="offcanvas-header">
            <img src="assets/images/logo/quicklet-logo.png" alt="Quicklet Logo" class="offcanvas-logo">
            <button class="close-menu-btn" onclick="toggleMobileMenu()">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>
        <nav class="offcanvas-nav">
            <a href="/Quicklet/" class="offcanvas-link">Home</a>
            <a href="/Quicklet/about" class="offcanvas-link">About</a>
            <a href="#" class="offcanvas-link" style="color: #00d27a;">Our Editable Content</a>
            <a href="/Quicklet/contact" class="offcanvas-link">Contact Us</a>
            <a href="/Quicklet/test-series" class="offcanvas-link">Test Series</a>
        </nav>
    </div>

    <!-- === WORDPRESS COPY START === -->
    <div id="quicklet-commerce-lp">
        
        <!-- ==========================================
           HERO SECTION (Deep Dark Purple with Wave Animation)
           ========================================== -->
        <section class="ql-hero">
            <div class="ql-glow-spot-1"></div>
            <div class="ql-glow-spot-2"></div>

            <div class="ql-container">
                <div class="ql-hero-row">
                    <!-- Left: Text Content and Brand Input -->
                    <div class="ql-hero-content ql-animate">
                        <div class="ql-hero-tag">
                            <span class="ql-pulse-dot"></span>
                            Are you a Commerce Educator?
                        </div>
                        <h4 class="ql-hero-sub-p">QUICKLET EDUCATION PVT. LTD. PRESENTS</h4>
                        <h1 class="ql-hero-title">
                            Commerce Teacher Toolkit<br><span class="ql-gradient-text">(Digital Edition)</span>
                        </h1>
                        <p class="ql-hero-lead">
                            Your all-in-one digital solution for effective and engaging Commerce teaching. Get instant access to 100% editable study notes, interactive PowerPoint presentation slides, question pools, and print-ready worksheets. Mapped for Classes 11 &amp; 12 | CBSE &amp; State Boards.
                        </p>

                        <div class="ql-hero-checks">
                            <div class="ql-check-item">
                                <i class="fa-solid fa-circle-check"></i> Accountancy, Econ &amp; BST
                            </div>
                            <div class="ql-check-item">
                                <i class="fa-solid fa-circle-check"></i> MS Word &amp; PPT Formats
                            </div>
                            <div class="ql-check-item">
                                <i class="fa-solid fa-circle-check"></i> Hindi &amp; English Mediums
                            </div>
                        </div>

                        <div class="ql-hero-actions">
                            <a href="#ql-explorer-section" class="ql-main-btn">
                                <i class="fa-solid fa-folder-open"></i> Browse Live Folders
                            </a>
                            <a href="https://wa.me/9163681973?text=Hi%20Quicklet%20Education,%20I%20want%20to%20get%20free%20samples%20and%20details%20for%20the%20Commerce%20Teacher%20Toolkit." target="_blank" class="ql-outline-btn">
                                <i class="fa-brands fa-whatsapp"></i> Chat With Us
                            </a>
                        </div>

                        <!-- Brand Input Customizer -->
                        <div class="ql-logo-customizer-bar">
                            <div class="ql-customizer-label">
                                <i class="fa-solid fa-wand-magic-sparkles"></i> Live Branding Test:
                            </div>
                            <input type="text" id="ql-logo-input" placeholder="Type your Coaching name here..." oninput="updateMockupBranding(this.value)">
                        </div>
                    </div>

                    <!-- Right: Live Mockup Preview Window -->
                    <div class="ql-hero-visual ql-animate ql-delay-1">
                        <div class="ql-mockup-wrapper">
                            <div class="ql-floating-badge">
                                <div class="ql-float-badge-title">OFFER</div>
                                <div class="ql-float-badge-val">FREE</div>
                                <div class="ql-float-badge-sub">SAMPLES</div>
                            </div>

                            <div class="ql-window animate-float">
                                <div class="ql-window-header">
                                    <div class="ql-window-dots">
                                        <span></span>
                                        <span></span>
                                        <span></span>
                                    </div>
                                    <div class="ql-window-title">Preview: Accountancy_Booklet_Demo.docx</div>
                                    <div class="ql-window-zoom-tag">DOCX</div>
                                </div>
                                <div class="ql-window-body">
                                    <div class="ql-document-branding-header">
                                        <span class="ql-mockup-logo-text" id="ql-mock-header-text">[ YOUR LOGO / NAME HERE ]</span>
                                        <span class="ql-mockup-subject-text">CLASS 12 - ACCOUNTANCY</span>
                                    </div>
                                    
                                    <div class="ql-document-page-content">
                                        <h3 class="ql-mockup-chapter-title">Chapter 3: Admission of a Partner</h3>
                                        <p class="ql-mockup-paragraph">When a new partner is admitted into the firm, the existing partnership agreement comes to an end and a new partnership agreement is drafted. The profit sharing ratio is recalculated...</p>
                                        
                                        <!-- Mock Ledger Table -->
                                        <div class="ql-mockup-table">
                                            <div class="ql-table-row ql-th">
                                                <div>Particulars</div>
                                                <div>L.F.</div>
                                                <div>Debit (&#8377;)</div>
                                                <div>Credit (&#8377;)</div>
                                            </div>
                                            <div class="ql-table-row">
                                                <div>Premium for Goodwill A/c ... Dr.</div>
                                                <div></div>
                                                <div>40,000</div>
                                                <div></div>
                                            </div>
                                            <div class="ql-table-row">
                                                <div>&nbsp;&nbsp;To A's Capital A/c</div>
                                                <div></div>
                                                <div></div>
                                                <div>24,000</div>
                                            </div>
                                            <div class="ql-table-row">
                                                <div>&nbsp;&nbsp;To B's Capital A/c</div>
                                                <div></div>
                                                <div></div>
                                                <div>16,000</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SVG Waves Divider (Copied exactly from Home Page styling) -->
            <div class="hero-waves-container">
                <svg class="svg-waves" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 24 150 28" preserveAspectRatio="none" shape-rendering="auto">
                    <defs><path id="gentle-wave" d="M-160 44c30 0 58-18 88-18s 58 18 88 18 58-18 88-18 58 18 88 18 v44h-352z"></path></defs>
                    <g class="svg-waves__parallax">
                        <use xlink:href="#gentle-wave" x="48" y="0"></use>
                        <use xlink:href="#gentle-wave" x="48" y="3"></use>
                        <use xlink:href="#gentle-wave" x="48" y="5"></use>
                        <use xlink:href="#gentle-wave" x="48" y="7"></use>
                    </g>
                </svg>
            </div>
        </section>

        <!-- ==========================================
           CORE FOLDER EXPLORER SECTION (Premium Light Grid)
           ========================================== -->
        <section class="ql-explorer-sec" id="ql-explorer-section">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">Explore the Toolkit</span>
                    <h2 class="ql-block-title dark-text">Interactive Folders &amp; Files System</h2>
                    <p class="ql-block-lead dark-text">Explore exactly how the digital edition folder structure is organized. Click on any folder to view live preview files inside, along with file formats.</p>
                </div>

                <div class="ql-explorer-layout ql-animate ql-delay-1">
                    <!-- Sidebar Navigation -->
                    <div class="ql-explorer-sidebar">
                        <div class="ql-sidebar-header">
                            <i class="fa-solid fa-folder-tree text-purple"></i> Quicklet Directories
                        </div>
                        <div class="ql-sidebar-links">
                            <button class="ql-sidebar-tab active" onclick="switchFolder(0, this)">
                                <i class="fa-solid fa-file-powerpoint text-purple"></i>
                                <span>Folder 1: PowerPoint Slides</span>
                            </button>
                            <button class="ql-sidebar-tab" onclick="switchFolder(1, this)">
                                <i class="fa-solid fa-file-word text-blue"></i>
                                <span>Folder 2: Revision Notes</span>
                            </button>
                            <button class="ql-sidebar-tab" onclick="switchFolder(2, this)">
                                <i class="fa-solid fa-file-video text-pink"></i>
                                <span>Folder 3: Animated Videos</span>
                            </button>
                            <button class="ql-sidebar-tab" onclick="switchFolder(3, this)">
                                <i class="fa-solid fa-list-check text-green"></i>
                                <span>Folder 4: MCQs &amp; DPPs Pools</span>
                            </button>
                            <button class="ql-sidebar-tab" onclick="switchFolder(4, this)">
                                <i class="fa-solid fa-file-signature text-orange"></i>
                                <span>Folder 5: Worksheets &amp; Tests</span>
                            </button>
                        </div>
                    </div>

                    <!-- Viewer: File content panel -->
                    <div class="ql-explorer-viewer">
                        <div class="ql-viewer-topbar">
                            <span class="ql-explorer-path" id="ql-path-display">Root / 01_PowerPoint_Slides</span>
                            <span class="ql-explorer-size-badge" id="ql-size-display">1.2 GB • 42 Files</span>
                        </div>

                        <div class="ql-viewer-content">
                            <div class="ql-viewer-grid">
                                <!-- Left: Folder summary & preview image -->
                                <div class="ql-viewer-details">
                                    <div class="ql-viewer-banner-box">
                                        <img src="assets/images/commerce_ppt_showcase.png" id="ql-folder-preview-img" alt="Folder Showcase" class="ql-viewer-banner">
                                    </div>
                                    <h3 class="ql-viewer-title" id="ql-folder-title">PowerPoint Slides for Classroom Lectures</h3>
                                    <p class="ql-viewer-desc" id="ql-folder-desc">Beautiful, animated slide presentations mapped chapter-by-chapter to keep students glued to the screen. Easily editable in Microsoft PowerPoint.</p>
                                </div>

                                <!-- Right: Individual file list -->
                                <div class="ql-viewer-files">
                                    <h4 class="ql-files-title">Editable Source Files Included:</h4>
                                    <div class="ql-files-list-container" id="ql-files-list">
                                        <!-- Dynamic files injected by Javascript -->
                                    </div>

                                    <div class="ql-viewer-footer">
                                        <a href="https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%201:%20Commerce%20PPTs%20and%20Tests." target="_blank" class="ql-folder-cta-btn" id="ql-folder-cta">
                                            <i class="fa-brands fa-whatsapp"></i> Get Folder 1 Samples (WhatsApp)
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Dedicated video section removed and integrated into FAQ section for portrait format reel support -->

        <!-- ==========================================
           WHITE-LABELED ONLINE TEST SERIES SECTION (Indigo/Blue Gradient)
           ========================================== -->
        <section class="ql-quiz-sec">
            <div class="ql-container">
                <div class="ql-quiz-row">
                    <!-- Left: Educational Content -->
                    <div class="ql-quiz-info-content ql-animate">
                        <div class="ql-hero-tag quiz-badge">
                            <span class="ql-pulse-dot bg-green"></span>
                            Online Testing Solution Included
                        </div>
                        <h2 class="ql-quiz-section-title">
                            White-Labeled Online Test Series Platform
                        </h2>
                        <p class="ql-quiz-section-lead">
                            Provide your students with a digital evaluation portal customized under your own institute logo and brand name. We provide full MCQ databases and chapter-wise question banks ready to deploy.
                        </p>
                        
                        <div class="ql-quiz-feature-list">
                            <div class="ql-quiz-feat-item">
                                <div class="ql-quiz-feat-icon">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>
                                <div class="ql-quiz-feat-text">
                                    <h4>Completely Mobile Responsive</h4>
                                    <p>Students can practice daily tests and board exam patterns on any mobile browser or tablet screen.</p>
                                </div>
                            </div>
                            <div class="ql-quiz-feat-item">
                                <div class="ql-quiz-feat-icon">
                                    <i class="fa-solid fa-square-poll-vertical"></i>
                                </div>
                                <div class="ql-quiz-feat-text">
                                    <h4>Instant Evaluation Reports</h4>
                                    <p>Grades are compiled automatically as soon as students hit submit, saving you manual grading hours.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Mobile Device Frame showing active quiz -->
                    <div class="ql-quiz-visual-frame ql-animate ql-delay-1">
                        <div class="ql-mobile-device-wrapper">
                            <div class="ql-mobile-notch"></div>
                            <div class="ql-mobile-screen">
                                <div class="ql-mobile-quiz-header">
                                    <span class="ql-mobile-header-logo" id="ql-quiz-brand-title">YOUR COACHING PORTAL</span>
                                    <span class="ql-mobile-timer"><i class="fa-regular fa-clock"></i> 29:45 Min</span>
                                </div>

                                <div class="ql-mobile-quiz-body">
                                    <div class="ql-quiz-meta-row">
                                        <span>Practice Test 1: Accountancy basics</span>
                                        <span>Q. 3/10</span>
                                    </div>

                                    <h4 class="ql-quiz-question-text">
                                        Goodwill of a firm is valued at 3 years purchase of average profits. Average profit of the last 3 years is ₹20,000. What is the value of Goodwill?
                                    </h4>

                                    <div class="ql-quiz-options-group">
                                        <button class="ql-quiz-option" data-opt="A" onclick="answerQuiz('A', false)">
                                            <span class="ql-quiz-letter">A</span>
                                            <span class="ql-quiz-opt-text">₹20,000</span>
                                        </button>
                                        <button class="ql-quiz-option" data-opt="B" onclick="answerQuiz('B', true)">
                                            <span class="ql-quiz-letter">B</span>
                                            <span class="ql-quiz-opt-text">₹60,000</span>
                                        </button>
                                        <button class="ql-quiz-option" data-opt="C" onclick="answerQuiz('C', false)">
                                            <span class="ql-quiz-letter">C</span>
                                            <span class="ql-quiz-opt-text">₹40,000</span>
                                        </button>
                                        <button class="ql-quiz-option" data-opt="D" onclick="answerQuiz('D', false)">
                                            <span class="ql-quiz-letter">D</span>
                                            <span class="ql-quiz-opt-text">₹30,000</span>
                                        </button>
                                    </div>

                                    <div class="ql-quiz-feedback-box" id="ql-quiz-status">
                                        Select an option to test active student grading interface.
                                    </div>

                                    <button class="ql-quiz-reset-btn" id="ql-quiz-reset-btn" onclick="resetQuiz()">
                                        <i class="fa-solid fa-arrows-rotate"></i> Reset Question
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           BENTO GRID FEATURES & VALUE SAVINGS (Premium Light Slate)
           ========================================== -->
        <section class="ql-bento-sec">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">Productivity and Value</span>
                    <h2 class="ql-block-title dark-text">Built Specially for Smart Educators</h2>
                    <p class="ql-block-lead dark-text">Why waste hundreds of hours typing? We have built a framework that sets you up for class in under two minutes.</p>
                </div>

                <div class="ql-bento-grid">
                    <!-- Bento Card 1: 100% Editable MS Word & PPT -->
                    <div class="ql-bento-card ql-bento-card-large ql-animate">
                        <div class="ql-bento-card-inner">
                            <div class="ql-bento-icon-circle bg-purple">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <h3>100% Editable Booklet Source Files</h3>
                            <p>Unlike restrictive PDF files, you receive complete access to raw MS Word (.docx) and PowerPoint (.pptx) templates. Add your custom logo, contact number, physical address, and syllabus updates. No lock-ins, no copyrights.</p>
                            
                            <div class="ql-bento-graphic">
                                <div class="ql-mock-editor-ui" style="font-family: inherit;">
                                    <div class="ql-editor-tab" style="font-family: inherit; color: #a78bfa; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 8px; margin-bottom: 12px; font-weight: 800; font-size: 0.8rem; letter-spacing: 0.5px; text-transform: uppercase; display: flex; align-items: center; gap: 8px;"><i class="fa-solid fa-file-word" style="color: #38bdf8;"></i> MS Word &amp; PPT Header Branding</div>
                                    <div class="ql-editor-line" style="font-family: inherit; margin-bottom: 10px; display: flex; align-items: center; gap: 12px; font-size: 0.85rem;">
                                        <span style="color: #94a3b8; font-weight: 700; width: 110px; flex-shrink: 0; text-align: right;">Coaching Name:</span>
                                        <span style="background: rgba(255,255,255,0.06); padding: 6px 12px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.12); color: #ffffff; font-weight: 700; flex-grow: 1;">APEX COMMERCE COACHING CENTER</span>
                                    </div>
                                    <div class="ql-editor-line" style="font-family: inherit; margin-bottom: 10px; display: flex; align-items: center; gap: 12px; font-size: 0.85rem;">
                                        <span style="color: #94a3b8; font-weight: 700; width: 110px; flex-shrink: 0; text-align: right;">Header Layout:</span>
                                        <span style="color: #cbd5e1; font-weight: 600;"><i class="fa-solid fa-image" style="color: #a78bfa; margin-right: 4px;"></i> [Your Logo Left]  |  <i class="fa-solid fa-phone" style="color: #a78bfa; margin-right: 4px;"></i> [Your Contact Right]</span>
                                    </div>
                                    <div class="ql-editor-line" style="font-family: inherit; margin-bottom: 2px; display: flex; align-items: center; gap: 12px; font-size: 0.85rem;">
                                        <span style="color: #94a3b8; font-weight: 700; width: 110px; flex-shrink: 0; text-align: right;">Ready Files:</span>
                                        <span style="color: #34d399; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;"><i class="fa-solid fa-circle-check"></i> Editable Word Booklet (.docx) &amp; Slides (.pptx) Generated</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bento Card 2: Interactive Slider Calculator -->
                    <div class="ql-bento-card ql-bento-card-calculator ql-animate ql-delay-1">
                        <div class="ql-bento-card-inner">
                            <div class="ql-bento-icon-circle bg-green">
                                <i class="fa-solid fa-calculator"></i>
                            </div>
                            <h3>Time &amp; Budget Savings Calculator</h3>
                            <p>Adjust the slider below to select how many class levels you teach and see how much time and money you save with Quicklet:</p>
                            
                            <div class="ql-interactive-slider-box">
                                <div class="ql-slider-header">
                                    <span>Subjects You Prepare:</span>
                                    <span class="ql-slider-val" id="ql-slider-val-display">3 Subjects</span>
                                </div>
                                <input type="range" id="ql-calculator-slider" min="1" max="6" value="3" oninput="calculateSavings(this.value)">
                                
                                <div class="ql-savings-stats-row">
                                    <div class="ql-saving-stat">
                                        <div class="ql-saving-num text-purple" id="ql-save-time-display">15 Hours</div>
                                        <div class="ql-saving-label">Saved Per Week</div>
                                    </div>
                                    <div class="ql-saving-stat">
                                        <div class="ql-saving-num text-green" id="ql-save-money-display">&#8377;12,000</div>
                                        <div class="ql-saving-label">Developer Cost Saved/mo</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bento Card 3: Board alignment -->
                    <div class="ql-bento-card ql-animate">
                        <div class="ql-bento-card-inner">
                            <div class="ql-bento-icon-circle bg-orange">
                                <i class="fa-solid fa-graduation-cap"></i>
                            </div>
                            <h3>CBSE &amp; State Boards</h3>
                            <p>Mapped in accordance with the latest board patterns, featuring NCERT exercises, practical problems, case studies, and HOTS questions.</p>
                        </div>
                    </div>

                    <!-- Bento Card 4: Instant Deliverable -->
                    <div class="ql-bento-card ql-animate ql-delay-1">
                        <div class="ql-bento-card-inner">
                            <div class="ql-bento-icon-circle bg-pink">
                                <i class="fa-solid fa-bolt"></i>
                            </div>
                            <h3>Instant Digital Link</h3>
                            <p>Receive immediate download access to secure Google Drive directories right after order verification. Lifetime access.</p>
                        </div>
                    </div>

                    <!-- Bento Card 5: Full Year Support & Updates -->
                    <div class="ql-bento-card ql-animate ql-delay-2">
                        <div class="ql-bento-card-inner">
                            <div class="ql-bento-icon-circle bg-blue-c">
                                <i class="fa-solid fa-headset"></i>
                            </div>
                            <h3>Full Year Support &amp; Updates</h3>
                            <p>Get instant updates on syllabus adjustments and chapter files throughout the academic session. Dedicated support team.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           BEFORE / AFTER TABBED COMPARISON (Clean White)
           ========================================== -->
        <section class="ql-comparison-sec">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">Work Smart</span>
                    <h2 class="ql-block-title dark-text">The Prep Grind vs. The Quicklet Way</h2>
                    <p class="ql-block-lead dark-text">Stop wasting valuable coaching hours typing question tables and formatting economic curves manually.</p>
                </div>

                <div class="ql-comparison-tabs-wrapper ql-animate ql-delay-1">
                    <button class="ql-comp-tab-btn active" onclick="toggleComparisonView('traditional', this)">
                        The Old Prep Grind
                    </button>
                    <button class="ql-comp-tab-btn" onclick="toggleComparisonView('quicklet', this)">
                        The Quicklet Way
                    </button>
                </div>

                <!-- Comparison Cards body -->
                <div class="ql-comparison-body ql-animate ql-delay-2">
                    <!-- Traditional Panel -->
                    <div class="ql-comparison-panel" id="ql-comp-traditional">
                        <div class="ql-comp-row">
                            <div class="ql-comp-stat-badge bg-red">
                                <div class="ql-stat-icon-circle"><i class="fa-solid fa-hourglass-half"></i></div>
                                <div class="ql-stat-meta">
                                    <span class="ql-stat-label">Daily Time Cost</span>
                                    <span class="ql-stat-val">3+ Hours Prep Daily</span>
                                </div>
                            </div>
                            <div class="ql-comp-details-list">
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-exclamation text-red"></i> Expensive Content Developers</h4>
                                    <p>Hiring content writers can cost upwards of &#8377;20,000 per month, with high rates of delay and typographical errors.</p>
                                </div>
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-exclamation text-red"></i> Locked PDF Booklets</h4>
                                    <p>Struggling with scanning physical textbooks or using watermarked files that cannot be edited to fit your institute's style.</p>
                                </div>
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-exclamation text-red"></i> Cluttered Layouts</h4>
                                    <p>Wasting formatting hours resolving misaligned tables, broken fonts, and messy accounting grids in Word.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quicklet Panel -->
                    <div class="ql-comparison-panel ql-hidden" id="ql-comp-quicklet">
                        <div class="ql-comp-row">
                            <div class="ql-comp-stat-badge bg-green">
                                <div class="ql-stat-icon-circle"><i class="fa-solid fa-bolt"></i></div>
                                <div class="ql-stat-meta">
                                    <span class="ql-stat-label">Efficiency Gain</span>
                                    <span class="ql-stat-val">Instant Readiness</span>
                                </div>
                            </div>
                            <div class="ql-comp-details-list">
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-check text-green"></i> Zero Salary Overhead</h4>
                                    <p>A single, highly affordable one-time license equips you for the entire academic term without developer fees.</p>
                                </div>
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-check text-green"></i> Complete Brand Ownership</h4>
                                    <p>Insert your coaching headers, customize the cover page, change the theme colors, and claim copyright output.</p>
                                </div>
                                <div class="ql-comp-detail-item">
                                    <h4><i class="fa-solid fa-circle-check text-green"></i> Mapped Animations</h4>
                                    <p>Visual economic curves, ledger flowcharts, and corporate studies animation slides ready for interactive panels.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           FREQUENTLY ASKED QUESTIONS (FAQ) (Clean Slate 50)
           ========================================== -->
        <section class="ql-faq">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">FAQ</span>
                    <h2 class="ql-block-title">Common Questions Answered</h2>
                    <p class="ql-block-lead">Everything you need to know about the Commerce Teacher Toolkit.</p>
                </div>

                <div class="ql-faq-grid">
                    <!-- Left Column: FAQ Accordion -->
                    <div class="ql-faq-list ql-animate ql-delay-1">
                        <div class="ql-faq-item">
                            <div class="ql-faq-question" onclick="toggleFaq(this)">
                                <span>Which subjects are included in the Commerce Toolkit?</span>
                                <span class="ql-faq-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                            <div class="ql-faq-answer">
                                <p>The toolkit fully covers core Commerce subjects including <strong>Accountancy, Business Studies, and Economics</strong> for Classes 11 &amp; 12. Both theoretical concepts and practical accounting ledger sums are thoroughly solved.</p>
                            </div>
                        </div>

                        <div class="ql-faq-item">
                            <div class="ql-faq-question" onclick="toggleFaq(this)">
                                <span>Are the Word and PowerPoint files fully editable?</span>
                                <span class="ql-faq-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                            <div class="ql-faq-answer">
                                <p>Yes. Upon purchasing, you receive full access to standard editable <strong>.docx (MS Word)</strong> and <strong>.pptx (MS PowerPoint)</strong> files. You can change text, modify equations, insert diagrams, and easily adjust the headers and footers to match your requirements.</p>
                            </div>
                        </div>

                        <div class="ql-faq-item">
                            <div class="ql-faq-question" onclick="toggleFaq(this)">
                                <span>How do I put my own coaching or school logo on the booklets?</span>
                                <span class="ql-faq-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                            <div class="ql-faq-answer">
                                <p>Since we provide standard MS Word files, you can double-click on the header section of any document and insert your logo image. You can also edit the front cover page layout completely with your school name, contact number, and address.</p>
                            </div>
                        </div>

                        <div class="ql-faq-item">
                            <div class="ql-faq-question" onclick="toggleFaq(this)">
                                <span>How does the file delivery work?</span>
                                <span class="ql-faq-arrow"><i class="fa-solid fa-chevron-down"></i></span>
                            </div>
                            <div class="ql-faq-answer">
                                <p>Once your payment is verified by our team, we will send an instant high-speed download link to your Email and WhatsApp, giving you lifetime access to download all folders.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Reel Portrait Video -->
                    <div class="ql-faq-video-wrapper ql-animate ql-delay-2">
                        <div class="ql-reel-frame">
                            <div class="ql-reel-notch"></div>
                            <video class="ql-reel-player" src="assets/videos/commerce.mp4" controls preload="metadata" playsinline loop></video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           INTERACTIVE PRICING CALCULATOR CONFIGURATOR (Deep Dark)
           ========================================== -->
        <section class="ql-pricing-sec">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">Pricing Plans</span>
                    <h2 class="ql-block-title">Configure Your Custom Toolkit Pack</h2>
                    <p class="ql-block-lead">Select the classes and subjects you teach. Our smart estimator will automatically compile the bundle stats and discount your bundle.</p>
                </div>

                <div class="ql-configurator-box ql-animate ql-delay-1">
                    <div class="ql-config-grid">
                        <!-- Configuration options -->
                        <div class="ql-config-options">
                            <h3 class="ql-config-subtitle"><i class="fa-solid fa-list-check"></i> 1. Select Target Classes:</h3>
                            <div class="ql-checkbox-group">
                                <label class="ql-checkbox-card">
                                    <input type="checkbox" id="class11-check" checked onchange="updateEstimator()">
                                    <span class="ql-chk-box"></span>
                                    <span class="ql-chk-label">Class 11 (Commerce)</span>
                                </label>
                                <label class="ql-checkbox-card">
                                    <input type="checkbox" id="class12-check" checked onchange="updateEstimator()">
                                    <span class="ql-chk-box"></span>
                                    <span class="ql-chk-label">Class 12 (Commerce)</span>
                                </label>
                            </div>

                            <h3 class="ql-config-subtitle" style="margin-top: 30px;"><i class="fa-solid fa-book-open"></i> 2. Select Subjects:</h3>
                            <div class="ql-checkbox-group">
                                <label class="ql-checkbox-card">
                                    <input type="checkbox" id="sub-accountancy" checked onchange="updateEstimator()">
                                    <span class="ql-chk-box"></span>
                                    <span class="ql-chk-label">Accountancy</span>
                                </label>
                                <label class="ql-checkbox-card">
                                    <input type="checkbox" id="sub-economics" checked onchange="updateEstimator()">
                                    <span class="ql-chk-box"></span>
                                    <span class="ql-chk-label">Economics</span>
                                </label>
                                <label class="ql-checkbox-card">
                                    <input type="checkbox" id="sub-business" checked onchange="updateEstimator()">
                                    <span class="ql-chk-box"></span>
                                    <span class="ql-chk-label">Business Studies (BST)</span>
                                </label>
                            </div>
                        </div>

                        <!-- Live Summary Card -->
                        <div class="ql-config-summary">
                            <h3 class="ql-summary-title">Compiled Bundle Summary:</h3>
                            
                            <div class="ql-summary-stats-list">
                                <div class="ql-sum-stat">
                                    <span>Total Source Files:</span>
                                    <strong id="sum-files-display">120+ PPT &amp; Word Files</strong>
                                </div>
                                <div class="ql-sum-stat">
                                    <span>MCQ &amp; DPP Pools:</span>
                                    <strong id="sum-mcq-display">3000+ Questions</strong>
                                </div>
                                <div class="ql-sum-stat">
                                    <span>Hindi &amp; English Media:</span>
                                    <strong>Both Included</strong>
                                </div>
                            </div>

                            <!-- Price badges -->
                            <div class="ql-price-tag-wrap">
                                <div class="ql-old-price" id="ql-price-old">&#8377;9,999</div>
                                <div class="ql-new-price" id="ql-price-new">&#8377;3,999</div>
                                <div class="ql-save-badge">Save 60% Today</div>
                            </div>

                            <div class="ql-summary-actions">
                                <a href="#" id="ql-pricing-whatsapp-btn" target="_blank" class="ql-pricing-cta">
                                    <i class="fa-brands fa-whatsapp"></i> Buy Selected Bundle on WhatsApp
                                </a>
                                <p class="ql-summary-subtext">Clicking will build a customized text order based on your choices.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           TESTIMONIALS MARQUEE SECTION (Google Review Style)
           ========================================== -->
        <section class="ql-testimonials-sec">
            <div class="ql-container">
                <div class="ql-block-header ql-animate">
                    <span class="ql-block-badge">Real Educators. Real Impact.</span>
                    <h2 class="ql-block-title dark-text">Loved by Commerce Teachers Across India</h2>
                    <p class="ql-block-lead dark-text">Join 1,400+ coaching institutes who've upgraded their teaching game with Quicklet.</p>
                </div>
            </div>

            <!-- Marquee Row 1: Left to Right -->
            <div class="ql-marquee-wrapper">
                <div class="ql-marquee ql-marquee-ltr">
                    <div class="ql-marquee-track">
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">RK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Rajesh Kumar</span>
                                    <span class="ql-reviewer-title">Commerce Educator, Delhi</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The editable PPT slides are absolutely stunning. My students are hooked from day one. Saved me weeks of prep work!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #f97316, #f59e0b);">PS</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Priya Sharma</span>
                                    <span class="ql-reviewer-title">Accountancy Teacher, Jaipur</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Best investment for any commerce teacher! The booklets are professional, branded, and ready to distribute in minutes."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #10b981, #06b6d4);">AM</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Anand Mehta</span>
                                    <span class="ql-reviewer-title">Coaching Director, Mumbai</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The online test series integration is a game changer. Students love the digital portal under our coaching brand!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">SV</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Sunita Verma</span>
                                    <span class="ql-reviewer-title">BST Teacher, Lucknow</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"MCQ question banks are comprehensive and exactly CBSE pattern. I stopped hiring content writers completely. So worth it!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #ef4444, #f97316);">MK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Mohan Krishnan</span>
                                    <span class="ql-reviewer-title">Principal, Chennai Institute</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Our institute's brand has never looked more professional. The Word templates with our logo look world-class. Highly recommended!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #0ea5e9, #6366f1);">DT</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Deepika Tripathi</span>
                                    <span class="ql-reviewer-title">Economics Tutor, Bhopal</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Economic curves, flowcharts and animated slides — everything I needed is already built. Just add my name and done!"</p>
                        </div>
                        <!-- Duplicate for seamless loop -->
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #8b5cf6, #ec4899);">RK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Rajesh Kumar</span>
                                    <span class="ql-reviewer-title">Commerce Educator, Delhi</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The editable PPT slides are absolutely stunning. My students are hooked from day one. Saved me weeks of prep work!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #f97316, #f59e0b);">PS</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Priya Sharma</span>
                                    <span class="ql-reviewer-title">Accountancy Teacher, Jaipur</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Best investment for any commerce teacher! The booklets are professional, branded, and ready to distribute in minutes."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #10b981, #06b6d4);">AM</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Anand Mehta</span>
                                    <span class="ql-reviewer-title">Coaching Director, Mumbai</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The online test series integration is a game changer. Students love the digital portal under our coaching brand!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">SV</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Sunita Verma</span>
                                    <span class="ql-reviewer-title">BST Teacher, Lucknow</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"MCQ question banks are comprehensive and exactly CBSE pattern. I stopped hiring content writers completely. So worth it!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #ef4444, #f97316);">MK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Mohan Krishnan</span>
                                    <span class="ql-reviewer-title">Principal, Chennai Institute</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Our institute's brand has never looked more professional. The Word templates with our logo look world-class. Highly recommended!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #0ea5e9, #6366f1);">DT</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Deepika Tripathi</span>
                                    <span class="ql-reviewer-title">Economics Tutor, Bhopal</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Economic curves, flowcharts and animated slides — everything I needed is already built. Just add my name and done!"</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Marquee Row 2: Right to Left -->
            <div class="ql-marquee-wrapper">
                <div class="ql-marquee ql-marquee-rtl">
                    <div class="ql-marquee-track">
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #14b8a6, #06b6d4);">VR</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Vijay Rao</span>
                                    <span class="ql-reviewer-title">Commerce HOD, Pune</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Implemented Quicklet for our entire commerce department. The consistency across all materials is impressive. Students love it!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">NP</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Neha Patel</span>
                                    <span class="ql-reviewer-title">Freelance Educator, Ahmedabad</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"As a solo tutor, I couldn't afford a content team. Quicklet gave me everything at a fraction of the cost. Absolute lifesaver."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #7c3aed, #c026d3);">SK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Suresh Khanna</span>
                                    <span class="ql-reviewer-title">Senior Lecturer, Hyderabad</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Delivery was instant and support was amazing. The Hindi medium content especially is a rare find in this quality. 10/10!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #0284c7, #0ea5e9);">KJ</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Kamla Joshi</span>
                                    <span class="ql-reviewer-title">Accountancy Teacher, Kolkata</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Class 12 accountancy content is thorough and beautifully formatted. Students scored 95%+ after using these materials consistently."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #65a30d, #16a34a);">RS</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Ramesh Singh</span>
                                    <span class="ql-reviewer-title">School Owner, Nagpur</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Replaced our expensive content developer subscription. Quicklet is better, faster, and fully editable. Won't go back!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #be123c, #f43f5e);">AG</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Archana Gupta</span>
                                    <span class="ql-reviewer-title">Economics Tutor, Patna</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The animated economics diagrams are brilliant! My students finally understand demand-supply curves visually. Revolutionary!"</p>
                        </div>
                        <!-- Duplicate for seamless loop -->
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #14b8a6, #06b6d4);">VR</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Vijay Rao</span>
                                    <span class="ql-reviewer-title">Commerce HOD, Pune</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Implemented Quicklet for our entire commerce department. The consistency across all materials is impressive. Students love it!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">NP</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Neha Patel</span>
                                    <span class="ql-reviewer-title">Freelance Educator, Ahmedabad</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"As a solo tutor, I couldn't afford a content team. Quicklet gave me everything at a fraction of the cost. Absolute lifesaver."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #7c3aed, #c026d3);">SK</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Suresh Khanna</span>
                                    <span class="ql-reviewer-title">Senior Lecturer, Hyderabad</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Delivery was instant and support was amazing. The Hindi medium content especially is a rare find in this quality. 10/10!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #0284c7, #0ea5e9);">KJ</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Kamla Joshi</span>
                                    <span class="ql-reviewer-title">Accountancy Teacher, Kolkata</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Class 12 accountancy content is thorough and beautifully formatted. Students scored 95%+ after using these materials consistently."</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #65a30d, #16a34a);">RS</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Ramesh Singh</span>
                                    <span class="ql-reviewer-title">School Owner, Nagpur</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"Replaced our expensive content developer subscription. Quicklet is better, faster, and fully editable. Won't go back!"</p>
                        </div>
                        <div class="ql-review-card">
                            <div class="ql-review-header">
                                <div class="ql-review-avatar" style="background: linear-gradient(135deg, #be123c, #f43f5e);">AG</div>
                                <div class="ql-review-info">
                                    <span class="ql-reviewer-name">Archana Gupta</span>
                                    <span class="ql-reviewer-title">Economics Tutor, Patna</span>
                                </div>
                                <div class="ql-google-badge"><i class="fa-brands fa-google"></i></div>
                            </div>
                            <div class="ql-review-stars">★★★★★</div>
                            <p class="ql-review-text">"The animated economics diagrams are brilliant! My students finally understand demand-supply curves visually. Revolutionary!"</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ==========================================
           HIGH CONVERTING CALL TO ACTION
           ========================================== -->
        <section class="ql-cta-banner">
            <div class="ql-container">
                <div class="ql-cta-box ql-animate">
                    <div class="ql-cta-glow"></div>
                    <h2 class="ql-cta-title">Upgrade Your Commerce Teaching Brand Today!</h2>
                    <p class="ql-cta-desc">
                        Get instant access to Study Notes, slides, MCQs, and concept videos. Test drive our material by reviewing the Google Drive sample folders.
                    </p>

                    <!-- Safe sample disclaimer bar -->
                    <div class="ql-alert-box">
                        <span class="ql-alert-icon"><i class="fa-solid fa-circle-info"></i></span>
                        <p class="ql-alert-text">
                            <strong>Note:</strong> Google Drive preview folders are view-only. To unlock the fully editable Microsoft Word &amp; PowerPoint versions, please contact us directly.
                        </p>
                    </div>

                    <div class="ql-cta-buttons">
                        <a href="https://drive.google.com/drive/folders/18dd63Q7NxPZh9wV0JvsRSxcBvnI3K76a?usp=sharing" target="_blank" class="ql-main-btn ql-btn-large">
                            <i class="fa-solid fa-folder-open"></i> Browse Sample Drive Folders
                        </a>
                        <a href="https://wa.me/9163681973?text=Hi%20Quicklet%20Education,%20I%20want%20to%20access%20the%20Commerce%20Teacher%20Toolkit%20and%20purchase%20the%20editable%20files." target="_blank" class="ql-whatsapp-btn ql-btn-large">
                            <i class="fa-brands fa-whatsapp"></i> Get Editable Word/PPT Files
                        </a>
                    </div>

                    <div class="ql-cta-direct">
                        <span>Or Speak Directly to Our Support:</span>
                        <a href="tel:9163681973" class="ql-cta-phone"><i class="fa-solid fa-phone-volume"></i> +91 91636 81973</a>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- === WORDPRESS COPY END === -->

    <!-- ==========================================
       SITE FOOTER (Quicklet Theme Footer)
       ========================================== -->
    <footer class="site-footer">
        <div class="footer-top">
            <div class="footer-container">
                <div class="footer-row">
                    
                    <div class="footer-col footer-col-1">
                        <img src="assets/images/logo/quicklet-logo.png" alt="Quicklet Logo" class="footer-logo">
                        <p class="footer-desc">Quicklet Education provides customizable, smart booklets and digital learning tools, offering educators worldwide fully editable resources like study materials, mind maps, and question banks.</p>
                    </div>
                    
                    <div class="footer-col footer-col-2">
                        <div class="footer-heading-box footer-heading-red">
                            <h3>Our Editable Content</h3>
                        </div>
                        <ul class="footer-links">
                            <li><a href="#">ALL IN ONE COLOUR SMART BOOKLETS</a></li>
                            <li><a href="#">NEET COLOUR SMART BOOKLETS</a></li>
                            <li><a href="#">QUESTION BANKS</a></li>
                            <li><a href="#">FOUNDATION CONTENT</a></li>
                            <li><a href="#">DIGITAL PPT SLIDES</a></li>
                            <li><a href="#">ANIMATION VIDEOS</a></li>
                        </ul>
                    </div>
                    
                    <div class="footer-col footer-col-3">
                        <div class="footer-heading-box footer-heading-blue">
                            <h3>Contact Us</h3>
                        </div>
                        <ul class="footer-contact-list">
                            <li>
                                <i class="fas fa-phone-alt footer-icon"></i>
                                <span>+91-91636-81973</span>
                            </li>
                            <li>
                                <i class="fas fa-envelope-open-text footer-icon"></i>
                                <span>quicklet.co.in@gmail.com</span>
                            </li>
                        </ul>
                        
                        <div class="footer-social-wrap">
                            <h4 class="footer-social-heading">Follow us on social media</h4>
                            <div class="footer-social-icons">
                                <a href="#" aria-label="Facebook" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" aria-label="Instagram" class="social-icon"><i class="fab fa-instagram"></i></a>
                                <a href="#" aria-label="YouTube" class="social-icon"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-container">
                <div class="footer-bottom-flex">
                    <ul class="footer-bottom-links">
                        <li><a href="#">Contact Us</a></li>
                        <li><a href="#">Term Conditions</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                    <div class="footer-copyright">
                        &copy; 2025 Quicklet Education Pvt. Ltd.. All Right Reserved.
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==========================================
       SCOPED INLINE STYLING SYSTEM FOR LANDING PAGE CONTAINER
       ========================================== -->
    <style>
    body {
        overflow-x: hidden;
    }

    #quicklet-commerce-lp {
        --bg-main: #ffffff;
        --bg-dark-mesh: #11073a;
        --bg-dark-accent: #190e4f;
        --color-primary: #8b5cf6; 
        --color-primary-hover: #7c3aed;
        --color-secondary: #00d27a; 
        --color-secondary-hover: #00b86b;
        --color-text-dark: #1e293b;
        --color-text-muted: #64748b;
        --color-text-muted-dark: #cbd5e1;
        --color-warning: #f59e0b;
        --color-pink: #ec4899;
        --color-orange: #f97316;

        font-family: 'Montserrat', sans-serif;
        background-color: var(--bg-main);
        color: var(--color-text-dark);
        padding: 0;
        margin: 0;
        line-height: 1.6;
        overflow: visible;
        position: relative;
        box-sizing: border-box;
    }

    #quicklet-commerce-lp * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    #quicklet-commerce-lp .ql-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
        position: relative;
        z-index: 5;
    }

    #quicklet-commerce-lp h1, 
    #quicklet-commerce-lp h2, 
    #quicklet-commerce-lp h3, 
    #quicklet-commerce-lp h4 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        letter-spacing: -0.5px;
    }

    #quicklet-commerce-lp h1 { color: #ffffff; }
    #quicklet-commerce-lp h2 { color: #ffffff; }
    #quicklet-commerce-lp h2.dark-text { color: #11073a; }

    #quicklet-commerce-lp .ql-gradient-text {
        background: linear-gradient(135deg, #00d27a 0%, #a78bfa 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    #quicklet-commerce-lp .ql-glow-spot-1 {
        position: absolute;
        top: -150px;
        left: -150px;
        width: 600px;
        height: 600px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(139, 92, 246, 0.12) 0%, rgba(13, 7, 43, 0) 70%);
        filter: blur(100px);
        z-index: 1;
        pointer-events: none;
    }

    #quicklet-commerce-lp .ql-glow-spot-2 {
        position: absolute;
        top: 30%;
        right: -100px;
        width: 500px;
        height: 500px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(236, 72, 153, 0.06) 0%, rgba(13, 7, 43, 0) 70%);
        filter: blur(100px);
        z-index: 1;
        pointer-events: none;
    }

    /* ── Entrance Animations ── */
    #quicklet-commerce-lp .ql-animate {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.8s cubic-bezier(0.22, 1, 0.36, 1), transform 0.8s cubic-bezier(0.22, 1, 0.36, 1);
    }

    #quicklet-commerce-lp .ql-animate.ql-visible {
        opacity: 1;
        transform: translateY(0);
    }

    #quicklet-commerce-lp .ql-delay-1 { transition-delay: 0.15s; }
    #quicklet-commerce-lp .ql-delay-2 { transition-delay: 0.3s; }
    #quicklet-commerce-lp .ql-delay-3 { transition-delay: 0.45s; }

    /* ---------------------------------
       HERO SECTION (Dark Mode - Home Page styling replicated)
       --------------------------------- */
    #quicklet-commerce-lp .ql-hero {
        background-color: var(--bg-dark-mesh);
        background-image: url('assets/images/hero/hero-bg.png');
        background-repeat: repeat;
        color: #ffffff;
        padding: 90px 0 180px 0; /* Clear waves bottom divider */
        position: relative;
        overflow: hidden;
    }

    #quicklet-commerce-lp .ql-hero-row {
        display: flex;
        align-items: center;
        gap: 50px;
    }

    #quicklet-commerce-lp .ql-hero-content {
        flex: 1 1 50%;
    }

    #quicklet-commerce-lp .ql-hero-visual {
        flex: 1 1 50%;
        display: flex;
        justify-content: center;
        position: relative;
    }

    #quicklet-commerce-lp .ql-hero-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(0, 210, 122, 0.15);
        border: 1px solid rgba(0, 210, 122, 0.3);
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: #00d27a;
        margin-bottom: 16px;
        text-transform: uppercase;
        white-space: nowrap;
    }

    #quicklet-commerce-lp .ql-pulse-dot {
        width: 6px;
        height: 6px;
        background-color: #00d27a;
        border-radius: 50%;
    }

    #quicklet-commerce-lp .ql-hero-sub-p {
        font-size: 0.95rem;
        font-weight: 600;
        letter-spacing: 1.5px;
        color: #a78bfa;
        margin-bottom: 8px;
    }

    #quicklet-commerce-lp .ql-hero-title {
        font-size: 2.8rem;
        line-height: 1.15;
        font-weight: 900;
        margin-bottom: 20px;
        color: #ffffff;
    }

    #quicklet-commerce-lp .ql-hero-lead {
        font-size: 1.05rem;
        color: #cbd5e1;
        margin-bottom: 30px;
        line-height: 1.6;
    }

    #quicklet-commerce-lp .ql-hero-checks {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 35px;
    }

    #quicklet-commerce-lp .ql-check-item {
        font-size: 0.85rem;
        font-weight: 500;
        color: #cbd5e1;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    #quicklet-commerce-lp .ql-check-item i {
        color: #00d27a;
    }

    #quicklet-commerce-lp .ql-main-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--color-orange);
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(249, 115, 22, 0.35);
    }

    #quicklet-commerce-lp .ql-main-btn:hover {
        background-color: #ea580c;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(249, 115, 22, 0.5);
        color: #ffffff;
    }

    #quicklet-commerce-lp .ql-outline-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 14px rgba(0, 210, 122, 0.35);
    }

    #quicklet-commerce-lp .ql-outline-btn:hover {
        background-color: var(--color-secondary-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 210, 122, 0.5);
        color: #ffffff;
    }

    #quicklet-commerce-lp .ql-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 35px;
    }

    #quicklet-commerce-lp .ql-logo-customizer-bar {
        display: flex;
        align-items: center;
        background: rgba(255, 255, 255, 0.03);
        border: 1px solid rgba(255, 255, 255, 0.08);
        border-radius: 8px;
        padding: 8px 16px;
        max-width: 500px;
        gap: 12px;
    }

    #quicklet-commerce-lp .ql-customizer-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--color-warning);
        text-transform: uppercase;
        white-space: nowrap;
    }

    #quicklet-commerce-lp .ql-logo-customizer-bar input {
        flex-grow: 1;
        background: rgba(0,0,0,0.3);
        border: 1px solid rgba(255,255,255,0.15);
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.85rem;
        outline: none;
        transition: border 0.3s;
    }

    #quicklet-commerce-lp .ql-logo-customizer-bar input:focus {
        border-color: var(--color-primary);
    }

    #quicklet-commerce-lp .ql-mockup-wrapper {
        position: relative;
        width: 100%;
        max-width: 480px;
    }

    #quicklet-commerce-lp .ql-floating-badge {
        position: absolute;
        top: -15px;
        right: -15px;
        background: linear-gradient(135deg, var(--color-pink) 0%, var(--color-orange) 100%);
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: #ffffff;
        font-family: 'Montserrat', sans-serif;
        box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);
        transform: rotate(12deg);
        z-index: 10;
        animation: ql-badge-bounce 4s ease-in-out infinite alternate;
    }

    @keyframes ql-badge-bounce {
        0% { transform: rotate(10deg) translateY(0); }
        100% { transform: rotate(16deg) translateY(-8px); }
    }

    #quicklet-commerce-lp .ql-float-badge-title { font-size: 0.6rem; font-weight: 800; letter-spacing: 1px; }
    #quicklet-commerce-lp .ql-float-badge-val { font-size: 1.4rem; font-weight: 900; line-height: 1; }
    #quicklet-commerce-lp .ql-float-badge-sub { font-size: 0.55rem; font-weight: 800; }

    #quicklet-commerce-lp .ql-window {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5);
        overflow: hidden;
        border: 1px solid rgba(255,255,255,0.1);
        width: 100%;
    }

    #quicklet-commerce-lp .animate-float {
        animation: ql-window-float 6s ease-in-out infinite alternate;
    }

    @keyframes ql-window-float {
        0% { transform: translateY(0); }
        100% { transform: translateY(-10px); }
    }

    #quicklet-commerce-lp .ql-window-header {
        background-color: #f1f5f9;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    #quicklet-commerce-lp .ql-window-dots { display: flex; gap: 6px; }
    #quicklet-commerce-lp .ql-window-dots span { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    #quicklet-commerce-lp .ql-window-dots span:nth-child(1) { background-color: #ef4444; }
    #quicklet-commerce-lp .ql-window-dots span:nth-child(2) { background-color: #f59e0b; }
    #quicklet-commerce-lp .ql-window-dots span:nth-child(3) { background-color: #10b981; }

    #quicklet-commerce-lp .ql-window-title {
        font-size: 0.75rem;
        color: #64748b;
        font-family: monospace;
        font-weight: 600;
    }

    #quicklet-commerce-lp .ql-window-zoom-tag {
        font-size: 0.65rem;
        font-weight: 800;
        background-color: #1e3a8a;
        color: white;
        padding: 2px 6px;
        border-radius: 4px;
    }

    #quicklet-commerce-lp .ql-window-body {
        padding: 24px;
        color: #1e293b;
        min-height: 330px;
        background-color: #ffffff;
    }

    #quicklet-commerce-lp .ql-document-branding-header {
        border-bottom: 2px solid #1e3a8a;
        padding-bottom: 8px;
        margin-bottom: 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    #quicklet-commerce-lp .ql-mockup-logo-text {
        font-size: 0.7rem;
        font-weight: 900;
        color: #1e3a8a;
        text-transform: uppercase;
        max-width: 280px;
        word-wrap: break-word;
        transition: color 0.3s;
    }

    #quicklet-commerce-lp .ql-mockup-subject-text { font-size: 0.65rem; font-weight: 700; color: #64748b; }
    #quicklet-commerce-lp .ql-mockup-chapter-title { font-size: 0.95rem; color: #1e3a8a; margin-bottom: 8px; font-weight: 800; }
    #quicklet-commerce-lp .ql-mockup-paragraph { font-size: 0.7rem; line-height: 1.5; color: #475569; margin-bottom: 16px; }

    #quicklet-commerce-lp .ql-mockup-table {
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        overflow: hidden;
        font-size: 0.65rem;
    }

    #quicklet-commerce-lp .ql-table-row { display: flex; border-bottom: 1px solid #cbd5e1; }
    #quicklet-commerce-lp .ql-table-row:last-child { border-bottom: none; }
    #quicklet-commerce-lp .ql-table-row > div { flex: 1; padding: 5px 10px; border-right: 1px solid #cbd5e1; }
    #quicklet-commerce-lp .ql-table-row > div:last-child { border-right: none; }
    #quicklet-commerce-lp .ql-table-row.ql-th { background-color: #f8fafc; font-weight: 800; color: #1e293b; }

    /* Parallax Wave elements */
    #quicklet-commerce-lp .hero-waves-container {
        position: absolute;
        bottom: -1px;
        left: 0;
        width: 100%;
        overflow: hidden;
        line-height: 0;
        z-index: 4;
    }

    #quicklet-commerce-lp .svg-waves {
        position: relative;
        width: 100%;
        height: 12vh;
        min-height: 80px;
        max-height: 150px;
    }

    #quicklet-commerce-lp .svg-waves__parallax > use {
        animation: move-forever-lp 25s cubic-bezier(.55,.5,.45,.5) infinite;
    }

    #quicklet-commerce-lp .svg-waves__parallax > use:nth-child(1) {
        animation-delay: -2s;
        animation-duration: 7s;
        fill: rgba(248, 250, 252, 0.3);
    }

    #quicklet-commerce-lp .svg-waves__parallax > use:nth-child(2) {
        animation-delay: -3s;
        animation-duration: 10s;
        fill: rgba(248, 250, 252, 0.5);
    }

    #quicklet-commerce-lp .svg-waves__parallax > use:nth-child(3) {
        animation-delay: -4s;
        animation-duration: 13s;
        fill: rgba(248, 250, 252, 0.7);
    }

    #quicklet-commerce-lp .svg-waves__parallax > use:nth-child(4) {
        animation-delay: -5s;
        animation-duration: 20s;
        fill: #f8fafc; /* Match directory explorer background color exactly */
    }

    @keyframes move-forever-lp {
        0% { transform: translate3d(-90px, 0, 0); }
        100% { transform: translate3d(85px, 0, 0); }
    }

    /* ---------------------------------
       COMMON HEADINGS
       --------------------------------- */
    #quicklet-commerce-lp .ql-block-header {
        text-align: center;
        max-width: 750px;
        margin: 0 auto 55px auto;
        position: relative;
        z-index: 5;
    }

    #quicklet-commerce-lp .ql-block-badge {
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--color-primary);
        display: block;
        margin-bottom: 12px;
    }

    #quicklet-commerce-lp .ql-block-title {
        font-size: 2.4rem;
        font-weight: 900;
        line-height: 1.25;
        margin-bottom: 16px;
    }

    #quicklet-commerce-lp .ql-block-lead {
        font-size: 1.05rem;
        color: var(--color-text-muted);
    }

    /* ---------------------------------
       FOLDER EXPLORER SECTION (Light Slate background)
       --------------------------------- */
    #quicklet-commerce-lp .ql-explorer-sec {
        background-color: #f8fafc;
        background-image: radial-gradient(#e2e8f0 1.5px, transparent 1.5px);
        background-size: 24px 24px;
        color: var(--color-text-dark);
        padding: 80px 0;
        border-bottom: 1px solid #e2e8f0;
        position: relative;
    }

    #quicklet-commerce-lp .ql-explorer-layout {
        display: flex;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 15px 35px rgba(0,0,0,0.03);
    }

    #quicklet-commerce-lp .ql-explorer-sidebar {
        flex: 0 0 320px;
        background-color: #f8fafc;
        border-right: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
    }

    #quicklet-commerce-lp .ql-sidebar-header {
        padding: 20px 24px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #0f172a;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    #quicklet-commerce-lp .ql-sidebar-links {
        display: flex;
        flex-direction: column;
        padding: 10px 0;
    }

    #quicklet-commerce-lp .ql-sidebar-tab {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 24px;
        background: none;
        border: none;
        color: #334155;
        font-family: inherit;
        font-size: 0.95rem;
        font-weight: 500;
        text-align: left;
        cursor: pointer;
        transition: all 0.25s;
        border-left: 4px solid transparent;
        width: 100%;
    }

    #quicklet-commerce-lp .ql-sidebar-tab:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    #quicklet-commerce-lp .ql-sidebar-tab.active {
        background-color: #f5f3ff;
        color: #7c3aed;
        font-weight: 600;
        border-left-color: var(--color-primary);
    }

    #quicklet-commerce-lp .ql-explorer-viewer {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        background-color: #ffffff;
        min-width: 0;
    }

    #quicklet-commerce-lp .ql-viewer-topbar {
        padding: 18px 30px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background-color: #fafbfc;
    }

    #quicklet-commerce-lp .ql-explorer-path {
        font-family: monospace;
        font-size: 0.85rem;
        color: var(--color-text-muted);
        font-weight: 600;
    }

    #quicklet-commerce-lp .ql-explorer-size-badge {
        font-size: 0.75rem;
        font-weight: 700;
        background-color: #f1f5f9;
        padding: 4px 10px;
        border-radius: 4px;
        color: var(--color-text-dark);
    }

    #quicklet-commerce-lp .ql-viewer-content { padding: 35px; flex-grow: 1; min-width: 0; }
    #quicklet-commerce-lp .ql-viewer-grid { display: grid; grid-template-columns: 1fr 1.1fr; gap: 40px; min-width: 0; }
    #quicklet-commerce-lp .ql-viewer-details { display: flex; flex-direction: column; gap: 18px; min-width: 0; }

    #quicklet-commerce-lp .ql-viewer-banner-box {
        width: 100%;
        height: 200px;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }

    #quicklet-commerce-lp .ql-viewer-banner { width: 100%; height: 100%; object-fit: cover; }
    #quicklet-commerce-lp .ql-viewer-title { font-size: 1.35rem; font-weight: 600; color: #0f172a; word-wrap: break-word; overflow-wrap: break-word; }
    #quicklet-commerce-lp .ql-viewer-desc { font-size: 0.95rem; color: var(--color-text-muted); line-height: 1.6; }
    #quicklet-commerce-lp .ql-viewer-files { display: flex; flex-direction: column; gap: 15px; min-width: 0; }
    #quicklet-commerce-lp .ql-files-title { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: var(--color-text-muted); font-weight: 700; }

    #quicklet-commerce-lp .ql-files-list-container {
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-height: 220px;
        overflow-y: auto;
        padding-right: 5px;
        min-width: 0;
    }

    #quicklet-commerce-lp .ql-files-list-container::-webkit-scrollbar { width: 5px; }
    #quicklet-commerce-lp .ql-files-list-container::-webkit-scrollbar-track { background: #f1f5f9; }
    #quicklet-commerce-lp .ql-files-list-container::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; }

    #quicklet-commerce-lp .ql-file-row-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        width: 100%;
        min-width: 0;
    }

    #quicklet-commerce-lp .ql-file-name-side {
        display: flex;
        align-items: center;
        gap: 12px;
        font-family: monospace;
        font-weight: 600;
        color: #334155;
        min-width: 0;
    }

    #quicklet-commerce-lp .ql-file-name-side span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #quicklet-commerce-lp .ql-file-name-side i { font-size: 1.1rem; }
    #quicklet-commerce-lp .ql-file-badge {
        font-size: 0.7rem;
        font-weight: 700;
        background-color: #e2e8f0;
        padding: 2px 6px;
        border-radius: 4px;
        color: #475569;
    }

    #quicklet-commerce-lp .ql-folder-cta-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-weight: 600;
        text-decoration: none;
        padding: 14px 20px;
        border-radius: 8px;
        transition: all 0.3s;
        text-align: center;
        font-size: 0.95rem;
        box-shadow: 0 4px 12px rgba(0, 210, 122, 0.25);
    }

    #quicklet-commerce-lp .ql-folder-cta-btn:hover {
        background-color: var(--color-secondary-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 210, 122, 0.4);
    }

    /* Walkthrough video section styles removed - integrated portrait reel into FAQ grid */

    /* ---------------------------------
       ONLINE QUIZ APP SECTION (Indigo Gradient)
       --------------------------------- */
    #quicklet-commerce-lp .ql-quiz-sec {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        color: #ffffff;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
        border-bottom: 1px solid rgba(255,255,255,0.06);
    }

    #quicklet-commerce-lp .quiz-badge {
        font-size: 0.65rem;
        padding: 6px 14px;
        white-space: nowrap;
        display: inline-flex;
        width: fit-content;
        letter-spacing: 1px;
    }

    #quicklet-commerce-lp .ql-quiz-row {
        display: flex;
        align-items: center;
        gap: 60px;
    }

    #quicklet-commerce-lp .ql-quiz-info-content { flex: 1 1 55%; }
    #quicklet-commerce-lp .ql-quiz-section-title { font-size: 2.2rem; font-weight: 700; line-height: 1.25; margin-bottom: 20px; }
    #quicklet-commerce-lp .ql-quiz-section-lead { font-size: 1.05rem; color: #cbd5e1; margin-bottom: 35px; line-height: 1.7; }
    #quicklet-commerce-lp .ql-quiz-feature-list { display: flex; flex-direction: column; gap: 25px; }
    #quicklet-commerce-lp .ql-quiz-feat-item { display: flex; gap: 18px; }

    #quicklet-commerce-lp .ql-quiz-feat-icon {
        width: 48px;
        height: 48px;
        border-radius: 10px;
        background: rgba(255,255,255,0.06);
        border: 1px solid rgba(255,255,255,0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        color: #a78bfa;
        flex-shrink: 0;
    }

    #quicklet-commerce-lp .ql-quiz-feat-text h4 { font-size: 1.05rem; font-weight: 600; margin-bottom: 6px; color: #ffffff; }
    #quicklet-commerce-lp .ql-quiz-feat-text p { font-size: 0.9rem; color: #cbd5e1; line-height: 1.5; }
    #quicklet-commerce-lp .ql-quiz-visual-frame { flex: 1 1 45%; display: flex; justify-content: center; }

    #quicklet-commerce-lp .ql-mobile-device-wrapper {
        background: #0f172a;
        width: 320px;
        height: 560px;
        border: 10px solid #334155;
        border-radius: 36px;
        position: relative;
        box-shadow: 0 25px 60px rgba(0,0,0,0.6);
        overflow: hidden;
    }

    #quicklet-commerce-lp .ql-mobile-notch {
        width: 140px;
        height: 18px;
        background-color: #334155;
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
        z-index: 15;
    }

    #quicklet-commerce-lp .ql-mobile-screen {
        width: 100%;
        height: 100%;
        background-color: #f8fafc;
        display: flex;
        flex-direction: column;
        color: #0f172a;
    }

    #quicklet-commerce-lp .ql-mobile-quiz-header {
        background-color: #11073a;
        color: #ffffff;
        padding: 24px 16px 12px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 2px solid var(--color-primary);
    }

    #quicklet-commerce-lp .ql-mobile-header-logo {
        font-size: 0.7rem;
        font-weight: 900;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        max-width: 180px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    #quicklet-commerce-lp .ql-mobile-timer {
        font-size: 0.65rem;
        font-weight: 700;
        background: rgba(255,255,255,0.1);
        padding: 2px 6px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    #quicklet-commerce-lp .ql-mobile-quiz-body {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
        justify-content: space-between;
    }

    #quicklet-commerce-lp .ql-quiz-meta-row {
        display: flex;
        justify-content: space-between;
        font-size: 0.65rem;
        font-weight: 800;
        color: var(--color-text-muted);
        text-transform: uppercase;
    }

    #quicklet-commerce-lp .ql-quiz-question-text { font-size: 0.85rem; font-weight: 800; line-height: 1.4; color: #0f172a; margin: 10px 0; }
    #quicklet-commerce-lp .ql-quiz-options-group { display: flex; flex-direction: column; gap: 8px; }

    #quicklet-commerce-lp .ql-quiz-option {
        display: flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 10px 14px;
        border-radius: 8px;
        cursor: pointer;
        text-align: left;
        font-family: inherit;
        transition: all 0.2s;
        width: 100%;
    }

    #quicklet-commerce-lp .ql-quiz-option:hover {
        border-color: var(--color-primary);
        background-color: #f5f3ff;
    }

    #quicklet-commerce-lp .ql-quiz-letter {
        width: 22px;
        height: 22px;
        border-radius: 4px;
        background-color: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 800;
        margin-right: 12px;
        color: #475569;
        flex-shrink: 0;
    }

    #quicklet-commerce-lp .ql-quiz-opt-text { font-size: 0.75rem; font-weight: 700; color: #334155; }

    #quicklet-commerce-lp .ql-quiz-option.correct { background-color: #ecfdf5; border-color: #10b981; }
    #quicklet-commerce-lp .ql-quiz-option.correct .ql-quiz-letter { background-color: #10b981; color: white; }
    #quicklet-commerce-lp .ql-quiz-option.correct .ql-quiz-opt-text { color: #065f46; }

    #quicklet-commerce-lp .ql-quiz-option.incorrect { background-color: #fef2f2; border-color: #ef4444; }
    #quicklet-commerce-lp .ql-quiz-option.incorrect .ql-quiz-letter { background-color: #ef4444; color: white; }
    #quicklet-commerce-lp .ql-quiz-option.incorrect .ql-quiz-opt-text { color: #991b1b; }

    #quicklet-commerce-lp .ql-quiz-feedback-box {
        background-color: #f1f5f9;
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 0.7rem;
        color: #475569;
        font-weight: 700;
        text-align: center;
        border: 1px dashed #cbd5e1;
        margin: 10px 0;
    }

    #quicklet-commerce-lp .ql-quiz-feedback-box .text-green { color: #047857; }
    #quicklet-commerce-lp .ql-quiz-feedback-box .text-red { color: #b91c1c; }

    #quicklet-commerce-lp .ql-quiz-reset-btn {
        display: none;
        background-color: #334155;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 0.7rem;
        font-weight: 800;
        cursor: pointer;
        width: 100%;
        transition: background 0.2s;
    }
    #quicklet-commerce-lp .ql-quiz-reset-btn:hover { background-color: #1e293b; }

    /* ---------------------------------
       BENTO GRID SECTION (Light Theme)
       --------------------------------- */
    #quicklet-commerce-lp .ql-bento-sec {
        background-color: #f8fafc;
        color: var(--color-text-dark);
        padding: 80px 0;
        border-top: 1px solid #e2e8f0;
    }

    #quicklet-commerce-lp .ql-bento-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 30px;
    }

    #quicklet-commerce-lp .ql-bento-card {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 20px;
        padding: 35px;
        position: relative;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 25px rgba(0,0,0,0.02);
    }

    #quicklet-commerce-lp .ql-bento-card-large { grid-column: span 2; }
    
    #quicklet-commerce-lp .ql-bento-card-calculator {
        grid-column: span 1;
        grid-row: span 1;
        padding: 24px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-bento-icon-circle {
        margin-bottom: 15px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator h3 {
        font-size: 1.25rem;
        margin-bottom: 8px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator p {
        font-size: 0.85rem;
        margin-bottom: 12px;
        line-height: 1.5;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-interactive-slider-box {
        padding: 16px;
        margin-top: 15px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-interactive-slider-box input[type="range"] {
        margin-bottom: 15px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-savings-stats-row {
        flex-direction: row;
        justify-content: space-between;
        gap: 10px;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-stat {
        border-bottom: none;
        border-right: 1px solid #e2e8f0;
        padding-bottom: 0;
        padding-right: 10px;
        flex: 1;
        text-align: center;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-stat:last-child {
        border-right: none;
        padding-right: 0;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-num {
        font-size: 1.3rem;
    }
    #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-label {
        font-size: 0.65rem;
    }

    #quicklet-commerce-lp .ql-bento-icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 25px;
    }

    #quicklet-commerce-lp .ql-bento-icon-circle.bg-purple { background: #f3e8ff; color: var(--color-primary); }
    #quicklet-commerce-lp .ql-bento-icon-circle.bg-green { background: #d1fae5; color: var(--color-secondary-hover); }
    #quicklet-commerce-lp .ql-bento-icon-circle.bg-orange { background: #ffedd5; color: var(--color-orange); }
    #quicklet-commerce-lp .ql-bento-icon-circle.bg-pink { background: #fce7f3; color: var(--color-pink); }
    #quicklet-commerce-lp .ql-bento-icon-circle.bg-blue-c { background: #e0f2fe; color: #0284c7; }

    #quicklet-commerce-lp .ql-bento-card h3 { font-size: 1.25rem; font-weight: 700; margin-bottom: 12px; color: #000000; letter-spacing: -0.3px; }
    #quicklet-commerce-lp .ql-bento-card p { font-size: 0.9rem; color: #000000; font-weight: 400; line-height: 1.6; margin-bottom: 20px; }
    #quicklet-commerce-lp .ql-bento-graphic { margin-top: auto; padding-top: 15px; }

    #quicklet-commerce-lp .ql-mock-editor-ui {
        background: #0f172a;
        border: 1px solid #334155;
        border-radius: 8px;
        padding: 16px;
        font-family: monospace;
        font-size: 0.75rem;
        color: #ffffff;
    }

    #quicklet-commerce-lp .ql-editor-tab {
        font-size: 0.7rem;
        color: #94a3b8;
        border-bottom: 1px solid #334155;
        padding-bottom: 6px;
        margin-bottom: 10px;
        font-weight: bold;
    }

    #quicklet-commerce-lp .ql-editor-line { margin-bottom: 6px; color: #cbd5e1; }
    #quicklet-commerce-lp .ql-editor-line span { margin-right: 10px; color: #475569; }
    #quicklet-commerce-lp .text-blue { color: #38bdf8; }
    #quicklet-commerce-lp .text-green { color: #34d399; }

    #quicklet-commerce-lp .ql-interactive-slider-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        margin-top: 25px;
    }

    #quicklet-commerce-lp .ql-slider-header {
        display: flex;
        justify-content: space-between;
        font-weight: 800;
        font-size: 0.8rem;
        text-transform: uppercase;
        margin-bottom: 12px;
        color: #334155;
    }

    #quicklet-commerce-lp .ql-slider-val { color: var(--color-primary); }
    #quicklet-commerce-lp .ql-interactive-slider-box input[type="range"] { width: 100%; margin-bottom: 25px; accent-color: var(--color-primary); cursor: pointer; }
    #quicklet-commerce-lp .ql-savings-stats-row { display: flex; flex-direction: column; gap: 15px; }
    #quicklet-commerce-lp .ql-saving-stat { border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; }
    #quicklet-commerce-lp .ql-saving-stat:last-child { border-bottom: none; padding-bottom: 0; }
    #quicklet-commerce-lp .ql-saving-num { font-size: 1.6rem; font-weight: 900; }
    #quicklet-commerce-lp .ql-saving-label { font-size: 0.75rem; font-weight: 700; color: var(--color-text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    #quicklet-commerce-lp .ql-comparison-sec {
        padding: 80px 0;
        background-color: #ffffff;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    #quicklet-commerce-lp .ql-comparison-tabs-wrapper {
        display: flex;
        justify-content: center;
        background-color: #f1f5f9;
        padding: 5px;
        border-radius: 12px;
        margin: 0 auto 35px auto;
        max-width: fit-content;
        gap: 4px;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.03);
    }

    #quicklet-commerce-lp .ql-comp-tab-btn {
        display: inline-flex;
        align-items: center;
        padding: 10px 22px;
        border-radius: 8px;
        font-family: inherit;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        background-color: transparent;
        border: none;
        color: #475569;
        transition: all 0.25s ease;
    }

    #quicklet-commerce-lp .ql-comp-tab-btn:hover {
        color: #0f172a;
    }

    #quicklet-commerce-lp .ql-comp-tab-btn.active {
        background-color: #ffffff;
        color: #0f172a;
        box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    }

    #quicklet-commerce-lp .ql-comparison-body { max-width: 900px; margin: 0 auto; }
    #quicklet-commerce-lp .ql-comparison-panel { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 18px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); }
    #quicklet-commerce-lp .ql-comp-row { display: grid; grid-template-columns: 1.1fr 1.9fr; gap: 40px; align-items: center; }

    #quicklet-commerce-lp .ql-comp-stat-badge {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 16px;
        padding: 24px;
        border-radius: 16px;
        text-align: left;
        box-shadow: inset 0 2px 4px rgba(255,255,255,0.7), 0 8px 24px rgba(0,0,0,0.04);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    #quicklet-commerce-lp .ql-comp-stat-badge:hover {
        transform: translateY(-2px);
        box-shadow: inset 0 2px 4px rgba(255,255,255,0.8), 0 12px 30px rgba(0,0,0,0.06);
    }

    @media (min-width: 768px) {
        #quicklet-commerce-lp .ql-comp-stat-badge {
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 35px 20px;
        }
    }

    #quicklet-commerce-lp .ql-stat-icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    #quicklet-commerce-lp .ql-comp-stat-badge.bg-red {
        background: linear-gradient(145deg, #fff1f2, #ffe4e6);
        border: 1px solid #fecdd3;
    }
    #quicklet-commerce-lp .ql-comp-stat-badge.bg-red .ql-stat-icon-circle {
        background: #ffffff;
        color: #e11d48;
    }

    #quicklet-commerce-lp .ql-comp-stat-badge.bg-green {
        background: linear-gradient(145deg, #f0fdf4, #dcfce7);
        border: 1px solid #bbf7d0;
    }
    #quicklet-commerce-lp .ql-comp-stat-badge.bg-green .ql-stat-icon-circle {
        background: #ffffff;
        color: #059669;
    }

    #quicklet-commerce-lp .ql-stat-meta {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    #quicklet-commerce-lp .ql-stat-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #64748b;
        font-weight: 700;
    }

    #quicklet-commerce-lp .ql-stat-val {
        font-size: 1.3rem;
        font-weight: 900;
        color: #0f172a;
        letter-spacing: -0.5px;
    }

    #quicklet-commerce-lp .ql-comp-details-list { display: flex; flex-direction: column; gap: 25px; }

    #quicklet-commerce-lp .ql-comp-detail-item h4 {
        font-size: 1.05rem;
        font-weight: 600;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #0f172a;
    }

    #quicklet-commerce-lp .ql-comp-detail-item p { font-size: 0.9rem; color: #475569; line-height: 1.6; }

    #quicklet-commerce-lp .ql-hidden { display: none; }

    /* ---------------------------------
       FAQ SECTION (Light Slate background)
       --------------------------------- */
    #quicklet-commerce-lp .ql-faq {
        background-color: #f8fafc;
        padding: 80px 0;
        border-top: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
    }

    #quicklet-commerce-lp .ql-faq .ql-block-title { color: #0f172a; }
    
    #quicklet-commerce-lp .ql-faq-grid {
        display: grid;
        grid-template-columns: 1.3fr 0.7fr;
        gap: 50px;
        align-items: center;
        max-width: 1200px;
        margin: 0 auto;
    }

    #quicklet-commerce-lp .ql-faq-list {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
    }

    #quicklet-commerce-lp .ql-faq-item {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    #quicklet-commerce-lp .ql-faq-item.active {
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        border-color: rgba(124, 58, 237, 0.2);
    }

    #quicklet-commerce-lp .ql-faq-question {
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.2s ease;
        color: #0f172a;
    }

    #quicklet-commerce-lp .ql-faq-question:hover { background-color: #fafafa; }
    #quicklet-commerce-lp .ql-faq-arrow { font-size: 0.75rem; color: var(--color-primary); transition: transform 0.3s ease; }
    #quicklet-commerce-lp .ql-faq-answer { padding: 0 24px; max-height: 0; overflow: hidden; transition: max-height 0.3s cubic-bezier(0, 1, 0, 1), padding 0.3s ease; }
    #quicklet-commerce-lp .ql-faq-item.active .ql-faq-arrow { transform: rotate(180deg); }
    #quicklet-commerce-lp .ql-faq-item.active .ql-faq-answer { max-height: 1000px; padding: 0 24px 20px 24px; transition: max-height 0.3s cubic-bezier(1, 0, 1, 0); }
    #quicklet-commerce-lp .ql-faq-answer p { color: #475569; line-height: 1.65; font-size: 0.9rem; }

    /* Premium Phone Frame Reel Player */
    #quicklet-commerce-lp .ql-faq-video-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
    }

    #quicklet-commerce-lp .ql-reel-frame {
        width: 280px;
        height: 500px;
        background: #0f172a;
        border: 8px solid #1e293b;
        border-radius: 36px;
        position: relative;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.25);
        overflow: hidden;
    }

    #quicklet-commerce-lp .ql-reel-notch {
        width: 110px;
        height: 16px;
        background: #1e293b;
        border-bottom-left-radius: 12px;
        border-bottom-right-radius: 12px;
        position: absolute;
        top: 0;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }

    #quicklet-commerce-lp .ql-reel-player {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    /* ---------------------------------
       PRICING & CONFIGURATOR (Deep Dark)
       --------------------------------- */
    #quicklet-commerce-lp .ql-pricing-sec {
        background-color: #08041c;
        color: #ffffff;
        padding: 80px 0;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    #quicklet-commerce-lp .ql-configurator-box {
        background-color: #120b33;
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 20px;
        padding: 50px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.3);
    }

    #quicklet-commerce-lp .ql-config-grid { display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 50px; }
    #quicklet-commerce-lp .ql-config-subtitle { font-size: 1.1rem; font-weight: 800; margin-bottom: 20px; color: #ffffff; display: flex; align-items: center; gap: 10px; }
    #quicklet-commerce-lp .ql-config-subtitle i { color: var(--color-primary); }
    #quicklet-commerce-lp .ql-checkbox-group { display: flex; flex-direction: column; gap: 12px; }

    #quicklet-commerce-lp .ql-checkbox-card {
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.08);
        padding: 14px 20px;
        border-radius: 10px;
        cursor: pointer;
        user-select: none;
        transition: all 0.2s;
    }

    #quicklet-commerce-lp .ql-checkbox-card:hover { background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.15); }
    #quicklet-commerce-lp .ql-checkbox-card input { display: none; }
    #quicklet-commerce-lp .ql-chk-box { width: 20px; height: 20px; border: 2px solid rgba(255,255,255,0.3); border-radius: 4px; margin-right: 14px; display: inline-block; position: relative; transition: all 0.2s; }
    #quicklet-commerce-lp .ql-checkbox-card input:checked + .ql-chk-box { background-color: var(--color-primary); border-color: var(--color-primary); }

    #quicklet-commerce-lp .ql-checkbox-card input:checked + .ql-chk-box::after {
        content: '\2714';
        color: white;
        font-size: 0.75rem;
        font-weight: bold;
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }

    #quicklet-commerce-lp .ql-chk-label { font-size: 0.95rem; font-weight: 700; color: #e2e8f0; }
    #quicklet-commerce-lp .ql-config-summary { background: rgba(0,0,0,0.25); border: 1px solid rgba(255,255,255,0.08); border-radius: 14px; padding: 35px; display: flex; flex-direction: column; justify-content: space-between; }
    #quicklet-commerce-lp .ql-summary-title { font-size: 1.15rem; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 12px; }
    #quicklet-commerce-lp .ql-summary-stats-list { display: flex; flex-direction: column; gap: 15px; margin-bottom: 25px; }
    #quicklet-commerce-lp .ql-sum-stat { display: flex; justify-content: space-between; font-size: 0.9rem; }
    #quicklet-commerce-lp .ql-sum-stat span { color: #cbd5e1; }
    #quicklet-commerce-lp .ql-sum-stat strong { color: #ffffff; font-weight: 700; }
    #quicklet-commerce-lp .ql-price-tag-wrap { text-align: center; background: rgba(16, 185, 129, 0.05); border: 1px dashed rgba(16, 185, 129, 0.3); border-radius: 10px; padding: 20px; margin-bottom: 25px; }
    #quicklet-commerce-lp .ql-old-price { font-size: 1.1rem; text-decoration: line-through; color: #94a3b8; margin-bottom: 4px; }
    #quicklet-commerce-lp .ql-new-price { font-size: 2.4rem; font-weight: 900; color: var(--color-secondary); line-height: 1; margin-bottom: 8px; }
    #quicklet-commerce-lp .ql-save-badge { display: inline-block; font-size: 0.7rem; font-weight: 800; background: var(--color-warning); color: #11073a; padding: 3px 10px; border-radius: 50px; text-transform: uppercase; }

    #quicklet-commerce-lp .ql-pricing-cta {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        background-color: var(--color-secondary);
        color: white;
        text-decoration: none;
        font-weight: 600;
        padding: 16px 20px;
        border-radius: 8px;
        transition: all 0.3s;
        text-align: center;
        font-size: 1rem;
        box-shadow: 0 4px 14px rgba(0, 210, 122, 0.4);
    }

    #quicklet-commerce-lp .ql-pricing-cta:hover {
        background-color: var(--color-secondary-hover);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0, 210, 122, 0.6);
        color: white;
    }
    #quicklet-commerce-lp .ql-summary-subtext { font-size: 0.7rem; color: #cbd5e1; text-align: center; margin-top: 10px; }

    /* ---------------------------------
       CTA BANNER
       --------------------------------- */
    #quicklet-commerce-lp .ql-cta-banner {
        background-color: #050214;
        color: #ffffff;
        padding: 40px 0;
        position: relative;
    }

    #quicklet-commerce-lp .ql-cta-box {
        position: relative;
        background: linear-gradient(135deg, #100830 0%, #050214 100%);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 24px;
        padding: 60px 40px;
        text-align: center;
        box-shadow: 0 25px 60px rgba(0,0,0,0.4);
        overflow: hidden;
    }

    #quicklet-commerce-lp .ql-cta-glow {
        position: absolute;
        bottom: -150px;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 300px;
        background-color: var(--color-primary);
        filter: blur(120px);
        opacity: 0.2;
        pointer-events: none;
    }

    #quicklet-commerce-lp .ql-cta-title { font-size: 2.1rem; line-height: 1.25; margin-bottom: 20px; font-weight: 800; letter-spacing: -0.5px; }
    #quicklet-commerce-lp .ql-cta-desc { font-size: 1rem; color: #cbd5e1; max-width: 700px; margin: 0 auto 40px auto; line-height: 1.6; }

    #quicklet-commerce-lp .ql-alert-box {
        background-color: rgba(245, 158, 11, 0.05);
        border: 1px solid rgba(245, 158, 11, 0.2);
        padding: 14px 24px;
        border-radius: 12px;
        max-width: 680px;
        margin: 0 auto 35px auto;
        display: flex;
        align-items: center;
        gap: 15px;
        text-align: left;
    }

    #quicklet-commerce-lp .ql-alert-icon { font-size: 1.2rem; color: var(--color-warning); }
    #quicklet-commerce-lp .ql-alert-text { font-size: 0.85rem; color: var(--color-warning); line-height: 1.5; }
    #quicklet-commerce-lp .ql-cta-buttons { display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; margin-bottom: 30px; }

    #quicklet-commerce-lp .ql-whatsapp-btn {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background-color: #25d366;
        color: #ffffff;
        font-size: 0.95rem;
        font-weight: 600;
        text-decoration: none;
        padding: 14px 28px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 8px 24px rgba(37, 211, 102, 0.3);
    }

    #quicklet-commerce-lp .ql-whatsapp-btn:hover { background-color: #1ebd58; transform: translateY(-2px); box-shadow: 0 12px 30px rgba(37, 211, 102, 0.45); }
    #quicklet-commerce-lp .ql-btn-large { padding: 14px 28px; font-size: 0.95rem; font-weight: 700; }
    #quicklet-commerce-lp .ql-cta-direct { font-size: 0.85rem; color: #cbd5e1; }
    #quicklet-commerce-lp .ql-cta-phone { font-size: 1.05rem; font-weight: 700; color: var(--color-warning); text-decoration: none; margin-left: 8px; border-bottom: 1.5px dashed var(--color-warning); }
    #quicklet-commerce-lp .ql-cta-phone:hover { color: white; border-color: white; }

    /* ---------------------------------
       RESPONSIVE ADJUSTMENTS
       --------------------------------- */
    @media (max-width: 1024px) {
        #quicklet-commerce-lp .ql-bento-grid { grid-template-columns: 1fr; }
        #quicklet-commerce-lp .ql-bento-card-large { grid-column: span 1; }
        #quicklet-commerce-lp .ql-bento-card-calculator { grid-column: span 1; grid-row: span 1; }
        #quicklet-commerce-lp .ql-config-grid { grid-template-columns: minmax(0, 1fr); }
        #quicklet-commerce-lp .ql-viewer-grid { grid-template-columns: minmax(0, 1fr); gap: 20px; }

        /* Bento Savings Calculator Tablet & Mobile Stacking */
        #quicklet-commerce-lp .ql-slider-header {
            font-size: 0.72rem !important;
        }
        #quicklet-commerce-lp .ql-slider-val {
            white-space: nowrap;
        }
        #quicklet-commerce-lp .ql-bento-card-calculator .ql-savings-stats-row {
            flex-direction: column !important;
            gap: 16px !important;
        }
        #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-stat {
            border-right: none !important;
            border-bottom: 1px solid #e2e8f0 !important;
            padding-right: 0 !important;
            padding-bottom: 12px !important;
            text-align: center !important;
            flex: auto !important;
        }
        #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-stat:last-child {
            border-bottom: none !important;
            padding-bottom: 0 !important;
        }
        #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-num {
            font-size: 1.4rem !important;
        }
        #quicklet-commerce-lp .ql-bento-card-calculator .ql-saving-label {
            font-size: 0.7rem !important;
            white-space: nowrap;
        }
    }

    @media (max-width: 991px) {
        #quicklet-commerce-lp .ql-explorer-sec,
        #quicklet-commerce-lp .ql-quiz-sec,
        #quicklet-commerce-lp .ql-bento-sec,
        #quicklet-commerce-lp .ql-comparison-sec,
        #quicklet-commerce-lp .ql-faq,
        #quicklet-commerce-lp .ql-pricing-sec,
        #quicklet-commerce-lp .ql-cta-banner {
            padding: 20px 0;
        }

        #quicklet-commerce-lp .ql-block-title { font-size: 2rem; font-weight: 700; }
        #quicklet-commerce-lp .ql-block-lead { font-size: 0.95rem; margin-bottom: 25px; }
        #quicklet-commerce-lp .ql-hero-title { font-size: 2.2rem; }
        #quicklet-commerce-lp .ql-hero-row, #quicklet-commerce-lp .ql-quiz-row { flex-direction: column; }
        #quicklet-commerce-lp .ql-hero-content, #quicklet-commerce-lp .ql-hero-visual, #quicklet-commerce-lp .ql-quiz-info-content, #quicklet-commerce-lp .ql-quiz-visual-frame { flex: 1 1 100%; width: 100%; }
        #quicklet-commerce-lp .ql-explorer-layout { flex-direction: column; }
        #quicklet-commerce-lp .ql-explorer-sidebar { flex: 1 1 100%; border-right: none; border-bottom: 1px solid #e2e8f0; }
        #quicklet-commerce-lp .ql-viewer-topbar { flex-direction: column; align-items: flex-start; gap: 10px; padding: 15px 20px; }
        #quicklet-commerce-lp .ql-explorer-size-badge { align-self: flex-start; margin-top: 4px; }
        #quicklet-commerce-lp .ql-viewer-content { padding: 20px; }
        #quicklet-commerce-lp .ql-quiz-section-title { font-size: 1.8rem; }
        #quicklet-commerce-lp .ql-quiz-section-lead { font-size: 0.95rem; margin-bottom: 25px; }
        #quicklet-commerce-lp .ql-comp-row { grid-template-columns: 1fr; }
        
        #quicklet-commerce-lp .ql-faq-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }
        #quicklet-commerce-lp .ql-reel-frame {
            width: 260px;
            height: 460px;
        }
        #quicklet-commerce-lp .ql-configurator-box {
            padding: 30px;
        }

        /* Comparison Section Tablet & Mobile Adjustments */
        #quicklet-commerce-lp .ql-comparison-tabs-wrapper {
            width: 100%;
            display: flex;
            gap: 4px;
        }
        #quicklet-commerce-lp .ql-comp-tab-btn {
            flex: 1;
            padding: 8px 12px;
            font-size: 0.8rem;
            text-align: center;
            justify-content: center;
            white-space: nowrap;
        }
        #quicklet-commerce-lp .ql-comparison-panel {
            padding: 20px;
        }
        #quicklet-commerce-lp .ql-comp-row {
            gap: 20px;
        }

        /* Interactive Configurator Tablet & Mobile Polish */
        #quicklet-commerce-lp .ql-configurator-box {
            padding: 20px;
        }
        #quicklet-commerce-lp .ql-config-subtitle {
            font-size: 0.95rem;
        }
        #quicklet-commerce-lp .ql-checkbox-card {
            padding: 12px 15px;
        }
        #quicklet-commerce-lp .ql-chk-label {
            font-size: 0.85rem;
        }
        #quicklet-commerce-lp .ql-config-summary {
            padding: 20px;
        }
        #quicklet-commerce-lp .ql-summary-title {
            font-size: 1rem;
        }
        #quicklet-commerce-lp .ql-new-price {
            font-size: 2rem;
        }
    }

    @media (max-width: 576px) {
        #quicklet-commerce-lp .ql-hero { padding: 50px 0 70px 0; }
        #quicklet-commerce-lp .ql-hero-title { font-size: 1.8rem; }
        #quicklet-commerce-lp .ql-hero-actions { flex-direction: column; }
        #quicklet-commerce-lp .ql-main-btn, #quicklet-commerce-lp .ql-outline-btn, #quicklet-commerce-lp .ql-whatsapp-btn { width: 100%; justify-content: center; }
        #quicklet-commerce-lp .ql-cta-box { padding: 40px 20px; }
        #quicklet-commerce-lp .ql-alert-box { flex-direction: column; text-align: center; }
        #quicklet-commerce-lp .ql-block-title { font-size: 1.6rem; font-weight: 700; }
        #quicklet-commerce-lp .ql-quiz-section-title { font-size: 1.5rem; }
        #quicklet-commerce-lp .ql-quiz-section-lead { font-size: 0.9rem; }
        #quicklet-commerce-lp .ql-quiz-feat-text h4 { font-size: 0.95rem; }
        #quicklet-commerce-lp .ql-quiz-feat-text p { font-size: 0.85rem; }
        #quicklet-commerce-lp .ql-hero-tag { font-size: 0.68rem; padding: 5px 12px; letter-spacing: 1px; }

        /* Fix Live Branding input overflow on mobile */
        #quicklet-commerce-lp .ql-logo-customizer-bar {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
            padding: 12px;
            max-width: 100%;
        }
        #quicklet-commerce-lp .ql-customizer-label {
            text-align: left;
            white-space: normal;
        }
        #quicklet-commerce-lp .ql-logo-customizer-bar input {
            width: 100%;
        }

        /* Mock Editor Mobile Stack */
        #quicklet-commerce-lp .ql-editor-line {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 6px !important;
            margin-bottom: 15px !important;
        }
        #quicklet-commerce-lp .ql-editor-line > span:first-child {
            text-align: left !important;
            width: auto !important;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
    }

    /* ===========================================
       TESTIMONIALS MARQUEE SECTION
       =========================================== */
    #quicklet-commerce-lp .ql-testimonials-sec {
        background-color: #ffffff;
        padding: 80px 0 60px 0;
        overflow: hidden;
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
    }

    #quicklet-commerce-lp .ql-marquee-wrapper {
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }

    #quicklet-commerce-lp .ql-marquee-wrapper::before,
    #quicklet-commerce-lp .ql-marquee-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        width: 160px;
        z-index: 10;
        pointer-events: none;
    }

    #quicklet-commerce-lp .ql-marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, #ffffff 0%, rgba(255,255,255,0) 100%);
    }

    #quicklet-commerce-lp .ql-marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, #ffffff 0%, rgba(255,255,255,0) 100%);
    }

    #quicklet-commerce-lp .ql-marquee {
        display: flex;
        width: max-content;
    }

    #quicklet-commerce-lp .ql-marquee-track {
        display: flex;
        gap: 20px;
        padding: 10px 0;
    }

    #quicklet-commerce-lp .ql-marquee-ltr .ql-marquee-track {
        animation: ql-scroll-ltr 40s linear infinite;
    }

    #quicklet-commerce-lp .ql-marquee-rtl .ql-marquee-track {
        animation: ql-scroll-rtl 40s linear infinite;
    }

    #quicklet-commerce-lp .ql-marquee-wrapper:hover .ql-marquee-track {
        animation-play-state: paused;
    }

    @keyframes ql-scroll-ltr {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }

    @keyframes ql-scroll-rtl {
        0%   { transform: translateX(-50%); }
        100% { transform: translateX(0); }
    }

    #quicklet-commerce-lp .ql-review-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 24px;
        width: 320px;
        min-width: 320px;
        flex-shrink: 0;
        box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        transition: all 0.3s ease;
        cursor: default;
    }

    #quicklet-commerce-lp .ql-review-card:hover {
        border-color: rgba(139, 92, 246, 0.25);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.08);
        transform: translateY(-3px);
    }

    #quicklet-commerce-lp .ql-review-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    #quicklet-commerce-lp .ql-review-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 800;
        color: #ffffff;
        flex-shrink: 0;
        letter-spacing: 0.5px;
    }

    #quicklet-commerce-lp .ql-review-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
        flex: 1;
        min-width: 0;
    }

    #quicklet-commerce-lp .ql-reviewer-name {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #quicklet-commerce-lp .ql-reviewer-title {
        font-size: 0.75rem;
        color: #64748b;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    #quicklet-commerce-lp .ql-google-badge {
        font-size: 1.2rem;
        color: #4285F4;
        flex-shrink: 0;
    }

    #quicklet-commerce-lp .ql-review-stars {
        color: #f59e0b;
        font-size: 0.9rem;
        letter-spacing: 1px;
        margin-bottom: 10px;
    }

    #quicklet-commerce-lp .ql-review-text {
        font-size: 0.875rem;
        line-height: 1.65;
        color: #475569;
        font-weight: 400;
    }
    </style>

    <!-- ==========================================
       INTERACTIVE JAVASCRIPT SYSTEM
       ========================================== -->
    <script>
    // Global Mobile menu controls
    function toggleMobileMenu() {
        document.getElementById('mobileMenu').classList.toggle('active');
        document.body.classList.toggle('menu-open');
    }

    // Dual Live branding customizer mockup sync
    function updateMockupBranding(val) {
        const mockupLabel = document.getElementById('ql-mock-header-text');
        const quizBrandingLabel = document.getElementById('ql-quiz-brand-title');
        
        const displayVal = val.trim() === '' ? '[ YOUR LOGO / NAME HERE ]' : val.toUpperCase();
        const quizDisplayVal = val.trim() === '' ? 'YOUR COACHING PORTAL' : val.toUpperCase();
        
        if (mockupLabel) {
            mockupLabel.innerText = displayVal;
            mockupLabel.style.color = val.trim() === '' ? '#1e3a8a' : '#10b981';
        }
        if (quizBrandingLabel) {
            quizBrandingLabel.innerText = quizDisplayVal;
        }
    }

    // Interactive Quiz Actions
    function answerQuiz(option, correct) {
        const btns = document.querySelectorAll('.ql-quiz-option');
        btns.forEach(b => {
            b.classList.remove('correct', 'incorrect');
            b.disabled = true;
        });
        
        const selectedBtn = document.querySelector(`.ql-quiz-option[data-opt="${option}"]`);
        if (correct) {
            selectedBtn.classList.add('correct');
            document.getElementById('ql-quiz-status').innerHTML = '<span class="text-green"><i class="fa-solid fa-circle-check"></i> Correct Answer! Goodwill = Average Profit (₹20,000) &times; 3 = ₹60,000.</span>';
        } else {
            selectedBtn.classList.add('incorrect');
            const correctBtn = document.querySelector(`.ql-quiz-option[data-opt="B"]`);
            correctBtn.classList.add('correct');
            document.getElementById('ql-quiz-status').innerHTML = '<span class="text-red"><i class="fa-solid fa-circle-xmark"></i> Incorrect. Goodwill is calculated as ₹20,000 &times; 3 = ₹60,000.</span>';
        }
        document.getElementById('ql-quiz-reset-btn').style.display = 'inline-block';
    }

    function resetQuiz() {
        const btns = document.querySelectorAll('.ql-quiz-option');
        btns.forEach(b => {
            b.classList.remove('correct', 'incorrect');
            b.disabled = false;
        });
        document.getElementById('ql-quiz-status').innerHTML = 'Select an option to test active student grading interface.';
        document.getElementById('ql-quiz-reset-btn').style.display = 'none';
    }

    // Folder database files
    const foldersData = [
        {
            title: "Folder 1: PowerPoint Presentation Slides",
            desc: "Beautiful, animation-based slides designed for projector and flat-panel classroom teaching. Fully covers theoretical ledger entries, charts, and concepts.",
            size: "1.2 GB • 42 Files Included",
            previewImg: "assets/images/commerce_ppt_showcase.png",
            path: "Root / 01_PowerPoint_Slides",
            ctaText: "Get Folder 1 Samples (WhatsApp)",
            ctaLink: "https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%201:%20Commerce%20PPTs%20and%20Tests.",
            files: [
                { name: "Ch01_Accounting_Introduction.pptx", size: "24.5 MB", type: "PPTX" },
                { name: "Ch02_Theory_Base_of_Accounting.pptx", size: "18.2 MB", type: "PPTX" },
                { name: "Ch03_Admission_of_a_Partner.pptx", size: "32.1 MB", type: "PPTX" },
                { name: "Ch04_Retirement_of_a_Partner.pptx", size: "29.4 MB", type: "PPTX" },
                { name: "Ch05_Share_Capital_Transactions.pptx", size: "44.0 MB", type: "PPTX" }
            ]
        },
        {
            title: "Folder 2: Revision & Study Notes",
            desc: "Detailed chapter-wise notes compiled in dual languages (English & Hindi Medium). Formatted neatly in MS Word so you can edit all explanations.",
            size: "680 MB • 36 Booklets",
            previewImg: "assets/images/commerce_notes_showcase.png",
            path: "Root / 02_Study_Notes",
            ctaText: "Get Folder 2 Samples (WhatsApp)",
            ctaLink: "https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%202:%20Commerce%20Study%20Notes.",
            files: [
                { name: "Class_12_Accountancy_Notes_ENG.docx", size: "12.4 MB", type: "DOCX" },
                { name: "Class_12_Accountancy_Notes_HIN.docx", size: "14.1 MB", type: "DOCX" },
                { name: "Class_12_MacroEconomics_Notes.docx", size: "9.8 MB", type: "DOCX" },
                { name: "Class_12_BusinessStudies_Booklet.docx", size: "11.2 MB", type: "DOCX" }
            ]
        },
        {
            title: "Folder 3: Animated Concept Videos",
            desc: "HD animated content to visualize complex curves and regulations (e.g. Demand elasticity curve, balance sheets flow, partner ratio distribution).",
            size: "4.8 GB • 24 HD Videos",
            previewImg: "assets/images/commerce_videos_showcase.png",
            path: "Root / 03_Concept_Videos",
            ctaText: "Get Folder 3 Samples (WhatsApp)",
            ctaLink: "https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%203:%20Animated%20Concept%20Videos.",
            files: [
                { name: "Concept_Admission_Goodwill_Treatment.mp4", size: "180 MB", type: "MP4" },
                { name: "Concept_National_Income_Calculation.mp4", size: "215 MB", type: "MP4" },
                { name: "Concept_Principles_of_Management.mp4", size: "145 MB", type: "MP4" },
                { name: "Concept_Share_Capital_Forfeiture.mp4", size: "290 MB", type: "MP4" }
            ]
        },
        {
            title: "Folder 4: MCQ Pools & DPPs",
            desc: "Extensive arrays of objective type questions, true/false, fill-in-the-blanks, and Daily Practice Papers with full answer explanations.",
            size: "820 MB • 50 Topic Packs",
            previewImg: "assets/images/commerce_mcq_showcase.png",
            path: "Root / 04_MCQ_DPPs",
            ctaText: "Get Folder 4 Samples (WhatsApp)",
            ctaLink: "https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%204:%20Commerce%20MCQs.",
            files: [
                { name: "MCQ_Bank_Accountancy_Chapters_1_10.docx", size: "8.5 MB", type: "DOCX" },
                { name: "MCQ_Bank_Economics_Formulas.docx", size: "6.2 MB", type: "DOCX" },
                { name: "Daily_Practice_Paper_BST_Class12.docx", size: "4.1 MB", type: "DOCX" }
            ]
        },
        {
            title: "Folder 5: Worksheets & Full Test Papers",
            desc: "Print-ready evaluation sheets and full 3-hour Board mock test papers, complete with solution keys and marking criteria templates.",
            size: "940 MB • 30 Test Templates",
            previewImg: "assets/images/commerce_worksheet_showcase.png",
            path: "Root / 05_Worksheets_Tests",
            ctaText: "Get Folder 5 Samples (WhatsApp)",
            ctaLink: "https://wa.me/9163681973?text=Hi,%20I%20want%20to%20see%20samples%20for%20Folder%205:%20Worksheets%20and%20Test%20Papers.",
            files: [
                { name: "Full_Length_Mock_Accountancy_Board.docx", size: "5.4 MB", type: "DOCX" },
                { name: "Full_Length_Mock_Economics_Board.docx", size: "4.8 MB", type: "DOCX" },
                { name: "Class_11_Final_Commerce_Exam.docx", size: "4.2 MB", type: "DOCX" },
                { name: "Answer_Key_Grading_Syllabus.docx", size: "3.9 MB", type: "DOCX" }
            ]
        }
    ];

    // Switch Folder panel selection
    function switchFolder(index, tabButton) {
        const tabs = document.querySelectorAll('.ql-sidebar-tab');
        tabs.forEach(t => t.classList.remove('active'));
        tabButton.classList.add('active');

        const folder = foldersData[index];

        document.getElementById('ql-path-display').innerText = folder.path;
        document.getElementById('ql-size-display').innerText = folder.size;
        document.getElementById('ql-folder-preview-img').src = folder.previewImg;
        document.getElementById('ql-folder-title').innerText = folder.title;
        document.getElementById('ql-folder-desc').innerText = folder.desc;

        const ctaBtn = document.getElementById('ql-folder-cta');
        ctaBtn.innerHTML = `<i class="fa-brands fa-whatsapp"></i> ${folder.ctaText}`;
        ctaBtn.href = folder.ctaLink;

        const filesContainer = document.getElementById('ql-files-list');
        filesContainer.innerHTML = '';
        
        folder.files.forEach(file => {
            let iconClass = "fa-file-word text-blue";
            if (file.type === "PPTX") iconClass = "fa-file-powerpoint text-purple";
            if (file.type === "MP4") iconClass = "fa-file-video text-pink";

            const row = document.createElement('div');
            row.className = "ql-file-row-item";
            row.innerHTML = `
                <div class="ql-file-name-side">
                    <i class="fa-solid ${iconClass}"></i>
                    <span>${file.name}</span>
                </div>
                <span class="ql-file-badge">${file.size}</span>
            `;
            filesContainer.appendChild(row);
        });
    }

    // Savings calculator update
    function calculateSavings(val) {
        const displayLabel = document.getElementById('ql-slider-val-display');
        const timeLabel = document.getElementById('ql-save-time-display');
        const moneyLabel = document.getElementById('ql-save-money-display');

        const subjects = parseInt(val);
        displayLabel.innerText = `${subjects} Subject${subjects > 1 ? 's' : ''}`;

        const hoursSaved = subjects * 5;
        const costSaved = subjects * 4000;

        timeLabel.innerText = `${hoursSaved} Hours`;
        moneyLabel.innerText = `\u20B9${costSaved.toLocaleString('en-IN')}`;
    }

    // Toggle comparison views
    function toggleComparisonView(panelType, btnElement) {
        const tabs = document.querySelectorAll('.ql-comp-tab-btn');
        tabs.forEach(t => t.classList.remove('active'));
        btnElement.classList.add('active');

        const traditional = document.getElementById('ql-comp-traditional');
        const quicklet = document.getElementById('ql-comp-quicklet');

        if (panelType === 'traditional') {
            traditional.classList.remove('ql-hidden');
            quicklet.classList.add('ql-hidden');
        } else {
            traditional.classList.add('ql-hidden');
            quicklet.classList.remove('ql-hidden');
        }
    }

    // Pricing estimation calculator
    function updateEstimator() {
        const check11 = document.getElementById('class11-check').checked;
        const check12 = document.getElementById('class12-check').checked;
        
        const subAccountancy = document.getElementById('sub-accountancy').checked;
        const subEconomics = document.getElementById('sub-economics').checked;
        const subBusiness = document.getElementById('sub-business').checked;

        let totalClasses = 0;
        if (check11) totalClasses++;
        if (check12) totalClasses++;

        let totalSubjects = 0;
        if (subAccountancy) totalSubjects++;
        if (subEconomics) totalSubjects++;
        if (subBusiness) totalSubjects++;

        const fileDisplay = document.getElementById('sum-files-display');
        const mcqDisplay = document.getElementById('sum-mcq-display');
        const oldPriceLabel = document.getElementById('ql-price-old');
        const newPriceLabel = document.getElementById('ql-price-new');
        const buyBtn = document.getElementById('ql-pricing-whatsapp-btn');

        if (totalClasses === 0 || totalSubjects === 0) {
            fileDisplay.innerText = "0 Files selected";
            mcqDisplay.innerText = "0 Questions";
            oldPriceLabel.innerText = "\u20B90";
            newPriceLabel.innerText = "\u20B90";
            buyBtn.href = "#";
            return;
        }

        const filesCount = totalClasses * totalSubjects * 20; 
        const mcqCount = totalClasses * totalSubjects * 500; 
        
        let baseNewPrice = 0;
        if (totalClasses === 1) {
            baseNewPrice = totalSubjects * 1499;
        } else {
            baseNewPrice = totalSubjects * 1999;
        }
        
        if (totalClasses === 2 && totalSubjects === 3) {
            baseNewPrice = 3999; 
        }

        const baseOldPrice = baseNewPrice * 2.5;

        fileDisplay.innerText = `${filesCount}+ PPT & Word Files`;
        mcqDisplay.innerText = `${mcqCount}+ Questions`;
        oldPriceLabel.innerText = `\u20B9${Math.round(baseOldPrice).toLocaleString('en-IN')}`;
        newPriceLabel.innerText = `\u20B9${Math.round(baseNewPrice).toLocaleString('en-IN')}`;

        const selectedClassesStr = [];
        if (check11) selectedClassesStr.push("Class 11");
        if (check12) selectedClassesStr.push("Class 12");

        const selectedSubsStr = [];
        if (subAccountancy) selectedSubsStr.push("Accountancy");
        if (subEconomics) selectedSubsStr.push("Economics");
        if (subBusiness) selectedSubsStr.push("Business Studies");

        const textMessage = `Hi Quicklet Education! I am interested in purchasing the Commerce Teacher Toolkit. 

Selected Bundle Details:
- Classes: ${selectedClassesStr.join(', ')}
- Subjects: ${selectedSubsStr.join(', ')}
- Est Price: \u20B9${Math.round(baseNewPrice).toLocaleString('en-IN')}

Please send me the purchase details and invoice link.`;

        buyBtn.href = `https://wa.me/9163681973?text=${encodeURIComponent(textMessage)}`;
    }

    // Toggle FAQ item visibility
    function toggleFaq(questionElement) {
        const item = questionElement.parentElement;
        const isActive = item.classList.contains('active');
        
        const container = document.getElementById('quicklet-commerce-lp');
        const allItems = container.querySelectorAll('.ql-faq-item');
        allItems.forEach(i => i.classList.remove('active'));
        
        if (!isActive) {
            item.classList.add('active');
        }
    }

    // Intersection Observer for Scroll animations
    document.addEventListener('DOMContentLoaded', () => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('ql-visible');
                }
            });
        }, {
            threshold: 0.1
        });

        const animatedElements = document.querySelectorAll('.ql-animate');
        animatedElements.forEach(el => observer.observe(el));
    });

    // Initialize scripts
    window.addEventListener('DOMContentLoaded', () => {
        switchFolder(0, document.querySelector('.ql-sidebar-tab'));
        updateEstimator();
        calculateSavings(3);
    });
    </script>
</body>
</html>
