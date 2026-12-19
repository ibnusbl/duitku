@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <h1 class="text-lg font-bold text-slate-900 mb-4">Tambah Transaksi</h1>

    <form method="POST" action="{{ route('transactions.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Judul</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   placeholder="Contoh: Makan siang Warteg" class="w-full rounded-lg border-slate-300 text-sm">
            @error('title') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tipe</label>
                <select name="type" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="expense" @selected(old('type') === 'expense')>Pengeluaran</option>
                    <option value="income" @selected(old('type') === 'income')>Pemasukan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nominal (Rp)</label>
                <input type="number" name="amount" value="{{ old('amount') }}" min="1" required
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required
                       class="w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Catatan (opsional)</label>
            <textarea name="note" rows="2" class="w-full rounded-lg border-slate-300 text-sm">{{ old('note') }}</textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                Simpan
            </button>
            <a href="{{ route('dashboard') }}" class="text-sm text-slate-500 hover:underline">Batal</a>
        </div>
    </form>
</div>
@endsection