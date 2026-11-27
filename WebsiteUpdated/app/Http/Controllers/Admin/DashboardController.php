<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\ContactEnquiry;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\HeroBanner;
use App\Models\Testimonial;
use App\Models\VisionMission;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show the Chalkbyte admin overview.
     */
    public function index()
    {
        $settings = WebsiteSetting::getSettings();
        
        $totalEnquiries = ContactEnquiry::count();
        $unreadEnquiries = ContactEnquiry::where('is_read', false)->count();
        $totalTestimonials = Testimonial::count();
        $activeTestimonials = Testimonial::where('is_active', true)->count();
        $totalFaqs = Faq::count();
        $activeFaqs = Faq::where('is_active', true)->count();
        $totalFeatures = Feature::count();
        $activeFeatures = Feature::where('is_active', true)->count();

        // Calculate active sections
        $heroActive = HeroBanner::where('is_active', true)->exists();
        $aboutActive = AboutSection::where('is_active', true)->exists();
        $visionMissionActive = VisionMission::where('is_active', true)->exists();

        $activeSectionsCount = 0;
        if ($heroActive) $activeSectionsCount++;
        if ($aboutActive) $activeSectionsCount++;
        if ($activeFeatures > 0) $activeSectionsCount++;
        if ($visionMissionActive) $activeSectionsCount++;
        if ($activeTestimonials > 0) $activeSectionsCount++;
        if ($activeFaqs > 0) $activeSectionsCount++;

        $recentEnquiries = ContactEnquiry::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'settings',
            'totalEnquiries',
            'unreadEnquiries',
            'totalTestimonials',
            'activeTestimonials',
            'totalFaqs',
            'activeFaqs',
            'totalFeatures',
            'activeFeatures',
            'activeSectionsCount',
            'recentEnquiries',
            'heroActive',
            'aboutActive',
            'visionMissionActive'
        ));
    }
}

