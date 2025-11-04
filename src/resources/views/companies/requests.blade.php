@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Pending Company Join Requests</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($requests->count() > 0)
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Shop</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                    <tr>
                        <td>{{ $request->user->name }}</td>
                        <td>{{ $request->shop->name }}</td>
                        <td>{{ ucfirst($request->status) }}</td>
                        <td>
                            <form action="{{ route('companies.requests.approve', $request->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-success btn-sm">Approve</button>
                            </form>
                            <form action="{{ route('companies.requests.reject', $request->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                <button class="btn btn-danger btn-sm">Reject</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No pending requests.</p>
    @endif
</div>
@endsection
