<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category', 'department', 'assignedOfficer']);

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('title', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%")
                    ->orWhereHas('user', function ($qu) use ($search) {
                        $qu->where('name', 'LIKE', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }

        $complaints = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $categories = Category::all();
        $departments = Department::all();

        return view('admin.complaints.index', compact('complaints', 'categories', 'departments'));
    }

    public function show(Complaint $complaint)
    {
        $complaint->load(['user', 'category', 'department', 'assignedOfficer', 'histories.user', 'responses.user']);
        $departments = Department::all();
        $officers = User::where('role', 'petugas')->get();

        return view('admin.complaints.show', compact('complaint', 'departments', 'officers'));
    }

    public function verify(Request $request, Complaint $complaint)
    {
        $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'assigned_to' => ['required', 'exists:users,id'],
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'department_id.required' => 'Pilih instansi yang berwenang.',
            'assigned_to.required' => 'Tentukan petugas penanganan.',
            'notes.required' => 'Keterangan verifikasi wajib diisi.',
        ]);

        $officer = User::findOrFail($request->assigned_to);

        $complaint->update([
            'department_id' => $request->department_id,
            'assigned_to' => $request->assigned_to,
            'status' => 'Diproses',
            'verified_at' => now(),
        ]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'action' => 'Diverifikasi & Ditugaskan',
            'status' => 'Diproses',
            'notes' => $request->notes . " (Ditugaskan kepada petugas: {$officer->name})",
        ]);

        return back()->with('success', 'Pengaduan berhasil diverifikasi dan ditugaskan kepada petugas terkait.');
    }

    public function reject(Request $request, Complaint $complaint)
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan pengaduan wajib diisi.',
        ]);

        $complaint->update([
            'status' => 'Ditolak',
            'rejection_reason' => $request->rejection_reason,
        ]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'action' => 'Pengaduan Ditolak',
            'status' => 'Ditolak',
            'notes' => 'Alasan penolakan: ' . $request->rejection_reason,
        ]);

        return back()->with('success', 'Pengaduan telah ditolak.');
    }

    public function requestInfo(Request $request, Complaint $complaint)
    {
        $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ], [
            'notes.required' => 'Keterangan permintaan informasi wajib diisi.',
        ]);

        $complaint->update([
            'status' => 'Menunggu Informasi',
        ]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'action' => 'Menunggu Informasi Tambahan',
            'status' => 'Menunggu Informasi',
            'notes' => $request->notes,
        ]);

        return back()->with('success', 'Status pengaduan diperbarui menjadi Menunggu Informasi.');
    }

    public function destroy(Complaint $complaint)
    {
        // Hapus foto bukti jika ada
        if ($complaint->evidence_photo && file_exists(public_path($complaint->evidence_photo))) {
            @unlink(public_path($complaint->evidence_photo));
        }

        if ($complaint->resolution_photo && file_exists(public_path($complaint->resolution_photo))) {
            @unlink(public_path($complaint->resolution_photo));
        }

        $complaint->delete();

        return redirect()->route('admin.complaints.index')->with('success', 'Data pengaduan berhasil dihapus.');
    }
}
