@extends('admin.layouts.app')

@section('title', 'Edit FAQ')
@section('page_title', 'Edit FAQ')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Frequently Asked Question</h4>
            <p class="text-muted small mb-0">Update the question text, response, or category.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to FAQs
        </a>
    </div>

    <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-card mb-4">
            <!-- Question -->
            <div class="mb-3">
                <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question', $faq->question) }}" required>
                @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Category & Display Order -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" name="category" id="category" list="categoryList" class="form-control" value="{{ old('category', $faq->category) }}">
                    <datalist id="categoryList">
                        <option value="General">
                        <option value="Certificates">
                        <option value="Admissions">
                        <option value="Mentorship">
                        <option value="Billing">
                        <option value="Schedule">
                    </datalist>
                </div>
                <div class="col-md-6">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $faq->display_order) }}" min="0" required>
                </div>
            </div>

            <!-- Answer -->
            <div class="mb-3">
                <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                <textarea name="answer" id="answer" rows="6" class="form-control @error('answer') is-invalid @enderror" required>{{ old('answer', $faq->answer) }}</textarea>
                @error('answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Active Status -->
            <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
                <label class="form-check-label fw-semibold" for="is_active">
                    Active (Show in Homepage FAQ Accordion)
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-chalk-primary rounded-pill px-5">
                <i class="bi bi-check-lg me-1"></i> Update FAQ
            </button>
        </div>
    </form>

</div>
@endsection

