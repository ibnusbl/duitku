<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        $filter = $request->input('filter', 'all'); // all | active | done

        $doneCol = $this->resolveDoneColumn();
        $deadlineCol = $this->resolveDeadlineColumn();
        $hasPriority = Schema::hasColumn('tasks', 'priority');

        $query = Task::where('user_id', $userId);

        if ($doneCol) {
            if ($filter === 'active') {
                $query->where($doneCol, false);
            } elseif ($filter === 'done') {
                $query->where($doneCol, true);
            }
            $query->orderBy($doneCol);
        } elseif (Schema::hasColumn('tasks', 'status')) {
            if ($filter === 'active') {
                $query->where('status', '!=', 'done');
            } elseif ($filter === 'done') {
                $query->where('status', 'done');
            }
        }

        if ($deadlineCol) {
            $query->orderByRaw("CASE WHEN {$deadlineCol} IS NULL THEN 1 ELSE 0 END")
                ->orderBy($deadlineCol);
        } else {
            $query->latest();
        }

        $now = now();
        $today = $now->copy()->startOfDay();

        $tasks = $query->paginate(10)->withQueryString();

        $tasks->getCollection()->transform(function ($task) use ($doneCol, $deadlineCol, $hasPriority, $now, $today) {
            $isDone = $doneCol ? (bool) $task->{$doneCol} : (($task->status ?? '') === 'done');
            $rawDeadline = $deadlineCol ? $task->{$deadlineCol} : null;

            $deadlineCarbon = $rawDeadline ? Carbon::parse($rawDeadline) : null;
            $deadlineDay = $deadlineCarbon?->copy()->startOfDay();

            $rawStr = (string) $rawDeadline;
            $hasExplicitTime = $rawDeadline
                && preg_match('/\d{2}:\d{2}/', $rawStr)
                && ! str_ends_with($rawStr, '00:00:00');

            $task->is_done_state = $isDone;
            $task->deadline_formatted = $deadlineCarbon
                ? $deadlineCarbon->locale('id')->translatedFormat($hasExplicitTime ? 'd M Y · H:i' : 'd M Y')
                : 'Tanpa deadline';
            $task->deadline_input_value = $deadlineCarbon
                ? $deadlineCarbon->format('Y-m-d\TH:i')
                : '';
            $task->priority_value = $hasPriority ? ($task->priority ?? 'Normal') : 'Normal';

            if ($isDone) {
                $task->status_label = 'Selesai';
                $task->badge_class = 'bg-blue-100 text-blue-700';
            } elseif (! $deadlineDay) {
                $task->status_label = $task->priority_value;
                $task->badge_class = 'bg-slate-100 text-slate-700';
            } elseif ($deadlineDay->lt($today)) {
                $task->status_label = 'Terlewat';
                $task->badge_class = 'bg-rose-100 text-rose-700';
            } elseif ($deadlineDay->isSameDay($today)) {
                $task->status_label = ($hasExplicitTime && $deadlineCarbon->lt($now)) ? 'Lewat jam' : 'Hari ini';
                $task->badge_class = 'bg-amber-100 text-amber-800';
            } else {
                $task->status_label = $deadlineDay->diffInDays($today) . ' hari lagi';
                $task->badge_class = 'bg-blue-100 text-blue-700';
            }

            return $task;
        });

        return view('tasks.index', [
            'tasks' => $tasks,
            'filter' => $filter,
            'hasPriority' => $hasPriority,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'deadline' => ['nullable', 'string', 'max:60'],
            'priority' => ['nullable', 'string', 'max:40'],
        ]);

        $payload = [
            'user_id' => $userId,
            'title' => trim($validated['title']),
        ];

        $deadlineCol = $this->resolveDeadlineColumn();
        if ($deadlineCol) {
            $parsed = $this->parseDeadline($validated['deadline'] ?? null);
            $payload[$deadlineCol] = $parsed?->format('Y-m-d H:i:s');
        }

        if (Schema::hasColumn('tasks', 'priority') && !empty($validated['priority'])) {
            $payload['priority'] = trim($validated['priority']);
        }

        $doneCol = $this->resolveDoneColumn();
        if ($doneCol) {
            $payload[$doneCol] = false;
        } elseif (Schema::hasColumn('tasks', 'status')) {
            $payload['status'] = 'pending';
        }

        Task::create($payload);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $task->user_id === $userId, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'deadline' => ['nullable', 'string', 'max:60'],
            'priority' => ['nullable', 'string', 'max:40'],
            'is_done' => ['nullable', 'boolean'],
        ]);

        $payload = [
            'title' => trim($validated['title']),
        ];

        $deadlineCol = $this->resolveDeadlineColumn();
        if ($deadlineCol && $request->exists('deadline')) {
            $parsed = $this->parseDeadline($validated['deadline'] ?? null);
            $payload[$deadlineCol] = $parsed?->format('Y-m-d H:i:s');
        }

        if (Schema::hasColumn('tasks', 'priority') && $request->exists('priority')) {
            $payload['priority'] = trim((string) ($validated['priority'] ?? 'Normal')) ?: 'Normal';
        }

        $doneCol = $this->resolveDoneColumn();
        if ($doneCol && $request->exists('is_done')) {
            $payload[$doneCol] = $request->boolean('is_done');
        }

        $task->update($payload);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function toggle(Request $request, Task $task): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $task->user_id === $userId, 403);

        $doneCol = $this->resolveDoneColumn();
        if ($doneCol) {
            $current = (bool) $task->{$doneCol};
            $task->update([$doneCol => ! $current]);
        } elseif (Schema::hasColumn('tasks', 'status')) {
            $next = ($task->status ?? '') === 'done' ? 'pending' : 'done';
            $task->update(['status' => $next]);
        }

        return redirect()->route('tasks.index')
            ->with('success', 'Status tugas diperbarui.');
    }

    public function destroy(Request $request, Task $task): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $task->user_id === $userId, 403);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    private function resolveDoneColumn(): ?string
    {
        return collect(['is_done', 'is_completed', 'completed'])
            ->first(fn ($col) => Schema::hasColumn('tasks', $col));
    }

    private function resolveDeadlineColumn(): ?string
    {
        return collect(['deadline', 'due_date', 'due_at'])
            ->first(fn ($col) => Schema::hasColumn('tasks', $col));
    }

    private function parseDeadline(?string $raw): ?Carbon
    {
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        $cleaned = str_replace('·', ' ', trim($raw));
        $cleaned = preg_replace('/\s+/', ' ', $cleaned);

        $formats = [
            'Y-m-d\TH:i',
            'Y-m-d H:i:s',
            'Y-m-d H:i',
            'Y-m-d',
            'd M Y H:i',
            'd M Y',
        ];

        foreach ($formats as $format) {
            try {
                return Carbon::createFromFormat($format, $cleaned);
            } catch (\Throwable $e) {
                // lanjut ke format berikutnya
            }
        }

        try {
            return Carbon::parse($cleaned);
        } catch (\Throwable $e) {
            return null;
        }
    }
}