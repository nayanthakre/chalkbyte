@extends('admin.layouts.app')

@section('title', 'Edit Feature')
@section('page_title', 'Edit Feature: ' . $feature->title)

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Feature Card</h4>
            <p class="text-muted small mb-0">Modify title, icon, description, or ordering for this card.</p>
        </div>
        <a href="{{ route('admin.features.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Features
        </a>
    </div>

    <form action="{{ route('admin.features.update', $feature->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="admin-card mb-4">
            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Feature Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $feature->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Icon -->
            <div class="mb-3">
                <label for="icon" class="form-label">Bootstrap Icon Class <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi {{ $feature->icon ?: 'bi-stars' }}"></i></span>
                    <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $feature->icon) }}" required>
                </div>
                <small class="text-muted d-block mt-1">
                    Choose from <a href="https://icons.getbootstrap.com/" target="_blank" class="text-primary text-decoration-none">Bootstrap Icons</a> (e.g. <code>bi-cpu</code>, <code>bi-person-badge</code>, <code>bi-journal-bookmark</code>).
                </small>
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $feature->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Display Order & Active Toggle -->
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $feature->display_order) }}" min="0" required>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $feature->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="is_active">
                            Set as Active on Website
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('admin.features.index') }}" class="btn btn-light rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-chalk-primary rounded-pill px-5">
                <i class="bi bi-check-lg me-1"></i> Update Feature
            </button>
        </div>
    </form>

</div>
@endsection

