
<x-layouts.auth-split title="Masuk">

    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A47B55]">
            Bakery Marketplace
        </span>
        <h2 class="font-display mt-3 text-3xl font-semibold text-[#493326]">
            Selamat Datang!
        </h2>
        <p class="mt-2 text-sm leading-6 text-[#89796D]">
            Masuk ke akun Anda untuk melanjutkan aktivitas di Bakery Marketplace.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            Password berhasil diubah. Silakan masuk dengan password baru.
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-[#493326]">
                Alamat Email
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
            >
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="text-sm font-semibold text-[#493326]">
                    Password
                </label>
                <a href="{{ route('password.request') }}"
                   class="text-xs font-semibold text-[#A47B55] transition hover:text-[#493326]">
                    Lupa password?
                </a>
            </div>


        <div class="relative">
            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 pr-14 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
            >

            <button
                type="button"
                id="togglePassword"
                aria-label="Tampilkan password"
                title="Tampilkan password"
                onclick="
                    const input = document.getElementById('password');
                    const icon = document.getElementById('eyeIcon');
                    const visible = input.type === 'password';

                    input.type = visible ? 'text' : 'password';

                    icon.innerHTML = visible
                        ? '<path d=&quot;M3 3l18 18&quot;/><path d=&quot;M10.6 10.6a2 2 0 002.8 2.8&quot;/><path d=&quot;M9.9 5.2A10.9 10.9 0 0112 5c5 0 9 7 9 7a16 16 0 01-3 3.5&quot;/><path d=&quot;M6.2 6.2C3.6 8 2 12 2 12s4 7 10 7a10 10 0 003-.5&quot;/>'
                        : '<path d=&quot;M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z&quot;/><circle cx=&quot;12&quot; cy=&quot;12&quot; r=&quot;3&quot;/>';
                    this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
                    this.setAttribute('title', visible ? 'Sembunyikan password' : 'Tampilkan password');
                "
                class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#A47B55] transition hover:bg-[#F8F3EA]"
            >
                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                    <circle cx="12" cy="12" r="3"/>
                </svg>
            </button>
        </div>

        </div>

        <label class="flex cursor-pointer items-center gap-2 text-sm text-[#74665B]">
            <input
                type="checkbox"
                name="remember"
                value="1"
                class="h-4 w-4 rounded border-[#D9C8B6] accent-[#80583D]"
            >
            Ingat saya
        </label>

        <button
    type="submit"
    style="background-color: #493326; color: #ffffff;"
    class="mt-2 block w-full cursor-pointer rounded-xl border-2 border-[#493326] px-4 py-4 text-center text-base font-bold shadow-md transition hover:opacity-90"
>
    Masuk
</button>
    </form>

    <div class="mt-7 border-t border-[#EEE6DC] pt-6 text-center">
        <p class="text-sm text-[#89796D]">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-semibold text-[#A47B55] hover:text-[#493326]">
                Daftar sekarang
            </a>
        </p>
    </div>

</x-layouts.auth-split>
