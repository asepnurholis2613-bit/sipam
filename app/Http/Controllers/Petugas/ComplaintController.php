<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $officerId = Auth::id();

        $query = Complaint::with(['user', 'category', 'department'])
            ->where('assigned_to', $officerId);

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('title', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        $complaints = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();

        return view('petugas.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint)
    {
        // Pastikan hanya pengaduan yang ditugaskan kepada petugas ini
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap pengaduan ini.');
        }

        $complaint->load(['user', 'category', 'department', 'histories.user', 'responses.user']);

        return view('petugas.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, Complaint $complaint)
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap pengaduan ini.');
        }

        $rules = [
            'status' => ['required', 'in:Diproses,Menunggu Informasi,Selesai'],
            'notes' => ['required', 'string', 'max:1500'],
            'resolution_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ];

        // Pengaduan tidak boleh dinyatakan selesai tanpa keterangan penyelesaian
        if ($request->status === 'Selesai') {
            $rules['resolution_notes'] = ['required', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules, [
            'status.required' => 'Pilih status baru pengaduan.',
            'notes.required' => 'Keterangan tindak lanjut wajib diisi pada setiap pembaruan status.',
            'resolution_notes.required' => 'Pengaduan tidak boleh dinyatakan selesai tanpa mengisi keterangan penyelesaian.',
            'resolution_photo.image' => 'File bukti penyelesaian harus berupa gambar (JPG, PNG).',
            'resolution_photo.max' => 'Ukuran foto maksimal 3MB.',
        ]);

        $updateData = [
            'status' => $validated['status'],
        ];

        if ($validated['status'] === 'Selesai') {
            $updateData['resolution_notes'] = $validated['resolution_notes'];
            $updateData['resolved_at'] = now();

            // Handle upload bukti penyelesaian jika ada
            if ($request->hasFile('resolution_photo')) {
                $file = $request->file('resolution_photo');
                $filename = 'res_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/responses'), $filename);
                $updateData['resolution_photo'] = 'uploads/responses/' . $filename;
            }
        }

        $complaint->update($updateData);

        // Catat riwayat perubahan status
        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'action' => 'Pembaruan Status: ' . $validated['status'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Status pengaduan dan keterangan tindak lanjut berhasil diperbarui.');
    }

    public function addResponse(Request $request, Complaint $complaint)
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses terhadap pengaduan ini.');
        }

        $request->validate([
            'response' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ], [
            'response.required' => 'Isi pesan tanggapan tidak boleh kosong.',
            'attachment.image' => 'File lampiran harus berupa gambar.',
            'attachment.max' => 'Ukuran gambar maksimal 3MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = 'resp_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/responses'), $filename);
            $attachmentPath = 'uploads/responses/' . $filename;
        }

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'response' => $request->response,
            'attachment' => $attachmentPath,
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirimkan kepada pelapor.');
    }
}
