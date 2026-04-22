@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow border-1 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <!-- Header dengan text-center -->
                    <div class="text-center mb-4">
                        <a href="{{ url('/') }}" class="text-decoration-none text-dark">
                            <i class="bi bi-lock-fill fs-1"></i>
                            <h3 class="mt-2">{{ config('app.name', 'Laravel') }}</h3>
                        </a>
                        <hr class="my-4">
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="text-start mb-4">
                            <h1 class="h3 mb-2">Register</h1>
                            <p class="text-muted">Buat akun baru dan aktifkan verifikasi email.</p>
                        </div>

                        @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <!-- Input Fields -->
                        <x-input
                            label="Full Name"
                            name="name"
                            icon="person-circle"
                            required
                            autofocus />

                        <x-input
                            label="Username"
                            name="username"
                            icon="at"
                            required />

                        <x-input
                            label="Email"
                            name="email"
                            type="email"
                            icon="envelope"
                            required />

                        <x-input
                            label="Password"
                            name="password"
                            type="password"
                            icon="lock"
                            required />

                        <x-input
                            label="Confirm Password"
                            name="password_confirmation"
                            type="password"
                            icon="shield-lock"
                            required />

                        <!-- Register Button -->
                        <x-button-register>
                            Register
                        </x-button-register>

                        <!-- Login Link -->
                        <p class="text-center text-muted mt-3 mb-0">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection