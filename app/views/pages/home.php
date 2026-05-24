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
                        <div class="stats-row">
                            <div class="stat-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 3L1 9L12 15L21 10.09V17H23V9L12 3ZM12 12.8L4.22 8.5L12 4.2L19.78 8.5L12 12.8Z" fill="white"/><path d="M4 14.15V17.91C4 18.06 4.09 18.2 4.22 18.27L11.5 22.25C11.81 22.42 12.19 22.42 12.5 22.25L19.78 18.27C19.91 18.2 20 18.06 20 17.91V14.15L12 18.5L4 14.15Z" fill="white"/></svg>
                                <span>60000+ Content Sold</span>
                            </div>
                            <div class="stat-item">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M10 16.5L16 12L10 7.5V16.5ZM12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20Z" fill="white"/></svg>
                                <span>Interactive Courses</span>
                            </div>
                        </div>
                        <div class="stats-row">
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
                            <img src="/Quicklet/assets/images/categories/Brochure_1.jpg" alt="Colour Smart Booklets" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">COLOUR SMART BOOKLETS</h3>
                                <p class="flip-box-desc">PHYSICS | CHEMISTRY | MATHS Fully Customised Word Files (Digital)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 2 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_2.jpg" alt="NEET Colour Booklets" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">NEET COLOUR BOOKLETS</h3>
                                <p class="flip-box-desc">86 Sets of Colour Booklets, Fully Editable in MS-Word</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 3 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_3.jpg" alt="JEE, NEET Question Bank" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">QUESTION BANK</h3>
                                <p class="flip-box-desc">1.2 Lakh Solved Questions - Physics, Chemistry, Maths, Biology</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 4 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_4.jpg" alt="Foundation Premium Package" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">FOUNDATION PREMIUM PACKAGE</h3>
                                <p class="flip-box-desc">All 15+ Editable Content Types for Foundation Preparation</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 5 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_7.jpg" alt="Digital Teaching Style" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">NEW SESSION TEACHING STYLE</h3>
                                <p class="flip-box-desc">Animated Video Packages & Lifetime Access for Digital Teaching</p>
                            </div>
                        </div>
                    </div>

                    <!-- Flip Box 6 -->
                    <div class="flip-box">
                        <div class="flip-box-inner">
                            <img src="/Quicklet/assets/images/categories/Brochure_1.jpg" alt="More Study Materials" class="flip-box-img">
                            <div class="flip-box-overlay">
                                <h3 class="flip-box-title">MORE STUDY MATERIALS</h3>
                                <p class="flip-box-desc">Explore our full range of customizable booklets and question banks.</p>
                            </div>
                        </div>
                    </div>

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
</script>
