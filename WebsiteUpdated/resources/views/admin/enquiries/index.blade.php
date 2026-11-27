@extends('admin.layouts.app')

@section('title', 'Contact Enquiries')
@section('page_title', 'Contact Enquiries Management')

@section('content')
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Prospective Student Enquiries</h4>
            <p class="text-muted small mb-0">Manage incoming admission requests, corporate training inquiries, and messages.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.enquiries.export') }}" class="btn btn-outline-success btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-1">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Export CSV</span>
            </a>
            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-semibold">
                {{ $unreadCount }} Unread Enquiries
            </span>
            <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                {{ $totalCount }} Total Submissions
            </span>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="admin-card mb-4 p-3">
        <form action="{{ route('admin.enquiries.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, subject..." value="{{ request('search') }}">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Statuses</option>
                    <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New Enquiries</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <!-- Read / Unread Filter -->
            <div class="col-md-3">
                <select name="read" class="form-select">
                    <option value="all" {{ request('read') == 'all' ? 'selected' : '' }}>All Read States</option>
                    <option value="unread" {{ request('read') == 'unread' ? 'selected' : '' }}>Unread Only</option>
                    <option value="read" {{ request('read') == 'read' ? 'selected' : '' }}>Read Only</option>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Apply Filters</button>
                @if(request('search') || request('status') || request('read'))
                    <a href="{{ route('admin.enquiries.index') }}" class="btn btn-light btn-sm rounded-pill px-3">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- Enquiries Table -->
    <div class="admin-card p-0 overflow-hidden">
        @if($enquiries->count() > 0)
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Sender Info</th>
                            <th>Subject & Excerpt</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Received At</th>
                            <th class="text-end" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enquiries as $enquiry)
                        <tr class="{{ $enquiry->is_read ? '' : 'table-light fw-medium' }}">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle {{ $enquiry->is_read ? 'bg-light text-muted' : 'bg-primary text-white' }} fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                        {{ strtoupper(substr($enquiry->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="text-dark {{ $enquiry->is_read ? '' : 'fw-bold' }}">
                                            {{ $enquiry->name }}
                                            @if(!$enquiry->is_read)
                                                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.65rem;">NEW</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">{{ $enquiry->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $enquiry->subject }}</div>
                                <small class="text-muted d-inline-block text-truncate" style="max-width: 320px;">
                                    {{ $enquiry->message }}
                                </small>
                            </td>
                            <td>
                                <small class="text-muted">{{ $enquiry->phone ?: 'N/A' }}</small>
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
                                <small class="text-muted" title="{{ $enquiry->created_at->format('M d, Y h:i A') }}">
                                    {{ $enquiry->created_at->diffForHumans() }}
                                </small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="{{ route('admin.enquiries.show', $enquiry->id) }}" class="btn btn-light btn-sm" title="View Enquiry Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-light text-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" data-message="Delete enquiry from '{{ $enquiry->name }}'?" title="Delete Enquiry">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($enquiries->hasPages())
                <div class="p-3 border-top d-flex justify-content-end">
                    {{ $enquiries->links() }}
                </div>
            @endif
        @else
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                <h5>No enquiries match your criteria</h5>
                <p class="mb-0">When visitors submit the contact form on your website, submissions will appear here.</p>
            </div>
        @endif
    </div>

</div>
@endsection

