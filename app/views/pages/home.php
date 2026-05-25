<main id="main-content">

    <!-- ===================== HERO SECTION ===================== -->
    <section class="hero-section">
        <div class="hero-container">
            <div class="hero-row">

                <!-- Left Column: Image Slider -->
                <div class="hero-left anim-left">
                    <div class="hero-slider" id="heroSlider">
                        <div class="slider-track">
                            <div class="slide active">
                                <img src="/Quicklet/assets/images/hero/brochure-1.jpg" alt="Quicklet Brochure 1" class="slider-img">
                            </div>
                            <div class="slide">
                                <img src="/Quicklet/assets/images/hero/brochure-2.jpg" alt="Quicklet Brochure 2" class="slider-img">
                            </div>
                            <div class="slide">
                                <img src="/Quicklet/assets/images/hero/brochure-3.jpg" alt="Quicklet Brochure 3" class="slider-img">
                            </div>
                            <div class="slide">
                                <img src="/Quicklet/assets/images/hero/brochure-4.jpg" alt="Quicklet Brochure 4" class="slider-img">
                            </div>
                            <div class="slide">
                                <img src="/Quicklet/assets/images/hero/brochure-5.jpg" alt="Quicklet Brochure 5" class="slider-img">
                            </div>
                        </div>
                        <button class="slider-btn slider-prev" onclick="changeSlide(-1)" aria-label="Previous slide">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        </button>
                        <button class="slider-btn slider-next" onclick="changeSlide(1)" aria-label="Next slide">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <div class="slider-dots">
                            <button class="dot active" onclick="goToSlide(0)" aria-label="Slide 1"></button>
                            <button class="dot" onclick="goToSlide(1)" aria-label="Slide 2"></button>
                            <button class="dot" onclick="goToSlide(2)" aria-label="Slide 3"></button>
                            <button class="dot" onclick="goToSlide(3)" aria-label="Slide 4"></button>
                            <button class="dot" onclick="goToSlide(4)" aria-label="Slide 5"></button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Text Content -->
                <div class="hero-right">
                    <h1 class="hero-title anim-right">
                        <span class="text-green">We Provide</span> Educational<br>
                        Contents To <span class="text-green">Grow</span><br>
                        Educational Institutes
                    </h1>
                    <div class="hero-logo-box anim-up delay-1">
                        <img src="/Quicklet/assets/images/logo/quicklet-logo.png" alt="Quicklet — Let's Start Learning">
                    </div>
                    <h2 class="hero-subtitle anim-up delay-2">Editable Study Materials In Word &amp; PDF</h2>
                    <p class="hero-description anim-up delay-3">Board | JEE | NEET | Foundation</p>
                    <div class="hero-actions anim-up delay-4">
                        <a href="/Quicklet/contact" class="btn-solid-purple">Contact Us</a>
                        <a href="#" class="btn-outline-purple">View Brochure</a>
                    </div>
                    <div class="hero-stats anim-up delay-5">
                        <div class="hero-stats-row">
                            <div class="stat-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3ZM12 12.8L4.22 8.5L12 4.2L19.78 8.5L12 12.8Z" fill="white"/><path d="M4 14.15V17.91C4 18.06 4.09 18.2 4.22 18.27L11.5 22.25C11.81 22.42 12.19 22.42 12.5 22.25L19.78 18.27C19.91 18.2 20 18.06 20 17.91V14.15L12 18.5L4 14.15Z" fill="white"/></svg>
                                <span>60000+ Content Sold</span>
                            </div>
                            <div class="stat-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10 16.5L16 12L10 7.5V16.5ZM12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z" fill="white"/></svg>
                                <span>Interactive Courses</span>
                            </div>
                        </div>
                        <div class="hero-stats-row">
                            <div class="stat-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M16 11C17.66 11 18.99 9.66 18.99 8C18.99 6.34 17.66 5 16 5C14.34 5 13 6.34 13 8C13 9.66 14.34 11 16 11ZM8 11C9.66 11 10.99 9.66 10.99 8C10.99 6.34 9.66 5 8 5C6.34 5 5 6.34 5 8C5 9.66 6.34 11 8 11ZM8 13C5.67 13 1 14.17 1 16.5V19H15V16.5C15 14.17 10.33 13 8 13ZM16 13C15.71 13 15.38 13.02 15.03 13.05C16.19 13.89 17 15.02 17 16.5V19H23V16.5C23 14.17 18.33 13 16 13Z" fill="white"/></svg>
                                <span>5 Lakhs+ Students Benefitted</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- SVG Wave Divider -->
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

    <!-- ===================== ABOUT US SECTION ===================== -->

    <!-- About Banner: Yellow with curved bottom shape divider -->
    <div class="about-banner">
        <div class="about-banner__content">
            <h2 class="about-banner__title">About Us</h2>
            <p class="about-banner__subtitle">We're on a mission to deliver engaging, curated courses at a reasonable price.</p>
        </div>
        
        <!-- Curved bottom divider (matches white content background) -->
        <div class="about-banner__curve-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                <path class="about-curve-fill" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
            </svg>
        </div>
    </div>

    <!-- About Content -->
    <section class="about-content">
        <div class="about-container">
            <div class="about-row">

                <!-- Left: Heading, description, button -->
                <div class="about-left anim-left">
                    <h2 class="about-heading">
                        <span class="about-heading__brand">Quicklet Education Pvt. Ltd.</span>
                        is Customised Smart Booklet Making Company.
                    </h2>
                    <p class="about-description">
                        We provide <strong>Editable Study Materials</strong> in fully customizable Word and PDF formats, including
                        <strong>Smart Booklets, Resource Booklets, PowerPoint Presentation Digital Slides, Quick Revision Mind Maps, and Question Banks</strong>.
                        Our study materials are available in <strong>printed or soft copy study materials</strong> format and come with a
                        <strong>copyright license</strong> for educational institutes worldwide.
                    </p>
                    <a href="/Quicklet/about" class="btn-about-more">More About Us</a>
                </div>

                <!-- Right: Illustration with Courses card overlaid -->
                <div class="about-right anim-right">
                    <div class="about-illus-wrap">
                        <img src="/Quicklet/assets/images/about/about-illustration.png" alt="Quicklet illustration" class="about-illustration">
                        <!-- Courses card overlaid on the illustration -->
                        <div class="courses-card">
                            <h3 class="courses-card__title">Courses We Offer</h3>
                            <ul class="courses-card__list">
                                <li><span class="courses-card__check">✔</span> JEE</li>
                                <li><span class="courses-card__check">✔</span> NEET</li>
                                <li><span class="courses-card__check">✔</span> XI | XII</li>
                                <li><span class="courses-card__check">✔</span> FOUNDATION</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===================== TOP CATEGORIES SECTION ===================== -->
    <section class="categories-section">
        <!-- Magenta Top Banner -->
        <div class="categories-banner">
            <div class="categories-banner__content">
                <h2 class="categories-banner__title">Top Categories</h2>
                <p class="categories-banner__subtitle">Custom Booklets to Boost Academic Excellence</p>
            </div>
            
            <!-- White Curve Divider (bottom of magenta banner) -->
            <div class="categories-banner__curve-bottom">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" preserveAspectRatio="none">
                    <path class="categories-curve-fill" d="M1000,4.3V0H0v4.3C0.9,23.1,126.7,99.2,500,100S1000,22.7,1000,4.3z"></path>
                </svg>
            </div>
        </div>

        <!-- Categories Grid Content -->
        <div class="categories-content">
            <div class="categories-container">
                <div class="categories-grid">
                    
                    <!-- Flip Box 1 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/1.FIRST-LOOK-UP.jpeg" alt="Colour Smart Booklets" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">COLOUR SMART BOOKLETS</h3>
                                <p class="flip-box-desc">PHYSICS | CHEMISTRY | MATHS<br>Fully Customised Word Files (Digital)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 2 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/2.FIRST-LOOK-UP.jpeg" alt="NEET Colour Booklets" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">NEET COLOUR BOOKLETS</h3>
                                <p class="flip-box-desc">86 Sets of Colour Booklets, Fully Editable in MS-Word</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 3 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_3.jpg" alt="QUESTION BANK (1.2 LAKH SOLVED)" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">QUESTION BANK (1.2 LAKH SOLVED)</h3>
                                <p class="flip-box-desc">PHYSICS | CHEMISTRY | MATHS | BIOLOGY<br>(Separated JEE | NEET & Adv. Level)<br>Fully Customised Word Files (Digital)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 4 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/4.-FRONT-LOOK-UP.jpeg" alt="Colour Smart Booklets" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">COLOUR SMART BOOKLETS</h3>
                                <p class="flip-box-desc">PHYSICS | CHEMISTRY | MATHS | BIOLOGY<br>25-36 Sets of Booklets with Editable Covers</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 5 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/5.ANIMATION-BASED-FHD-PPTs-front-look-up.jpeg" alt="DIGITAL PPT SLIDES" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">DIGITAL PPT SLIDES</h3>
                                <p class="flip-box-desc">(POWERPOINT PRESENTATION)<br>PHYSICS | CHEMISTRY | MATHS | BIOLOGY<br>Fully Editable Slides with Solved Questions</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 6 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/6.ANIMATION-VIDEOS-FRONT-LOOK-UP.jpeg" alt="ANIMATION VIDEOS" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">ANIMATION VIDEOS</h3>
                                <p class="flip-box-desc">FOR KG - CLASS 12<br>(Full Series HD Video)</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- ===================== CUSTOMISABLE BANNER SECTION ===================== -->
    <section class="customisable-banner">
        <div class="customisable-container">
            <div class="custom-divider"></div>
            
            <h2 class="subjects-heading">
                PHYSICS <span class="red-pipe">|</span> CHEMISTRY <span class="red-pipe">|</span> MATHS <span class="red-pipe">|</span> BIOLOGY
            </h2>
            
            <div class="customisable-row">
                <div class="customisable-box">
                    <h3>FULLY CUSTOMISABLE STUDY MATERIAL</h3>
                </div>
                <div class="exams-heading">
                    JEE <span class="red-pipe">|</span> NEET <span class="red-pipe">|</span> BOARDS
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== EDITABLE CONTENTS SECTION ===================== -->
    <section class="editable-section">
        <div class="editable-container">
            <div class="editable-row">
                <!-- Left Column -->
                <div class="editable-left">
                    <h2 class="editable-heading">Our <span>Editable</span> White Labelled Contents</h2>
                    <div class="editable-list">
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/1-1.png" alt="All In One Colour Smart Booklets" class="editable-icon">
                            <span class="editable-text">All In One Colour Smart Booklets</span>
                        </div>
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/2-1.png" alt="Neet Colour Smart Booklets" class="editable-icon">
                            <span class="editable-text">Neet Colour Smart Booklets</span>
                        </div>
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/3-1.png" alt="Foundation Olympiad Resource Booklets" class="editable-icon">
                            <span class="editable-text">Foundation Olympiad Resource Booklets</span>
                        </div>
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/4.png" alt="Foundation Crash Course Booklets" class="editable-icon">
                            <span class="editable-text">Foundation Crash Course Booklets</span>
                        </div>
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/5.png" alt="Digital PPT Slides" class="editable-icon">
                            <span class="editable-text">Digital PPT Slides</span>
                        </div>
                        <div class="editable-item">
                            <img src="/Quicklet/assets/images/categories/logo.gif" alt="Animation Videos" class="editable-icon">
                            <span class="editable-text">Animation Videos</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="editable-right">
                    <img src="/Quicklet/assets/images/certificate.jpeg" alt="India 500 Startup Award Certificate" class="editable-certificate">
                </div>
            </div>

            <!-- Stats Row -->
            <div class="stats-row">
                <div class="stat-col logo-col">
                    <h3 class="trusted-heading">Trusted By -</h3>
                    <img src="/Quicklet/assets/images/QUICKLET_LOGO_ORIGINAL.png" alt="Quicklet Logo" class="stat-logo">
                </div>
                <div class="stat-col text-col">
                    <span class="stat-number">5,000+</span>
                    <span class="stat-label">Institutions</span>
                </div>
                <div class="stat-col text-col">
                    <span class="stat-number">10,000+</span>
                    <span class="stat-label">Individual Teachers</span>
                </div>
                <div class="stat-col text-col">
                    <span class="stat-number">5 Lakhs +</span>
                    <span class="stat-label">Students</span>
                </div>
            </div>
            
        </div>
    </section>

    <!-- ===================== TESTIMONIALS SECTION ===================== -->
    <section class="testimonials-section">
        <div class="testimonials-container">
            <div class="testimonials-row">
                <!-- Video Column -->
                <div class="testimonials-video-col">
                    <video class="testimonials-video" src="https://quicklet.co.in/wp-content/uploads/2025/02/VID-20250201-WA0022.mp4" controls preload="metadata" controlslist="nodownload"></video>
                </div>
                
                <!-- Slider Column -->
                <div class="testimonials-slider-col">
                    <div class="testimonials-slider" id="testimonialsSlider">
                        <div class="test-slider-track" id="testSliderTrack">
                            <!-- Testimonial 1 -->
                            <div class="test-slide active">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Great Work</h3>
                                    <p class="test-desc">Quicklet’s Smart Booklets have transformed the way we prepare our students for competitive exams. The concise yet comprehensive content, along with mind maps and digital slides, makes learning much more effective. Our success rate has significantly improved!</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/4ad692a9-edd7-4dfe-9fbd-b474b79a5dea.jpeg" alt="Galaxy Coaching Classes" class="test-author-img">
                                        <span class="test-author-name">Galaxy Coaching Classes</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Testimonial 2 -->
                            <div class="test-slide">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Perfect</h3>
                                    <p class="test-desc">As an institution committed to academic excellence, we found Quicklet’s Resource Booklets to be a game-changer. The ability to customize and get fully editable content has helped our faculty enhance their teaching methods and streamline exam preparations.</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/e8738612-b1cd-49b0-b4ad-246cff8bd3bc.jpeg" alt="Brilliant Group Of Institutions" class="test-author-img">
                                        <span class="test-author-name">Brilliant Group Of Institutions</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Testimonial 3 -->
                            <div class="test-slide">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Service Good</h3>
                                    <p class="test-desc">Quicklet’s Question Banks and Quick Revision Mind Maps have made exam preparation stress-free for our students. The structured content helps them grasp concepts faster and revise efficiently. Highly recommended for schools looking for high-quality educational materials.</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/f12ec164-5a22-45e2-9522-e0d34be07b86.jpeg" alt="StudyWaves.in" class="test-author-img">
                                        <span class="test-author-name">StudyWaves.in</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial 4 -->
                            <div class="test-slide">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Work Hard</h3>
                                    <p class="test-desc">"Our students are performing better in JEE and NEET exams, thanks to the concise and well-structured Quick Revision Mind Maps provided by Quicklet."</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/e87b43d6-8184-4cb5-a70a-d4967f41286e.jpeg" alt="Hayat Coaching Center" class="test-author-img">
                                        <span class="test-author-name">Hayat Coaching Center</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial 5 -->
                            <div class="test-slide">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Excellent Platform</h3>
                                    <p class="test-desc">We partnered with Quicklet Education to integrate their digital slides and question banks into our online learning platform. The results have been outstanding—student engagement and retention have significantly improved!</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/09d5b20c-ff83-4318-a9e2-8abec419f643.jpeg" alt="Wisdom Group of Institution" class="test-author-img">
                                        <span class="test-author-name">Wisdom Group of Institution</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Testimonial 6 -->
                            <div class="test-slide">
                                <div class="test-card">
                                    <div class="test-quote-icon">“</div>
                                    <h3 class="test-title">Highly Customizable</h3>
                                    <p class="test-desc">Quicklet’s fully editable content has given us the flexibility to create customized study materials tailored to our curriculum. The professionally designed booklets and PowerPoint slides have saved us time and effort while maintaining high-quality standards.</p>
                                    <div class="test-author">
                                        <img src="https://quicklet.co.in/wp-content/uploads/2025/02/dc6d67b5-d2d5-411e-84e1-65418f34aff6-1.jpeg" alt="New Crystal Academy" class="test-author-img">
                                        <span class="test-author-name">New Crystal Academy</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="test-slider-dots">
                            <button class="test-dot active" onclick="goTestSlide(0)" aria-label="Slide 1"></button>
                            <button class="test-dot" onclick="goTestSlide(1)" aria-label="Slide 2"></button>
                            <button class="test-dot" onclick="goTestSlide(2)" aria-label="Slide 3"></button>
                            <button class="test-dot" onclick="goTestSlide(3)" aria-label="Slide 4"></button>
                            <button class="test-dot" onclick="goTestSlide(4)" aria-label="Slide 5"></button>
                            <button class="test-dot" onclick="goTestSlide(5)" aria-label="Slide 6"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slanted divider bottom -->
        <div class="testimonials-shape-bottom">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2600 131.1" preserveAspectRatio="none">
                <path class="elementor-shape-fill" fill="#ffffff" d="M0 0L2600 0 2600 69.1 0 0z"></path>
                <path class="elementor-shape-fill" fill="#ffffff" style="opacity:0.5" d="M0 0L2600 0 2600 69.1 0 69.1z"></path>
                <path class="elementor-shape-fill" fill="#ffffff" style="opacity:0.25" d="M2600 0L0 0 0 130.1 2600 69.1z"></path>
            </svg>
        </div>
    </section>

    <!-- ===================== ADVANTAGES SECTION ===================== -->
    <section class="advantages-section">
        <div class="advantages-container">
            <div class="advantages-row">
                <!-- Left: Image -->
                <div class="advantages-image-col">
                    <img src="https://quicklet.co.in/wp-content/uploads/2025/02/portrait-happy-female-student-sitting-desk_1262-5325.avif" alt="Happy female student" class="advantages-img">
                </div>
                <!-- Right: Content -->
                <div class="advantages-content-col">
                    <h2 class="advantages-title">
                        <span class="text-purple-light">Advantages :</span><br>
                        Empowering Smarter Learning, Digitally
                    </h2>
                    <p class="advantages-desc">
                        Unlock expanded learning opportunities, collaborative experiences, personalized education, and high-quality learning products—all designed to make students smarter. Call us for a free sample at <a href="tel:+919163681973">+91-91636-81973</a>!
                    </p>
                    <ul class="advantages-list">
                        <li>
                            <div class="adv-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <span>Digital Learning Makes Students Smarter</span>
                        </li>
                        <li>
                            <div class="adv-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <span>Quality Learning Products</span>
                        </li>
                        <li>
                            <div class="adv-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <span>Expanded Learning Opportunities</span>
                        </li>
                        <li>
                            <div class="adv-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <span>Personalized Learning</span>
                        </li>
                        <li>
                            <div class="adv-icon"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>
                            <span>Collaborative Learning</span>
                        </li>
                    </ul>
                    <a href="/Quicklet/shop" class="btn-explore">Explore Our Booklets</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== WHY LEARN SECTION ===================== -->
    <section class="why-learn-section">
        <div class="why-learn-shape-top">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2600 131.1" preserveAspectRatio="none">
                <path fill="#ffffff" d="M0 0L2600 0 2600 69.1 0 0z"></path>
                <path fill="#ffffff" style="opacity:0.5" d="M0 0L2600 0 2600 69.1 0 69.1z"></path>
                <path fill="#ffffff" style="opacity:0.25" d="M2600 0L0 0 0 130.1 2600 69.1z"></path>
            </svg>
        </div>
        <div class="why-learn-container">
            <h2 class="why-learn-title">Why learn with our courses?</h2>
            
            <div class="why-learn-grid">
                <!-- Card 1 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="12" rx="2" ry="2"></rect>
                            <line x1="2" y1="20" x2="22" y2="20"></line>
                            <circle cx="8" cy="10" r="2"></circle>
                            <path d="M6 16v-1a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v1"></path>
                            <polygon points="14 8 18 10 14 12 14 8"></polygon>
                        </svg>
                    </div>
                    <h3 class="why-card-title">Smarter Learning<br>Experience</h3>
                    <p class="why-card-desc">Our digital learning solutions are designed to enhance students' understanding and retention, making learning more engaging and effective.</p>
                </div>
                
                <!-- Card 2 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="4" width="12" height="16" rx="1"></rect>
                            <rect x="8" y="2" width="12" height="16" rx="1"></rect>
                            <line x1="6" y1="8" x2="8" y2="8"></line>
                            <line x1="6" y1="12" x2="8" y2="12"></line>
                            <circle cx="14" cy="10" r="3"></circle>
                            <line x1="11" y1="10" x2="17" y2="10"></line>
                            <line x1="14" y1="7" x2="14" y2="13"></line>
                        </svg>
                    </div>
                    <h3 class="why-card-title">Flexible Learning<br>Opportunities</h3>
                    <p class="why-card-desc">Access courses anytime, anywhere, fitting education seamlessly into your schedule.</p>
                </div>
                
                <!-- Card 3 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="7" r="3"></circle>
                            <path d="M12 10c-3 0-5 2-5 5v2h10v-2c0-3-2-5-5-5z"></path>
                            <rect x="14" y="14" width="8" height="6" rx="1"></rect>
                            <circle cx="18" cy="17" r="1"></circle>
                        </svg>
                    </div>
                    <h3 class="why-card-title">Collaborative<br>Approach</h3>
                    <p class="why-card-desc">Encourage peer-to-peer interaction, discussion, and teamwork, creating a richer learning environment.</p>
                </div>

                <!-- Card 4 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    </div>
                    <h3 class="why-card-title">High-Quality<br>Materials</h3>
                    <p class="why-card-desc">Our courses are built with top-tier resources, ensuring that students get only the best tools for success.</p>
                </div>

                <!-- Card 5 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <h3 class="why-card-title">Personalized<br>Education</h3>
                    <p class="why-card-desc">Tailored content and learning paths to meet each student's unique needs, making learning more relevant and impactful.</p>
                </div>

                <!-- Card 6 -->
                <div class="why-card">
                    <div class="why-icon">
                        <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#00e676" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="12" y1="3" x2="12" y2="21"></line>
                            <path d="M3 12h18"></path>
                            <path d="M12 3c-4.97 0-9 4.03-9 9s4.03 9 9 9"></path>
                            <path d="M12 3c4.97 0 9 4.03 9 9s-4.03 9-9 9"></path>
                        </svg>
                    </div>
                    <h3 class="why-card-title">Cost-Free<br>Trial</h3>
                    <p class="why-card-desc">Get a feel for the quality of our courses with a free sample. Reach out to us at +91-91636-81973!</p>
                </div>
            </div>
        </div>
    </section>

