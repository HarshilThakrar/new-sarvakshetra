{{-- index.blade.php --}}
@extends('layouts.app')

@section('content')
    <h2>Companies</h2>
    <a href="{{ route('companies.create') }}">Add Company</a>
    <ul>
        @foreach($companies as $company)
            <li>{{ $company->name }} - <a href="{{ route('companies.edit', $company->id) }}">Edit</a></li>
        @endforeach
    </ul>
@endsection
