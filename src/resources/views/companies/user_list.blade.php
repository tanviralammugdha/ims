@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header and Primary Actions --}}
    <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
        <h2 class="fw-bolder text-dark m-0 d-flex align-items-center">
            <i class="fas fa-building me-3 text-primary"></i> Find & Join Companies
        </h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('companies.create') }}" class="btn btn-success fw-bold shadow-sm">
                <i class="fas fa-plus-circle me-2"></i> Register Company
            </a>
            <a href="{{ route('company_user_requests.index') }}" class="btn btn-info text-white fw-bold shadow-sm">
                <i class="fas fa-user-clock me-2"></i> View My Requests
            </a>
        </div>
    </div>

    {{-- Flash Messages (Modern Alert) --}}
    @if(session('success') || session('error'))
        <div class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-2"></i>
            {{ session('success') ?? session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Search Form (Modern Look) --}}
    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('companies.userList') }}" class="d-flex align-items-center">
                <div class="input-group input-group-lg search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                    <input type="text" name="query" class="form-control border-start-0 ps-0" 
                           placeholder="Search company by name..." value="{{ $query ?? '' }}">
                </div>
                <button type="submit" class="btn btn-primary ms-2 px-4 fw-semibold">Search</button>
            </form>
        </div>
    </div>
    
    <h3 class="fw-semibold text-secondary mb-3">Available Companies List</h3>

    {{-- Companies List --}}
    @if($companies->count())
        <div class="list-group shadow-sm company-list-container">
            @foreach($companies as $company)
                <li class="list-group-item d-flex justify-content-between align-items-center py-3 list-item-hover">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-industry me-3 fs-4 text-primary"></i>
                        <span class="fw-semibold text-dark fs-5">{{ $company->name }}</span>
                    </div>

                    {{-- Action / Status Area --}}
                    <div>
                        @php
                            // Check if the user is a member (status is 'approved')
                            $isMember = $company->users->contains(auth()->id());
                            
                            // Check if a request has been sent and is pending or other status
                            // This checks the pivot table for the current user and looks for a 'pending' status
                            $hasPendingRequest = $company->users()
                                ->where('user_id', auth()->id())
                                ->wherePivot('status', 'pending')
                                ->exists();

                        @endphp

                        @if($isMember)
                            <span class="badge bg-success rounded-pill px-3 py-2 fw-semibold">
                                <i class="fas fa-check-circle me-1"></i> Member
                            </span>
                        @elseif($hasPendingRequest)
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-semibold">
                                <i class="fas fa-hourglass-half me-1"></i> Request Sent
                            </span>
                        @else
                            {{-- Request Join Button --}}
                            <form method="POST" action="{{ route('companies.requestJoin', $company->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-success fw-semibold join-btn">
                                    <i class="fas fa-user-plus me-1"></i> Request Join
                                </button>
                            </form>
                        @endif
                    </div>
                </li>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4 d-flex justify-content-center">
            {{ $companies->links('pagination::bootstrap-5') }}
        </div>

    @else
        <div class="alert alert-info text-center mt-4">
            <i class="fas fa-info-circle me-2"></i> No companies found matching your search.
        </div>
    @endif
</div>

{{-- Custom Style for Premium Look --}}
<style>
    .search-input-group .form-control {
        box-shadow: none !important;
        border-color: #ced4da;
    }
    .search-input-group .form-control:focus {
        border-color: var(--bs-primary);
        box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25) !important;
    }
    .company-list-container {
        border-radius: 12px;
        overflow: hidden; /* Ensures the shadow and border-radius work together */
    }
    .list-group-item.list-item-hover {
        transition: background-color 0.2s, transform 0.2s;
        border-left: 5px solid transparent;
    }
    .list-group-item.list-item-hover:hover {
        background-color: #f8f9fa; 
        transform: translateX(3px);
        border-left-color: var(--bs-primary); /* Highlight border on hover */
    }
    .join-btn {
        transition: all 0.2s;
        border-radius: 50px; /* Pill shape */
    }
</style>
@endsection