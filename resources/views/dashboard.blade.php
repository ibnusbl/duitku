@extends('layouts.app')

@section('title', 'Dashboard - DuitKu')

@section('content')
<style>
    @media (min-width: 1024px) {
        .duitku-charts-row,
        .duitku-bottom-row {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 1.25rem !important;
            align-items: stretch !important;
        }
    }
    @media (min-width: 640px) {
        .duitku-category-inner {
            display: grid !important;
            grid-template-columns: minmax(0, 11.5rem) minmax(0, 1fr) !important;
            gap: 1.25rem !important;
            align-items: center !important;
        }
    }
    .duitku-dash-card {
        background: var(--dk-surface);
        border: 1px solid var(--dk-border);
        border-radius: 0.75rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
</style>

@php
    $balance = $balance ?? 0;
    $incomeThisMonth = $incomeThisMonth ?? 0;
    $expenseThisMonth = $expenseThisMonth ?? 0;
    $surplus = $incomeThisMonth - $expenseThisMonth;
    $goalTitle = $goalTitle ?? (auth()->user()->goal_title ?? 'Target Tabungan');
    $goalAmount = (int) ($goalAmount ?? (auth()->user()->goal_amount ?? 0));
    $goalPct = $goalPct ?? ($goalAmount > 0 ? min(100, round((max(0, $balance) / $goalAmount) * 100, 1)) : 0);
    $recentTransactions = $recentTransactions ?? collect();
    $periodLabel = $periodLabel ?? now()->locale('id')->translatedFormat('M Y');

    $hasCashflowChart = isset($chartLabels) && isset($chartIncome) && isset($chartExpense);
    $categoryLabels = $categoryLabels ?? [];
    $categoryTotals = $categoryTotals ?? [];
    $categoryColors = $categoryColors ?? [];
    $hasCategoryChart = !empty($categoryLabels) && !empty($categoryTotals);
    $upcomingTasks = $upcomingTasks ?? collect();
    $todayStart = now()->startOfDay();
    $nowTime = now();
@endphp

<div class="space-y-4 sm:space-y-5">
    {{-- Baris Aksi (seragam di HP & Desktop) --}}
    <div class="flex flex-wrap items-start sm:items-center justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight m-0">Dashboard</h1>
            <p class="text-xs text-slate-500 mt-0.5 mb-0">
                Ringkasan arus kas, kategori, target tabungan, dan deadline tugas.
            </p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a href="{{ route('transactions.index') }}"
               class="inline-flex items-center justify-center px-3.5 py-2 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-medium hover:bg-blue-700 transition whitespace-nowrap">
                + Catat Kas
            </a>
        </div>
    </div>

    {{-- Grid 2x2 di HP, 4 kolom di desktop --}}
    <div class="grid grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-4">
        {{-- Total Saldo --}}
        <div class="duitku-dash-card bg-white p-3.5 sm:p-5 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-medium text-slate-500 truncate">Total Saldo</span>
                <svg class="w-4 h-4 text-slate-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                    <path d="M16 12h6"/>
                </svg>
            </div>
            <div class="mt-1.5 text-base sm:text-2xl font-bold text-slate-900 tabular-nums break-words leading-tight">
                Rp {{ number_format($balance, 0, ',', '.') }}
            </div>
            <div class="mt-2 text-[11px] sm:text-xs text-slate-500 truncate">Dari Kas &amp; Tabungan</div>
        </div>

        {{-- Pemasukan Bulan Ini --}}
        <div class="duitku-dash-card bg-white p-3.5 sm:p-5 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-medium text-slate-500 truncate">Pemasukan Bulan Ini</span>
                <svg class="w-4 h-4 text-emerald-600 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 7h4v4"/>
                </svg>
            </div>
            <div class="mt-1.5 text-base sm:text-2xl font-bold text-slate-900 tabular-nums break-words leading-tight">
                Rp {{ number_format($incomeThisMonth, 0, ',', '.') }}
            </div>
            <div class="mt-2">
                <span class="inline-block px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-medium bg-emerald-50 text-emerald-700 truncate max-w-full">
                    Periode {{ $periodLabel }}
                </span>
            </div>
        </div>

        {{-- Pengeluaran Bulan Ini --}}
        <div class="duitku-dash-card bg-white p-3.5 sm:p-5 min-w-0">
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] sm:text-xs font-medium text-slate-500 truncate">Pengeluaran Bulan Ini</span>
                <svg class="w-4 h-4 text-rose-500 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l6 6 4-4 8 8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h4v-4"/>
                </svg>
            </div>
            <div class="mt-1.5 text-base sm:text-2xl font-bold text-slate-900 tabular-nums break-words leading-tight">
                Rp {{ number_format($expenseThisMonth, 0, ',', '.') }}
            </div>
            <div class="mt-2">
                <span class="inline-block px-2 py-0.5 rounded text-[10px] sm:text-[11px] font-medium {{ $surplus >= 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }} truncate max-w-full">
                    Sisa Surplus: Rp {{ number_format($surplus, 0, ',', '.') }}
                </span>
            </div>
        </div>

        {{-- Target Tabungan --}}
        <div class="duitku-dash-card bg-white p-3.5 sm:p-5 min-w-0 flex flex-col justify-between">
            @if ($goalAmount > 0)
                <div>
                    <div class="flex items-center justify-between gap-1.5">
                        <span class="text-[11px] sm:text-xs font-medium text-slate-500 truncate">
                            {{ $goalTitle ?: 'Target Tabungan' }}
                        </span>
                        <span class="text-[11px] sm:text-xs font-semibold text-blue-600 tabular-nums shrink-0">
                            {{ $goalPct }}% <span class="hidden sm:inline text-slate-400 font-normal">/ Rp {{ number_format($goalAmount, 0, ',', '.') }}</span>
                        </span>
                    </div>
                    <div class="mt-1.5 text-base sm:text-2xl font-bold text-slate-900 tabular-nums break-words leading-tight">
                        Rp {{ number_format(max(0, $balance), 0, ',', '.') }}
                    </div>
                    <div class="mt-2.5 w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                        <div id="goal-progress-bar"
                             data-pct="{{ (float) $goalPct }}"
                             class="h-full bg-blue-600 rounded-full transition-all w-0"></div>
                    </div>
                </div>
                <div class="mt-2 flex items-center justify-between gap-1 text-[10px] sm:text-xs text-slate-500">
                    <span class="truncate">Target Rp {{ number_format($goalAmount, 0, ',', '.') }}</span>
                    <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline shrink-0">Ubah</a>
                </div>
            @else
                <div>
                    <div class="text-[11px] sm:text-xs font-medium text-slate-500 truncate">Target Tabungan</div>
                    <div class="mt-1.5 text-sm sm:text-base font-semibold text-slate-800 leading-snug">Belum ada target</div>
                    <p class="mt-1 text-[11px] text-slate-500 hidden sm:block">Atur target tabungan agar progresnya muncul.</p>
                </div>
                <div class="mt-2">
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center text-[11px] sm:text-xs font-semibold text-blue-600 hover:underline">
                        + Atur target
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Baris Tengah: Grafik Pengeluaran & Surplus + Kategori Pengeluaran --}}
    <div class="duitku-charts-row grid grid-cols-1 gap-4 sm:gap-5">
        <div class="duitku-dash-card bg-white p-4 sm:p-5 min-w-0 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Grafik Pengeluaran &amp; Surplus</h2>
                <span class="text-xs text-slate-400">{{ $periodLabel }}</span>
            </div>
            <div class="relative h-60 sm:h-64 w-full flex-1">
                <canvas id="cashflowChart"></canvas>
            </div>
        </div>

        <div class="duitku-dash-card bg-white p-4 sm:p-5 min-w-0 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Kategori Pengeluaran</h2>
                <a href="{{ route('categories.index') }}" class="text-xs font-medium text-blue-600 hover:underline">
                    Kelola
                </a>
            </div>

            @if ($hasCategoryChart)
                <div class="duitku-category-inner grid grid-cols-1 gap-4 flex-1 min-w-0">
                    <div class="relative h-48 sm:h-52 w-full min-w-0">
                        <canvas id="categoryChart"></canvas>
                    </div>
                    <ul class="space-y-3 text-xs sm:text-sm min-w-0">
                        @foreach ($categoryLabels as $idx => $label)
                            @php
                                $val = (int) ($categoryTotals[$idx] ?? 0);
                                $fallbackPalette = ['#2563EB', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6', '#06B6D4'];
                                $dot = $categoryColors[$idx] ?? $fallbackPalette[$idx % count($fallbackPalette)];
                            @endphp
                            <li class="flex items-center justify-between gap-3 min-w-0">
                                <span class="flex items-center gap-2.5 min-w-0 text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0 ring-2 ring-slate-100" data-dot="{{ $dot }}"></span>
                                    <span class="truncate">{{ $label }}</span>
                                </span>
                                <span class="font-semibold tabular-nums text-slate-900 whitespace-nowrap shrink-0">
                                    Rp{{ number_format($val, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center text-center py-8 text-sm text-slate-400">
                    <span>Belum ada data kategori pengeluaran bulan ini.</span>
                    <a href="{{ route('categories.index') }}" class="mt-2 text-xs font-medium text-blue-600 hover:underline">
                        Atur kategori
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Baris Bawah: Riwayat Kas + Pengingat Tugas & Deadline --}}
    <div class="duitku-bottom-row grid grid-cols-1 gap-4 sm:gap-5">
        <div class="duitku-dash-card bg-white p-4 sm:p-5 min-w-0 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Riwayat Kas</h2>
                <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-blue-600 hover:underline">
                    Lihat semua
                </a>
            </div>

            @if ($recentTransactions->isEmpty())
                <div class="flex-1 flex items-center justify-center text-center py-8 text-sm text-slate-400">
                    Belum ada catatan kas.
                </div>
            @else
                <div class="flex items-center justify-between text-[11px] font-medium text-slate-400 pb-2 border-b border-slate-100">
                    <span>Catatan</span>
                    <span>Nominal</span>
                </div>
                <ul class="divide-y divide-slate-100">
                    @foreach ($recentTransactions as $trx)
                        @php
                            $isIncome = ($trx->type ?? '') === 'income';
                            $rawTrxDate = $trx->transaction_date ?? $trx->created_at;
                            $trxDateLabel = $rawTrxDate
                                ? \Carbon\Carbon::parse($rawTrxDate)->locale('id')->translatedFormat('d M Y')
                                : '-';
                        @endphp
                        <li class="py-2.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <div class="text-sm font-medium text-slate-800 truncate">
                                    {{ $trx->title ?? ($trx->description ?? ($trx->category->name ?? 'Catatan Kas')) }}
                                </div>
                                <div class="text-[11px] text-slate-400 truncate">
                                    {{ $trx->category->name ?? 'Umum' }} &middot; {{ $trxDateLabel }}
                                </div>
                            </div>
                            <div class="text-sm font-semibold tabular-nums whitespace-nowrap {{ $isIncome ? 'text-emerald-600' : 'text-rose-500' }}">
                                {{ $isIncome ? '+ Rp ' : '- Rp ' }}{{ number_format((int) $trx->amount, 0, ',', '.') }}
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="duitku-dash-card bg-white p-4 sm:p-5 min-w-0 h-full flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Pengingat Tugas &amp; Deadline</h2>
                <a href="{{ url('/tasks') }}" class="text-xs font-medium text-blue-600 hover:underline">
                    Buka tugas
                </a>
            </div>

            @if ($upcomingTasks->isEmpty())
                <div class="flex-1 flex flex-col items-center justify-center text-center py-8 text-sm text-slate-400">
                    <span>Belum ada deadline tugas yang dijadwalkan.</span>
                    <a href="{{ url('/tasks') }}" class="mt-2 text-xs font-medium text-blue-600 hover:underline">
                        + Tambah pengingat tugas
                    </a>
                </div>
            @else
                <ul class="space-y-2.5">
                    @foreach ($upcomingTasks as $task)
                        @php
                            $done = (bool) ($task->is_done_state ?? $task->is_done ?? $task->completed ?? false);
                            $rawDeadline = $task->deadline ?? $task->due_date ?? $task->due_at ?? null;
                            $deadlineCarbon = $rawDeadline ? \Carbon\Carbon::parse($rawDeadline) : null;
                            $deadlineDay = $deadlineCarbon?->copy()->startOfDay();
                            $hasTime = $rawDeadline
                                && preg_match('/\d{2}:\d{2}/', (string) $rawDeadline)
                                && ! str_ends_with((string) $rawDeadline, '00:00:00');

                            $deadlineText = $task->deadline_formatted
                                ?? ($deadlineCarbon
                                    ? $deadlineCarbon->locale('id')->translatedFormat($hasTime ? 'd M Y · H:i' : 'd M Y')
                                    : ($task->due_label ?? 'Tanpa deadline'));

                            if ($done) {
                                $statusText = $task->status_label ?? 'Selesai';
                                $statusClass = $task->badge_class ?? 'bg-blue-100 text-blue-700';
                                $rowClass = 'bg-blue-50/60 border-blue-100 text-slate-600';
                            } elseif (! $deadlineDay) {
                                $statusText = $task->status_label ?? ($task->priority ?? 'Terjadwal');
                                $statusClass = $task->badge_class ?? 'bg-slate-100 text-slate-700';
                                $rowClass = 'bg-slate-50/70 border-slate-200/80 text-slate-800';
                            } elseif ($deadlineDay->lt($todayStart)) {
                                $statusText = $task->status_label ?? 'Terlewat';
                                $statusClass = $task->badge_class ?? 'bg-rose-100 text-rose-700';
                                $rowClass = 'bg-rose-50/60 border-rose-200/80 text-slate-800';
                            } elseif ($deadlineDay->isSameDay($todayStart)) {
                                $statusText = $task->status_label ?? ($hasTime && $deadlineCarbon->lt($nowTime) ? 'Lewat jam' : 'Hari ini');
                                $statusClass = $task->badge_class ?? 'bg-amber-100 text-amber-800';
                                $rowClass = 'bg-amber-50/70 border-amber-200/80 text-slate-800';
                            } else {
                                $statusText = $task->status_label ?? ($deadlineDay->diffInDays($todayStart) . ' hari lagi');
                                $statusClass = $task->badge_class ?? 'bg-blue-100 text-blue-700';
                                $rowClass = 'bg-amber-50/40 border-amber-200/70 text-slate-800';
                            }
                        @endphp
                        <li class="px-3.5 py-2.5 rounded-lg border {{ $rowClass }} flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <input type="checkbox" disabled {{ $done ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-blue-600 shrink-0">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium truncate {{ $done ? 'line-through text-slate-400' : '' }}">
                                        {{ $task->title ?? 'Tugas' }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 truncate">
                                        Deadline: {{ $deadlineText }}
                                    </div>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded {{ $statusClass }} shrink-0">
                                {{ $statusText }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

@if ($hasCashflowChart)
    <div id="cashflow-chart-payload"
         class="hidden"
         data-labels='@json($chartLabels)'
         data-income='@json($chartIncome)'
         data-expense='@json($chartExpense)'></div>
@endif

@if ($hasCategoryChart)
    <div id="category-chart-payload"
         class="hidden"
         data-labels='@json($categoryLabels)'
         data-totals='@json($categoryTotals)'
         data-colors='@json($categoryColors)'></div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-dot]').forEach(function (el) {
            el.style.backgroundColor = el.dataset.dot || '#2563EB';
        });

        const goalBar = document.getElementById('goal-progress-bar');
        if (goalBar) {
            const rawPct = Number(goalBar.dataset.pct || 0);
            const clampedPct = Math.max(0, Math.min(100, Number.isFinite(rawPct) ? rawPct : 0));
            goalBar.style.width = clampedPct + '%';
        }

        if (typeof Chart === 'undefined') return;

        const cashflowPayload = document.getElementById('cashflow-chart-payload');
        const cashflowCanvas = document.getElementById('cashflowChart');
        if (cashflowPayload && cashflowCanvas) {
            try {
                const labels = JSON.parse(cashflowPayload.dataset.labels || '[]');
                const income = JSON.parse(cashflowPayload.dataset.income || '[]');
                const expense = JSON.parse(cashflowPayload.dataset.expense || '[]');
                const surplus = income.map(function (val, i) {
                    return Math.max(0, Number(val || 0) - Number(expense[i] || 0));
                });

                const forecastStartIdx = Math.max(0, labels.length - 2);
                const forecastLinePlugin = {
                    id: 'forecastLinePlugin',
                    afterDatasetsDraw(chart) {
                        const xScale = chart.scales.x;
                        const yScale = chart.scales.y;
                        if (!xScale || !yScale || labels.length < 2) return;
                        const xPos = xScale.getPixelForValue(forecastStartIdx);
                        const ctx = chart.ctx;
                        ctx.save();
                        ctx.beginPath();
                        ctx.setLineDash([4, 4]);
                        ctx.strokeStyle = '#cbd5e1';
                        ctx.lineWidth = 1.2;
                        ctx.moveTo(xPos, yScale.top);
                        ctx.lineTo(xPos, yScale.bottom);
                        ctx.stroke();
                        ctx.restore();
                    }
                };

                new Chart(cashflowCanvas.getContext('2d'), {
                    type: 'line',
                    plugins: [forecastLinePlugin],
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Pengeluaran',
                                data: expense,
                                borderColor: '#2563EB',
                                backgroundColor: 'rgba(37, 99, 235, 0.08)',
                                tension: 0.35,
                                fill: false,
                                pointRadius: 2.5,
                                segment: {
                                    borderDash: function (ctx) {
                                        return ctx.p0DataIndex >= forecastStartIdx ? [5, 5] : [];
                                    }
                                }
                            },
                            {
                                label: 'Surplus',
                                data: surplus,
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.14)',
                                tension: 0.35,
                                fill: true,
                                pointRadius: 2.5,
                                segment: {
                                    borderDash: function (ctx) {
                                        return ctx.p0DataIndex >= forecastStartIdx ? [5, 5] : [];
                                    }
                                }
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { position: 'bottom' } },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9' },
                                ticks: {
                                    callback: function (v) {
                                        return v >= 1000 ? Math.round(v / 1000) + 'k' : v;
                                    }
                                }
                            }
                        }
                    }
                });
            } catch (e) {}
        }

        const categoryPayload = document.getElementById('category-chart-payload');
        const categoryCanvas = document.getElementById('categoryChart');
        if (categoryPayload && categoryCanvas) {
            try {
                const labels = JSON.parse(categoryPayload.dataset.labels || '[]');
                const totals = JSON.parse(categoryPayload.dataset.totals || '[]');
                const colors = JSON.parse(categoryPayload.dataset.colors || '[]');
                const palette = ['#2563EB', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6', '#06B6D4'];

                new Chart(categoryCanvas.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: totals,
                            backgroundColor: labels.map(function (_, i) {
                                return /^#[0-9A-Fa-f]{6}$/.test(colors[i] || '')
                                    ? colors[i]
                                    : palette[i % palette.length];
                            }),
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: { legend: { display: false } }
                    }
                });
            } catch (e) {}
        }
    });
</script>
@endsection