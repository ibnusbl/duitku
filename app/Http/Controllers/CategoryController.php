<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class CategoryController extends Controller
{
    private const DEFAULT_COLORS = [
        '#2563EB',
        '#10B981',
        '#F59E0B',
        '#F43F5E',
        '#8B5CF6',
        '#06B6D4',
    ];

    public function index(Request $request): View
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        $hasColorColumn = Schema::hasColumn('categories', 'color');
        $hasTypeColumn = Schema::hasColumn('categories', 'type');

        $categories = Category::where('user_id', $userId)
            ->orderBy('name')
            ->get()
            ->values()
            ->map(function ($category, $index) use ($hasColorColumn, $hasTypeColumn) {
                $rawColor = $hasColorColumn ? ($category->color ?? null) : null;
                $category->resolved_color = $this->normalizeHexColor($rawColor)
                    ?? self::DEFAULT_COLORS[$index % count(self::DEFAULT_COLORS)];
                $category->resolved_type = $hasTypeColumn ? ($category->type ?? 'expense') : 'expense';

                return $category;
            });

        return view('categories.index', [
            'categories' => $categories,
            'defaultColors' => self::DEFAULT_COLORS,
            'hasColorColumn' => $hasColorColumn,
            'hasTypeColumn' => $hasTypeColumn,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['nullable', 'in:income,expense'],
            'color' => ['nullable', 'string', 'regex:/^#?[0-9a-fA-F]{6}$/'],
        ]);

        $payload = [
            'user_id' => $userId,
            'name' => trim($validated['name']),
        ];

        if (Schema::hasColumn('categories', 'type')) {
            $payload['type'] = $validated['type'] ?? 'expense';
        }

        if (Schema::hasColumn('categories', 'color')) {
            $existingCount = Category::where('user_id', $userId)->count();
            $fallback = self::DEFAULT_COLORS[$existingCount % count(self::DEFAULT_COLORS)];
            $payload['color'] = $this->normalizeHexColor($validated['color'] ?? null) ?? $fallback;
        }

        Category::create($payload);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $category->user_id === $userId, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['nullable', 'in:income,expense'],
            'color' => ['nullable', 'string', 'regex:/^#?[0-9a-fA-F]{6}$/'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
        ];

        if (Schema::hasColumn('categories', 'type') && !empty($validated['type'])) {
            $payload['type'] = $validated['type'];
        }

        if (Schema::hasColumn('categories', 'color')) {
            $normalized = $this->normalizeHexColor($validated['color'] ?? null);
            if ($normalized !== null) {
                $payload['color'] = $normalized;
            }
        }

        $category->update($payload);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        $userId = (int) ($request->user()?->id ?? Auth::id());
        abort_unless((int) $category->user_id === $userId, 403);

        if (Schema::hasTable('transactions') && Schema::hasColumn('transactions', 'category_id')) {
            $category->transactions()->update(['category_id' => null]);
        }

        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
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