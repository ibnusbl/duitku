<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const PALETTE = [
        '#2563EB',
        '#10B981',
        '#F59E0B',
        '#F43F5E',
        '#8B5CF6',
        '#06B6D4',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        $period = $request->input('period', now()->format('Y-m'));

        try {
            $selectedDate = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        } catch (\Throwable $e) {
            $selectedDate = now()->startOfMonth();
            $period = $selectedDate->format('Y-m');
        }

        $dateCol = Schema::hasColumn('transactions', 'transaction_date')
            ? 'transaction_date'
            : 'created_at';

        $hasCategoryColor = Schema::hasTable('categories') && Schema::hasColumn('categories', 'color');

        $transactions = Transaction::with('category')
            ->where('user_id', $user->id)
            ->whereYear($dateCol, $selectedDate->year)
            ->whereMonth($dateCol, $selectedDate->month)
            ->orderByDesc($dateCol)
            ->orderByDesc('id')
            ->get();

        $totalIncome = (int) $transactions->where('type', 'income')->sum('amount');
        $totalExpense = (int) $transactions->where('type', 'expense')->sum('amount');
        $surplus = $totalIncome - $totalExpense;

        $groupedExpenses = $transactions
            ->where('type', 'expense')
            ->groupBy(fn ($trx) => $trx->category->name ?? 'Umum')
            ->sortByDesc(fn ($group) => (int) $group->sum('amount'));

        $categorySummary = [];
        $idx = 0;
        foreach ($groupedExpenses as $label => $items) {
            $amount = (int) $items->sum('amount');
            $pct = $totalExpense > 0 ? round(($amount / $totalExpense) * 100, 1) : 0;
            $rawColor = $hasCategoryColor ? ($items->first()?->category?->color ?? null) : null;
            $color = $this->normalizeHex($rawColor) ?? self::PALETTE[$idx % count(self::PALETTE)];

            $categorySummary[] = [
                'name' => $label,
                'amount' => $amount,
                'percentage' => $pct,
                'color' => $color,
            ];
            $idx++;
        }

        return view('reports.index', [
            'period' => $period,
            'periodLabel' => $selectedDate->locale('id')->translatedFormat('F Y'),
            'transactions' => $transactions,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'surplus' => $surplus,
            'categorySummary' => $categorySummary,
            'dateCol' => $dateCol,
        ]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $user = $request->user();
        $period = $request->input('period', now()->format('Y-m'));

        try {
            $selectedDate = Carbon::createFromFormat('Y-m', $period)->startOfMonth();
        } catch (\Throwable $e) {
            $selectedDate = now()->startOfMonth();
            $period = $selectedDate->format('Y-m');
        }

        $dateCol = Schema::hasColumn('transactions', 'transaction_date')
            ? 'transaction_date'
            : 'created_at';

        $rows = Transaction::with('category')
            ->where('user_id', $user->id)
            ->whereYear($dateCol, $selectedDate->year)
            ->whereMonth($dateCol, $selectedDate->month)
            ->orderByDesc($dateCol)
            ->get();

        $fileName = "laporan-duitku-{$period}.csv";

        return response()->streamDownload(function () use ($rows, $dateCol) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Tanggal', 'Judul', 'Kategori', 'Tipe', 'Nominal']);

            foreach ($rows as $trx) {
                $rawDate = $trx->{$dateCol} ?? $trx->created_at;
                $dateStr = $rawDate ? Carbon::parse($rawDate)->format('Y-m-d') : '';
                $title = $trx->title ?? ($trx->description ?? ($trx->category->name ?? 'Catatan Kas'));
                $category = $trx->category->name ?? 'Umum';
                $type = ($trx->type ?? '') === 'income' ? 'Pemasukan' : 'Pengeluaran';

                fputcsv($handle, [$dateStr, $title, $category, $type, (int) $trx->amount]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function normalizeHex(?string $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }
        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }
        if (!str_starts_with($trimmed, '#')) {
            $trimmed = '#' . $trimmed;
        }
        return preg_match('/^#[0-9a-fA-F]{6}$/', $trimmed) ? strtoupper($trimmed) : null;
    }
}