<x-layouts.auth-split title="Buat Password Baru">

    <div class="mb-8">
        <span class="text-xs font-semibold uppercase tracking-[0.2em] text-[#A47B55]">
            Keamanan Akun
        </span>

        <h2 style="font-family: 'Playfair Display', serif;"
            class="mt-3 text-3xl font-semibold text-[#493326]">
            Buat Password Baru
        </h2>

        <p class="mt-3 text-sm leading-7 text-[#89796D]">
            Buat password baru untuk akun kamu. Gunakan minimal 8 karakter dan pastikan mudah kamu ingat.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
        @csrf

        <input type="hidden" name="token" value="{{ request()->route('token') }}">
        <input type="hidden" name="email" value="{{ request('email') }}">

        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-[#493326]">
                Password Baru
            </label>

            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                    class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 pr-14 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
                >

                <button
                    type="button"
                    onclick="togglePassword('password', this)"
                    aria-label="Tampilkan password"
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#A47B55] hover:bg-[#F8F3EA]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#493326]">
                Konfirmasi Password Baru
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
                    class="absolute right-3 top-1/2 flex h-9 w-9 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-[#A47B55] hover:bg-[#F8F3EA]"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>

        <button
            type="submit"
            style="background-color: #493326; color: #ffffff;"
            class="block w-full cursor-pointer rounded-xl px-4 py-3.5 text-sm font-semibold shadow-md transition hover:opacity-90 active:scale-[0.98]"
        >
            Simpan Password Baru
        </button>
    </form>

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