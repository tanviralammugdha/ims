@extends('layouts.app') 

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sales History</h2>
        <a href="{{ route('sales.create') }}" class="btn btn-primary">
           Record New Sale
        </a>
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
                        <th>Item Name</th>
                        <th>Quantity Sold</th>
                        <th>Unit Price</th> 
                        <th>Total Price</th>
                        <th>Sale Date</th>
                        <!-- <th>Sold By User ID</th> -->
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                    <tr>
                        <td>{{ $sale->id }}</td>
                        <td>{{ $sale->item_name }}</td>
                        <td>{{ $sale->quantity_sold }}</td>
                        <td>{{ number_format($sale->unit_price, 2) }} ৳</td>
                        <td>**{{ number_format($sale->total_price, 2) }} ৳**</td>
                        <td>{{ $sale->created_at->format('d M, Y h:i A') }}</td>
                        <!-- <td>{{ $sale->user_id }}</td>  -->
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">No sale History</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection