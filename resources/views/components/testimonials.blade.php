<section id="testimonials" class="section" aria-label="Client testimonials for R2 Photography Sanchore Rajasthan">
    <div class="section-body">
        <div class="testimonials-header">
            <div class="section-label light reveal" style="justify-content:center">Client Stories</div>
            <h2 class="section-title light reveal reveal-delay-1">Moments They <em>Remember</em></h2>
        </div>

        <div class="testimonials-slider reveal" role="region" aria-label="Client testimonials slider">
            <div class="testimonials-track" id="testimonialTrack">
                @foreach($testimonials as $index => $testimonial)
                    <div class="testimonial-slide" role="group" aria-label="Testimonial {{ $loop->iteration }} of {{ $loop->count }}">
                        <div class="testimonial-card">
                            <svg class="testimonial-quote-icon" viewBox="0 0 40 40" fill="currentColor" aria-hidden="true">
                                <path d="M0 20C0 9 7 2 18 0l2 4C12 6 8 10 8 16h6v14H0V20zm22 0C22 9 29 2 40 0l2 4c-8 2-12 6-12 12h6v14H22V20z" />
                            </svg>
                            <div class="testimonial-stars" aria-label="{{ $testimonial->rating }} out of 5 stars">
                                @for($i = 0; $i < 5; $i++)
                                    {{ $i < $testimonial->rating ? '★' : '☆' }}
                                @endfor
                            </div>
                            <blockquote class="testimonial-text">{{ $testimonial->text }}</blockquote>
                            <div class="testimonial-author">
                                <div class="testimonial-avatar" aria-hidden="true">{{ $testimonial->initial }}</div>
                                <div class="testimonial-author-info">
                                    <div class="testimonial-name">{{ $testimonial->client_name }}</div>
                                    <div class="testimonial-role">{{ $testimonial->role }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="slider-dots" id="sliderDots" role="tablist" aria-label="Testimonial navigation">
                @foreach($testimonials as $index => $testimonial)
                    <button class="dot {{ $loop->first ? 'active' : '' }}" onclick="goToSlide({{ $index }})"
                        aria-label="Go to testimonial {{ $loop->iteration }}" role="tab"
                        aria-selected="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>

            <div class="slider-arrows">
                <button class="arrow-btn" onclick="prevSlide()" aria-label="Previous testimonial">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                        <path d="M15 18l-6-6 6-6" />
                    </svg>
                </button>
                <button class="arrow-btn" onclick="nextSlide()" aria-label="Next testimonial">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round">
                        <path d="M9 18l6-6-6-6" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>
