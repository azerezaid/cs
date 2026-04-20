<x-layouts.app>
    <div class="space-y-6">
        <div class="rounded-3xl border border-[#e3e3e0] bg-[#f8fafc] p-6 text-sm text-[#1b1b18] dark:border-[#3E3E3A] dark:bg-[#121212] dark:text-[#EDEDEC]">
            <div class="mb-4 flex items-center gap-3 text-[#1b1b18] dark:text-[#EDEDEC]">
                <i class="bi bi-envelope-check text-lg"></i>
                <span class="font-semibold">Tautan verifikasi dikirim</span>
            </div>
            <p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">
                Terima kasih sudah mendaftar. Silakan buka email Anda dan klik tautan verifikasi untuk melanjutkan.
            </p>
        </div>

        @if (session('status') === 'verification-link-sent')
        <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-sm text-green-700 dark:border-green-500/30 dark:bg-green-950/20 dark:text-green-200">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="space-y-4">
            @csrf

            <x-button type="submit">
                <i class="bi bi-arrow-clockwise"></i>
                Kirim ulang tautan verifikasi
            </x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm font-semibold text-[#1b1b18] underline decoration-[#1b1b18] underline-offset-4 hover:text-[#333333] dark:text-[#EDEDEC] dark:hover:text-[#ffffff]">
                Logout
            </button>
        </form>
    </div>
</x-layouts.app>