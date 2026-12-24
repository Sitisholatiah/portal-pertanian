<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProgramController extends CrudController
{
    protected function model(): string { return StudyProgram::class; }
    public function route(): string { return 'admin.programs'; }
    public function title(): string { return 'Program Studi'; }

    public function columns(): array
    {
        return ['name' => 'Program Studi', 'degree' => 'Jenjang', 'accreditation' => 'Akreditasi'];
    }

    protected function searchable(): array { return ['name']; }

    public function fields(): array
    {
        return [
            'name' => ['label' => 'Nama program studi', 'type' => 'text'],
            'slug' => ['label' => 'Slug (kosongkan untuk otomatis)', 'type' => 'text'],
            'degree' => ['label' => 'Jenjang', 'type' => 'select', 'options' => ['D3' => 'D3', 'D4' => 'D4', 'S1' => 'S1', 'S2' => 'S2']],
            'head' => ['label' => 'Ketua program studi', 'type' => 'text'],
            'accreditation' => ['label' => 'Akreditasi', 'type' => 'text'],
            'description' => ['label' => 'Deskripsi', 'type' => 'textarea', 'rows' => 5],
            'curriculum' => ['label' => 'Kurikulum (opsional, 1 baris per semester)', 'type' => 'textarea', 'rows' => 8],
            'image' => ['label' => 'Foto (maks 2 MB)', 'type' => 'image'],
        ];
    }

    public function store(Request $request)
    {
        StudyProgram::create($this->payload($request));

        return redirect()->route($this->route().'.index')->with('success', 'Data berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $item = StudyProgram::findOrFail($id);
        $item->update($this->payload($request, $item));

        return redirect()->route($this->route().'.index')->with('success', 'Data berhasil diperbarui.');
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'alpha_dash', 'max:160', Rule::unique('study_programs', 'slug')->ignore($item?->id)],
            'degree' => ['required', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'head' => ['nullable', 'string', 'max:150'],
            'accreditation' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string'],
            'curriculum' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'max:2048'],
        ];
    }

    private function payload(Request $request, ?StudyProgram $item = null): array
    {
        $form = StudyProgramRequest::createFrom($request)
            ->setContainer(app())
            ->setRedirector(app('redirect'));
        $form->validateResolved();

        $data = $form->validated();

        if ($request->hasFile('image')) {
            $disk = config('filesystems.default');
            if ($item?->image) {
                Storage::disk($disk)->delete($item->image);
            }
            $data['image'] = $request->file('image')->store('uploads', $disk);
        } else {
            unset($data['image']);
        }

        return $data;
    }
}
