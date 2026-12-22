@extends('admin.layout')
@section('title', 'Pengaturan Situs')
@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}" class="max-w-2xl space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    @csrf @method('PUT')
    @foreach ($fields as $key => [$label, $type])
        <div><label for="{{ $key }}" class="block text-sm font-medium">{{ $label }}</label>
            @if ($type === 'textarea')<textarea id="{{ $key }}" name="{{ $key }}" rows="4" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old($key, $values[$key] ?? '') }}</textarea>
            @else<input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">@endif
            @error($key)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
    @endforeach
    <button class="rounded-lg bg-leaf-600 px-5 py-2 text-sm font-semibold text-white hover:bg-leaf-700">Simpan</button>
</form>
@endsection
