@extends('admin.layouts.app')

@section('title', 'Admin Profile & Security')
@section('page_title', 'Admin Profile Settings')

@section('content')
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Administrator Profile & Security</h4>
            <p class="text-muted small mb-0">Update your administrator account name, login email, and password.</p>
        </div>
    </div>

    <!-- Profile Information Card -->
    <div class="admin-card mb-4">
        <h5 class="fw-bold mb-3 border-bottom pb-2">
            <i class="bi bi-person-circle text-primary me-2"></i> Account Details
        </h5>

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address (Login Identity) <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-chalk-primary rounded-pill px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Changes
                </button>
            </div>
        </form>
    </div>

    <!-- Password Security Card -->
    <div class="admin-card mb-4">
        <h5 class="fw-bold mb-3 border-bottom pb-2">
            <i class="bi bi-shield-lock text-primary me-2"></i> Update Password
        </h5>

        <form action="{{ route('admin.profile.password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-chalk-primary rounded-pill px-4">
                    <i class="bi bi-key-fill me-1"></i> Update Password
                </button>
            </div>
        </form>
    </div>

</div>
@endsection

