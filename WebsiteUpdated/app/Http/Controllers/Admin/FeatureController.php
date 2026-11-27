<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feature;
use App\Models\WhyChooseUsSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FeatureController extends Controller
{
    /**
     * Display features listing along with section header settings.
     */
    public function index(Request $request)
    {
        $section = WhyChooseUsSection::firstOrCreate(['id' => 1], [
            'badge_title' => 'Why Choose Us',
            'heading' => 'Why Chalkbyte?',
            'description' => 'Because we believe in smarter learning, better skills, and a brighter future.',
            'image' => 'images/why_choose_bulb_transparent.png',
            'is_active' => true,
        ]);

        $query = Feature::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $features = $query->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.features.index', compact('features', 'section'));
    }

    /**
     * Update Why Choose Us section header and 3D illustration.
     */
    public function updateSection(Request $request)
    {
        $section = WhyChooseUsSection::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'badge_title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->boolean('remove_image')) {
            if (!empty($section->image) && str_starts_with($section->image, 'uploads/')) {
                @unlink(public_path($section->image));
            }
            $validated['image'] = 'images/why_choose_bulb_transparent.png';
        } elseif ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'why_' . time() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/why');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['image'] = 'uploads/why/' . $filename;
        }

        $section->update($validated);

        return redirect()->route('admin.features.index')
            ->with('success', 'Why Chalkbyte section details and illustration updated successfully.');
    }

    /**
     * Show create feature form.
     */
    public function create()
    {
        $nextOrder = Feature::max('display_order') + 1;
        return view('admin.features.create', compact('nextOrder'));
    }

    /**
     * Store new feature.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'display_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Feature::create($validated);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature created successfully.');
    }

    /**
     * Show edit feature form.
     */
    public function edit(Feature $feature)
    {
        return view('admin.features.edit', compact('feature'));
    }

    /**
     * Update feature.
     */
    public function update(Request $request, Feature $feature)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'required|string|max:100',
            'description' => 'required|string|max:1000',
            'display_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $feature->update($validated);

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature updated successfully.');
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus(Feature $feature)
    {
        $feature->is_active = !$feature->is_active;
        $feature->save();

        return back()->with('success', 'Feature status changed to ' . ($feature->is_active ? 'Active' : 'Inactive') . '.');
    }

    /**
     * Delete feature.
     */
    public function destroy(Feature $feature)
    {
        $feature->delete();

        return redirect()->route('admin.features.index')
            ->with('success', 'Feature deleted successfully.');
    }
}

