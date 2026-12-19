<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        $goalAmount = Schema::hasColumn('users', 'goal_amount')
            ? (int) ($user->goal_amount ?? 0)
            : 0;

        $goalTitle = Schema::hasColumn('users', 'goal_title')
            ? ($user->goal_title ?? 'Target Tabungan')
            : 'Target Tabungan';

        $roleLabel = Schema::hasColumn('users', 'role_label')
            ? ($user->role_label ?? 'Mahasiswa')
            : 'Mahasiswa';

        return view('profile.edit', [
            'user' => $user,
            'goalTitle' => $goalTitle,
            'goalAmount' => $goalAmount,
            'roleLabel' => $roleLabel,
            'hasGoalTitle' => Schema::hasColumn('users', 'goal_title'),
            'hasGoalAmount' => Schema::hasColumn('users', 'goal_amount'),
            'hasRoleLabel' => Schema::hasColumn('users', 'role_label'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'goal_title' => ['nullable', 'string', 'max:100'],
            'goal_amount' => ['nullable', 'numeric', 'min:0'],
            'role_label' => ['nullable', 'string', 'max:60'],
        ]);

        $payload = [
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
        ];

        if (Schema::hasColumn('users', 'goal_title')) {
            $title = trim((string) ($validated['goal_title'] ?? ''));
            $payload['goal_title'] = $title !== '' ? $title : 'Target Tabungan';
        }

        if (Schema::hasColumn('users', 'goal_amount')) {
            $payload['goal_amount'] = (int) round((float) ($validated['goal_amount'] ?? 0));
        }

        if (Schema::hasColumn('users', 'role_label') && array_key_exists('role_label', $validated)) {
            $role = trim((string) ($validated['role_label'] ?? ''));
            $payload['role_label'] = $role !== '' ? $role : 'Mahasiswa';
        }

        $user->update($payload);

        return redirect()->route('profile.edit')
            ->with('success', 'Profil & target tabungan berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('profile.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }
}