<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class WebsiteSettingController extends Controller
{
    /**
     * Show website settings edit form.
     */
    public function edit()
    {
        $settings = WebsiteSetting::getSettings();
        return view('admin.settings.edit', compact('settings'));
    }

    /**
     * Update website settings.
     */
    public function update(Request $request)
    {
        $settings = WebsiteSetting::getSettings();

        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'tagline' => 'nullable|string|max:255',
            'primary_color' => 'required|string|max:20',
            'secondary_color' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string|max:255',
            'map_iframe' => 'nullable|string',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'footer_text' => 'nullable|string',
            'meta_title' => 'required|string|max:255',
            'meta_description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'favicon' => 'nullable|image|mimes:jpeg,png,jpg,svg,ico,webp|max:1024',
        ]);

        // Upload Logo if provided
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $filename = 'logo_' . time() . '.' . $logo->getClientOriginalExtension();
            $destination = public_path('uploads/settings');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $logo->move($destination, $filename);
            $validated['logo'] = 'uploads/settings/' . $filename;
        }

        // Upload Favicon if provided
        if ($request->hasFile('favicon')) {
            $favicon = $request->file('favicon');
            $filename = 'favicon_' . time() . '.' . $favicon->getClientOriginalExtension();
            $destination = public_path('uploads/settings');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $favicon->move($destination, $filename);
            $validated['favicon'] = 'uploads/settings/' . $filename;
        }

        $settings->update($validated);

        return redirect()->route('admin.settings.edit')
            ->with('success', 'Website settings have been updated successfully.');
    }
}

