@extends('admin.layout')
@section('title', ($item ? 'Ubah ' : 'Tambah ').$c->title())
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $item ? route($c->route().'.update', $item->id) : route($c->route().'.store') }}" class="max-w-2xl space-y-4 rounded-2xl bg-white p-6 shadow-sm">
    @csrf @if ($item) @method('PUT') @endif
    @foreach ($c->fields() as $name => $f)
        @php($type = $f['type'] ?? 'text')
        @php($v = $type === 'password' ? '' : old($name, data_get($item, $name)))
        @php($v = $v instanceof \DateTimeInterface ? $v->format($type === 'datetime' ? 'Y-m-d\TH:i' : 'Y-m-d') : $v)
        <div>
            @if ($type === 'checkbox')
                <label class="flex items-center gap-2 text-sm font-medium"><input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $item ? data_get($item, $name) : true))> {{ $f['label'] }}</label>
            @else
                <label for="{{ $name }}" class="block text-sm font-medium">{{ $f['label'] }}</label>
                @if ($type === 'textarea')
                    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ $v }}</textarea>
                @elseif ($type === 'select')
                    <select id="{{ $name }}" name="{{ $name }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"><option value="">-- pilih --</option>@foreach ($f['options'] as $val => $lab)<option value="{{ $val }}" @selected((string) $v === (string) $val)>{{ $lab }}</option>@endforeach</select>
                @elseif ($type === 'image')
                    @if ($item && $item->image_url)<img src="{{ $item->image_url }}" alt="" class="mt-1 h-24 rounded-lg object-cover">@endif
                    <input id="{{ $name }}" type="file" name="image" accept="image/*" class="mt-1 block w-full text-sm">
                @else
                    <input id="{{ $name }}" type="{{ $type === 'datetime' ? 'datetime-local' : $type }}" name="{{ $name }}" value="{{ $v }}" @if (isset($f['step'])) step="{{ $f['step'] }}" @endif class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @endif
            @endif
            @error($name)<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    @endforeach
    <div class="flex gap-3 pt-2"><button class="rounded-lg bg-leaf-600 px-5 py-2 text-sm font-semibold text-white hover:bg-leaf-700">Simpan</button><a href="{{ route($c->route().'.index') }}" class="rounded-lg border px-5 py-2 text-sm">Batal</a></div>
</form>
@endsection
