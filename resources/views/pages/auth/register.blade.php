<x-layouts.auth-split title="Daftar">

    <div class="mb-7">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A47B55]">
            Bakery Marketplace
        </span>

        <h2 style="font-family: 'Playfair Display', serif; letter-spacing: -0.5px;"
                class="mt-3 text-3xl font-semibold leading-tight text-[#493326]">
            Buat Akun Baru
        </h2>

        <p class="mt-2 text-sm leading-6 text-[#89796D]">
            Bergabunglah dan mulai gunakan layanan Bakery Marketplace.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-[#493326]">
                Nama Lengkap
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
                class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
            >
        </div>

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
                autocomplete="email"
                placeholder="nama@email.com"
                class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
            >
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-[#493326]">
                Password
            </label>

            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Buat password"
                    class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 pr-14 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
                >

                <button
                    type="button"
                    onclick="togglePassword('password', this)"
                    aria-label="Tampilkan password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-[#A47B55] hover:bg-[#F8F3EA]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#493326]">
                Konfirmasi Password
            </label>

            <div class="relative">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan ulang password"
                    class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 pr-14 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
                >

                <button
                    type="button"
                    onclick="togglePassword('password_confirmation', this)"
                    aria-label="Tampilkan konfirmasi password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-[#A47B55] hover:bg-[#F8F3EA]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <button
            type="submit"
            style="background: #493326; color: white; border: none; border-radius: 14px; padding: 15px; font-family: 'Poppins', sans-serif; letter-spacing: 0.3px; box-shadow: 0 5px 14px rgba(73,51,38,0.16);"
            class="mt-2 block w-full cursor-pointer text-sm font-semibold transition duration-200 hover:bg-[#654632] hover:shadow-lg active:scale-[0.98]"
            >
            Daftar Sekarang
        </button>
    </form>

    <div class="mt-7 border-t border-[#EEE6DC] pt-6 text-center">
        <p class="text-sm text-[#89796D]">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-semibold text-[#A47B55] hover:text-[#493326]">
                Masuk di sini
            </a>
        </p>
    </div>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const visible = input.type === 'password';

            input.type = visible ? 'text' : 'password';

            button.innerHTML = visible
                ? `<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 002.8 2.8"/><path d="M9.9 5.2A10.9 10.9 0 0112 5c5 0 9 7 9 7a16 16 0 01-3 3.5"/><path d="M6.2 6.2C3.6 8 2 12 2 12s4 7 10 7a10 10 0 003-.5"/></svg>`
                : `<svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>`;

            button.setAttribute(
                'aria-label',
                visible ? 'Sembunyikan password' : 'Tampilkan password'
            );
        }
    </script>

</x-layouts.auth-split>