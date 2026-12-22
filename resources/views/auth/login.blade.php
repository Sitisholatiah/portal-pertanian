<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Institut Pertanian Banua Lestari</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-surface-tint p-gutter-lg font-body text-on-surface antialiased">
<main class="w-full max-w-md">
    <section class="flex flex-col gap-gutter-lg rounded-lg border border-outline-variant bg-surface p-gutter-xl shadow-md">
        <header class="flex flex-col items-center gap-gutter-sm text-center">
            <div class="flex h-10 w-10 items-center justify-center rounded bg-primary text-on-primary shadow-sm">
                @include('partials.icon', ['name' => 'eco', 'class' => 'h-6 w-6'])
            </div>
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-md text-balance text-on-surface">Portal Admin Institut Pertanian Banua Lestari</h1>
                <p class="font-body text-body-sm text-on-surface-variant">Kalimantan Selatan</p>
            </div>
        </header>

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-gutter-md">
            @csrf
            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Email Institusi</span>
                <div class="relative flex items-center">
                    @include('partials.icon', ['name' => 'mail', 'class' => 'pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant'])
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@ipbl.ac.id" required autofocus class="w-full rounded border border-outline bg-surface py-2.5 pl-11 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">
                </div>
                @error('email')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
            </label>

            <label class="flex flex-col gap-1.5">
                <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                <div class="relative flex items-center">
                    @include('partials.icon', ['name' => 'lock', 'class' => 'pointer-events-none absolute left-3.5 h-5 w-5 text-on-surface-variant'])
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required class="w-full rounded border border-outline bg-surface py-2.5 pl-11 pr-4 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">
                </div>
                @error('password')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
            </label>

            <div class="flex items-center justify-between">
                <label class="inline-flex cursor-pointer items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-outline text-primary focus:ring-primary">
                    <span class="font-body text-body-sm text-on-surface-variant">Ingat sesi saya</span>
                </label>
                <span class="font-label text-label-md text-primary">Lupa kata sandi?</span>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded bg-primary px-6 py-3 font-label text-label-lg text-on-primary shadow-sm transition-colors duration-state-change hover:bg-primary-hover">
                Masuk ke Dashboard
            </button>
        </form>

        <footer class="border-t border-outline-variant pt-gutter-md text-center">
            <a href="{{ route('home') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">← Kembali ke Beranda Portal</a>
        </footer>
    </section>
</main>
</body>
</html>
