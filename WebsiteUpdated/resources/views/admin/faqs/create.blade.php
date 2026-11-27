@extends('admin.layouts.app')

@section('title', 'Add New FAQ')
@section('page_title', 'Create FAQ')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Add Frequently Asked Question</h4>
            <p class="text-muted small mb-0">Create a clear question and informative answer for prospective students.</p>
        </div>
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to FAQs
        </a>
    </div>

    <form action="{{ route('admin.faqs.store') }}" method="POST">
        @csrf

        <div class="admin-card mb-4">
            <!-- Question -->
            <div class="mb-3">
                <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                <input type="text" name="question" id="question" class="form-control @error('question') is-invalid @enderror" value="{{ old('question') }}" placeholder="e.g. Do I receive a verified certificate upon completion?" required>
                @error('question') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Category & Display Order -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="category" class="form-label">Category</label>
                    <input type="text" name="category" id="category" list="categoryList" class="form-control" value="{{ old('category', 'General') }}" placeholder="e.g. General, Certificates, Admissions">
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
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $nextOrder) }}" min="0" required>
                </div>
            </div>

            <!-- Answer -->
            <div class="mb-3">
                <label for="answer" class="form-label">Answer <span class="text-danger">*</span></label>
                <textarea name="answer" id="answer" rows="6" class="form-control @error('answer') is-invalid @enderror" placeholder="Write a clear and comprehensive response..." required>{{ old('answer') }}</textarea>
                @error('answer') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Active Status -->
            <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label fw-semibold" for="is_active">
                    Active (Show in Homepage FAQ Accordion)
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.faqs.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-chalk-primary rounded-pill px-5">
                <i class="bi bi-check-lg me-1"></i> Save FAQ
            </button>
        </div>
    </form>

</div>
@endsection

