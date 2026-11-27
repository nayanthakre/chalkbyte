<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\FaqSection;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display FAQs listing along with section header.
     */
    public function index(Request $request)
    {
        $faqSection = FaqSection::firstOrCreate(['id' => 1], [
            'badge_title' => 'FREQUENTLY ASKED QUESTIONS',
            'heading' => 'Got Questions? We Have Answers.',
            'subheading' => 'Everything you need to know about our learning methodology, certificates, and student support.',
            'is_active' => true,
        ]);

        $query = Faq::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $faqs = $query->orderBy('display_order', 'asc')
            ->orderBy('id', 'asc')
            ->paginate(10)
            ->withQueryString();

        $categories = Faq::whereNotNull('category')->distinct()->pluck('category');

        return view('admin.faqs.index', compact('faqs', 'categories', 'faqSection'));
    }

    /**
     * Update FAQ section header.
     */
    public function updateSection(Request $request)
    {
        $faqSection = FaqSection::firstOrCreate(['id' => 1]);

        $validated = $request->validate([
            'badge_title' => 'required|string|max:255',
            'heading' => 'required|string|max:255',
            'subheading' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $faqSection->update($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ section header updated successfully.');
    }

    /**
     * Show create FAQ form.
     */
    public function create()
    {
        $nextOrder = Faq::max('display_order') + 1;
        $categories = Faq::whereNotNull('category')->distinct()->pluck('category');
        return view('admin.faqs.create', compact('nextOrder', 'categories'));
    }

    /**
     * Store new FAQ.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'category' => 'nullable|string|max:100',
            'display_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Faq::create($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ created successfully.');
    }

    /**
     * Show edit FAQ form.
     */
    public function edit(Faq $faq)
    {
        $categories = Faq::whereNotNull('category')->distinct()->pluck('category');
        return view('admin.faqs.edit', compact('faq', 'categories'));
    }

    /**
     * Update FAQ.
     */
    public function update(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'category' => 'nullable|string|max:100',
            'display_order' => 'required|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ updated successfully.');
    }

    /**
     * Toggle active status.
     */
    public function toggleStatus(Faq $faq)
    {
        $faq->is_active = !$faq->is_active;
        $faq->save();

        return back()->with('success', 'FAQ status changed to ' . ($faq->is_active ? 'Active' : 'Inactive') . '.');
    }

    /**
     * Delete FAQ.
     */
    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')
            ->with('success', 'FAQ deleted successfully.');
    }
}

