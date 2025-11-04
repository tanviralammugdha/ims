@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
        <h2 class="fw-bolder text-dark m-0 d-flex align-items-center">
            <i class="fas fa-building me-3 text-primary"></i> Register New Company
        </h2>
        <a href="{{ route('companies.userList') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to List
        </a>
    </div>
    
    {{-- Registration Form Card --}}
    <div class="card shadow-lg border-0 mx-auto" style="max-width: 800px;">
        <div class="card-header bg-primary text-white fw-bold h5">
            <i class="fas fa-clipboard-list me-2"></i> Company Details
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('companies.store') }}">
                @csrf
                
                {{-- Group 1: Basic Information --}}
                <h6 class="text-uppercase text-muted mb-3 fw-semibold">Basic Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="companyName" class="form-label fw-semibold">
                            <i class="fas fa-tag me-1 text-primary"></i> Company Name <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" id="companyName" class="form-control form-control-lg" required 
                               placeholder="e.g., Dream Online Ltd.">
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="companyLocation" class="form-label fw-semibold">
                            <i class="fas fa-map-pin me-1 text-primary"></i> Store Location
                        </label>
                        <input type="text" name="location" id="companyLocation" class="form-control form-control-lg" 
                               placeholder="e.g., Dhaka, Bangladesh">
                        @error('location')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Group 2: Contact Details --}}
                <h6 class="text-uppercase text-muted mb-3 fw-semibold">Contact Details</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="companyEmail" class="form-label fw-semibold">
                            <i class="fas fa-envelope me-1 text-primary"></i> Email Address
                        </label>
                        <input type="email" name="email" id="companyEmail" class="form-control" 
                               placeholder="contact@company.com">
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="col-md-6">
                        <label for="companyPhone" class="form-label fw-semibold">
                            <i class="fas fa-phone me-1 text-primary"></i> Phone Number
                        </label>
                        <input type="text" name="phone" id="companyPhone" class="form-control" 
                               placeholder="+8801XXXXXXXXX">
                        @error('phone')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Group 3: Address --}}
                <h6 class="text-uppercase text-muted mb-3 fw-semibold">Store Address</h6>
                <div class="mb-4">
                    <label for="companyAddress" class="form-label fw-semibold">
                        <i class="fas fa-map-marked-alt me-1 text-primary"></i> Full Address
                    </label>
                    <textarea name="address" id="companyAddress" class="form-control" rows="3" 
                              placeholder=" address, City, Postal Code"></textarea>
                    @error('address')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <hr class="my-4">

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-lg">
                        <i class="fas fa-save me-2"></i> Register Company
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Custom Styling for Enhanced Form Look */
    .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25); /* Subtle primary color focus ring */
    }
    .card-header {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 12px !important;
    }
    .card {
        border-radius: 12px;
    }
    .btn-primary.btn-lg {
        border-radius: 8px;
    }
</style>
@endsection