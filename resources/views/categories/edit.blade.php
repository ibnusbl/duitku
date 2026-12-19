@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-lg bg-white rounded-xl border border-slate-200 p-6">
    <h1 class="text-lg font-bold text-slate-900 mb-4">Edit Kategori</h1>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                   class="w-full rounded-lg border-slate-300 text-sm">
            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Tipe</label>
            <select name="type" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="expense" @selected(old('type', $category->type) === 'expense')>Pengeluaran</option>
                <option value="income" @selected(old('type', $category->type) === 'income')>Pemasukan</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Warna Grafik</label>
            <input type="color" name="color" value="{{ old('color', $category->color) }}"
                   class="h-10 w-20 rounded border border-slate-300 cursor-pointer">
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('categories.index') }}" class="text-sm text-slate-500 hover:underline">Kembali</a>
        </div>
    </form>
</div>
@endsection