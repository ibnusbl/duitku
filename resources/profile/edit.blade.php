@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="max-w-3xl space-y-6">
    <div>
        <h1 class="text-lg font-bold text-slate-900">Pengaturan Akun</h1>
        <p class="text-xs text-slate-500 mt-0.5">Kelola profil, password, dan keamanan akun DuitKu.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Informasi Profil</h2>

        @if (session('status') === 'profile-updated')
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs text-emerald-700">
                Profil berhasil diperbarui.
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm">
                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                Simpan Profil
            </button>
        </form>
    </div>

    @if (Route::has('password.update'))
    <div class="bg-white rounded-xl border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-4">Ubah Password</h2>

        @if (session('status') === 'password-updated')
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-xs text-emerald-700">
                Password berhasil diperbarui.
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password Saat Ini</label>
                <input type="password" name="current_password" autocomplete="current-password"
                       class="w-full rounded-lg border-slate-300 text-sm">
                @error('current_password', 'updatePassword') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password Baru</label>
                <input type="password" name="password" autocomplete="new-password"
                       class="w-full rounded-lg border-slate-300 text-sm">
                @error('password', 'updatePassword') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input type="password" name="password_confirmation" autocomplete="new-password"
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>

            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-900">
                Update Password
            </button>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-rose-200 p-5">
        <h2 class="text-sm font-bold text-rose-700 mb-2">Hapus Akun</h2>
        <p class="text-xs text-slate-500 mb-4">Menghapus akun akan menghapus seluruh data transaksi, kategori, dan tugas secara permanen.</p>

        <form method="POST" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Yakin mau hapus akun ini permanen?')" class="space-y-3">
            @csrf
            @method('DELETE')

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                <input type="password" name="password" required class="w-full max-w-sm rounded-lg border-slate-300 text-sm">
                @error('password', 'userDeletion') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm font-medium hover:bg-rose-700">
                Hapus Akun Permanen
            </button>
        </form>
    </div>
</div>
@endsection