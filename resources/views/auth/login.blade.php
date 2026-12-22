<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Login Admin</title>@vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<body class="flex min-h-screen items-center justify-center bg-leaf-50 px-4 font-sans">
<form method="POST" action="{{ route('login') }}" class="w-full max-w-sm rounded-2xl bg-white p-8 shadow-lg">
    @csrf
    <h1 class="font-serif text-2xl font-bold text-leaf-900">🌱 Login Admin</h1>
    <label class="mt-6 block text-sm font-medium">Email<input type="email" name="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    <label class="mt-4 block text-sm font-medium">Password<input type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2"></label>
    <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
    <button class="mt-6 w-full rounded-lg bg-leaf-600 py-2.5 font-semibold text-white hover:bg-leaf-700">Masuk</button>
    <a href="{{ route('home') }}" class="mt-4 block text-center text-sm text-leaf-700 hover:underline">← Kembali ke portal</a>
</form></body></html>
