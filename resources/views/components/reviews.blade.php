<section id="reviews" class="section"
    aria-label="Client reviews for R2 Photography — 5 star rated wedding photographer in Sanchore Rajasthan">
    <div class="section-body">
        <div class="reviews-header">
            <div>
                <div class="section-label reveal">What Clients Say</div>
                <h2 class="section-title reveal reveal-delay-1">Client <em>Reviews</em></h2>
            </div>
            <div class="reviews-rating reveal" aria-label="Overall rating: 5 out of 5 stars based on 47 Google reviews">
                <div class="rating-score">5.0</div>
                <div class="rating-right">
                    <div class="rating-stars" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                        <svg viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" /></svg>
                    </div>
                    <div class="rating-count">Based on 47+ client reviews</div>
                    <div class="rating-source" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 8v4l3 3" />
                        </svg>
                        Client Reviews
                    </div>
                </div>
            </div>
        </div>

        <div class="reviews-grid">
            @foreach($reviews as $review)
                <article class="review-card reveal" itemscope itemtype="https://schema.org/Review">
                    <meta itemprop="itemReviewed" content="R2 Photography Sanchore">
                    <div class="review-header">
                        <div class="review-avatar" style="background:linear-gradient(135deg,#2C7E7E,#4DB8B8)" aria-hidden="true">{{ $review->initial }}</div>
                        <div>
                            <div class="review-name" itemprop="author">{{ $review->reviewer_name }}</div>
                            <div class="review-meta">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" />
                                    <path d="M12 8v4l3 3" />
                                </svg>
                                <time itemprop="datePublished" datetime="{{ $review->created_at->format('Y-m-d') }}">{{ $review->created_at->diffForHumans() }}</time> &middot; Verified Client
                            </div>
                        </div>
                    </div>
                    <div class="review-stars" aria-label="{{ $review->rating }} out of 5 stars" itemprop="reviewRating" itemscope itemtype="https://schema.org/Rating">
                        <meta itemprop="ratingValue" content="{{ $review->rating }}">
                        <meta itemprop="bestRating" content="5">
                        @for($i = 0; $i < 5; $i++)
                            <svg viewBox="0 0 24 24" fill="{{ $i < $review->rating ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1">
                                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                            </svg>
                        @endfor
                    </div>
                    <p class="review-text" itemprop="reviewBody">{{ $review->text }}</p>
                    @if($review->service)
                        <span class="review-badge">{{ $review->service }}</span>
                    @endif
                </article>
            @endforeach
        </div>
    </div>
</section>
