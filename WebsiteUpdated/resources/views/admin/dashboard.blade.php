@extends('admin.layouts.app')

@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<div class="container-fluid px-0">

    <!-- Welcome Header Banner -->
    <div class="admin-card mb-4 bg-primary-blue text-white position-relative overflow-hidden" style="background: linear-gradient(135deg, #1456A0 0%, #2475D5 100%);">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white text-primary mb-2 rounded-pill px-3 py-1 fw-bold">CHALKBYTE LMS CONTROL CENTER</span>
                <h2 class="display-6 fw-bold text-white mb-2">Welcome Back, {{ Auth::user()->name }}!</h2>
                <p class="text-white-50 mb-3" style="max-width: 600px;">
                    Manage your homepage content, review prospective student enquiries, customize features, and monitor real-time platform statistics.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-light rounded-pill px-4 text-primary fw-bold btn-sm">
                        <i class="bi bi-box-arrow-up-right me-1"></i> View Live Website
                    </a>
                    <a href="{{ route('admin.hero.edit') }}" class="btn btn-outline-light rounded-pill px-4 btn-sm">
                        <i class="bi bi-pencil-square me-1"></i> Edit Hero Section
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-end d-none d-lg-block">
                <img src="{{ asset('images/chalkbyte-icon.svg') }}" alt="Chalkbyte" height="120" style="opacity: 0.25;">
            </div>
        </div>
    </div>

    <!-- 4 Main Statistics Cards -->
    <div class="row g-4 mb-4">
        <!-- Total Enquiries -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted fw-semibold small text-uppercase">Total Enquiries</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #EBF3FC; color: #1456A0;">
                        <i class="bi bi-envelope fs-5"></i>
                    </div>
                </div>
                <h3 class="display-6 fw-bold mb-1">{{ $totalEnquiries }}</h3>
                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-danger fw-semibold">{{ $unreadEnquiries }} Unread</span>
                    <a href="{{ route('admin.enquiries.index') }}" class="text-decoration-none text-primary">View All &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Student Reviews -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted fw-semibold small text-uppercase">Student Reviews</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #FEF3C7; color: #D97706;">
                        <i class="bi bi-chat-quote fs-5"></i>
                    </div>
                </div>
                <h3 class="display-6 fw-bold mb-1">{{ $totalTestimonials }}</h3>
                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-success fw-semibold">{{ $activeTestimonials }} Active</span>
                    <a href="{{ route('admin.testimonials.index') }}" class="text-decoration-none text-primary">Manage &rarr;</a>
                </div>
            </div>
        </div>

        <!-- FAQs -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted fw-semibold small text-uppercase">Total FAQs</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #EDE9FE; color: #7C3AED;">
                        <i class="bi bi-question-circle fs-5"></i>
                    </div>
                </div>
                <h3 class="display-6 fw-bold mb-1">{{ $totalFaqs }}</h3>
                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-success fw-semibold">{{ $activeFaqs }} Active</span>
                    <a href="{{ route('admin.faqs.index') }}" class="text-decoration-none text-primary">Manage &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Active Sections -->
        <div class="col-sm-6 col-xl-3">
            <div class="admin-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted fw-semibold small text-uppercase">Active Sections</span>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #DCFCE7; color: #16A34A;">
                        <i class="bi bi-layers fs-5"></i>
                    </div>
                </div>
                <h3 class="display-6 fw-bold mb-1">{{ $activeSectionsCount }} <span class="fs-6 text-muted font-normal">/ 6</span></h3>
                <div class="d-flex align-items-center justify-content-between small">
                    <span class="text-muted">Live on Homepage</span>
                    <span class="badge bg-success-subtle text-success">Fully Functional</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Management Shortcuts Grid -->
    <div class="admin-card mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-primary me-2"></i>Quick Management Modules</h5>
        <div class="row g-3">
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.hero.edit') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-image fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">Hero Banner</span>
                    <small class="text-muted">Heading & CTAs</small>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.about.edit') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-info-circle fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">About Us</span>
                    <small class="text-muted">Story & 4 Stats</small>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.features.index') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-award fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">Why Chalkbyte</span>
                    <small class="text-muted">6 Core Features</small>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.vision-mission.edit') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-compass fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">Vision & Mission</span>
                    <small class="text-muted">Pillars & Purpose</small>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-chat-quote fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">Reviews</span>
                    <small class="text-muted">Student Stories</small>
                </a>
            </div>
            <div class="col-6 col-md-4 col-xl-2">
                <a href="{{ route('admin.settings.edit') }}" class="btn btn-light w-100 p-3 text-start border rounded-3 h-100 text-decoration-none">
                    <i class="bi bi-sliders fs-4 text-primary d-block mb-2"></i>
                    <span class="fw-bold text-dark d-block small">Settings</span>
                    <small class="text-muted">Brand & Contact</small>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Enquiries Section -->
    <div class="admin-card">
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h5 class="fw-bold mb-1">Recent Contact Enquiries</h5>
                <p class="text-muted small mb-0">Latest prospective students seeking admission or corporate details.</p>
            </div>
            <a href="{{ route('admin.enquiries.index') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                View All Enquiries ({{ $totalEnquiries }})
            </a>
        </div>

        @if($recentEnquiries->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Student / Sender</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Date Received</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentEnquiries as $enquiry)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle {{ $enquiry->is_read ? 'bg-light text-muted' : 'bg-primary-subtle text-primary' }} fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                        {{ strtoupper(substr($enquiry->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark {{ $enquiry->is_read ? '' : 'fw-bold' }}">{{ $enquiry->name }}</div>
                                        <small class="text-muted">{{ $enquiry->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="d-inline-block text-truncate" style="max-width: 280px;">
                                    {{ $enquiry->subject }}
                                </span>
                            </td>
                            <td>
                                @if($enquiry->status === 'new')
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">New</span>
                                @elseif($enquiry->status === 'in_progress')
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1">In Progress</span>
                                @else
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Resolved</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">{{ $enquiry->created_at->diffForHumans() }}</small>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.enquiries.show', $enquiry->id) }}" class="btn btn-light btn-sm rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                <p class="mb-0">No enquiries submitted yet. When users submit the contact form on your website, they will appear here.</p>
            </div>
        @endif
    </div>

</div>
@endsection

