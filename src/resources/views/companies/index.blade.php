@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Companies List</h2>
    <a href="{{ route('companies.create') }}" class="btn btn-success mb-3">+ Register Company</a>
       <a href="{{ route('companies.requests') }}" class="btn btn-danger mb-3">+ Request Company</a>
              <a href="{{ route('company-user-requests.index') }}" class="btn btn-primary mb-3">+ Search Company</a>
    <ul class="list-group">
        @foreach($companies as $company)
            <li class="list-group-item">
                {{ $company->name }} ({{ $company->db_name }})
            </li>
        @endforeach
    </ul>
</div>
@endsection
