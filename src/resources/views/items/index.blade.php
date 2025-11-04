@extends('layouts.app') 
{{-- ধরে নিলাম আপনার একটি layouts/app.blade.php ফাইল আছে --}}

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Inventory List</h2>
        <div>
            <a href="{{ route('items.create') }}" class="btn btn-primary">
                Add New Item
            </a>
            
        </div>
    </div>

    {{-- Session based success/error messages --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Unit Price</th>
                        <th>Stock Qty</th>
                        <th>Description</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->unit_price }} ৳</td>
                        <td>
                            <span class="badge {{ $item->stock_quantity > 10 ? 'bg-success' : ($item->stock_quantity > 0 ? 'bg-warning text-dark' : 'bg-danger') }}">
                                {{ $item->stock_quantity }}
                            </span>
                        </td>
                        <td>{{ Str::limit($item->description, 50) }}</td>
                        <td>
                            {{-- Edit Link --}}
                            <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-info">
                              Edit/Stock
                            </a>
                            
                            {{-- Delete Form --}}
                            <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই আইটেমটি ডিলিট করতে চান?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No items found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection