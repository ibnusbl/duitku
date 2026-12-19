@extends('layouts.app')

@section('title', 'Pengingat Tugas - DuitKu')

@push('styles')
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
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr) auto;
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
        max-width: 30rem;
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
        text-decoration: none;
    }
    .duitku-btn-primary:hover {
        background: #1d4ed8;
    }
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
        text-decoration: none;
    }
    .duitku-th-check {
        width: 2.5rem;
    }
    .duitku-th-right,
    .duitku-td-right {
        text-align: right;
        white-space: nowrap;
    }
    .duitku-td-empty {
        text-align: center;
        color: #94a3b8;
        padding: 2rem 0.5rem;
    }
    .duitku-td-deadline {
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .duitku-td-title {
        font-weight: 600;
        color: #0f172a;
    }
    .duitku-td-title.is-done {
        text-decoration: line-through;
        color: #94a3b8;
    }
    .duitku-task-checkbox {
        width: 1rem;
        height: 1rem;
        cursor: pointer;
    }
    .duitku-inline-form {
        display: inline;
        margin: 0;
    }
    .duitku-block-form {
        margin: 0;
    }
    .duitku-btn-edit {
        background: none;
        border: 0;
        padding: 0;
        margin-right: 0.5rem;
        color: #2563eb;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
    }
    .duitku-btn-delete {
        background: none;
        border: 0;
        padding: 0;
        color: #e11d48;
        font-size: 0.875rem;
        font-weight: 500;
        cursor: pointer;
    }
    .duitku-pagination {
        margin-top: 1rem;
    }
    .duitku-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    .duitku-modal-title {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
    }
    .duitku-modal-close {
        background: none;
        border: 0;
        font-size: 1.25rem;
        color: #64748b;
        cursor: pointer;
    }
    .duitku-modal-form {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }
    .duitku-field-label {
        display: block;
        font-size: 0.75rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.35rem;
    }
    .duitku-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    .duitku-btn-cancel {
        padding: 0.55rem 0.9rem;
        border-radius: 0.625rem;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 0.875rem;
        cursor: pointer;
    }
    .duitku-badge-nowrap {
        white-space: nowrap;
    }
</style>
@endpush

@section('content')
@php
    $tasks = $tasks ?? collect();
    $filter = $filter ?? 'all';
    $hasPriority = $hasPriority ?? true;
    $isPaginator = $tasks instanceof \Illuminate\Contracts\Pagination\Paginator
        || $tasks instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
@endphp

<div class="duitku-page-card">
    <div class="duitku-page-head">
        <div>
            <h1 class="text-xl font-bold text-slate-900 m-0">Pengingat Tugas &amp; Deadline</h1>
        </div>
        <button type="button" id="btn-open-create-task" class="duitku-btn-primary">
            + Tambah Tugas
        </button>
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="duitku-filter-bar">
        <input type="text"
               id="task-search"
               placeholder="Cari judul tugas..."
               class="duitku-input">

        <select name="filter" class="duitku-input">
            <option value="all" {{ $filter === 'all' ? 'selected' : '' }}>Semua Status</option>
            <option value="active" {{ $filter === 'active' ? 'selected' : '' }}>Aktif</option>
            <option value="done" {{ $filter === 'done' ? 'selected' : '' }}>Selesai</option>
        </select>

        @if ($hasPriority)
            <select id="task-priority-filter" class="duitku-input">
                <option value="">Semua Prioritas</option>
                <option value="high">Tinggi</option>
                <option value="normal">Normal</option>
                <option value="low">Rendah</option>
            </select>
        @endif

        <button type="submit" class="duitku-btn-dark">Filter</button>
    </form>

    <div class="duitku-table-wrap">
        <table class="duitku-table">
            <thead>
                <tr>
                    <th class="duitku-th-check">DONE</th>
                    <th>DEADLINE</th>
                    <th>JUDUL TUGAS</th>
                    @if ($hasPriority)
                        <th>PRIORITAS</th>
                    @endif
                    <th>STATUS</th>
                    <th class="duitku-th-right">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    @php
                        $done = (bool) ($task->is_done_state ?? false);
                        $deadlineText = $task->deadline_formatted ?? 'Tanpa deadline';
                        $statusText = $task->status_label ?? ($done ? 'Selesai' : 'Terjadwal');
                        $badgeClass = $task->badge_class ?? 'bg-slate-100 text-slate-700';
                        $priorityVal = $task->priority_value ?? 'Normal';
                    @endphp
                    <tr class="task-row"
                        data-title="{{ strtolower($task->title) }}"
                        data-priority="{{ strtolower($priorityVal) }}">
                        <td>
                            <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="duitku-block-form">
                                @csrf
                                @method('PATCH')
                                <input type="checkbox"
                                       onchange="this.form.submit()"
                                       {{ $done ? 'checked' : '' }}
                                       class="duitku-task-checkbox">
                            </form>
                        </td>
                        <td class="duitku-td-deadline">{{ $deadlineText }}</td>
                        <td class="duitku-td-title {{ $done ? 'is-done' : '' }}">
                            {{ $task->title }}
                        </td>
                        @if ($hasPriority)
                            <td>{{ ucfirst($priorityVal) }}</td>
                        @endif
                        <td>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded {{ $badgeClass }} duitku-badge-nowrap">
                                {{ $statusText }}
                            </span>
                        </td>
                        <td class="duitku-td-right">
                            <button type="button"
                                    class="btn-edit-task duitku-btn-edit"
                                    data-title="{{ $task->title }}"
                                    data-deadline="{{ $task->deadline_input_value ?? '' }}"
                                    data-priority="{{ $priorityVal }}"
                                    data-action="{{ route('tasks.update', $task) }}">
                                Edit
                            </button>

                            <form method="POST"
                                  action="{{ route('tasks.destroy', $task) }}"
                                  onsubmit="return confirm('Hapus tugas ini?');"
                                  class="duitku-inline-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="duitku-btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $hasPriority ? 6 : 5 }}" class="duitku-td-empty">
                            Belum ada tugas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($isPaginator && $tasks->hasPages())
        <div class="duitku-pagination">
            {{ $tasks->appends(request()->query())->links() }}
        </div>
    @endif
