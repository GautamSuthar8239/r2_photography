<nav id="navbar">
    <a href="/" class="nav-logo">
        <div class="nav-logo-badge">
            <img src="{{ asset('logo/og-image.png') }}" alt="R2 Logo" fetchpriority="high" decoding="async"
                onerror="this.style.display='none';this.parentElement.innerHTML='<span style=\'font-family:serif;color:#fff;font-size:1rem;font-weight:700\'>R2</span>'">
        </div>
        <div class="nav-logo-text">
            R2 Photography
            <span>Sanchore &middot; Rajasthan</span>
        </div>
    </a>

    <ul class="nav-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#testimonials">Stories</a></li>
        <li><a href="#reviews">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
    </ul>

    <a href="#contact" class="nav-cta">Book Now</a>

    <button class="hamburger" id="menuBtn" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
    </button>
</nav>

<div class="mobile-menu" id="mobileMenu" aria-hidden="true">
    <div class="mobile-menu-inner">
        <a href="#hero" onclick="closeMobile()">Home</a>
        <a href="#about" onclick="closeMobile()">About</a>
        <a href="#portfolio" onclick="closeMobile()">Portfolio</a>
        <a href="#services" onclick="closeMobile()">Services</a>
        <a href="#testimonials" onclick="closeMobile()">Stories</a>
        <a href="#reviews" onclick="closeMobile()">Reviews</a>
        <a href="#contact" onclick="closeMobile()">Contact</a>
        <div class="mobile-menu-cta">
            <a href="#contact" onclick="closeMobile()">Book a Session</a>
        </div>
    </div>
</div>
