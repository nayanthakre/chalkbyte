<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisionMission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VisionMissionController extends Controller
{
    /**
     * Show Vision & Mission management form.
     */
    public function edit()
    {
        $visionMission = VisionMission::firstOrCreate(['id' => 1], [
            'badge_title' => 'OUR CORE PILLARS',
            'heading' => 'Driven by Vision. Powered by Our Mission.',
            'vision_title' => 'Our Vision',
            'vision_description' => 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.',
            'mission_title' => 'Our Mission',
            'mission_description' => 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.',
            'is_active' => true,
        ]);

        return view('admin.vision-mission.edit', compact('visionMission'));
    }

    /**
     * Update Vision & Mission.
     */
    public function update(Request $request)
    {
        $visionMission = VisionMission::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'badge_title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'subheading' => 'nullable|string|max:1000',
            'vision_title' => 'required|string|max:255',
            'vision_subtitle' => 'nullable|string|max:255',
            'vision_description' => 'required|string',
            'vision_points' => 'nullable|string',
            'mission_title' => 'required|string|max:255',
            'mission_subtitle' => 'nullable|string|max:255',
            'mission_description' => 'required|string',
            'mission_points' => 'nullable|string',
            'vision_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
            'mission_image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->has('vision_points')) {
            $raw = $request->input('vision_points');
            $lines = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $raw))));
            $validated['vision_points'] = array_values($lines);
        }

        if ($request->has('mission_points')) {
            $raw = $request->input('mission_points');
            $lines = array_filter(array_map('trim', explode("\n", str_replace("\r", "", $raw))));
            $validated['mission_points'] = array_values($lines);
        }

        if ($request->boolean('remove_vision_image')) {
            if (!empty($visionMission->vision_image) && str_starts_with($visionMission->vision_image, 'uploads/')) {
                @unlink(public_path($visionMission->vision_image));
            }
            $validated['vision_image'] = 'images/vm_eye_icon_perfect.png';
        } elseif ($request->hasFile('vision_image')) {
            $file = $request->file('vision_image');
            $filename = 'vision_' . time() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/vision');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['vision_image'] = 'uploads/vision/' . $filename;
        }

        if ($request->boolean('remove_mission_image')) {
            if (!empty($visionMission->mission_image) && str_starts_with($visionMission->mission_image, 'uploads/')) {
                @unlink(public_path($visionMission->mission_image));
            }
            $validated['mission_image'] = 'images/vm_target_icon_perfect.png';
        } elseif ($request->hasFile('mission_image')) {
            $file = $request->file('mission_image');
            $filename = 'mission_' . time() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/mission');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['mission_image'] = 'uploads/mission/' . $filename;
        }

        $visionMission->update($validated);

        return redirect()->route('admin.vision-mission.edit')
            ->with('success', 'Vision & Mission section has been updated successfully.');
    }
}

