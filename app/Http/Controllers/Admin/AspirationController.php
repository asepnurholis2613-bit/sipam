<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirationController extends Controller
{
    public function index(Request $request)
    {
        $query = Aspiration::with(['user', 'category', 'department', 'responder']);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('content', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($qu) use ($search) {
                        $qu->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        $aspirations = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.aspirations.index', compact('aspirations'));
    }

    public function show(Aspiration $aspiration)
    {
        $aspiration->load(['user', 'category', 'department', 'responder']);
        $departments = Department::all();

        return view('admin.aspirations.show', compact('aspiration', 'departments'));
    }

    public function respond(Request $request, Aspiration $aspiration)
    {
        $request->validate([
            'response' => ['required', 'string', 'max:2000'],
            'status' => ['required', 'in:Ditinjau,Direspon'],
        ], [
            'response.required' => 'Tanggapan aspirasi wajib diisi.',
        ]);

        $aspiration->update([
            'response' => $request->response,
            'status' => $request->status,
            'responded_by' => Auth::id(),
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Tanggapan aspirasi berhasil disimpan.');
    }

    public function destroy(Aspiration $aspiration)
    {
        $aspiration->delete();
        return redirect()->route('admin.aspirations.index')->with('success', 'Aspirasi berhasil dihapus.');
    }
}
