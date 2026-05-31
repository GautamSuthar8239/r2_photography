<section id="portfolio" class="section section-alt"
    aria-label="R2 Photography Portfolio — Wedding, Portrait and Pre-Wedding Photography Sanchore Rajasthan">
    <div class="section-body">
        <div class="portfolio-header">
            <div>
                <div class="section-label reveal">Our Work</div>
                <h2 class="section-title reveal reveal-delay-1">Our <em>Portfolio</em></h2>
            </div>
            <div class="portfolio-filters reveal" aria-label="Filter photography portfolio by category">
                <button class="filter-btn active" onclick="filterPortfolio(this,'all')" aria-pressed="true">All</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'wedding')"
                    aria-pressed="false">Weddings</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'prewedding')"
                    aria-pressed="false">Pre-Wedding</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'bridal')" aria-pressed="false">Bridal</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'portrait')"
                    aria-pressed="false">Portraits</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'fashion')"
                    aria-pressed="false">Fashion</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'commercial')"
                    aria-pressed="false">Commercial</button>
                <button class="filter-btn" onclick="filterPortfolio(this,'event')" aria-pressed="false">Events</button>
            </div>
        </div>

        <div class="portfolio-masonry" id="portfolioGrid" role="list" aria-label="Photography portfolio gallery">
            @foreach ($portfolios as $portfolio)
                <article class="portfolio-item reveal" role="listitem" data-cat="{{ $portfolio->category }}"
                    onclick="openLightbox(
                        '{{ $portfolio->title }}',
                        '{{ $portfolio->image_url }}',
                        '{{ $portfolio->description }}'
                    )"
                    aria-label="View: {{ $portfolio->title }} by R2 Photography">
                    <div class="photo-wrap">
                        <img src="{{ $portfolio->image_url }}" loading="lazy" decoding="async"
                            alt="{{ $portfolio->description ?? $portfolio->title }}" width="800" height="1000"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.add('show');">
                        <div class="photo-placeholder" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round">
                                <path d="M12 2l2 4h4l-3 3 1 4-4-2-4 2 1-4-3-3h4z" />
                            </svg>
                            <span>{{ $portfolio->category_label }}</span>
                        </div>
                    </div>
                    <div class="portfolio-overlay" aria-hidden="true">
                        <div class="overlay-tag">{{ $portfolio->category_label }}</div>
                        <div class="portfolio-overlay-text">
                            <h4>{{ $portfolio->title }}</h4>
                        </div>
                    </div>
                    <div class="overlay-view" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                            <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                        </svg>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="portfolio-cta reveal">
            <a href="#contact" class="btn-teal"
                aria-label="Book a photography session with R2 Photography Sanchore Rajasthan">
                Book Your Session
            </a>
        </div>
    </div>
</section>
