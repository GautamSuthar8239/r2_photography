<section id="hero" aria-label="R2 Photography — Wedding Photographer in Sanchore, Rajasthan" data-tagline="हर क्लिक में बस एक बात — आपके सपनों की कहानी।">
    <div class="hero-light"></div>
    <div class="hero-bg"></div>
    <div class="hero-grain"></div>
    <div class="hero-grid"></div>
    <div class="hero-particles">
        <i></i><i></i><i></i><i></i><i></i>
        <i></i><i></i><i></i><i></i><i></i>
        <i></i><i></i><i></i><i></i><i></i>
        <i></i><i></i><i></i><i></i><i></i>
    </div>
    <div class="hero-content">
        <div class="hero-eyebrow">Wedding &amp; Portrait Photographer &middot; Sanchore, Rajasthan</div>
        <h1 class="hero-title">
            <span class="hero-word">R2</span>
            <span class="hero-word hero-word-last">Photography</span>
        </h1>
        <p style="position:absolute;width:1px;height:1px;overflow:hidden;opacity:0;pointer-events:none;">
            Best wedding photographer in Sanchore, Jalore, Rajasthan. Professional pre-wedding shoots,
            portrait photography, event coverage and drone photography by R2 Photography.
        </p>
        <p class="hero-tagline" id="hero-tagline"></p>
        <p class="hero-sub">
            Two Eyes. One Vision.<br>
            Ranjeet &amp; Creative Jasu &middot; Sanchore, Rajasthan
        </p>
        <div class="hero-btns">
            <a href="#portfolio" class="btn-primary" aria-label="View our wedding and portrait photography portfolio">
                View Portfolio
            </a>
            <a href="#contact" class="btn-outline" aria-label="Book a photography session with R2 Photography">
                Book a Session
            </a>
        </div>
    </div>
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

@push('scripts')
<script>
(function() {
    var hero = document.getElementById('hero');
    var tagline = hero.getAttribute('data-tagline');
    var el = document.getElementById('hero-tagline');
    var i = 0;
    function type() {
        if (i < tagline.length) {
            el.textContent += tagline.charAt(i);
            i++;
            setTimeout(type, 50 + Math.random() * 30);
        }
    }
    setTimeout(type, 1400);
})();
</script>
@endpush
