@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
@php
    $categories = $categories ?? collect();
    $transactions = $transactions ?? collect();
@endphp

<style>
    .duitku-trx-card {
        background: var(--dk-surface);
        border: 1px solid var(--dk-border);
        border-radius: 0.75rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        text-align: left;
    }
    .duitku-trx-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .duitku-trx-filters {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.65rem;
        margin-bottom: 1.25rem;
    }
    @media (min-width: 768px) {
        .duitku-trx-filters {
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1.2fr) minmax(0, 1.3fr) auto;
            align-items: center;
        }
    }
    .duitku-trx-input {
        width: 100%;
        border: 1px solid var(--dk-border-strong);
        border-radius: 0.625rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.875rem;
        color: var(--dk-text);
        background: var(--dk-surface-alt);
        box-sizing: border-box;
    }
    .duitku-trx-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--dk-accent);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
        text-decoration: none;
    }
    .duitku-trx-btn-primary:hover { filter: brightness(0.92); }
    .duitku-trx-btn-dark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--dk-text);
        color: var(--dk-surface);
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
    }
    .duitku-trx-btn-cancel {
        padding: 0.55rem 0.9rem;
        border-radius: 0.625rem;
        border: 1px solid var(--dk-border-strong);
        background: var(--dk-surface-alt);
        color: var(--dk-nav-text);
        font-size: 0.875rem;
        cursor: pointer;
    }
    .duitku-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        z-index: 60;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .duitku-modal-backdrop.is-open { display: flex; }
    .duitku-modal-box {
        width: 100%;
        max-width: 30rem;
        background: var(--dk-surface);
        color: var(--dk-text);
        border: 1px solid var(--dk-border);
        border-radius: 0.875rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.25);
        text-align: left;
    }
    .duitku-modal-title { margin: 0; font-size: 1rem; font-weight: 700; color: var(--dk-text); }
    .duitku-modal-close { background: none; border: 0; font-size: 1.25rem; color: var(--dk-text-muted); cursor: pointer; }
    .duitku-modal-label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--dk-nav-text); margin-bottom: 0.3rem; }
</style>

