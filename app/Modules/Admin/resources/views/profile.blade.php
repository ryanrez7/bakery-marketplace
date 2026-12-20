@extends('admin::layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <h1 class="text-2xl font-semibold text-[#473522]">Profil Admin</h1>
        <p class="mt-1 text-sm text-[#806b55]">
            Kelola informasi akun dan keamanan akun Admin.
        </p>
    </div>

    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <section class="rounded-2xl border border-[#e7ddcf] bg-white p-6 shadow-sm">
        <div class="mb-6 flex items-center gap-4">
            <div class="flex h-16 w-16 items-center justify-center rounded-full bg-[#473522] text-2xl font-semibold text-white">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h2 class="text-lg font-semibold text-[#473522]">
                    {{ $user->name }}
                </h2>

                <p class="text-sm text-[#806b55]">
                    Administrator Bakery Marketplace
                </p>

                <div class="mt-2">
                    @if ($user->email_verified_at)
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Email terverifikasi
                        </span>
                    @else
                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium text-amber-700">
                            Email belum terverifikasi
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="border-t border-[#eee5da] pt-6">
            <h3 class="text-base font-semibold text-[#473522]">
                Informasi Akun
            </h3>

            <p class="mt-1 text-sm text-[#806b55]">
                Perbarui nama dan alamat email akun Admin.
            </p>

            <form action="{{ route('admin.profile.update') }}"
                  method="POST"
                  class="mt-5 space-y-5">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-[#473522]">
                        Nama Lengkap
                    </label>

                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $user->name) }}"
                        required
                        maxlength="100"
                        class="w-full rounded-xl border border-[#dfd2c1] bg-[#fffdfa] px-4 py-3 text-sm outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/20"
                    >

                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-[#473522]">
                        Alamat Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        maxlength="100"
                        class="w-full rounded-xl border border-[#dfd2c1] bg-[#fffdfa] px-4 py-3 text-sm outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/20"
                    >

                    @error('email')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    <p class="mt-1 text-xs text-[#806b55]">
                        Mengganti email akan mengharuskan verifikasi ulang.
                    </p>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        class="rounded-xl bg-[#473522] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#60472e]"
                    >
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section id="keamanan" class="rounded-2xl border border-[#e7ddcf] bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-[#473522]">
            Keamanan Akun
        </h2>

        <p class="mt-1 text-sm text-[#806b55]">
            Ganti password secara berkala untuk menjaga keamanan akun.
        </p>

        <form action="{{ route('admin.profile.password') }}"
              method="POST"
              class="mt-5 space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="current_password" class="mb-2 block text-sm font-medium text-[#473522]">
                    Password Saat Ini
                </label>

                <input
                    id="current_password"
                    type="password"
                    name="current_password"
                    required
                    autocomplete="current-password"
                    class="w-full rounded-xl border border-[#dfd2c1] bg-[#fffdfa] px-4 py-3 text-sm outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/20"
                >

                @error('current_password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-[#473522]">
                    Password Baru
                </label>

                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-[#dfd2c1] bg-[#fffdfa] px-4 py-3 text-sm outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/20"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-[#806b55]">
                    Minimal 8 karakter.
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-medium text-[#473522]">
                    Konfirmasi Password Baru
                </label>

                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    class="w-full rounded-xl border border-[#dfd2c1] bg-[#fffdfa] px-4 py-3 text-sm outline-none transition focus:border-[#8b5e3c] focus:ring-2 focus:ring-[#8b5e3c]/20"
                >
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="rounded-xl bg-[#8b5e3c] px-5 py-3 text-sm font-medium text-white transition hover:bg-[#705033]"
                >
                    Perbarui Password
                </button>
            </div>
        </form>
    </section>
</div>
@endsection