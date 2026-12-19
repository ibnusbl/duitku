<?php

namespace App\Providers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $pendingTasksCount = 0;

            if (Auth::check()) {
                $pendingTasksCount = Task::query()
                    ->where('user_id', Auth::id())
                    ->where('is_completed', false) // sesuaikan kalau pakai kolom status lain
                    ->count();
            }

            $view->with('pendingTasksCount', $pendingTasksCount);
        });
    }
}