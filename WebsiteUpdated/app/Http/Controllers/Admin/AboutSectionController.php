<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class AboutSectionController extends Controller
{
    /**
     * Show about section management form.
     */
    public function edit()
    {
        $about = AboutSection::firstOrCreate(['id' => 1], [
            'badge_title' => 'About Us',
            'heading' => 'Your Trusted Learning Partner',
            'description' => 'Chalkbyte is committed to delivering a seamless and interactive learning experience for students, professionals, and lifelong learners worldwide.',
            'secondary_description' => null,
            'stat_1_number' => '15,000+',
            'stat_1_label' => 'Graduated Students',
            'stat_2_number' => '250+',
            'stat_2_label' => 'Industry Courses',
            'stat_3_number' => '98%',
            'stat_3_label' => 'Employment Rate',
            'stat_4_number' => '50,000+',
            'stat_4_label' => 'Guided Hours',
            'image' => 'images/about-3d-model.png',
            'highlights' => json_encode([
                'Access 500+ expert-led courses',
                'Learn at your own pace',
                'Track your progress easily',
                'Unlock new career opportunities'
            ]),
            'is_active' => true,
        ]);

        return view('admin.about.edit', compact('about'));
    }

    /**
     * Update about section.
     */
    public function update(Request $request)
    {
        $about = AboutSection::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'badge_title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'required|string',
            'secondary_description' => 'nullable|string',
            'stat_1_number' => 'nullable|string|max:50',
            'stat_1_label' => 'nullable|string|max:100',
            'stat_2_number' => 'nullable|string|max:50',
            'stat_2_label' => 'nullable|string|max:100',
            'stat_3_number' => 'nullable|string|max:50',
            'stat_3_label' => 'nullable|string|max:100',
            'stat_4_number' => 'nullable|string|max:50',
            'stat_4_label' => 'nullable|string|max:100',
            'highlights' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->has('highlights')) {
            $rawHighlights = $request->input('highlights');
            $lines = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $rawHighlights))));
            $validated['highlights'] = json_encode(array_values($lines));
        }

        if ($request->boolean('remove_image')) {
            if (!empty($about->image) && str_starts_with($about->image, 'uploads/')) {
                @unlink(public_path($about->image));
            }
            $validated['image'] = 'images/about_illustration_full.png';
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'about_' . time() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/about');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['image'] = 'uploads/about/' . $filename;
        }

        $about->update($validated);

        return redirect()->route('admin.about.edit')
            ->with('success', 'About Us section has been updated successfully.');
    }
}

