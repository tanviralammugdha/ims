@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Header Section --}}
    <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
        <h2 class="fw-bolder text-dark m-0 d-flex align-items-center">
            <i class="fas fa-handshake-alt-slash me-3 text-primary"></i> Pending Join Requests
        </h2>
        <a href="{{ route('companies.userList') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="fas fa-arrow-left me-1"></i> Back to Company List
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success') || session('error'))
        <div class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-triangle' }} me-2"></i>
            {{ session('success') ?? session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Table Card --}}
    <div class="card shadow-lg border-0">
        <div class="card-header bg-dark text-white fw-bold h5">
            <i class="fas fa-list-alt me-2"></i> All Requests
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center">#</th>
                            <th><i class="fas fa-user me-1"></i> User</th>
                            <th><i class="fas fa-building me-1"></i> Company</th>
                            <th><i class="fas fa-user-tag me-1"></i> Role</th>
                            <th class="text-center"><i class="fas fa-info-circle me-1"></i> Status</th>
                            <th class="text-center"><i class="fas fa-cogs me-1"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($requests as $index => $request)
                            <tr class="request-row">
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $request->user_name }}</td>
                                <td class="text-primary fw-semibold">{{ $request->company_name }}</td>
                                <td>{{ ucfirst($request->role) }}</td>
                                <td class="text-center">
                                    @if($request->status == 'pending')
                                        <span class="badge status-pending rounded-pill px-3 py-2"><i class="fas fa-clock me-1"></i> Pending</span>
                                    @elseif($request->status == 'approved')
                                        <span class="badge status-approved rounded-pill px-3 py-2"><i class="fas fa-check-double me-1"></i> Approved</span>
                                    @else
                                        <span class="badge status-rejected rounded-pill px-3 py-2"><i class="fas fa-times me-1"></i> Rejected</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm" role="group">
                                        {{-- Approve --}}
                                        <form action="{{ route('company_user_requests.approve', $request->id) }}" method="POST" class="d-inline form-action">
                                            @csrf
                                            <button type="submit" class="btn btn-success"
                                                title="Approve Request"
                                                {{ $request->status == 'approved' ? 'disabled' : '' }}>
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>

                                        {{-- Pending --}}
                                        <form action="{{ route('company_user_requests.pending', $request->id) }}" method="POST" class="d-inline form-action">
                                            @csrf
                                            <button type="submit" class="btn btn-warning text-dark"
                                                title="Set to Pending"
                                                {{ $request->status == 'pending' ? 'disabled' : '' }}>
                                                <i class="fas fa-pause"></i>
                                            </button>
                                        </form>

                                        {{-- Reject --}}
                                        <form action="{{ route('company_user_requests.reject', $request->id) }}" method="POST" class="d-inline form-action">
                                            @csrf
                                            <button type="submit" class="btn btn-danger"
                                                title="Reject Request"
                                                {{ $request->status == 'rejected' ? 'disabled' : '' }}>
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted p-4">
                                    <i class="fas fa-folder-open me-2"></i> No new company join requests found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    /* Custom Badge Styles for better distinction */
    .status-pending { background-color: #ffc107; color: #343a40 !important; }
    .status-approved { background-color: #28a745; color: white !important; }
    .status-rejected { background-color: #dc3545; color: white !important; }

    /* Table Hover Effect */
    .table-hover tbody tr:hover {
        background-color: #f0f4ff !important;
        transition: background-color 0.2s;
    }
    
    /* Action Button Group Styling */
    .btn-group-sm .btn {
        font-weight: 600;
        padding: .25rem .5rem;
    }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.form-action').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        const actionUrl = this.getAttribute('action');
        const button = this.querySelector('button');
        const actionText = button.title.replace(' Request', '').trim(); // Using title for cleaner text

        Swal.fire({
            title: `Confirm ${actionText}?`,
            text: `Are you sure you want to ${actionText.toLowerCase()} this user's join request?`,
            icon: actionText === 'Approve' ? 'success' : actionText === 'Reject' ? 'error' : 'question',
            showCancelButton: true,
            confirmButtonText: `Yes, ${actionText}`,
            cancelButtonText: 'Cancel',
            confirmButtonColor: actionText === 'Approve' ? '#28a745' : actionText === 'Reject' ? '#dc3545' : '#17a2b8',
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });
});
</script>
@endpush