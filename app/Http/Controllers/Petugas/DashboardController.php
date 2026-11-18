<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $officerId = Auth::id();

        // 1. Statistik Pengaduan yang ditugaskan kepada petugas ini
        $stats = [
            'total_assigned' => Complaint::where('assigned_to', $officerId)->count(),
            'pending_process' => Complaint::where('assigned_to', $officerId)->where('status', 'Menunggu Verifikasi')->count(),
            'in_progress' => Complaint::where('assigned_to', $officerId)->where('status', 'Diproses')->count(),
            'need_info' => Complaint::where('assigned_to', $officerId)->where('status', 'Menunggu Informasi')->count(),
            'resolved' => Complaint::where('assigned_to', $officerId)->where('status', 'Selesai')->count(),
        ];

        // 2. Daftar Pengaduan yang ditugaskan
        $query = Complaint::with(['user', 'category', 'department'])
            ->where('assigned_to', $officerId);

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'LIKE', "%{$search}%")
                    ->orWhere('title', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        $assignedComplaints = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('petugas.dashboard', compact('stats', 'assignedComplaints'));
    }
}
