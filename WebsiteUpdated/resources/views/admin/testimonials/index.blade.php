@extends('admin.layouts.app')

@section('title', 'Student Reviews / Testimonials')
@section('page_title', 'Student Reviews Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Student Reviews & Testimonials</h4>
            <p class="text-muted small mb-0">Control student quotes, ratings, and course designations displayed in the homepage review carousel.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Add Student Review
            </a>
            <a href="{{ route('home') }}#reviews" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="bi bi-box-arrow-up-right me-1"></i> Preview
            </a>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="admin-card mb-4 p-3">
        <form action="{{ route('admin.testimonials.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by student name or designation..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Search</button>
                @if(request('search'))
                    <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Testimonials Table -->
    <div class="admin-card p-0 overflow-hidden">
        @if($testimonials->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th>Student</th>
                            <th>Designation / Course</th>
                            <th>Rating</th>
                            <th>Review Snippet</th>
                            <th style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testimonials as $item)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">#{{ $item->display_order }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if(!empty($item->student_image) && file_exists(public_path($item->student_image)))
                                        <img src="{{ asset($item->student_image) }}" alt="{{ $item->student_name }}" class="rounded-circle" width="40" height="40" style="object-fit: cover;">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                            {{ strtoupper(substr($item->student_name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div class="fw-bold text-dark">{{ $item->student_name }}</div>
                                </div>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $item->designation }}</span>
                            </td>
                            <td>
                                <div class="text-warning small">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $item->rating ? '-fill' : '' }}"></i>
                                    @endfor
                                    <span class="text-dark fw-bold ms-1">({{ $item->rating }})</span>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate text-muted" style="max-width: 320px;">
                                    "{{ $item->review }}"
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.testimonials.toggle-status', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill px-3 border-0 {{ $item->is_active ? 'btn-success bg-opacity-75' : 'btn-secondary bg-opacity-75' }}" title="Click to toggle">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.testimonials.edit', $item->id) }}" class="btn btn-light btn-sm" title="Edit Review">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-light text-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="{{ route('admin.testimonials.destroy', $item->id) }}" data-message="Are you sure you want to delete the review from {{ $item->student_name }}?" title="Delete Review">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($testimonials->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $testimonials->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-chat-quote fs-1 d-block mb-2 text-secondary"></i>
                <h5>No reviews added yet</h5>
                <p class="mb-3">Add testimonials from students to showcase on the homepage carousel.</p>
                <a href="{{ route('admin.testimonials.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i> Add Review
                </a>
            </div>
        @endif
    </div>

</div>
@endsection

