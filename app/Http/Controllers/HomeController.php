<?php

namespace App\Http\Controllers;

use App\Mail\InquiryConfirmation;
use App\Mail\NewInquiry;
use App\Mail\NewReview;
use App\Mail\ReviewConfirmation;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::published()->ordered()->get();
        $testimonials = Testimonial::published()->ordered()->get();
        $reviews = Review::approved()->latest()->get();
        $settings = Setting::all()->pluck('value', 'key');

        return view('pages.home', compact('portfolios', 'testimonials', 'reviews', 'settings'));
    }

    public function storeEnquiry(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'service' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'message' => 'required|string',
        ]);

        $inquiry = Inquiry::create($data);

        $ownerEmail = Setting::where('key', 'owner_email')->value('value') ?? config('mail.from.address');

        Mail::to($ownerEmail)->send(new NewInquiry($inquiry));
        if ($inquiry->email) {
            Mail::to($inquiry->email)->send(new InquiryConfirmation($inquiry));
        }

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('enquiry_success', true);
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'reviewer_name' => 'required|string|max:255',
            'reviewer_email' => 'nullable|email|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_service' => 'nullable|string|max:255',
            'reviewer_location' => 'nullable|string|max:255',
            'review_text' => 'required|string',
        ]);

        $review = Review::create([
            'reviewer_name' => $data['reviewer_name'],
            'email' => $data['reviewer_email'] ?? null,
            'rating' => $data['rating'],
            'service' => $data['review_service'] ?? null,
            'location' => $data['reviewer_location'] ?? null,
            'text' => $data['review_text'],
            'is_approved' => false,
        ]);

        $ownerEmail = Setting::where('key', 'owner_email')->value('value') ?? config('mail.from.address');

        Mail::to($ownerEmail)->send(new NewReview($review));
        if ($review->email) {
            Mail::to($review->email)->send(new ReviewConfirmation($review));
        }

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('review_success', true);
    }
}
