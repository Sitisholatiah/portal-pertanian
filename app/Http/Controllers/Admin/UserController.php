<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends CrudController
{
    protected function model(): string { return User::class; }
    public function route(): string { return 'admin.users'; }
    public function title(): string { return 'Pengguna'; }

    public function columns(): array
    {
        return ['name' => 'Nama', 'email' => 'Email', 'role' => 'Role'];
    }

    protected function searchable(): array { return ['name', 'email']; }

    public function fields(): array
    {
        return [
            'name' => ['label' => 'Nama', 'type' => 'text'],
            'email' => ['label' => 'Email', 'type' => 'email'],
            'role' => ['label' => 'Role', 'type' => 'select', 'options' => ['admin' => 'Admin', 'editor' => 'Editor']],
            'password' => ['label' => 'Password (kosongkan jika tidak diubah)', 'type' => 'password'],
        ];
    }

    protected function rules(?Model $item): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($item?->id)],
            'role' => ['required', Rule::in(['admin', 'editor'])],
            'password' => [$item ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    protected function prepare(array $data, ?Model $item, Request $request): array
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }

        return $data;
    }

    public function destroy($id)
    {
        abort_if((int) $id === auth()->id(), 422, 'Tidak dapat menghapus akun sendiri.');

        return parent::destroy($id);
    }
}
