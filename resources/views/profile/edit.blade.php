@extends('layouts.app')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 ">
    <div class="row justify-content-center w-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow border-1 rounded-4">
                <div class="card-header">
                    <p class="display-6 fw-bold">Profil</p>
                </div>
                <div class="card-body">
                    <p class="text-muted">Kelola pengaturan akun Anda</p>
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Informasi Akun Section -->
                        <div class="mb-4">
                            <h3 class="h5 fw-semibold mb-3">

                                Informasi Akun
                            </h3>

                            <div class="border rounded-3 p-4 bg-light">
                                <x-input
                                    label="Nama Lengkap"
                                    name="name"
                                    type="text"

                                    :value="old('name', auth()->user()->name)"
                                    required />

                                <x-input
                                    label="Username"
                                    name="username"
                                    type="text"
                                    :value="old('username', auth()->user()->username)"
                                    disabled />

                                <x-input
                                    label="Email"
                                    name="email"
                                    type="email"
                                    :value="old('email', auth()->user()->email)"
                                    required />

                                <x-input
                                    label="Password Baru"
                                    name="password"
                                    type="password"
                                    placeholder="Minimal 8 karakter" />

                                <x-input
                                    label="Konfirmasi Password Baru"
                                    name="password_confirmation"
                                    type="password"
                                    placeholder="Ketik ulang password baru Anda" />
                            </div>
                        </div>



                        <!-- Action Buttons -->
                        <div class="d-flex gap-3">
                            <x-button-save>
                                Simpan Perubahan
                            </x-button-save>

                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection