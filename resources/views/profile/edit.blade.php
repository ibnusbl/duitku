@extends('layouts.app')

@section('title', 'Pengaturan - DuitKu')

@section('content')
@php
    $user = $user ?? auth()->user();
    $goalTitle = $goalTitle ?? ($user->goal_title ?? 'Target Tabungan');
    $goalAmount = (int) ($goalAmount ?? ($user->goal_amount ?? 0));
    $roleLabel = $roleLabel ?? ($user->role_label ?? 'Mahasiswa');
    $hasGoalTitle = $hasGoalTitle ?? true;
    $hasGoalAmount = $hasGoalAmount ?? true;
    $hasRoleLabel = $hasRoleLabel ?? false;
@endphp

<style>
    .duitku-settings-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 1.25rem;
        text-align: left;
    }
    @media (min-width: 1024px) {
        .duitku-settings-grid {
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
            align-items: start;
        }
    }
    .duitku-card {
        background: var(--dk-surface);
        border: 1px solid var(--dk-border);
        border-radius: 0.75rem;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .duitku-card-title { margin: 0; font-size: 1.125rem; font-weight: 700; color: var(--dk-text); }
    .duitku-card-title-sm { margin: 0; font-size: 1rem; font-weight: 700; color: var(--dk-text); }
    .duitku-card-sub { margin: 0.25rem 0 0; font-size: 0.75rem; color: var(--dk-text-muted); }
    .duitku-field-label { display: block; font-size: 0.75rem; font-weight: 600; color: var(--dk-nav-text); margin-bottom: 0.35rem; }
    .duitku-input {
        width: 100%;
        border: 1px solid var(--dk-border-strong);
        border-radius: 0.625rem;
        padding: 0.6rem 0.8rem;
        font-size: 0.875rem;
        color: var(--dk-text);
        background: var(--dk-surface-alt);
        box-sizing: border-box;
    }
    .duitku-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--dk-accent);
        color: #ffffff;
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.65rem 1.1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
    }
    .duitku-btn-primary:hover { filter: brightness(0.92); }
    .duitku-btn-dark {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--dk-text);
        color: var(--dk-surface);
        font-size: 0.875rem;
        font-weight: 600;
        padding: 0.65rem 1.1rem;
        border-radius: 0.625rem;
        border: 0;
        cursor: pointer;
    }
    .duitku-btn-dark:hover { filter: brightness(0.92); }
</style>

<div class="duitku-settings-grid">
    <div class="duitku-card">
        <div style="margin-bottom:1.15rem;">
            <h1 class="duitku-card-title">Pengaturan Akun &amp; Target Tabungan</h1>
            <p class="duitku-card-sub">Perubahan target tabungan langsung tampil di kartu KPI Dashboard.</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" style="display:flex;flex-direction:column;gap:0.9rem;">
            @csrf
            @method('PATCH')

            <div>
                <label for="profile-name" class="duitku-field-label">Nama Lengkap</label>
                <input id="profile-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="duitku-input">
                @error('name')
                    <p style="margin:0.25rem 0 0;font-size:0.75rem;color:#e11d48;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-email" class="duitku-field-label">Email</label>
                <input id="profile-email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="duitku-input">
                @error('email')
                    <p style="margin:0.25rem 0 0;font-size:0.75rem;color:#e11d48;">{{ $message }}</p>
                @enderror
            </div>

            @if ($hasRoleLabel)
                <div>
                    <label for="profile-role" class="duitku-field-label">Label Peran</label>
                    <input id="profile-role" type="text" name="role_label" value="{{ old('role_label', $roleLabel) }}" placeholder="Mahasiswa" class="duitku-input">
                </div>
            @endif

            @if ($hasGoalTitle)
                <div>
                    <label for="goal-title" class="duitku-field-label">Judul Target Tabungan</label>
                    <input id="goal-title" type="text" name="goal_title" value="{{ old('goal_title', $goalTitle) }}" placeholder="Contoh: Tabung Kuliah" class="duitku-input">
                </div>
            @endif

            @if ($hasGoalAmount)
                <div>
                    <label for="goal-amount" class="duitku-field-label">Nominal Target (Rp)</label>
                    <input id="goal-amount" type="number" name="goal_amount" min="0" step="1000" value="{{ old('goal_amount', $goalAmount) }}" class="duitku-input">
                    @error('goal_amount')
                        <p style="margin:0.25rem 0 0;font-size:0.75rem;color:#e11d48;">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <div style="display:flex;justify-content:flex-end;margin-top:0.35rem;">
                <button type="submit" class="duitku-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

    <div class="duitku-card">
        <div style="margin-bottom:1.15rem;">
            <h2 class="duitku-card-title-sm">Ganti Password</h2>
            <p class="duitku-card-sub">Gunakan password yang kuat untuk keamanan akun.</p>
        </div>

        <form method="POST" action="{{ route('profile.password') }}" style="display:flex;flex-direction:column;gap:0.9rem;">
            @csrf
            @method('PUT')

            <div>
                <label for="current-password" class="duitku-field-label">Password Saat Ini</label>
                <input id="current-password" type="password" name="current_password" required class="duitku-input">
                @error('current_password')
                    <p style="margin:0.25rem 0 0;font-size:0.75rem;color:#e11d48;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="new-password" class="duitku-field-label">Password Baru</label>
                <input id="new-password" type="password" name="password" required class="duitku-input">
                @error('password')
                    <p style="margin:0.25rem 0 0;font-size:0.75rem;color:#e11d48;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="confirm-password" class="duitku-field-label">Konfirmasi Password Baru</label>
                <input id="confirm-password" type="password" name="password_confirmation" required class="duitku-input">
            </div>

            <div style="display:flex;justify-content:flex-end;margin-top:0.35rem;">
                <button type="submit" class="duitku-btn-dark">Update Password</button>
            </div>
        </form>
    </div>
</div>
@endsection