<div class="duitku-trx-card">
    <div class="duitku-trx-head">
        <h1 class="text-lg font-bold text-slate-900 m-0">Riwayat Transaksi</h1>
        <button type="button" id="btn-open-create-trx" class="duitku-trx-btn-primary">
            + Tambah Transaksi
        </button>
    </div>

    <form method="GET" action="{{ route('transactions.index') }}" class="duitku-trx-filters">
        <input type="text" name="q" value="{{ request('q', request('search')) }}" placeholder="Cari judul / catatan..." class="duitku-trx-input">

        <select name="type" class="duitku-trx-input">
            <option value="">Semua Tipe</option>
            <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
            <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
        </select>

        <select name="category_id" class="duitku-trx-input">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((int) request('category_id') === (int) $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>

        <input type="month" name="month" value="{{ request('month') }}" class="duitku-trx-input">

        <button type="submit" class="duitku-trx-btn-dark">Filter</button>
    </form>

    <div class="overflow-x-auto">
        <table class="duitku-table w-full text-sm text-left">
            <thead class="border-b border-slate-200 text-xs text-slate-500 uppercase">
                <tr>
                    <th class="py-2.5 pr-4">Tanggal</th>
                    <th class="py-2.5 pr-4">Judul</th>
                    <th class="py-2.5 pr-4">Kategori</th>
                    <th class="py-2.5 pr-4 text-right">Nominal</th>
                    <th class="py-2.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($transactions as $trx)
                    @php
                        $trxDate = $trx->transaction_date instanceof \Carbon\CarbonInterface
                            ? $trx->transaction_date
                            : \Carbon\Carbon::parse($trx->transaction_date);
                    @endphp
                    <tr>
                        <td class="py-3 pr-4 text-slate-500 whitespace-nowrap">{{ $trxDate->format('d M Y') }}</td>
                        <td class="py-3 pr-4">
                            <div class="font-medium text-slate-800">{{ $trx->title }}</div>
                            @if ($trx->note)
                                <div class="text-xs text-slate-400">{{ $trx->note }}</div>
                            @endif
                        </td>
                        <td class="py-3 pr-4 text-slate-600 whitespace-nowrap">{{ $trx->category?->name ?? 'Tanpa Kategori' }}</td>
                        <td class="py-3 pr-4 text-right font-semibold whitespace-nowrap {{ $trx->type === 'income' ? 'text-emerald-600' : 'text-rose-600' }}">
                            {{ $trx->type === 'income' ? '+' : '-' }} Rp {{ number_format($trx->amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 text-right whitespace-nowrap space-x-2">
                            <button type="button"
                                    class="btn-edit-trx text-xs text-blue-600 hover:underline bg-transparent border-0 p-0 cursor-pointer"
                                    data-action="{{ route('transactions.update', $trx) }}"
                                    data-title="{{ $trx->title }}"
                                    data-type="{{ $trx->type }}"
                                    data-category-id="{{ $trx->category_id ?? '' }}"
                                    data-amount="{{ (int) $trx->amount }}"
                                    data-date="{{ $trxDate->format('Y-m-d') }}"
                                    data-note="{{ $trx->note ?? '' }}">
                                Edit
                            </button>

                            <form method="POST" action="{{ route('transactions.destroy', $trx) }}" class="inline" onsubmit="return confirm('Hapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-rose-600 hover:underline bg-transparent border-0 p-0 cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada transaksi sesuai filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($transactions instanceof \Illuminate\Contracts\Pagination\Paginator || $transactions instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
        <div class="mt-4">{{ $transactions->links() }}</div>
    @endif
</div>

<div id="modal-create-trx" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h2 class="duitku-modal-title">Tambah Kas</h2>
            <button type="button" data-close-modal="modal-create-trx" class="duitku-modal-close">&times;</button>
        </div>

        <form method="POST" action="{{ route('transactions.store') }}" style="display:flex;flex-direction:column;gap:0.8rem;">
            @csrf
            <div>
                <label class="duitku-modal-label">Judul</label>
                <input type="text" name="title" required placeholder="Contoh: Makan Warteg" class="duitku-trx-input">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label class="duitku-modal-label">Tipe</label>
                    <select name="type" required class="duitku-trx-input">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <div>
                    <label class="duitku-modal-label">Kategori</label>
                    <select name="category_id" class="duitku-trx-input">
                        <option value="">Tanpa Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label class="duitku-modal-label">Nominal (Rp)</label>
                    <input type="number" name="amount" min="1" step="1" required class="duitku-trx-input">
                </div>
                <div>
                    <label class="duitku-modal-label">Tanggal</label>
                    <input type="date" name="transaction_date" value="{{ now()->format('Y-m-d') }}" required class="duitku-trx-input">
                </div>
            </div>

            <div>
                <label class="duitku-modal-label">Catatan (Opsional)</label>
                <input type="text" name="note" placeholder="Catatan tambahan..." class="duitku-trx-input">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;margin-top:0.4rem;">
                <button type="button" data-close-modal="modal-create-trx" class="duitku-trx-btn-cancel">Batal</button>
                <button type="submit" class="duitku-trx-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-trx" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h2 class="duitku-modal-title">Edit Kas</h2>
            <button type="button" data-close-modal="modal-edit-trx" class="duitku-modal-close">&times;</button>
        </div>

        <form id="form-edit-trx" method="POST" action="" style="display:flex;flex-direction:column;gap:0.8rem;">
            @csrf
            @method('PUT')
            <div>
                <label class="duitku-modal-label">Judul</label>
                <input type="text" name="title" id="edit-trx-title" required class="duitku-trx-input">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label class="duitku-modal-label">Tipe</label>
                    <select name="type" id="edit-trx-type" required class="duitku-trx-input">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
                <div>
                    <label class="duitku-modal-label">Kategori</label>
                    <select name="category_id" id="edit-trx-category" class="duitku-trx-input">
                        <option value="">Tanpa Kategori</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.65rem;">
                <div>
                    <label class="duitku-modal-label">Nominal (Rp)</label>
                    <input type="number" name="amount" id="edit-trx-amount" min="1" step="1" required class="duitku-trx-input">
                </div>
                <div>
                    <label class="duitku-modal-label">Tanggal</label>
                    <input type="date" name="transaction_date" id="edit-trx-date" required class="duitku-trx-input">
                </div>
            </div>

            <div>
                <label class="duitku-modal-label">Catatan (Opsional)</label>
                <input type="text" name="note" id="edit-trx-note" class="duitku-trx-input">
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;margin-top:0.4rem;">
                <button type="button" data-close-modal="modal-edit-trx" class="duitku-trx-btn-cancel">Batal</button>
                <button type="submit" class="duitku-trx-btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const createModal = document.getElementById('modal-create-trx');
        const editModal = document.getElementById('modal-edit-trx');
        const editForm = document.getElementById('form-edit-trx');

        document.getElementById('btn-open-create-trx')?.addEventListener('click', function () {
            createModal?.classList.add('is-open');
        });

        document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById(btn.dataset.closeModal)?.classList.remove('is-open');
            });
        });

        [createModal, editModal].forEach(function (m) {
            m?.addEventListener('click', function (e) {
                if (e.target === m) m.classList.remove('is-open');
            });
        });

        document.querySelectorAll('.btn-edit-trx').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!editForm || !editModal) return;
                editForm.action = btn.dataset.action || '';
                document.getElementById('edit-trx-title').value = btn.dataset.title || '';
                document.getElementById('edit-trx-type').value = btn.dataset.type || 'expense';
                document.getElementById('edit-trx-category').value = btn.dataset.categoryId || '';
                document.getElementById('edit-trx-amount').value = btn.dataset.amount || '';
                document.getElementById('edit-trx-date').value = btn.dataset.date || '';
                document.getElementById('edit-trx-note').value = btn.dataset.note || '';
                editModal.classList.add('is-open');
            });
        });
    });
</script>
@endsection