@extends('layouts.app')

@section('title', 'Kategori - DuitKu')

@section('content')
@php
    $categories = $categories ?? collect();
    $defaultColors = $defaultColors ?? ['#2563EB', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6', '#06B6D4'];
    $hasTypeColumn = $hasTypeColumn ?? true;
@endphp

<style>
    .duitku-page-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        text-align: left;
    }
    .duitku-page-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .duitku-filter-bar {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 0.625rem;
        margin-bottom: 1.25rem;
    }
    @media (min-width: 768px) {
        .duitku-filter-bar {
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) auto;
            align-items: center;
        }
    }
    .duitku-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
    .duitku-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }
    .duitku-table th {
        font-size: 0.6875rem;
        font-weight: 600;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        color: #64748b;
        padding: 0.75rem 0.5rem;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        white-space: nowrap;
    }
    .duitku-table td {
        padding: 0.9rem 0.5rem;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
        vertical-align: middle;
    }
    .duitku-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.45);
        z-index: 60;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }
    .duitku-modal-backdrop.is-open {
        display: flex;
    }
    .duitku-modal-box {
        width: 100%;
        max-width: 28rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
        text-align: left;
    }
    .duitku-input {
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 0.625rem;
        padding: 0.55rem 0.75rem;
        font-size: 0.875rem;
        color: #0f172a;
        background: #ffffff;
        box-sizing: border-box;
    }
    .duitku-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
    }
    .duitku-btn-primary:hover { background: #1d4ed8; }
    .duitku-btn-dark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #0f172a;
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.6rem 1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
        white-space: nowrap;
    }
</style>

<div class="duitku-page-card">
    <div class="duitku-page-head">
        <div>
            <h1 class="text-xl font-bold text-slate-900 m-0">Daftar Kategori</h1>
        </div>
        <button type="button" id="btn-open-create-cat" class="duitku-btn-primary">
            + Tambah Kategori
        </button>
    </div>

    <div class="duitku-filter-bar">
        <input type="text"
               id="cat-search"
               placeholder="Cari nama kategori..."
               class="duitku-input">

        <select id="cat-type-filter" class="duitku-input">
            <option value="">Semua Tipe</option>
            <option value="expense">Pengeluaran</option>
            <option value="income">Pemasukan</option>
        </select>

        <button type="button" id="cat-reset-filter" class="duitku-btn-dark">
            Reset
        </button>
    </div>

    <div class="duitku-table-wrap">
        <table class="duitku-table">
            <thead>
                <tr>
                    <th>WARNA</th>
                    <th>NAMA KATEGORI</th>
                    <th>TIPE</th>
                    <th>KODE HEX</th>
                    <th style="text-align:right;">AKSI</th>
                </tr>
            </thead>
            <tbody id="cat-table-body">
                @forelse ($categories as $idx => $category)
                    @php
                        $color = $category->resolved_color ?? ($category->color ?? $defaultColors[$idx % count($defaultColors)]);
                        $type = $category->resolved_type ?? ($category->type ?? 'expense');
                        $typeLabel = $type === 'income' ? 'Pemasukan' : 'Pengeluaran';
                    @endphp
                    <tr class="cat-row"
                        data-name="{{ strtolower($category->name) }}"
                        data-type="{{ $type }}">
                        <td>
                            <span style="display:inline-block;width:12px;height:12px;border-radius:9999px;vertical-align:middle;"
                                  data-cat-dot="{{ $color }}"></span>
                        </td>
                        <td style="font-weight:600;color:#0f172a;">{{ $category->name }}</td>
                        <td>{{ $typeLabel }}</td>
                        <td style="font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:0.75rem;color:#64748b;">
                            {{ strtoupper($color) }}
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            <button type="button"
                                    class="btn-edit-cat"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-type="{{ $type }}"
                                    data-color="{{ $color }}"
                                    data-action="{{ route('categories.update', $category) }}"
                                    style="background:none;border:0;padding:0;margin-right:0.5rem;color:#2563eb;font-size:0.875rem;font-weight:500;cursor:pointer;">
                                Edit
                            </button>

                            <form method="POST"
                                  action="{{ route('categories.destroy', $category) }}"
                                  onsubmit="return confirm('Hapus kategori ini?');"
                                  style="display:inline;margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        style="background:none;border:0;padding:0;color:#e11d48;font-size:0.875rem;font-weight:500;cursor:pointer;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#94a3b8;padding:2rem 0.5rem;">
                            Belum ada kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div id="modal-create-cat" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h2 style="margin:0;font-size:1rem;font-weight:700;color:#0f172a;">Tambah Kategori</h2>
            <button type="button" data-close-modal="modal-create-cat" style="background:none;border:0;font-size:1.25rem;color:#64748b;cursor:pointer;">&times;</button>
        </div>

        <form method="POST" action="{{ route('categories.store') }}" style="display:flex;flex-direction:column;gap:0.85rem;">
            @csrf

            <div>
                <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Nama Kategori</label>
                <input type="text" name="name" required placeholder="Contoh: Makan Warteg, KRL" class="duitku-input">
            </div>

            @if ($hasTypeColumn)
                <div>
                    <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Tipe</label>
                    <select name="type" class="duitku-input">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
            @endif

            <div>
                <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Warna Grafik</label>
                <div style="display:flex;align-items:center;gap:0.65rem;">
                    <input type="color"
                           name="color"
                           id="create-cat-color"
                           value="{{ $defaultColors[$categories->count() % count($defaultColors)] }}"
                           style="width:3.25rem;height:2.5rem;border:1px solid #cbd5e1;border-radius:0.5rem;padding:0.15rem;cursor:pointer;background:#fff;">
                    <span id="create-cat-hex" style="font-family:monospace;font-size:0.75rem;color:#475569;">
                        {{ $defaultColors[$categories->count() % count($defaultColors)] }}
                    </span>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;margin-top:0.5rem;">
                <button type="button" data-close-modal="modal-create-cat" style="padding:0.55rem 0.9rem;border-radius:0.625rem;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:0.875rem;cursor:pointer;">Batal</button>
                <button type="submit" class="duitku-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Kategori --}}
