<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());

        $query = Transaction::with('category')
            ->where('user_id', $userId);

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('month')) {
            [$year, $month] = array_pad(explode('-', $request->string('month')), 2, null);
            if ($year && $month) {
                $dateCol = Schema::hasColumn('transactions', 'transaction_date')
                    ? 'transaction_date'
                    : 'created_at';

                $query->whereYear($dateCol, (int) $year)
                    ->whereMonth($dateCol, (int) $month);
            }
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    public function create(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        return view('transactions.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());

        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['nullable', 'date'],
        ]);

        $payload = $this->buildPayload($userId, $validated);

        Transaction::create($payload);

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan kas berhasil disimpan.');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $transaction->user_id === $userId, 403);

        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $transaction->user_id === $userId, 403);

        $validated = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'amount' => ['required', 'numeric', 'min:1'],
            'title' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'transaction_date' => ['nullable', 'date'],
        ]);

        $payload = $this->buildPayload($userId, $validated, $transaction);

        $transaction->update($payload);

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan kas berhasil diperbarui.');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $transaction->user_id === $userId, 403);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan kas berhasil dihapus.');
    }

    private function buildPayload(int $userId, array $validated, ?Transaction $existing = null): array
    {
        $title = trim((string) ($validated['title'] ?? ''));
        $description = trim((string) ($validated['description'] ?? ''));

        if ($title === '') {
            $title = $description !== ''
                ? $description
                : ($validated['type'] === 'income' ? 'Pemasukan Kas' : 'Pengeluaran Kas');
        }

        $payload = [
            'user_id' => $userId,
            'type' => $validated['type'],
            'category_id' => $validated['category_id'] ?? null,
            'amount' => $validated['amount'],
        ];

        if (Schema::hasColumn('transactions', 'title')) {
            $payload['title'] = $title;
        }

        if (Schema::hasColumn('transactions', 'description')) {
            $payload['description'] = $description !== '' ? $description : $title;
        }

        if (Schema::hasColumn('transactions', 'notes')) {
            $payload['notes'] = $description !== '' ? $description : null;
        }

        $dateValue = $validated['transaction_date']
            ?? ($existing?->transaction_date ? (string) $existing->transaction_date : now()->toDateString());

        if (Schema::hasColumn('transactions', 'transaction_date')) {
            $payload['transaction_date'] = $dateValue;
        } elseif (Schema::hasColumn('transactions', 'date')) {
            $payload['date'] = $dateValue;
        }

        return $payload;
    }
}