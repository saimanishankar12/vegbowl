@extends('Admin.dashboard')

@section('title', 'My Profile - Vegbowl Admin')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">My Profile</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="breadcrumb-item active">My Profile</li>
    </ol>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-5">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-user-edit me-2"></i><strong>Edit Profile</strong>
        </div>
        <div class="card-body">

            <form action="{{ route('admin.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Personal Information --}}
                <h6 class="fw-bold text-uppercase text-muted mb-3" style="font-size:0.75rem;letter-spacing:1px;">
                    <i class="fas fa-user me-1"></i> Personal Information
                </h6>

                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               name="name"
                               value="{{ old('name', Auth::guard('admin')->user()->name) }}"
                               placeholder="Enter full name"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                        <input type="email"
                               class="form-control @error('email') is-invalid @enderror"
                               name="email"
                               value="{{ old('email', Auth::guard('admin')->user()->email) }}"
                               placeholder="Enter email"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr>

                {{-- Change Password --}}
                <h6 class="fw-bold text-uppercase text-muted mb-1" style="font-size:0.75rem;letter-spacing:1px;">
                    <i class="fas fa-lock me-1"></i> Change Password
                </h6>
                <p class="text-muted small mb-3">Leave all password fields blank if you don't want to change it.</p>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Current Password</label>
                        <input type="password"
                               class="form-control @error('current_password') is-invalid @enderror"
                               name="current_password"
                               placeholder="Enter current password">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">New Password</label>
                        <input type="password"
                               class="form-control @error('new_password') is-invalid @enderror"
                               name="new_password"
                               placeholder="Min. 8 characters">
                        @error('new_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Confirm New Password</label>
                        <input type="password"
                               class="form-control"
                               name="new_password_confirmation"
                               placeholder="Repeat new password">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection