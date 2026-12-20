<x-layouts.auth-split title="Lupa Password">

    @if (session('status'))
        <div class="py-5 text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#F3E7D3] text-3xl">
                ✉️
            </div>

            <h2 style="font-family: 'Playfair Display', serif;"
                class="mt-5 text-3xl font-semibold text-[#493326]">
                Cek Email Kamu
            </h2>

            <p class="mt-3 text-sm leading-7 text-[#89796D]">
                Link untuk mengatur ulang password sudah dikirim.
                Periksa kotak masuk atau folder spam email kamu.
            </p>

            <a href="{{ route('login') }}"
               class="mt-7 inline-flex w-full justify-center rounded-xl bg-[#493326] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#654632]">
                Kembali ke Login
            </a>
        </div>
    @else

        <div class="mb-8">
            <a href="{{ route('login') }}"
               class="text-sm font-medium text-[#A47B55] transition hover:text-[#493326]">
                ← Kembali ke Login
            </a>

            <h2 style="font-family: 'Playfair Display', serif;"
                class="mt-5 text-3xl font-semibold text-[#493326]">
                Lupa Password?
            </h2>

            <p class="mt-3 text-sm leading-7 text-[#89796D]">
                Jangan khawatir. Masukkan email akun kamu dan kami akan mengirimkan link untuk membuat password baru.
            </p>
        </div>

        @error('email')
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $message }}
            </div>
        @enderror

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="w-full rounded-xl border border-[#E8DDD0] bg-[#FFFEFC] px-4 py-3 text-sm outline-none transition focus:border-[#A47B55] focus:ring-4 focus:ring-[#A47B55]/10"
                >
            </div>

            <button
                type="submit"
                    style="background-color: #493326; color: #ffffff; min-height: 54px;"
                    class="mt-3 block w-full cursor-pointer rounded-xl px-5 py-4 text-base font-semibold shadow-md transition duration-200 hover:bg-[#654632] hover:shadow-lg active:scale-[0.98]"
                    >
                Kirim Link Reset
            </button>
        </form>

        <div class="mt-7 border-t border-[#EEE6DC] pt-6 text-center">
            <p class="text-sm text-[#89796D]">
                Ingat password kamu?
                <a href="{{ route('login') }}" class="font-semibold text-[#A47B55] hover:text-[#493326]">
                    Masuk di sini
                </a>
            </p>
        </div>

    @endif

</x-layouts.auth-split>