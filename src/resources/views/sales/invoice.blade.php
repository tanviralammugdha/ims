@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card p-4 shadow-sm">
        <div class="text-center mb-4">
            <h1 class="display-4">ইনভয়েস (Invoice) 🧾</h1>
            <p class="lead fw-bold text-primary">দোকানের নাম: {{ $storeName }}</p>
            <p>বিক্রয়ের সময়: {{ now()->format('d M, Y h:i A') }}</p>
        </div>

        <hr>
        
        <p class="fw-bold">বিক্রয়কর্মী: {{ Auth::user()->name ?? 'N/A' }}</p>

        <h3 class="mb-3">বিক্রিত আইটেমের তালিকা:</h3>
        <table class="table table-bordered table-sm">
            <thead>
                <tr class="table-primary">
                    <th>#</th>
                    <th>আইটেমের নাম</th>
                    <th>একক মূল্য (৳)</th>
                    <th>পরিমাণ</th>
                    <th>মোট (৳)</th>
                </tr>
            </thead>
            <tbody>
                @php $counter = 1; @endphp
                @foreach ($items as $item)
                <tr>
                    <td>{{ $counter++ }}</td>
                    <td>{{ $item['item_name'] }}</td>
                    <td>{{ number_format($item['unit_price'], 2) }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ number_format($item['total'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row mt-4">
            <div class="col-md-6 offset-md-6 text-end">
                <p class="fs-4">গ্র্যান্ড টোটাল (Grand Total): <span class="fw-bold text-success">{{ number_format($totalAmount, 2) }} ৳</span></p>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <p class="text-muted">ধন্যবাদ! আবার আসবেন।</p>
            <button class="btn btn-primary me-2" onclick="window.print()">🖨️ প্রিন্ট করুন</button>
            <a href="{{ route('sales.create') }}" class="btn btn-secondary">নতুন সেল</a>
        </div>
    </div>
</div>
@endsection