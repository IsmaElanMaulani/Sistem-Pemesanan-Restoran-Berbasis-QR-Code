@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="flex min-h-[70vh] flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-slate-900">
            Masuk ke Akun Anda
        </h2>
        <p class="mt-2 text-center text-sm text-slate-600">
            Atau
            <a href="{{ route('register') }}" class="font-medium text-orange-600 hover:text-orange-500 transition">
                daftar akun baru
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-4 shadow-xl border border-slate-200/80 sm:rounded-2xl sm:px-10">
            <form class="space-y-6" action="{{ route('login') }}" method="POST">
                @csrf

                <div>
                    <label for="email_or_username" class="block text-sm font-medium text-slate-700">
                        Username atau Email
                    </label>
                    <div class="mt-1">
                        <input id="email_or_username" name="email_or_username" type="text" autocomplete="username" required 
                            value="{{ old('email_or_username') }}"
                            class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 placeholder-slate-400 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>
                    @error('email_or_username')
                        <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">
                        Kata Sandi
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" autocomplete="current-password" required 
                            class="block w-full rounded-xl border border-slate-300 px-4 py-3 text-slate-950 placeholder-slate-400 shadow-sm focus:border-orange-500 focus:outline-none focus:ring-1 focus:ring-orange-500 sm:text-sm">
                    </div>
                    @error('password')
                        <p class="mt-2 text-sm text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" 
                            class="h-4 w-4 rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                        <label for="remember" class="ml-2 block text-sm text-slate-700">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit" 
                        class="flex w-full justify-center rounded-xl bg-orange-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-orange-500/10 hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-slate-200 pt-6 text-center text-xs text-slate-500">
                Kredensial Demo:<br>
                Admin: <span class="font-semibold">admin</span> / <span class="font-semibold">password</span><br>
                Kasir: <span class="font-semibold">kasir</span> / <span class="font-semibold">password</span>
            </div>
        </div>
    </div>
</div>
@endsection
