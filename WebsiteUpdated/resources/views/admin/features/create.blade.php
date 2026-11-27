@extends('admin.layouts.app')

@section('title', 'Add New Feature')
@section('page_title', 'Create Feature')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Add New Feature Card</h4>
            <p class="text-muted small mb-0">Define an educational value proposition to display in the "Why Choose Chalkbyte" grid.</p>
        </div>
        <a href="{{ route('admin.features.index') }}" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Features
        </a>
    </div>

    <form action="{{ route('admin.features.store') }}" method="POST">
        @csrf

        <div class="admin-card mb-4">
            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Feature Title <span class="text-danger">*</span></label>
                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" placeholder="e.g. Smart Learning Experience" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Icon -->
            <div class="mb-3">
                <label for="icon" class="form-label">Bootstrap Icon Class <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-stars"></i></span>
                    <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', 'bi-cpu') }}" placeholder="e.g. bi-cpu, bi-person-badge, bi-journal-bookmark" required>
                </div>
                <small class="text-muted d-block mt-1">
                    Choose any icon from <a href="https://icons.getbootstrap.com/" target="_blank" class="text-primary text-decoration-none">Bootstrap Icons</a> (e.g. <code>bi-cpu</code>, <code>bi-award</code>, <code>bi-mortarboard</code>, <code>bi-clock-history</code>).
                </small>
                @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                <textarea name="description" id="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Explain this feature in 1-2 engaging sentences..." required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- Display Order & Active Toggle -->
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="{{ old('display_order', $nextOrder) }}" min="0" required>
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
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
                <i class="bi bi-check-lg me-1"></i> Create Feature
            </button>
        </div>
    </form>

</div>
@endsection

