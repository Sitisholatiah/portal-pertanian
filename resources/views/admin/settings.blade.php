@extends('admin.layout')
@section('title', 'Pengaturan Situs')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="flex max-w-3xl flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface p-gutter-xl shadow-sm">
    @csrf @method('PUT')
    <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-2">
        @foreach ($fields as $key => [$label, $type])
            <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }} flex flex-col gap-1.5">
                <label for="{{ $key }}" class="font-label text-label-md text-on-surface">{{ $label }}</label>
                @if ($type === 'textarea')
                    <textarea id="{{ $key }}" name="{{ $key }}" rows="4" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container">{{ old($key, $values[$key] ?? '') }}</textarea>
                @else
                    <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container">
                @endif
                @error($key)<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
    <div class="flex justify-end border-t border-outline-variant pt-gutter-md">
        <button class="rounded bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary shadow-sm hover:bg-primary-hover">Simpan</button>
    </div>
</form>
@endsection
