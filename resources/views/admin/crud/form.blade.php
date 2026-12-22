@extends('admin.layout')
@section('title', ($item ? 'Ubah ' : 'Tambah ').$c->title())
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $item ? route($c->route().'.update', $item->id) : route($c->route().'.store') }}" class="flex max-w-3xl flex-col gap-gutter-lg rounded-md border border-outline-variant bg-surface p-gutter-xl shadow-sm">
    @csrf @if ($item) @method('PUT') @endif
    <div class="grid grid-cols-1 gap-gutter-md md:grid-cols-2">
        @foreach ($c->fields() as $name => $f)
            @php($type = $f['type'] ?? 'text')
            @php($v = $type === 'password' ? '' : old($name, data_get($item, $name)))
            @php($v = $v instanceof \DateTimeInterface ? $v->format($type === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d') : $v)
            <div class="{{ in_array($type, ['textarea', 'image'], true) ? 'md:col-span-2' : '' }} flex flex-col gap-1.5">
                @if ($type === 'checkbox')
                    <label class="inline-flex cursor-pointer items-center gap-2 font-label text-label-md text-on-surface">
                        <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $item ? data_get($item, $name) : true)) class="rounded border-outline text-primary focus:ring-primary">
                        {{ $f['label'] }}
                    </label>
                @else
                    <label for="{{ $name }}" class="font-label text-label-md text-on-surface">{{ $f['label'] }}</label>
                    @if ($type === 'textarea')
                        <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">{{ $v }}</textarea>
                    @elseif ($type === 'select')
                        <select id="{{ $name }}" name="{{ $name }}" class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container"><option value="">-- pilih --</option>@foreach ($f['options'] as $val => $lab)<option value="{{ $val }}" @selected((string) $v === (string) $val)>{{ $lab }}</option>@endforeach</select>
                    @elseif ($type === 'image')
                        @if ($item && $item->image_url)<img src="{{ $item->image_url }}" alt="" class="mb-2 h-24 rounded object-cover">@endif
                        <input id="{{ $name }}" type="file" name="image" accept="image/*" class="block w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary-container">
                    @else
                        <input id="{{ $name }}" type="{{ $type === 'datetime' ? 'datetime-local' : $type }}" name="{{ $name }}" value="{{ $v }}" @if (isset($f['step'])) step="{{ $f['step'] }}" @endif class="w-full rounded border border-outline bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary-container">
                    @endif
                @endif
                @error($name)<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </div>
    <div class="flex items-center justify-end gap-gutter-sm border-t border-outline-variant pt-gutter-md">
        <a href="{{ route($c->route().'.index') }}" class="rounded border border-outline-variant bg-surface px-5 py-2.5 font-label text-label-lg text-on-surface hover:bg-surface-container-low">Batal</a>
        <button type="submit" class="rounded bg-primary px-6 py-2.5 font-label text-label-lg text-on-primary shadow-sm hover:bg-primary-hover">Simpan</button>
    </div>
</form>
@endsection
