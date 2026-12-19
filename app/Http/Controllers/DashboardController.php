<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const CATEGORY_PALETTE = [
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
        $now = now();
        $today = $now->copy()->startOfDay();

        $dateCol = Schema::hasColumn('transactions', 'transaction_date')
            ? 'transaction_date'
            : 'created_at';

        $transactions = Transaction::with('category')
            ->where('user_id', $user->id);

        $incomeThisMonth = (int) (clone $transactions)
            ->where('type', 'income')
            ->whereYear($dateCol, $now->year)
            ->whereMonth($dateCol, $now->month)
            ->sum('amount');

        $expenseThisMonth = (int) (clone $transactions)
            ->where('type', 'expense')
            ->whereYear($dateCol, $now->year)
            ->whereMonth($dateCol, $now->month)
            ->sum('amount');

        $totalIncome = (int) (clone $transactions)->where('type', 'income')->sum('amount');
        $totalExpense = (int) (clone $transactions)->where('type', 'expense')->sum('amount');
        $balance = $totalIncome - $totalExpense;

        $recentTransactions = (clone $transactions)
            ->orderByDesc($dateCol)
            ->latest('id')
            ->take(5)
            ->get();

        $hasCategoryColor = Schema::hasTable('categories') && Schema::hasColumn('categories', 'color');

        $groupedExpenses = (clone $transactions)
            ->where('type', 'expense')
            ->whereYear($dateCol, $now->year)
            ->whereMonth($dateCol, $now->month)
            ->get()
            ->groupBy(fn ($trx) => $trx->category->name ?? 'Umum')
            ->sortByDesc(fn ($group) => (int) $group->sum('amount'));

        $categoryLabels = [];
        $categoryTotals = [];
        $categoryColors = [];

        foreach ($groupedExpenses->keys()->values() as $idx => $label) {
            $items = $groupedExpenses->get($label);
            $categoryLabels[] = $label;
            $categoryTotals[] = (int) $items->sum('amount');

            $rawColor = $hasCategoryColor ? ($items->first()?->category?->color ?? null) : null;
            $normalizedColor = $this->normalizeHexColor($rawColor);
            $categoryColors[] = $normalizedColor
                ?? self::CATEGORY_PALETTE[$idx % count(self::CATEGORY_PALETTE)];
        }

        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonths($i);
            $chartLabels[] = $monthDate->locale('id')->translatedFormat('M Y');
            $chartIncome[] = (int) (clone $transactions)
                ->where('type', 'income')
                ->whereYear($dateCol, $monthDate->year)
                ->whereMonth($dateCol, $monthDate->month)
                ->sum('amount');
            $chartExpense[] = (int) (clone $transactions)
                ->where('type', 'expense')
                ->whereYear($dateCol, $monthDate->year)
                ->whereMonth($dateCol, $monthDate->month)
                ->sum('amount');
        }

        $doneCol = collect(['is_done', 'is_completed', 'completed'])
            ->first(fn ($col) => Schema::hasColumn('tasks', $col));

        $deadlineCol = collect(['deadline', 'due_date', 'due_at'])
            ->first(fn ($col) => Schema::hasColumn('tasks', $col));

        $tasksQuery = Task::where('user_id', $user->id);
        if ($doneCol) {
            $tasksQuery->orderBy($doneCol);
        }
        if ($deadlineCol) {
            $tasksQuery->orderBy($deadlineCol);
        } else {
            $tasksQuery->latest();
        }

        $upcomingTasks = $tasksQuery->take(5)->get()->map(function ($task) use ($doneCol, $deadlineCol, $now, $today) {
            $isDone = $doneCol ? (bool) $task->{$doneCol} : false;
            $rawDate = $deadlineCol ? $task->{$deadlineCol} : null;

            $deadlineCarbon = $rawDate ? Carbon::parse($rawDate) : null;
            $deadlineDay = $deadlineCarbon?->copy()->startOfDay();

            $hasExplicitTime = false;
            if ($rawDate) {
                $rawStr = (string) $rawDate;
                $hasExplicitTime = (bool) preg_match('/\d{2}:\d{2}/', $rawStr)
                    && ! str_ends_with($rawStr, '00:00:00');
            }

            $formattedDate = $deadlineCarbon
                ? $deadlineCarbon->locale('id')->translatedFormat($hasExplicitTime ? 'd M Y · H:i' : 'd M Y')
                : 'Tanpa deadline';

            if ($isDone) {
                $statusLabel = 'Selesai';
                $badgeClass = 'bg-blue-100 text-blue-700';
            } elseif (! $deadlineDay) {
                $statusLabel = $task->priority ?? 'Terjadwal';
                $badgeClass = 'bg-slate-100 text-slate-700';
            } elseif ($deadlineDay->lt($today)) {
                $statusLabel = 'Terlewat';
                $badgeClass = 'bg-rose-100 text-rose-700';
            } elseif ($deadlineDay->isSameDay($today)) {
                $statusLabel = $hasExplicitTime && $deadlineCarbon->lt($now) ? 'Lewat jam' : 'Hari ini';
                $badgeClass = 'bg-amber-100 text-amber-800';
            } else {
                $statusLabel = $deadlineDay->diffInDays($today) . ' hari lagi';
                $badgeClass = 'bg-blue-100 text-blue-700';
            }

            $task->deadline_formatted = $formattedDate;
            $task->deadline_iso = $deadlineCarbon?->format($hasExplicitTime ? 'Y-m-d H:i' : 'Y-m-d');
            $task->status_label = $statusLabel;
            $task->badge_class = $badgeClass;
            $task->is_done_state = $isDone;

            return $task;
        });

        $deadlineAlerts = [];
        if ($deadlineCol) {
            $alertQuery = Task::where('user_id', $user->id)
                ->whereNotNull($deadlineCol)
                ->whereDate($deadlineCol, '<=', $now->toDateString());

            if ($doneCol) {
                $alertQuery->where($doneCol, false);
            } elseif (Schema::hasColumn('tasks', 'status')) {
                $alertQuery->where('status', '!=', 'done');
            }

            $deadlineAlerts = $alertQuery->orderBy($deadlineCol)
                ->get()
                ->map(function ($task) use ($deadlineCol) {
                    $rawDate = $task->{$deadlineCol};
                    $carbon = Carbon::parse($rawDate);
                    $rawStr = (string) $rawDate;
                    $hasTime = (bool) preg_match('/\d{2}:\d{2}/', $rawStr)
                        && ! str_ends_with($rawStr, '00:00:00');

                    $tgl = $carbon->locale('id')->translatedFormat($hasTime ? 'd M Y · H:i' : 'd M Y');
                    return "{$task->title} — {$tgl}";
                })
                ->all();
        }

        $goalTitle = $user->goal_title ?? 'Target Tabungan';
        $goalAmount = (int) ($user->goal_amount ?? 0);
        $goalPct = $goalAmount > 0 ? min(100, round((max(0, $balance) / $goalAmount) * 100, 1)) : 0;

        return view('dashboard', [
            'balance' => $balance,
            'incomeThisMonth' => $incomeThisMonth,
            'expenseThisMonth' => $expenseThisMonth,
            'goalTitle' => $goalTitle,
            'goalAmount' => $goalAmount,
            'goalPct' => $goalPct,
            'recentTransactions' => $recentTransactions,
            'periodLabel' => $now->locale('id')->translatedFormat('M Y'),
            'chartLabels' => $chartLabels,
            'chartIncome' => $chartIncome,
            'chartExpense' => $chartExpense,
            'categoryLabels' => $categoryLabels,
            'categoryTotals' => $categoryTotals,
            'categoryColors' => $categoryColors,
            'upcomingTasks' => $upcomingTasks,
            'deadlineAlerts' => $deadlineAlerts,
        ]);
    }

    private function normalizeHexColor(?string $value): ?string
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

        if (!preg_match('/^#[0-9a-fA-F]{6}$/', $trimmed)) {
            return null;
        }

        return strtoupper($trimmed);
    }
}