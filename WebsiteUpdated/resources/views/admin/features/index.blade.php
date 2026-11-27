@extends('admin.layouts.app')

@section('title', 'Manage Features (Why Chalkbyte)')
@section('page_title', 'Why Chalkbyte - Features')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Why Choose Chalkbyte</h4>
            <p class="text-muted small mb-0">Manage the section headline, 3D illustration, and feature cards displayed on the homepage and Why Choose Us page.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.features.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Add New Feature Card
            </a>
            <a href="{{ route('why-choose-us') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="bi bi-box-arrow-up-right me-1"></i> Preview Page
            </a>
        </div>
    </div>

    <!-- Section Header & 3D Graphic Management Card -->
    <div class="admin-card mb-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-award text-primary me-2"></i> Section Header & 3D Illustration
            </h5>
            <span class="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill">Why Chalkbyte Page</span>
        </div>

        <form action="{{ route('admin.features.section.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="badge_title" class="form-label">Pill Badge Text</label>
                    <input type="text" name="badge_title" id="badge_title" class="form-control" value="{{ old('badge_title', $section->badge_title ?? 'Why Choose Us') }}" required>
                </div>
                <div class="col-md-8">
                    <label for="heading" class="form-label">Section Heading</label>
                    <input type="text" name="heading" id="heading" class="form-control" value="{{ old('heading', $section->heading ?? 'Why Chalkbyte?') }}" required>
                </div>
                <div class="col-md-7">
                    <label for="description" class="form-label">Supporting Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $section->description ?? 'Because we believe in smarter learning, better skills, and a brighter future.') }}</textarea>
                </div>
                <div class="col-md-5">
                    <label for="why_image" class="form-label">Section 3D Graphic / Trophy / Bulb</label>
                    <input type="file" name="image" id="why_image" class="form-control" accept="image/*" onchange="previewFile(this, 'whyPreview')">
                    
                    @php
                        $whyPreviewImg = (!empty($section?->image) && file_exists(public_path($section->image))) ? asset($section->image) : asset('images/why_choose_bulb_transparent.png');
                    @endphp
                    <div class="mt-2 text-center p-2 bg-light rounded border d-flex align-items-center justify-content-center" style="min-height: 85px;">
                        <img id="whyPreview" src="{{ $whyPreviewImg }}?v={{ time() }}" alt="Why Preview" class="img-fluid rounded" style="max-height: 80px; object-fit: contain;">
                    </div>
                    @if(!empty($section?->image) && str_starts_with($section->image, 'uploads/'))
                        <div class="form-check mt-1">
                            <input class="form-check-input" type="checkbox" name="remove_image" id="remove_why_image" value="1">
                            <label class="form-check-label text-danger small fw-semibold" for="remove_why_image">
                                Reset to default 3D illustration
                            </label>
                        </div>
                    @endif
                </div>
                <div class="col-12 text-end pt-2 border-top">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2 me-1"></i> Save Section Header & Graphic
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Filter & Search Bar -->
    <div class="admin-card mb-4 p-3">
        <form action="{{ route('admin.features.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search features by title or description..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.features.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Features Table -->
    <div class="admin-card p-0 overflow-hidden">
        @if($features->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th style="width: 80px;">Icon</th>
                            <th>Feature Title</th>
                            <th>Description</th>
                            <th style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($features as $feature)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">#{{ $feature->display_order }}</span>
                            </td>
                            <td>
                                <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary-subtle text-primary" style="width: 44px; height: 44px; font-size: 1.25rem;">
                                    <i class="bi {{ $feature->icon ?: 'bi-stars' }}"></i>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $feature->title }}</div>
                                <small class="text-muted"><code>{{ $feature->icon }}</code></small>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate text-muted" style="max-width: 380px;">
                                    {{ $feature->description }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.features.toggle-status', $feature->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill px-3 border-0 {{ $feature->is_active ? 'btn-success bg-opacity-75' : 'btn-secondary bg-opacity-75' }}" title="Click to toggle status">
                                        {{ $feature->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.features.edit', $feature->id) }}" class="btn btn-light btn-sm" title="Edit Feature">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-light text-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="{{ route('admin.features.destroy', $feature->id) }}" data-message="Are you sure you want to delete the feature '{{ $feature->title }}'?" title="Delete Feature">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($features->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $features->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-award fs-1 d-block mb-2 text-secondary"></i>
                <h5>No features found</h5>
                <p class="mb-3">Start by adding your first "Why Chalkbyte" feature card.</p>
                <a href="{{ route('admin.features.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i> Add Feature
                </a>
            </div>
        @endif
    </div>

</div>
@endsection

