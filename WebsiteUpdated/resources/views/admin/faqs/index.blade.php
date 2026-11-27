@extends('admin.layouts.app')

@section('title', 'Manage FAQs')
@section('page_title', 'FAQ Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Frequently Asked Questions (FAQ)</h4>
            <p class="text-muted small mb-0">Manage the collapsible accordion questions, categories, and section headline displayed on the FAQ page.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.faqs.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                <i class="bi bi-plus-lg me-1"></i> Add New FAQ
            </a>
            <a href="{{ route('faq') }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-flex align-items-center">
                <i class="bi bi-box-arrow-up-right me-1"></i> Preview Page
            </a>
        </div>
    </div>

    <!-- Section Header Management Card -->
    <div class="admin-card mb-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
            <h5 class="fw-bold mb-0">
                <i class="bi bi-question-circle text-primary me-2"></i> FAQ Page Header
            </h5>
            <span class="badge bg-primary-subtle text-primary px-3 py-1.5 rounded-pill">FAQ Page</span>
        </div>

        <form action="{{ route('admin.faqs.section.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-4">
                    <label for="badge_title" class="form-label">Pill Badge Text</label>
                    <input type="text" name="badge_title" id="badge_title" class="form-control" value="{{ old('badge_title', $faqSection->badge_title ?? 'FREQUENTLY ASKED QUESTIONS') }}" required>
                </div>
                <div class="col-md-8">
                    <label for="heading" class="form-label">Section Heading</label>
                    <input type="text" name="heading" id="heading" class="form-control" value="{{ old('heading', $faqSection->heading ?? 'Got Questions? We Have Answers.') }}" required>
                </div>
                <div class="col-12">
                    <label for="subheading" class="form-label">Supporting Description</label>
                    <textarea name="subheading" id="subheading" rows="2" class="form-control">{{ old('subheading', $faqSection->subheading ?? 'Everything you need to know about our learning methodology, certificates, and student support.') }}</textarea>
                </div>
                <div class="col-12 text-end pt-2 border-top">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2 me-1"></i> Save FAQ Page Header
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Search & Filter Card -->
    <div class="admin-card mb-4 p-3">
        <form action="{{ route('admin.faqs.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by question or answer keywords..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Filter</button>
                @if(request('search') || request('category'))
                    <a href="{{ route('admin.faqs.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Clear</a>
                @endif
            </div>
        </form>
    </div>

    <!-- FAQs Table -->
    <div class="admin-card p-0 overflow-hidden">
        @if($faqs->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 70px;">Order</th>
                            <th style="width: 130px;">Category</th>
                            <th>Question</th>
                            <th>Answer Preview</th>
                            <th style="width: 120px;">Status</th>
                            <th class="text-end" style="width: 160px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($faqs as $faq)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">#{{ $faq->display_order }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1">{{ $faq->category ?: 'General' }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $faq->question }}</div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate text-muted" style="max-width: 380px;">
                                    {{ $faq->answer }}
                                </span>
                            </td>
                            <td>
                                <form action="{{ route('admin.faqs.toggle-status', $faq->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm rounded-pill px-3 border-0 {{ $faq->is_active ? 'btn-success bg-opacity-75' : 'btn-secondary bg-opacity-75' }}" title="Click to toggle status">
                                        {{ $faq->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-light btn-sm" title="Edit FAQ">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-light text-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="{{ route('admin.faqs.destroy', $faq->id) }}" data-message="Are you sure you want to delete this FAQ: '{{ $faq->question }}'?" title="Delete FAQ">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($faqs->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $faqs->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-question-circle fs-1 d-block mb-2 text-secondary"></i>
                <h5>No FAQs found</h5>
                <p class="mb-3">Start by creating frequently asked questions for your learners.</p>
                <a href="{{ route('admin.faqs.create') }}" class="btn btn-chalk-primary rounded-pill px-4">
                    <i class="bi bi-plus-lg me-1"></i> Add FAQ
                </a>
            </div>
        @endif
    </div>

</div>
@endsection

