@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h4>{{ $pageTitle }}</h4>
    <hr>
    <div class="d-flex align-items-center py-2 px-4 bg-light rounded-3 border">
        <div class="bi-person-circle me-3 fs-1"></div>
        <div>
            <h4 class="mb-1">{{ Auth::user()->name }}</h4>
            <div class="text-muted">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>
@endsection
