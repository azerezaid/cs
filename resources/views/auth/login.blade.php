@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow border-1 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <!-- Hapus class text-center di atas -->
                    <div class="text-center mb-4">
                        <a href="{{ url('/') }}" class="text-decoration-none text-dark">
                            <i class="bi bi-lock-fill fs-1"></i>
                            <h3 class="mt-2">{{ config('app.name', 'Laravel') }}</h3>
                        </a>
                        <hr class="my-4">
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="text-start mb-4">
                            <h1 class="h3 mb-2">Login</h1>
                            <p class="text-muted">Masuk dengan akun yang sudah terdaftar.</p>
                        </div>

                        @if (session('status'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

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

                        <!-- Email Input -->
                        <x-input
                            label="Email Address"
                            name="email"
                            type="email"
                            autocomplete="email" />

                        <!-- Password Input -->
                        <x-input
                            label="Password"
                            name="password"
                            type="password"
                            autocomplete="current-password" />

                        <!-- Remember Me -->
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted" for="remember">
                                    Remember me
                                </label>
                            </div>
                        </div>

                        <!-- Login Button -->
                        <x-button-login>
                            Login
                        </x-button-login>

                        <!-- Forgot Password Link -->
                        @if (Route::has('password.request'))
                        <div class="text-start mt-3">
                            <a href="{{ route('password.request') }}" class="text-decoration-none small">
                                Lupa password?
                            </a>
                        </div>
                        @endif

                        <!-- Register Link -->
                        <p class="text-center text-muted mt-3 mb-0">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Register</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection