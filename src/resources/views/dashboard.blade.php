@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Flash Messages (Toast Style) --}}
    @if (session('success') || session('error'))
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
            @if (session('success'))
                <div class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                    <div class="d-flex">
                        <div class="toast-body"><i class="fas fa-check-circle me-2"></i> {{ session('success') }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
                    <div class="d-flex">
                        <div class="toast-body"><i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-5 border-bottom pb-3">
        <h2 class="fw-bolder text-dark m-0 d-flex align-items-center">
            <i class="fas fa-gauge-high me-3 text-secondary"></i> Dashboard
          
        </h2>
    </div>

    {{-- Shop Selector (Company List) --}}
    <h3 class="fw-semibold mb-4 text-secondary">Select Your Shop</h3>
    <div class="row mb-5 g-4">
        @forelse ($shops as $shop)
            @php
                $isSelected = Session::get('selected_shop_id') == $shop->id;
                $cardClass = $isSelected ? 'shop-card-selected shadow-lg' : 'shop-card-default shadow';
            @endphp
            <div class="col-xl-3 col-md-6 col-sm-6">
                <div class="card h-100 p-3 {{ $cardClass }}">
                    <div class="card-body text-center d-flex flex-column align-items-center">
                        <i class="fas fa-store-alt fs-1 mb-3 text-primary"></i>
                        <h5 class="card-title fw-bold mb-3">{{ $shop->name }}</h5>
                        <p class="text-muted small">{{ Str::limit($shop->description, 50) ?? 'No description provided.' }}</p>

                        <button class="btn btn-sm mt-auto w-100 {{ $isSelected ? 'btn-primary' : 'btn-outline-primary' }}" 
                                onclick="selectShop({{ $shop->id }})">
                            <i class="fas fa-check-circle me-1"></i> {{ $isSelected ? 'Currently Selected' : 'Select This Shop' }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle me-2"></i> No approved shops available. Please contact admin.
                </div>
            </div>
        @endforelse
    </div>

    {{-- 
        The rest of the content (Add Item, Inventory Table, Sales Form, Sales History) 
        has been removed as requested. We leave this empty conditional block, 
        but without content, it won't render anything. 
    --}}
    @if (Session::has('selected_shop_id'))
        <div class="alert alert-success text-center">
            You have selected: **{{ Session::get('selected_shop_name') }}**. 
           
        </div>
    @endif
</div>

<script>
    // Initialize Toast Messages on page load
    document.addEventListener('DOMContentLoaded', function() {
        const toastElList = document.querySelectorAll('.toast');
        toastElList.forEach(function(toastEl) {
            new bootstrap.Toast(toastEl).show();
        });
    });

    // Shop Selection function
    function selectShop(shopId) {
        // Simple visual feedback before fetch
        const card = document.querySelector(`.shop-card-default[onclick="selectShop(${shopId})"]`);
        
        // Find the correct card container to show loading state
        const targetCard = document.querySelector(`.card .btn[onclick="selectShop(${shopId})"]`)?.closest('.card');

        if(targetCard) {
            const originalContent = targetCard.innerHTML;
            targetCard.innerHTML = '<div class="card-body text-center d-flex flex-column justify-content-center align-items-center" style="min-height: 150px;"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div><p class="mt-2 text-primary fw-bold">Switching Shop...</p></div>';


            fetch(`/dashboard/select-shop/${shopId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => { 
                if(data.success) {
                    location.reload(); 
                } else {
                    // Revert visual change on error and show specific message
                    alert('Failed to switch shop: ' + (data.message || 'Shop is not approved.'));
                    targetCard.innerHTML = originalContent;
                    location.reload(); // Reload to reset card state correctly
                }
            })
            .catch(() => {
                alert('Error changing shop. Please check your network.');
                targetCard.innerHTML = originalContent;
                location.reload();
            });
        }
    }
</script>

<style>
    /* Custom Premium Styles */
    .shop-card-default, .shop-card-selected {
        border-radius: 12px;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .shop-card-default:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
    }
    .shop-card-selected {
        /* Premium Highlight Effect */
        border: 3px solid var(--bs-primary) !important;
        box-shadow: 0 15px 25px rgba(59, 130, 246, 0.4) !important;
        transform: scale(1.02);
    }
    .shop-card-selected:hover {
        transform: scale(1.02); /* Keep slightly enlarged */
    }
    
    /* General Card Look */
    .card {
        border-radius: 12px;
    }
    .card-header {
        border-top-left-radius: 12px !important;
        border-top-right-radius: 12px !important;
    }
    .card-glass {
        background-color: rgba(255, 255, 255, 0.9); /* Subtle transparency */
    }

    /* Table Styling (kept for custom CSS consistency, though no table is left) */
    .table-responsive {
        border-radius: 0 0 12px 12px;
        overflow-x: auto;
    }
    .table-hover tbody tr:hover {
        background-color: #f0f4ff !important;
        transition: background-color 0.2s;
    }
</style>

@endsection