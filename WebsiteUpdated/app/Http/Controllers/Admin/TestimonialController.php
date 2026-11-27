<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    /**
     * Display student reviews.
     */
    public function index(Request $request)
    {
        $query = Testimonial::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('designation', 'like', "%{$search}%")
                  ->orWhere('review', 'like', "%{$search}%");
            });
        }

        $testimonials = $query->orderBy('display_order', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    /**
     * Show create testimonial form.
     */
    public function create()
    {
        $nextOrder = Testimonial::max('display_order') + 1;
        return view('admin.testimonials.create', compact('nextOrder'));
    }

    /**
     * Store new testimonial.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'review' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
            'display_order' => 'required|integer|min:0',
            'student_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        if ($request->hasFile('student_image')) {
            $file = $request->file('student_image');
            $filename = 'student_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/testimonials');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['student_image'] = 'uploads/testimonials/' . $filename;
        }

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Student review has been added successfully.');
    }

    /**
     * Show edit testimonial form.
     */
    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    /**
     * Update testimonial.
     */
    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'review' => 'required|string|max:2000',
            'rating' => 'required|integer|min:1|max:5',
            'display_order' => 'required|integer|min:0',
            'student_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('student_image')) {
            $file = $request->file('student_image');
            $filename = 'student_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/testimonials');
            if (!File::isDirectory($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['student_image'] = 'uploads/testimonials/' . $filename;
        }

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Student review updated successfully.');
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(Testimonial $testimonial)
    {
        $testimonial->is_active = !$testimonial->is_active;
        $testimonial->save();

        return back()->with('success', 'Review status updated to ' . ($testimonial->is_active ? 'Active' : 'Inactive') . '.');
    }

    /**
     * Delete testimonial.
     */
    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Student review deleted successfully.');
    }
}

