<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Package;
use App\Models\Post;
use App\Models\Enquiry;
use App\Models\HikingTour;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Destination::where('active', true)->limit(6)->get();
        $packages = Package::where('active', true)->limit(6)->get();
        $blog_posts = Post::published()
            ->latest('published_at')
            ->limit(3)
            ->get();
        
        return view('home', compact('featured', 'packages', 'blog_posts'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Here you would typically save to database or send email
        return redirect()->route('contact')->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
    }

    public function booking(Request $request)
    {
        $selectedPackage = null;
        $selectedTour = null;
        $inquiryType = 'general';

        if ($request->has('package') && $request->package) {
            $selectedPackage = Package::find($request->package);
            if ($selectedPackage) {
                $inquiryType = 'safari_booking';
            }
        }

        if ($request->has('tour') && $request->tour) {
            $selectedTour = HikingTour::where('slug', $request->tour)->first();
            if ($selectedTour) {
                $inquiryType = 'hiking_booking';
            }
        }

        $packages = Package::where('active', true)->get();
        $tours = HikingTour::active()->get();

        return view('pages.booking', compact(
            'selectedPackage',
            'selectedTour',
            'inquiryType',
            'packages',
            'tours'
        ));
    }

    public function submitBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'country' => 'nullable|string|max:100',
            'adults_count' => 'required|integer|min:1',
            'children_count' => 'nullable|integer|min:0',
            'arrival_date' => 'nullable|date',
            'duration' => 'nullable|integer|min:1',
            'budget_min' => 'nullable|numeric|min:0',
            'budget_max' => 'nullable|numeric|min:0',
            'travel_style' => 'nullable|in:luxury,mid-range,budget,backpacker',
            'package_id' => 'nullable|exists:packages,id',
            'hiking_tour_id' => 'nullable|exists:hiking_tours,id',
            'package' => 'nullable|string|max:255',
            'inquiry_type' => 'nullable|string|max:50',
            'message' => 'nullable|string',
            'special_requirements' => 'nullable|string',
            'preferred_contact_method' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'selected_activities' => 'nullable|array',
            'accommodation_preferences' => 'nullable|array',
            'is_visa_required' => 'nullable|boolean',
            'has_airline_tickets' => 'nullable|boolean',
            'airline_arrival_flight' => 'nullable|string|max:100',
            'airline_departure_flight' => 'nullable|string|max:100',
            'referral_source' => 'nullable|string|max:255',
        ]);

        $enquiry = Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'country' => $validated['country'] ?? null,
            'package' => $validated['package'] ?? null,
            'package_id' => $validated['package_id'] ?? null,
            'hiking_tour_id' => $validated['hiking_tour_id'] ?? null,
            'inquiry_type' => $validated['inquiry_type'] ?? 'general',
            'travelers' => $validated['adults_count'],
            'adults_count' => $validated['adults_count'],
            'children_count' => $validated['children_count'] ?? 0,
            'arrival_date' => $validated['arrival_date'] ?? null,
            'duration' => $validated['duration'] ?? null,
            'budget_min' => $validated['budget_min'] ?? null,
            'budget_max' => $validated['budget_max'] ?? null,
            'travel_style' => $validated['travel_style'] ?? null,
            'message' => $validated['message'] ?? null,
            'special_requirements' => $validated['special_requirements'] ?? null,
            'preferred_contact_method' => $validated['preferred_contact_method'] ?? null,
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
            'selected_activities' => $validated['selected_activities'] ?? null,
            'accommodation_preferences' => $validated['accommodation_preferences'] ?? null,
            'is_visa_required' => $validated['is_visa_required'] ?? null,
            'has_airline_tickets' => $validated['has_airline_tickets'] ?? null,
            'airline_arrival_flight' => $validated['airline_arrival_flight'] ?? null,
            'airline_departure_flight' => $validated['airline_departure_flight'] ?? null,
            'referral_source' => $validated['referral_source'] ?? null,
            'status' => 'pending',
        ]);

        $packageName = $enquiry->package_id 
            ? ($enquiry->package?->title ?? $enquiry->package) 
            : ($enquiry->hikingTour ? $enquiry->hikingTour->title : $enquiry->package);

        $message = match($enquiry->inquiry_type) {
            'safari_booking' => 'Thank you for booking your safari adventure! Our team will contact you within 24 hours to finalize your reservation.',
            'hiking_booking' => 'Thank you for your climbing inquiry! We will be in touch within 24 hours with your expedition details.',
            'quote' => 'Thank you for requesting a quote! Our travel experts will prepare a customized itinerary for you within 24 hours.',
            default => 'Thank you for your inquiry! We will contact you within 24 hours.',
        };

        return redirect()->route('booking')->with('success', $message);
    }
}
