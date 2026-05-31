<?php

use App\Http\Controllers\HomeController;
use App\Models\Inquiry;
use App\Models\Review;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/robots.txt', fn () => Response::make("User-agent: *\nAllow: /\nSitemap: https://r2photography.in/sitemap.xml\n", 200, ['Content-Type' => 'text/plain']));

Route::get('/sitemap.xml', function () {
    $pages = [
        ['loc' => url('/'), 'lastmod' => now()->toDateString(), 'priority' => '1.0', 'changefreq' => 'weekly'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($pages as $page) {
        $xml .= "  <url>\n";
        $xml .= "    <loc>{$page['loc']}</loc>\n";
        $xml .= "    <lastmod>{$page['lastmod']}</lastmod>\n";
        $xml .= "    <priority>{$page['priority']}</priority>\n";
        $xml .= "    <changefreq>{$page['changefreq']}</changefreq>\n";
        $xml .= "  </url>\n";
    }
    $xml .= '</urlset>';

    return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
});

Route::post('/enquiry', [HomeController::class, 'storeEnquiry'])->name('enquiry.store');

Route::post('/review', [HomeController::class, 'storeReview'])->name('review.store');

// Email previews (remove in production)
Route::get('/preview/email/inquiry', function () {
    $inquiry = Inquiry::latest()->first() ?? new Inquiry([
        'name' => 'Test Client',
        'phone' => '+91 98765 43210',
        'email' => 'client@example.com',
        'service' => 'Wedding Photography',
        'event_date' => '2026-12-15',
        'message' => 'We loved your portfolio! Would love to book you for our wedding.',
        'created_at' => now(),
    ]);
    return new App\Mail\NewInquiry($inquiry);
});

Route::get('/preview/email/inquiry-confirmation', function () {
    $inquiry = Inquiry::latest()->first() ?? new Inquiry([
        'name' => 'Test Client',
        'phone' => '+91 98765 43210',
        'email' => 'client@example.com',
        'service' => 'Wedding Photography',
        'event_date' => '2026-12-15',
        'message' => 'We loved your portfolio! Would love to book you for our wedding.',
        'created_at' => now(),
    ]);
    return new App\Mail\InquiryConfirmation($inquiry);
});

Route::get('/preview/email/review', function () {
    $review = Review::latest()->first() ?? new Review([
        'reviewer_name' => 'Priya Sharma',
        'email' => 'priya@example.com',
        'rating' => 5,
        'service' => 'Wedding Photography',
        'location' => 'Sanchore',
        'text' => 'Absolutely beautiful work! R2 Photography captured every precious moment of our wedding. Highly recommended!',
        'created_at' => now(),
        'is_approved' => false,
    ]);
    return new App\Mail\NewReview($review);
});

Route::get('/preview/email/review-confirmation', function () {
    $review = Review::latest()->first() ?? new Review([
        'reviewer_name' => 'Priya Sharma',
        'email' => 'priya@example.com',
        'rating' => 5,
        'service' => 'Wedding Photography',
        'location' => 'Sanchore',
        'text' => 'Absolutely beautiful work! R2 Photography captured every precious moment of our wedding. Highly recommended!',
        'created_at' => now(),
        'is_approved' => false,
    ]);
    return new App\Mail\ReviewConfirmation($review);
});
