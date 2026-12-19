@extends('layouts.guest')

@section('title', 'Lupa Password - DuitKu')

@section('content')
    <div class="mb-6">
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Lupa password?</h1>
        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">
            Masukkan email akun DuitKu kamu. Kami akan mengirimkan tautan untuk mereset password.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2.5 text-xs sm:text-sm text-rose-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label for="email" class="block text-xs font-medium text-slate-700 mb-2.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-blue-600 text-white text-sm font-semibold hover:bg-blue-700 transition">
            Kirim Link Reset Password
        </button>
    </form>

    @if (Route::has('login'))
        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs sm:text-sm text-slate-500">
            Ingat password?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:underline">Kembali ke Masuk</a>
        </div>
    @endif
@endsection