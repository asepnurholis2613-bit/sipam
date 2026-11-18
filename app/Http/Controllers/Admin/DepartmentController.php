<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount(['users', 'complaints', 'categories'])->orderBy('name', 'asc')->get();
        return view('admin.departments.index', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama instansi wajib diisi.',
            'code.required' => 'Kode instansi wajib diisi.',
            'code.unique' => 'Kode instansi sudah digunakan.',
        ]);

        Department::create($validated);

        return back()->with('success', 'Instansi baru berhasil ditambahkan.');
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50', 'unique:departments,code,' . $department->id],
            'description' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ], [
            'name.required' => 'Nama instansi wajib diisi.',
            'code.required' => 'Kode instansi wajib diisi.',
            'code.unique' => 'Kode instansi sudah digunakan.',
        ]);

        $department->update($validated);

        return back()->with('success', 'Data instansi berhasil diperbarui.');
    }

    public function destroy(Department $department)
    {
        if ($department->complaints()->exists()) {
            return back()->with('error', 'Instansi tidak dapat dihapus karena masih memiliki data pengaduan terkait.');
        }

        $department->delete();

        return back()->with('success', 'Instansi berhasil dihapus.');
    }
}
