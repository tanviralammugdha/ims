@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 600px; margin: auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">➕ Add New Item</h2>
    
    @if ($errors->any())
        <div class="alert alert-danger" style="border: 1px solid #f5c6cb; background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
            <strong style="display: block; margin-bottom: 5px;">Validation Errors:</strong>
            <ul style="margin: 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
        <form action="{{ route('items.store') }}" method="POST">
            @csrf
            
            <div style="margin-bottom: 15px;">
                <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">Item Name</label>
                <input type="text" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="unit_price" style="display: block; margin-bottom: 5px; font-weight: bold;">Unit Price (e.g., 10.99)</label>
                <input type="number" step="0.01" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" id="unit_price" name="unit_price" value="{{ old('unit_price') }}" required>
            </div>

            <div style="margin-bottom: 15px;">
                <label for="stock_quantity" style="display: block; margin-bottom: 5px; font-weight: bold;">Stock Quantity</label>
                <input type="number" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label for="description" style="display: block; margin-bottom: 5px; font-weight: bold;">Description <span style="font-weight: normal; color: #666;">(Optional)</span></label>
                <textarea style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>

            <div style="display: flex; justify-content: space-between; gap: 10px;">
                <button type="submit" style="flex-grow: 1; padding: 12px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">Save Item</button>
                <a href="{{ route('items.index') }}" style="padding: 12px 20px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px; font-size: 16px; text-align: center;">Go Back</a>
            </div>
        </form>
    </div>
</div>
@endsection