<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactSubmitRequest;
use App\Models\AboutSection;
use App\Models\ContactEnquiry;
use App\Models\Faq;
use App\Models\FaqSection;
use App\Models\Feature;
use App\Models\HeroBanner;
use App\Models\Testimonial;
use App\Models\VisionMission;
use App\Models\WebsiteSetting;
use App\Models\WhyChooseUsSection;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the Chalkbyte interactive home page.
     */
    public function index()
    {
        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        try {
            $hero = HeroBanner::first();
        } catch (\Throwable $e) {
            $hero = null;
        }

        return view('gaze.index', compact('settings', 'hero'));
    }

    /**
     * Display the dedicated About Us page.
     */
    public function about()
    {
        try {
            $about = AboutSection::first();
        } catch (\Throwable $e) {
            $about = null;
        }

        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        return view('pages.about', compact('about', 'settings'));
    }

    /**
     * Display the dedicated Why Choose Us page.
     */
    public function whyChooseUs()
    {
        try {
            $section = WhyChooseUsSection::firstOrCreate(['id' => 1], [
                'badge_title' => 'Why Choose Us',
                'heading' => 'Why <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Chalkbyte?</span>',
                'description' => 'Because we believe in smarter learning, better skills, and a brighter future.',
                'image' => 'images/why_choose_bulb_transparent.png',
                'is_active' => true,
            ]);
        } catch (\Throwable $e) {
            $section = null;
        }

        try {
            $features = Feature::where('is_active', true)->orderBy('display_order')->get();
        } catch (\Throwable $e) {
            $features = collect();
        }

        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        return view('pages.why-choose-us', compact('section', 'features', 'settings'));
    }

    /**
     * Display the dedicated Vision & Mission page.
     */
    public function visionMission()
    {
        try {
            $visionMission = VisionMission::first();
        } catch (\Throwable $e) {
            $visionMission = null;
        }

        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        return view('pages.vision-mission', compact('visionMission', 'settings'));
    }

    /**
     * Display the dedicated FAQ page.
     */
    public function faq()
    {
        try {
            $faqSection = FaqSection::firstOrCreate(['id' => 1], [
                'badge_title' => 'FREQUENTLY ASKED QUESTIONS',
                'heading' => 'Got Questions? We Have <span class="text-[#68C2FF] drop-shadow-[0_0_24px_rgba(104,194,255,0.45)]">Answers.</span>',
                'subheading' => 'Everything you need to know about our learning methodology, certificates, and student support.',
                'is_active' => true,
            ]);
        } catch (\Throwable $e) {
            $faqSection = null;
        }

        try {
            $faqs = Faq::where('is_active', true)->orderBy('display_order')->get();
        } catch (\Throwable $e) {
            $faqs = collect();
        }

        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        return view('pages.faq', compact('faqSection', 'faqs', 'settings'));
    }

    /**
     * Display the dedicated Contact Us page.
     */
    public function contact()
    {
        try {
            $settings = WebsiteSetting::first();
        } catch (\Throwable $e) {
            $settings = null;
        }

        return view('pages.contact', compact('settings'));
    }

    /**
     * Process contact form submission.
     */
    public function contactSubmit(ContactSubmitRequest $request)
    {
        $validated = $request->validated();

        ContactEnquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        $successMsg = 'Thank you for reaching out to Chalkbyte! Your enquiry has been received and our admissions team will contact you shortly.';
        if (str_starts_with($validated['subject'], 'Join Our Team')) {
            $successMsg = 'Thank you for applying to join Chalkbyte! Our hiring team has received your application and will contact you shortly.';
        } elseif (str_starts_with($validated['subject'], 'Collaborate With Us')) {
            $successMsg = 'Thank you for your interest in collaborating with Chalkbyte! Our partnerships team will connect with you shortly.';
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $successMsg,
            ]);
        }

        return redirect()->to(url()->previous() . '#contact')
            ->with('contact_success', $successMsg);
    }

    /**
     * Process newsletter subscription from footer.
     */
    public function newsletterSubscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
        ]);

        try {
            ContactEnquiry::create([
                'name' => 'Newsletter Subscriber',
                'email' => $validated['email'],
                'phone' => null,
                'subject' => 'Newsletter Subscription',
                'message' => 'User subscribed to Chalkbyte newsletter for latest updates from footer.',
                'status' => 'new',
                'is_read' => false,
                'ip_address' => $request->ip(),
            ]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Newsletter subscription database log: ' . $e->getMessage());
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to our newsletter for latest updates!',
            ]);
        }

        return redirect()->to(url()->previous() . '#footer')
            ->with('newsletter_success', 'Thank you for subscribing to our newsletter for latest updates!');
    }
}
