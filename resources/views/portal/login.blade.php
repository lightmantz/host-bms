<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Customer Portal Login — {{ \App\Models\Setting::get('business_name', config('app.name')) }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased">
<div class="flex min-h-screen items-center justify-center px-4">
    <div class="w-full max-w-sm">

        <div class="mb-6 text-center">
            <span class="mx-auto mb-3 grid h-12 w-12 place-items-center rounded-xl bg-brand-600 text-lg font-bold text-white">P</span>
            <h1 class="text-xl font-bold">{{ \App\Models\Setting::get('business_name', config('app.name')) }}</h1>
            <p class="mt-1 text-sm text-slate-500">Customer Portal</p>
        </div>

        <div class="card p-6">
            @if($errors->any())
                <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('portal.login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-input" required autofocus>
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600">
                    Remember me
                </label>
                <button class="btn-primary w-full">Login</button>
            </form>

            <p class="mt-4 text-center text-xs text-slate-500">
                Need access? Contact
                <a href="mailto:{{ \App\Models\Setting::get('business_email', 'support@example.com') }}"
                   class="text-brand-600 hover:underline">
                    {{ \App\Models\Setting::get('business_email', 'support') }}
                </a>
            </p>
        </div>

        <p class="mt-4 text-center text-xs text-slate-400">
            <a href="{{ route('login') }}" class="hover:text-brand-600">Staff login →</a>
        </p>
    </div>
</div>
</body>
</html>