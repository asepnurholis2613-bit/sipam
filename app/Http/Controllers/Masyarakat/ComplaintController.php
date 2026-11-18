<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintHistory;
use App\Models\ComplaintResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = Complaint::with(['category', 'department', 'assignedOfficer'])
            ->where('user_id', $userId);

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

        $complaints = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('masyarakat.complaints.index', compact('complaints'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('masyarakat.complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string', 'min:10'],
            'location' => ['required', 'string', 'max:255'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'evidence_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:4096'],
        ], [
            'title.required' => 'Judul pengaduan wajib diisi.',
            'category_id.required' => 'Kategori pengaduan wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'description.required' => 'Deskripsi pengaduan wajib diisi.',
            'description.min' => 'Deskripsi minimal 10 karakter.',
            'location.required' => 'Lokasi kejadian wajib diisi.',
            'incident_date.required' => 'Tanggal kejadian wajib diisi.',
            'incident_date.before_or_equal' => 'Tanggal kejadian tidak boleh melewati hari ini.',
            'evidence_photo.image' => 'File bukti harus berupa gambar (JPG, PNG).',
            'evidence_photo.max' => 'Ukuran foto maksimal 4MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('evidence_photo')) {
            $file = $request->file('evidence_photo');
            $filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/complaints'), $filename);
            $photoPath = 'uploads/complaints/' . $filename;
        }

        $category = Category::findOrFail($validated['category_id']);
        $ticketNumber = Complaint::generateTicketNumber();

        $complaint = Complaint::create([
            'ticket_number' => $ticketNumber,
            'user_id' => Auth::id(),
            'category_id' => $validated['category_id'],
            'department_id' => $category->department_id, // Default ke instansi terkait dari kategori
            'title' => $validated['title'],
            'description' => $validated['description'],
            'location' => $validated['location'],
            'incident_date' => $validated['incident_date'],
            'evidence_photo' => $photoPath,
            'status' => 'Menunggu Verifikasi',
        ]);

        ComplaintHistory::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'action' => 'Pengaduan Dibuat',
            'status' => 'Menunggu Verifikasi',
            'notes' => 'Pengaduan berhasil diajukan oleh masyarakat dengan nomor tiket ' . $ticketNumber . '.',
        ]);

        return redirect()->route('masyarakat.complaints.show', $complaint)
            ->with('success', 'Pengaduan Anda berhasil diajukan dengan nomor tiket ' . $ticketNumber . '! Simpan nomor tiket ini untuk melacak perkembangan.');
    }

    public function show(Complaint $complaint)
    {
        // Pastikan masyarakat hanya bisa melihat pengaduan miliknya sendiri
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat data pengaduan ini.');
        }

        $complaint->load(['category', 'department', 'assignedOfficer', 'histories.user', 'responses.user']);

        return view('masyarakat.complaints.show', compact('complaint'));
    }

    public function addResponse(Request $request, Complaint $complaint)
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak memberikan tanggapan pada pengaduan ini.');
        }

        $request->validate([
            'response' => ['required', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:3072'],
        ], [
            'response.required' => 'Pesan tanggapan tidak boleh kosong.',
            'attachment.image' => 'Lampiran harus berupa gambar.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = 'reply_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/responses'), $filename);
            $attachmentPath = 'uploads/responses/' . $filename;
        }

        ComplaintResponse::create([
            'complaint_id' => $complaint->id,
            'user_id' => Auth::id(),
            'response' => $request->response,
            'attachment' => $attachmentPath,
        ]);

        return back()->with('success', 'Tanggapan Anda berhasil dikirim.');
    }
}
