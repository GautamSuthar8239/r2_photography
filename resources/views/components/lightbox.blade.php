<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Photo viewer"
    onclick="closeLightbox(event)">
    <div class="lightbox-inner" id="lightboxInner">
        <div class="lightbox-placeholder" id="lightboxTitle">Photo</div>
        <div class="lightbox-details" id="lightboxDetails">
            <div class="lightbox-cat" id="lightboxCat">Category</div>
            <h3 class="lightbox-title" id="lightboxLabel">Title</h3>
            <p class="lightbox-desc" id="lightboxDesc">Description goes here...</p>
        </div>
    </div>
    <button class="lightbox-close" onclick="closeLightbox()" aria-label="Close photo viewer">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
            <path d="M18 6L6 18M6 6l12 12" />
        </svg>
    </button>
</div>

<button class="top-btn" id="topBtn" onclick="window.scrollTo({top:0,behavior:'smooth'})"
    aria-label="Back to top of page">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15" />
    </svg>
</button>
