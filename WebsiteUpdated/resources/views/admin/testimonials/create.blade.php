@extends('admin.layouts.app')

@section('title', 'Add Student Review')
@section('page_title', 'Add Student Review')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Add Student Review</h4>
            <p class="text-muted small mb-0">Feature a genuine student quote, their enrolled course or company designation, and star rating.</p>
        </div>
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Reviews
        </a>
    </div>

    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="admin-card mb-4">
            <!-- Student Name -->
            <div class="mb-3">
                <label for="student_name" class="form-label">Student Full Name <span class="text-danger">*</span></label>
                <input type="text" name="student_name" id="student_name" class="form-control @error('student_name') is-invalid @enderror" value="{{ old('student_name') }}" placeholder="e.g. Elena Rostova" required>
                @error('student_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Designation -->
            <div class="mb-3">
                <label for="designation" class="form-label">Designation / Course Enrolled <span class="text-danger">*</span></label>
                <input type="text" name="designation" id="designation" class="form-control @error('designation') is-invalid @enderror" value="{{ old('designation') }}" placeholder="e.g. Full Stack Developer • FinTech Global" required>
                @error('designation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Star Rating & Display Order -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="rating" class="form-label">Star Rating (1 - 5) <span class="text-danger">*</span></label>
                    <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror" required>
                        <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ (5 Stars)</option>
                        <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ (4 Stars)</option>
                        <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>⭐⭐⭐ (3 Stars)</option>
                        <option value="2" {{ old('rating') == 2 ? 'selected' : '' }}>⭐⭐ (2 Stars)</option>
                        <option value="1" {{ old('rating') == 1 ? 'selected' : '' }}>⭐ (1 Star)</option>
                    </select>
                    @error('rating') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $nextOrder) }}" min="0" required>
                </div>
            </div>

            <!-- Review Text -->
            <div class="mb-3">
                <label for="review" class="form-label">Review / Feedback Quote <span class="text-danger">*</span></label>
                <textarea name="review" id="review" rows="4" class="form-control @error('review') is-invalid @enderror" placeholder="Write the student's testimonial here..." required>{{ old('review') }}</textarea>
                @error('review') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Student Image -->
            <div class="mb-3">
                <label for="student_image" class="form-label">Student Photo / Avatar (Optional)</label>
                <input type="file" name="student_image" id="student_image" class="form-control @error('student_image') is-invalid @enderror" accept="image/*" data-preview="studentPreview">
                <small class="text-muted d-block mt-1">If not uploaded, an initials avatar with brand colors will be displayed automatically.</small>
                @error('student_image') <div class="invalid-feedback">{{ $message }}</div> @enderror

                <img id="studentPreview" src="#" alt="Preview" class="d-none rounded-circle mt-3 border" width="60" height="60" style="object-fit: cover;">
            </div>

            <!-- Active Status -->
            <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                <label class="form-check-label fw-semibold" for="is_active">
                    Active (Show in Homepage Carousel)
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-chalk-primary rounded-pill px-5">
                <i class="bi bi-check-lg me-1"></i> Save Review
            </button>
        </div>
    </form>

</div>
@endsection

