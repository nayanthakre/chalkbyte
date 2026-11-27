<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class HeroBannerController extends Controller
{
    /**
     * Show hero banner management form.
     */
    public function edit()
    {
        $hero = HeroBanner::firstOrCreate(['id' => 1], [
            'badge_text' => 'NEXT-GEN LEARNING PLATFORM',
            'heading' => 'Learn Smarter. Build Your Future.',
            'subheading' => 'Master in-demand tech, business, and creative skills through immersive curriculum, real-time mentorship, and industry-accredited certifications.',
            'description' => 'Join over 15,000 ambitious learners elevating their career trajectory. Gain hands-on project experience with personalized guidance from senior engineers and domain leaders.',
            'primary_btn_text' => 'Get Started',
            'primary_btn_url' => '#contact',
            'secondary_btn_text' => 'Explore More',
            'secondary_btn_url' => '#why-us',
            'stat_badge_1_value' => '15,000+',
            'stat_badge_1_label' => 'Active Learners',
            'stat_badge_2_value' => '4.9 / 5.0',
            'stat_badge_2_label' => 'Student Satisfaction',
            'is_active' => true,
        ]);

        return view('admin.hero.edit', compact('hero'));
    }

    /**
     * Update hero banner.
     */
    public function update(Request $request)
    {
        $hero = HeroBanner::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'badge_text' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'subheading' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:2000',
            'primary_btn_text' => 'required|string|max:100',
            'primary_btn_url' => 'required|string|max:255',
            'secondary_btn_text' => 'nullable|string|max:100',
            'secondary_btn_url' => 'nullable|string|max:255',
            'stat_badge_1_value' => 'nullable|string|max:50',
            'stat_badge_1_label' => 'nullable|string|max:100',
            'stat_badge_2_value' => 'nullable|string|max:50',
            'stat_badge_2_label' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_image')) {
            if (!empty($hero->image) && str_starts_with($hero->image, 'uploads/')) {
                @unlink(public_path($hero->image));
            }
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/hero');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['image'] = 'uploads/hero/' . $filename;
        }

        $hero->update($validated);

        return redirect()->route('admin.hero.edit')
            ->with('success', 'Hero banner has been successfully updated.');
    }
}

