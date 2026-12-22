<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Basis CRUD admin. Subclass cukup mendefinisikan model, rute, kolom, field, dan aturan validasi.
 * Field: nama => ['label'=>, 'type'=>text|email|password|number|date|datetime|textarea|select|checkbox|image, 'options'=>[]]
 */
abstract class CrudController extends Controller
{
    abstract protected function model(): string;
    abstract public function route(): string;
    abstract public function title(): string;
    abstract public function fields(): array;
    abstract public function columns(): array;
    abstract protected function rules(?Model $item): array;

    protected function searchable(): array
    {
        return [];
    }

    protected function prepare(array $data, ?Model $item, Request $request): array
    {
        return $data;
    }

    public function index(Request $request)
    {
        $q = ($this->model())::query()->latest('id');
        if (($s = trim((string) $request->query('q'))) && $this->searchable()) {
            $q->where(function ($w) use ($s) {
                foreach ($this->searchable() as $col) {
                    $w->orWhereRaw("LOWER($col) LIKE ?", ['%'.mb_strtolower($s).'%']);
                }
            });
        }

        return view('admin.crud.index', ['items' => $q->paginate(10)->withQueryString(), 'c' => $this]);
    }

    public function create()
    {
        return view('admin.crud.form', ['item' => null, 'c' => $this]);
    }

    public function store(Request $request)
    {
        $data = $this->payload($request, null);
        ($this->model())::create($data);

        return redirect()->route($this->route().'.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.crud.form', ['item' => ($this->model())::findOrFail($id), 'c' => $this]);
    }

    public function update(Request $request, $id)
    {
        $item = ($this->model())::findOrFail($id);
        $item->update($this->payload($request, $item));

        return redirect()->route($this->route().'.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = ($this->model())::findOrFail($id);
        if (! empty($item->image)) {
            Storage::disk(config('filesystems.default'))->delete($item->image);
        }
        $item->delete();

        return redirect()->route($this->route().'.index')->with('success', 'Data berhasil dihapus.');
    }

    private function payload(Request $request, ?Model $item): array
    {
        $data = $request->validate($this->rules($item));

        foreach ($this->fields() as $name => $f) {
            if (($f['type'] ?? 'text') === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }
        }

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            if ($item?->image) {
                Storage::disk($disk)->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('uploads', $disk);
        } else {
            unset($data['image']);
        }

        return $this->prepare($data, $item, $request);
    }
}
