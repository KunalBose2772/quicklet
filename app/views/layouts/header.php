<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quicklet - Home</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Main Custom CSS -->
    <link rel="stylesheet" href="/Quicklet/assets/css/main.css">
</head>
<body>

<header class="site-header">
    <!-- Part 1: Left Purple Area -->
    <div class="header-left-purple"></div>
    
    <!-- Part 2: Logo Area (White Background) -->
    <div class="header-logo-area">
        <a href="/Quicklet/" class="logo-link">
            <img src="/Quicklet/assets/images/logo/quicklet-logo.png" alt="Quicklet Logo" class="logo-img">
        </a>
    </div>
    
    <!-- Part 3: Right Purple Area (Nav & Cart) -->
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
            
            <!-- Mobile Hamburger Button (Hidden on Desktop) -->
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
        <img src="/Quicklet/assets/images/logo/quicklet-logo.png" alt="Quicklet Logo" class="offcanvas-logo">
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

<script>
    function toggleMobileMenu() {
        document.getElementById('mobileMenu').classList.toggle('active');
        document.body.classList.toggle('menu-open');
    }
</script>
