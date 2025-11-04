@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Search Companies</h2>

    {{-- Search Form --}}
    <form method="GET" action="{{ route('companies.search') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="query" class="form-control" placeholder="Company name" value="{{ $query ?? '' }}">
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    {{-- Companies List --}}
    @if($companies->count())
        <ul class="list-group mt-3">
            @foreach($companies as $company)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $company->name }}

                    @if(!$company->users->contains(auth()->id()))
                        <form method="POST" action="{{ route('companies.requestJoin', $company->id) }}">
                            @csrf
                            <button class="btn btn-sm btn-success">Request Join</button>
                        </form>
                    @else
                        <span class="badge bg-secondary">Request Sent / Member</span>
                    @endif
                </li>
            @endforeach
        </ul>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $companies->links() }}
        </div>
    @else
        <p class="mt-3">No companies found.</p>
    @endif
</div>
@endsection
