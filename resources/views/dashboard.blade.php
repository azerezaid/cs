@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @if (session('status'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h1 class="card-title fs-3 fw-bold">Dashboards</h1>
            <p class="card-text text-muted mb-3">Anda masuk sebagai <span class="fw-semibold text-dark">{{ auth()->user()->name }}</span>.</p>
            <p class="card-text text-muted">Email Anda sudah terverifikasi dan Anda dapat menggunakan semua fitur akun.</p>
        </div>
    </div>
</div>
@endsection