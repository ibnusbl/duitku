@extends('layouts.app')

@section('title', 'Laporan Keuangan - DuitKu')

@section('content')
@php
    $period = $period ?? now()->format('Y-m');
    $periodLabel = $periodLabel ?? now()->locale('id')->translatedFormat('F Y');
    $totalIncome = (int) ($totalIncome ?? 0);
    $totalExpense = (int) ($totalExpense ?? 0);
    $surplus = (int) ($surplus ?? ($totalIncome - $totalExpense));
    $categorySummary = $categorySummary ?? [];
    $transactions = $transactions ?? collect();
    $dateCol = $dateCol ?? 'transaction_date';

    $reportLabels = collect($categorySummary)->pluck('name')->values()->all();
    $reportTotals = collect($categorySummary)->pluck('amount')->values()->all();
    $reportColors = collect($categorySummary)->pluck('color')->values()->all();
@endphp

<div class="space-y-5">
    {{-- Header + Filter Periode + Export CSV --}}
    <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">Laporan Keuangan Bulanan</h1>
            <p class="text-xs text-slate-500 mt-0.5">Rekap pemasukan, pengeluaran, kategori, dan rincian transaksi periode {{ $periodLabel }}.</p>
        </div>

        <form method="GET" action="{{ route('reports.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="month"
                   name="period"
                   value="{{ $period }}"
                   class="rounded-xl border border-slate-300 px-3 py-2 text-xs sm:text-sm text-slate-800 focus:border-blue-500 focus:ring-blue-500">

            <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-blue-600 text-white text-xs sm:text-sm font-medium hover:bg-blue-700 transition">
                Tampilkan
            </button>

            <a href="{{ route('reports.export', ['period' => $period]) }}"
               class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs sm:text-sm font-medium hover:bg-emerald-700 transition">
                Export CSV
            </a>
        </form>
    </div>

    {{-- Ringkasan KPI --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="text-xs font-medium text-slate-500">Total Pemasukan</div>
            <div class="mt-1.5 text-xl sm:text-2xl font-bold text-emerald-600 tabular-nums">
                Rp {{ number_format($totalIncome, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="text-xs font-medium text-slate-500">Total Pengeluaran</div>
            <div class="mt-1.5 text-xl sm:text-2xl font-bold text-rose-600 tabular-nums">
                Rp {{ number_format($totalExpense, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
            <div class="text-xs font-medium text-slate-500">Surplus / Defisit</div>
            <div class="mt-1.5 text-xl sm:text-2xl font-bold tabular-nums {{ $surplus >= 0 ? 'text-blue-600' : 'text-rose-600' }}">
                {{ $surplus >= 0 ? '' : '- ' }}Rp {{ number_format(abs($surplus), 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Grafik & Ringkasan Kategori --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-5">
        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Grafik Pengeluaran per Kategori</h2>
                <span class="text-xs text-slate-400">{{ $periodLabel }}</span>
            </div>

            @if (!empty($reportTotals) && array_sum($reportTotals) > 0)
                <div class="relative h-64 w-full flex-1">
                    <canvas id="reportCategoryChart"></canvas>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center py-12 text-sm text-slate-400">
                    Belum ada data pengeluaran pada periode ini.
                </div>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)] flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-3">
                <h2 class="text-sm sm:text-base font-semibold text-slate-900">Ringkasan Kategori Pengeluaran</h2>
                <a href="{{ route('categories.index') }}" class="text-xs font-medium text-blue-600 hover:underline">
                    Atur warna
                </a>
            </div>

            @if (empty($categorySummary))
                <div class="flex-1 flex items-center justify-center py-12 text-sm text-slate-400">
                    Belum ada kategori pengeluaran pada periode ini.
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($categorySummary as $item)
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <span class="w-3 h-3 rounded-full shrink-0 ring-2 ring-slate-100"
                                      data-report-dot="{{ $item['color'] ?? '#2563EB' }}"></span>
                                <span class="text-sm font-medium text-slate-800 truncate">{{ $item['name'] }}</span>
                                <span class="text-xs text-slate-400 tabular-nums shrink-0">{{ $item['percentage'] }}%</span>
                            </div>
                            <span class="text-sm font-semibold text-rose-600 tabular-nums whitespace-nowrap shrink-0">
                                Rp {{ number_format((int) $item['amount'], 0, ',', '.') }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    {{-- Rincian Transaksi --}}
    <div class="bg-white rounded-xl border border-slate-200/90 p-4 sm:p-5 shadow-[0_1px_2px_rgba(15,23,42,0.03)]">
        <div class="flex items-center justify-between gap-2 mb-3">
            <h2 class="text-sm sm:text-base font-semibold text-slate-900">Rincian Transaksi Periode {{ $period }}</h2>
            <span class="text-xs text-slate-400">{{ $transactions->count() }} catatan</span>
        </div>

        @if ($transactions->isEmpty())
            <div class="py-10 text-center text-sm text-slate-400">
                Tidak ada transaksi pada periode ini.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <th class="py-2.5 pr-4">Tanggal</th>
                            <th class="py-2.5 px-4">Judul</th>
                            <th class="py-2.5 px-4">Kategori</th>
                            <th class="py-2.5 pl-4 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($transactions as $trx)
                            @php
                                $isIncome = ($trx->type ?? '') === 'income';
                                $rawDate = $trx->{$dateCol} ?? $trx->created_at;
                                $dateFormatted = $rawDate
                                    ? \Carbon\Carbon::parse($rawDate)->locale('id')->translatedFormat('d M Y')
                                    : '-';
                                $dotColor = $trx->category->color ?? '#2563EB';
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 pr-4 text-slate-600 whitespace-nowrap tabular-nums">{{ $dateFormatted }}</td>
                                <td class="py-3 px-4 font-medium text-slate-800">
                                    {{ $trx->title ?? ($trx->description ?? ($trx->category->name ?? 'Catatan Kas')) }}
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-2 text-slate-700">
                                        <span class="w-2.5 h-2.5 rounded-full shrink-0" data-report-dot="{{ $dotColor }}"></span>
                                        {{ $trx->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="py-3 pl-4 text-right font-semibold tabular-nums whitespace-nowrap {{ $isIncome ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $isIncome ? '+ ' : '- ' }}Rp {{ number_format((int) $trx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div id="report-category-payload"
     class="hidden"
     data-labels='@json($reportLabels)'
     data-totals='@json($reportTotals)'
     data-colors='@json($reportColors)'></div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-report-dot]').forEach(function (el) {
            const raw = (el.dataset.reportDot || '').trim();
            el.style.backgroundColor = /^#[0-9A-Fa-f]{6}$/.test(raw) ? raw : '#2563EB';
        });

        const canvas = document.getElementById('reportCategoryChart');
        const payload = document.getElementById('report-category-payload');
        if (!canvas || !payload || typeof Chart === 'undefined') return;

        try {
            const labels = JSON.parse(payload.dataset.labels || '[]');
            const totals = JSON.parse(payload.dataset.totals || '[]');
            const colors = JSON.parse(payload.dataset.colors || '[]');
            const fallback = ['#2563EB', '#10B981', '#F59E0B', '#F43F5E', '#8B5CF6', '#06B6D4'];

            new Chart(canvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: totals,
                        backgroundColor: labels.map(function (_, i) {
                            return /^#[0-9A-Fa-f]{6}$/.test(colors[i] || '') ? colors[i] : fallback[i % fallback.length];
                        }),
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '58%',
                    plugins: {
                        legend: { position: 'bottom' }
                    }
                }
            });
        } catch (e) {}
    });
</script>
@endsection