</main>

<script>
(function () {
    const slider = document.getElementById('heroSlider');
    const slides = slider.querySelectorAll('.slide');
    const dots   = slider.querySelectorAll('.dot');
    let current  = 0;
    let timer    = null;

    function show(idx) {
        slides[current].classList.add('exit');
        slides[current].classList.remove('active');
        dots[current].classList.remove('active');
        const prev = current;
        current = ((idx % slides.length) + slides.length) % slides.length;
        slides[current].classList.add('active');
        slides[current].classList.remove('exit');
        dots[current].classList.add('active');
        setTimeout(function () { slides[prev].classList.remove('exit'); }, 700);
    }

    window.changeSlide = function (dir) { resetTimer(); show(current + dir); };
    window.goToSlide   = function (idx) { resetTimer(); show(idx); };

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(function () { show(current + 1); }, 4500);
    }
    resetTimer();
}());

// Testimonials Slider Logic
let currentTestSlide = 0;
function goTestSlide(index) {
    currentTestSlide = index;
    const track = document.getElementById('testSliderTrack');
    const testSlides = track.querySelectorAll('.test-slide');
    const testDots = document.querySelectorAll('.test-dot');
    
    // Centered Layout: Slides are 75% wide. 
    // To center slide index, we translate by -index * 75% + 12.5% offset.
    track.style.transform = `translateX(calc(-${index * 75}% + 12.5%))`;
    
    testSlides.forEach((slide, i) => {
        slide.classList.remove('active');
        if (i === index) slide.classList.add('active');
    });
    
    testDots.forEach((dot, i) => {
        dot.classList.remove('active');
        if (i === index) dot.classList.add('active');
    });
}

// Auto advance testimonials slider every 6 seconds
setInterval(() => {
    let nextIndex = currentTestSlide + 1;
    if (nextIndex >= 6) nextIndex = 0;
    goTestSlide(nextIndex);
}, 6000);

// Initialize on load
document.addEventListener('DOMContentLoaded', () => {
    goTestSlide(0);
});
</script>
