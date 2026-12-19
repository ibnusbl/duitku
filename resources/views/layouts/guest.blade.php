<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DuitKu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 40px #ffffff inset !important;
            -webkit-text-fill-color: #0f172a !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        .duitku-logo-box {
            width: 2.5rem;
            height: 2.5rem;
            min-width: 2.5rem;
            min-height: 2.5rem;
            border-radius: 0.75rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased flex flex-col justify-center px-4 py-8">
    <div class="w-full max-w-md mx-auto">
        {{-- Brand --}}
        <div class="flex items-center justify-center gap-3 mb-6">
            <span class="duitku-logo-box bg-blue-600 text-white font-bold text-lg shadow-sm select-none">
                D
            </span>
            <div class="leading-tight min-w-0">
                <div class="text-xl font-bold tracking-tight text-slate-900">DuitKu</div>
                <div class="text-xs text-slate-500">Catat kas, target tabungan &amp; deadline</div>
            </div>
        </div>

        {{-- Status --}}
        @if (session('status'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs sm:text-sm text-emerald-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Card --}}
        <div class="bg-white rounded-2xl border border-slate-200/90 p-6 sm:p-7 shadow-[0_4px_20px_rgba(15,23,42,0.04)]">
            @yield('content')
        </div>

        <p class="mt-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} DuitKu. Kelola keuangan lebih teratur.
        </p>
    </div>
</body>
</html>