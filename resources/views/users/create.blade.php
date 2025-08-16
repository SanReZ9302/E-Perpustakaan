{{-- This view extends our main app layout --}}
@extends('layouts.app')

{{-- Set the title for this specific page --}}
@section('title', 'Add New User')

{{-- This is the main content of the page --}}
@section('content')
    <a href="{{ route('dashboard') }}" class="back-link d-flex align-items-center mb-3">
        <i class="bi bi-arrow-left me-2"></i> Back to Dashboard
    </a>
    <h1 class="page-title mb-4">Add New User</h1>

    <div class="form-container">
        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-section mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">User Type</label>
                        <div class="radio-group mt-2">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="userType" id="regularUser" value="regular" checked>
                                <label class="form-check-label" for="regularUser">Regular User (Student/Teacher)</label>
                            </div>
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="radio" name="userType" id="adminUser" value="admin">
                                <label class="form-check-label" for="adminUser">Admin</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="emailInput" class="form-label fw-bold">Email<span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="emailInput" name="email" placeholder="Enter Email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nisInput" class="form-label fw-bold">NIS<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nis') is-invalid @enderror" id="nisInput" name="nis" placeholder="Enter NIS" value="{{ old('nis') }}" required>
                            @error('nis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="fullNameInput" class="form-label fw-bold">Full Name<span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" id="fullNameInput" name="nama" placeholder="Enter Full Name" value="{{ old('nama') }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label fw-bold">Profile Photo</label>
                            <input class="form-control @error('foto') is-invalid @enderror" type="file" id="foto" name="foto">
                            <small class="form-text text-muted">PNG, JPG up to 10MB</small>
                            @error('foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phoneInput" class="form-label fw-bold">Phone<span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('no_telp') is-invalid @enderror" id="phoneInput" name="no_telp" placeholder="Enter Phone Number" value="{{ old('no_telp') }}" required>
                            @error('no_telp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="passwordInput" class="form-label fw-bold">Password<span class="text-danger">*</span></label>
                            <input type="password" class="form-control @error('pass') is-invalid @enderror" id="passwordInput" name="pass" placeholder="Enter Password" required>
                            @error('pass')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions d-flex justify-content-end mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-cancel me-2" type="button">
                    <i class="bi bi-x me-1"></i> Cancel
                </a>
                <button type="submit" class="btn btn-create">
                    <i class="bi bi-person-plus me-1"></i> Create User
                </button>
            </div>
        </form>
    </div>
@endsection