<div id="modal-edit-cat" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
            <h2 style="margin:0;font-size:1rem;font-weight:700;color:#0f172a;">Edit Kategori</h2>
            <button type="button" data-close-modal="modal-edit-cat" style="background:none;border:0;font-size:1.25rem;color:#64748b;cursor:pointer;">&times;</button>
        </div>

        <form id="form-edit-cat" method="POST" action="" style="display:flex;flex-direction:column;gap:0.85rem;">
            @csrf
            @method('PUT')

            <div>
                <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Nama Kategori</label>
                <input type="text" name="name" id="edit-cat-name" required class="duitku-input">
            </div>

            @if ($hasTypeColumn)
                <div>
                    <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Tipe</label>
                    <select name="type" id="edit-cat-type" class="duitku-input">
                        <option value="expense">Pengeluaran</option>
                        <option value="income">Pemasukan</option>
                    </select>
                </div>
            @endif

            <div>
                <label style="display:block;font-size:0.75rem;font-weight:600;color:#334155;margin-bottom:0.35rem;">Warna Grafik</label>
                <div style="display:flex;align-items:center;gap:0.65rem;">
                    <input type="color"
                           name="color"
                           id="edit-cat-color"
                           value="#2563EB"
                           style="width:3.25rem;height:2.5rem;border:1px solid #cbd5e1;border-radius:0.5rem;padding:0.15rem;cursor:pointer;background:#fff;">
                    <span id="edit-cat-hex" style="font-family:monospace;font-size:0.75rem;color:#475569;">#2563EB</span>
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;margin-top:0.5rem;">
                <button type="button" data-close-modal="modal-edit-cat" style="padding:0.55rem 0.9rem;border-radius:0.625rem;border:1px solid #cbd5e1;background:#fff;color:#334155;font-size:0.875rem;cursor:pointer;">Batal</button>
                <button type="submit" class="duitku-btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-cat-dot]').forEach(function (el) {
            const raw = (el.dataset.catDot || '').trim();
            el.style.backgroundColor = /^#[0-9A-Fa-f]{6}$/.test(raw) ? raw : '#2563EB';
        });

        const createModal = document.getElementById('modal-create-cat');
        const editModal = document.getElementById('modal-edit-cat');
        const editForm = document.getElementById('form-edit-cat');

        document.getElementById('btn-open-create-cat')?.addEventListener('click', function () {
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

        const createColor = document.getElementById('create-cat-color');
        const createHex = document.getElementById('create-cat-hex');
        createColor?.addEventListener('input', function () {
            if (createHex) createHex.textContent = createColor.value.toUpperCase();
        });

        const editColor = document.getElementById('edit-cat-color');
        const editHex = document.getElementById('edit-cat-hex');
        editColor?.addEventListener('input', function () {
            if (editHex) editHex.textContent = editColor.value.toUpperCase();
        });

        document.querySelectorAll('.btn-edit-cat').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!editForm || !editModal) return;
                editForm.action = btn.dataset.action || '';
                document.getElementById('edit-cat-name').value = btn.dataset.name || '';
                const typeSelect = document.getElementById('edit-cat-type');
                if (typeSelect) typeSelect.value = btn.dataset.type || 'expense';
                const col = /^#[0-9A-Fa-f]{6}$/.test(btn.dataset.color || '') ? btn.dataset.color.toUpperCase() : '#2563EB';
                if (editColor) editColor.value = col;
                if (editHex) editHex.textContent = col;
                editModal.classList.add('is-open');
            });
        });

        const searchInput = document.getElementById('cat-search');
        const typeFilter = document.getElementById('cat-type-filter');
        const resetBtn = document.getElementById('cat-reset-filter');
        const rows = Array.from(document.querySelectorAll('.cat-row'));

        function applyFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const t = typeFilter?.value || '';
            rows.forEach(function (row) {
                const matchName = !q || (row.dataset.name || '').includes(q);
                const matchType = !t || row.dataset.type === t;
                row.style.display = (matchName && matchType) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyFilter);
        typeFilter?.addEventListener('change', applyFilter);
        resetBtn?.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (typeFilter) typeFilter.value = '';
            applyFilter();
        });
    });
</script>
@endsection