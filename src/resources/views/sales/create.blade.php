@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Record New Sale</h2>
    <p></p>
    
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('sales.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="item_id" class="form-label">Select Item</label>
                    <select class="form-control" id="item_id" name="item_id" required>
                        <option value="">-- Select Item --</option>
                        @forelse ($items as $item)
                            <option 
                                value="{{ $item->id }}" 
                                data-price="{{ $item->unit_price }}"
                                data-stock="{{ $item->stock_quantity }}"
                                {{ old('item_id') == $item->id ? 'selected' : '' }}
                            >
                                {{ $item->name }} (Price: {{ $item->unit_price }} ৳ | Stock: {{ $item->stock_quantity }})
                            </option>
                        @empty
                            <option value="" disabled>First add items to inventory.</option>
                        @endforelse
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantity_sold" class="form-label">Quantity Sold</label>
                    <input type="number" class="form-control" id="quantity_sold" name="quantity_sold" value="{{ old('quantity_sold', 1) }}" min="1" required>
                    <small class="form-text text-muted">Maximum allowed : <span id="max_stock_info" class="fw-bold text-danger">--</span></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Calculated Total Price</label>
                    <p class="form-control-static fw-bold text-primary" id="total_price_display">0.00 ৳</p>
                    {{-- Note: The final calculation should be confirmed on the server side (Controller) --}}
                </div>
                
                <button type="submit" class="btn btn-success">Complete Sale</button>
                <a href="{{ route('sales.index') }}" class="btn btn-secondary">Go Back</a>
            </form>
        </div>
    </div>
</div>

{{-- JavaScript for real-time calculation and stock check --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const itemSelect = document.getElementById('item_id');
        const quantityInput = document.getElementById('quantity_sold');
        const totalPriceDisplay = document.getElementById('total_price_display');
        const maxStockInfo = document.getElementById('max_stock_info');
        
        function updateSaleDetails() {
            const selectedOption = itemSelect.options[itemSelect.selectedIndex];
            
            if (selectedOption.value) {
                const unitPrice = parseFloat(selectedOption.getAttribute('data-price'));
                const stock = parseInt(selectedOption.getAttribute('data-stock'));
                const quantity = parseInt(quantityInput.value);
                
                if (isNaN(unitPrice) || isNaN(quantity) || quantity < 1) {
                    totalPriceDisplay.textContent = '0.00 ৳';
                    return;
                }
                
                // Update Max Stock Info
                maxStockInfo.textContent = stock;

                // Restrict input quantity to available stock
                if (quantity > stock) {
                    quantityInput.value = stock;
                    quantity = stock; // Update local quantity variable
                    alert('সতর্কতা: স্টকের চেয়ে বেশি পরিমাণে বিক্রয় করা যাবে না। পরিমাণ স্বয়ংক্রিয়ভাবে স্টকের সমান করে দেওয়া হলো।');
                }
                
                // Calculate and display total price
                const total = unitPrice * quantity;
                totalPriceDisplay.textContent = total.toFixed(2) + ' ৳';
                
            } else {
                // If no item is selected
                totalPriceDisplay.textContent = '0.00 ৳';
                maxStockInfo.textContent = '--';
            }
        }

        // Attach event listeners
        itemSelect.addEventListener('change', updateSaleDetails);
        quantityInput.addEventListener('input', updateSaleDetails);

        // Initial call to set defaults
        updateSaleDetails();
    });
</script>
@endsection