</div>

{{-- Modal Tambah Tugas --}}
<div id="modal-create-task" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div class="duitku-modal-header">
            <h2 class="duitku-modal-title">Tambah Tugas</h2>
            <button type="button" data-close-modal="modal-create-task" class="duitku-modal-close">&times;</button>
        </div>

        <form method="POST" action="{{ route('tasks.store') }}" class="duitku-modal-form">
            @csrf

            <div>
                <label for="create-task-title" class="duitku-field-label">Judul Tugas</label>
                <input id="create-task-title" type="text" name="title" required placeholder="Contoh: Kumpul tugas Matematika Diskrit" class="duitku-input">
            </div>

            <div>
                <label for="create-task-deadline" class="duitku-field-label">Deadline (Tanggal &amp; Jam)</label>
                <input id="create-task-deadline" type="datetime-local" name="deadline" class="duitku-input">
            </div>

            @if ($hasPriority)
                <div>
                    <label for="create-task-priority" class="duitku-field-label">Prioritas</label>
                    <select id="create-task-priority" name="priority" class="duitku-input">
                        <option value="Normal">Normal</option>
                        <option value="Tinggi">Tinggi</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                </div>
            @endif

            <div class="duitku-modal-footer">
                <button type="button" data-close-modal="modal-create-task" class="duitku-btn-cancel">Batal</button>
                <button type="submit" class="duitku-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Tugas --}}
<div id="modal-edit-task" class="duitku-modal-backdrop">
    <div class="duitku-modal-box">
        <div class="duitku-modal-header">
            <h2 class="duitku-modal-title">Edit Tugas</h2>
            <button type="button" data-close-modal="modal-edit-task" class="duitku-modal-close">&times;</button>
        </div>

        <form id="form-edit-task" method="POST" action="" class="duitku-modal-form">
            @csrf
            @method('PUT')

            <div>
                <label for="edit-task-title" class="duitku-field-label">Judul Tugas</label>
                <input type="text" name="title" id="edit-task-title" required class="duitku-input">
            </div>

            <div>
                <label for="edit-task-deadline" class="duitku-field-label">Deadline (Tanggal &amp; Jam)</label>
                <input type="datetime-local" name="deadline" id="edit-task-deadline" class="duitku-input">
            </div>

            @if ($hasPriority)
                <div>
                    <label for="edit-task-priority" class="duitku-field-label">Prioritas</label>
                    <select name="priority" id="edit-task-priority" class="duitku-input">
                        <option value="Normal">Normal</option>
                        <option value="Tinggi">Tinggi</option>
                        <option value="Rendah">Rendah</option>
                    </select>
                </div>
            @endif

            <div class="duitku-modal-footer">
                <button type="button" data-close-modal="modal-edit-task" class="duitku-btn-cancel">Batal</button>
                <button type="submit" class="duitku-btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const createModal = document.getElementById('modal-create-task');
        const editModal = document.getElementById('modal-edit-task');
        const editForm = document.getElementById('form-edit-task');

        document.getElementById('btn-open-create-task')?.addEventListener('click', function () {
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

        document.querySelectorAll('.btn-edit-task').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!editForm || !editModal) return;
                editForm.action = btn.dataset.action || '';
                document.getElementById('edit-task-title').value = btn.dataset.title || '';
                document.getElementById('edit-task-deadline').value = btn.dataset.deadline || '';
                const prioSelect = document.getElementById('edit-task-priority');
                if (prioSelect) {
                    const rawPrio = (btn.dataset.priority || 'Normal').toLowerCase();
                    if (rawPrio === 'high' || rawPrio === 'tinggi') prioSelect.value = 'Tinggi';
                    else if (rawPrio === 'low' || rawPrio === 'rendah') prioSelect.value = 'Rendah';
                    else prioSelect.value = 'Normal';
                }
                editModal.classList.add('is-open');
            });
        });

        const searchInput = document.getElementById('task-search');
        const prioFilter = document.getElementById('task-priority-filter');
        const rows = Array.from(document.querySelectorAll('.task-row'));

        function applyTaskFilter() {
            const q = (searchInput?.value || '').trim().toLowerCase();
            const p = (prioFilter?.value || '').toLowerCase();
            rows.forEach(function (row) {
                const matchTitle = !q || (row.dataset.title || '').includes(q);
                const rowP = (row.dataset.priority || '').toLowerCase();
                let matchP = true;
                if (p === 'high') matchP = (rowP === 'high' || rowP === 'tinggi');
                else if (p === 'low') matchP = (rowP === 'low' || rowP === 'rendah');
                else if (p === 'normal') matchP = (rowP === 'normal');
                row.style.display = (matchTitle && matchP) ? '' : 'none';
            });
        }

        searchInput?.addEventListener('input', applyTaskFilter);
        prioFilter?.addEventListener('change', applyTaskFilter);
    });
</script>
@endsection