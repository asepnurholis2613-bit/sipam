<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirationController extends Controller
{
    public function index()
    {
        $aspirations = Aspiration::with(['category', 'department', 'responder'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('masyarakat.aspirations.index', compact('aspirations'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        $departments = Department::all();

        return view('masyarakat.aspirations.create', compact('categories', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'content' => ['required', 'string', 'min:10'],
        ], [
            'title.required' => 'Judul aspirasi wajib diisi.',
            'category_id.required' => 'Kategori aspirasi wajib dipilih.',
            'content.required' => 'Isi aspirasi tidak boleh kosong.',
            'content.min' => 'Isi aspirasi minimal 10 karakter.',
        ]);

        $aspiration = Aspiration::create([
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'department_id' => $validated['department_id'] ?? null,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'status' => 'Terkirim',
        ]);

        return redirect()->route('masyarakat.aspirations.show', $aspiration)
            ->with('success', 'Aspirasi Anda berhasil dikirimkan kepada pemerintah daerah.');
    }

    public function show(Aspiration $aspiration)
    {
        if ($aspiration->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat data aspirasi ini.');
        }

        $aspiration->load(['category', 'department', 'responder']);

        return view('masyarakat.aspirations.show', compact('aspiration'));
    }
}
