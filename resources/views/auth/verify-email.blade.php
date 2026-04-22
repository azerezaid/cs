@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow border-1 rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <i class="bi bi-envelope-check fs-1 text-success"></i>
                        <h3 class="mt-2">Verifikasi Email</h3>
                        <hr class="my-4">
                    </div>

                    <div class="text-start mb-4">
                        <h5 class="fw-semibold mb-2">Tautan verifikasi dikirim</h5>
                        <p class="text-muted">Terima kasih sudah mendaftar. Silakan buka email Anda dan klik tautan verifikasi untuk melanjutkan.</p>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-clockwise me-2"></i>Kirim Ulang Tautan
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link w-100 text-decoration-none">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection