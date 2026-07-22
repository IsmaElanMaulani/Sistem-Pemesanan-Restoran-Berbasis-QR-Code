@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<div class="flex min-h-[70vh] flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-slate-900">
            Daftar Akun Baru
        </h2>
        <p class="mt-2 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-orange-600 hover:text-orange-500 transition">
                masuk disini
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg">
        <div class="bg-white py-8 px-4 shadow-xl border border-slate-200/80 sm:rounded-2xl sm:px-10">
            <form class="space-y-6" action="{{ route('register') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="nama" class="block text-sm font-medium text-slate-700">
                            Nama Lengkap
                        </label>
                        <div class="mt-1">
                            <input id="nama" name="nama" type="text" required value="{{ old('nama') }}"
                                class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        @error('nama')
                            <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-slate-700">
                            Username
                        </label>
                        <div class="mt-1">
                            <input id="username" name="username" type="text" required value="{{ old('username') }}"
                                class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        @error('username')
                            <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">
                        Email
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" required value="{{ old('email') }}"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>
                    @error('email')
                        <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Kata Sandi
                        </label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" required
                                class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                        @error('password')
                            <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                            Konfirmasi Kata Sandi
                        </label>
                        <div class="mt-1">
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="no_hp" class="block text-sm font-medium text-slate-700">
                        Nomor HP (WhatsApp)
                    </label>
                    <div class="mt-1">
                        <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp') }}"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>
                    @error('no_hp')
                        <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-medium text-slate-700">
                        Alamat Lengkap
                    </label>
                    <div class="mt-1">
                        <textarea id="alamat" name="alamat" rows="3"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">{{ old('alamat') }}</textarea>
                    </div>
                    @error('alamat')
                        <p class="mt-1 text-sm text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit"
                        class="flex w-full justify-center rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-orange-500/10 hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition">
                        Daftar Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
