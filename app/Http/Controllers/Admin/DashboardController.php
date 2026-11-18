<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Statistik Utama
        $stats = [
            'total_complaints' => Complaint::count(),
            'pending_verification' => Complaint::where('status', 'Menunggu Verifikasi')->count(),
            'in_progress' => Complaint::where('status', 'Diproses')->count(),
            'resolved' => Complaint::where('status', 'Selesai')->count(),
            'rejected' => Complaint::where('status', 'Ditolak')->count(),
            'total_aspirations' => Aspiration::count(),
            'total_users' => User::count(),
            'total_officers' => User::where('role', 'petugas')->count(),
        ];

        // 2. Data Grafik Chart.js
        // Berdasarkan Status
        $statuses = ['Menunggu Verifikasi', 'Diproses', 'Menunggu Informasi', 'Selesai', 'Ditolak'];
        $statusCounts = [];
        foreach ($statuses as $st) {
            $statusCounts[] = Complaint::where('status', $st)->count();
        }

        // Berdasarkan Kategori
        $categories = Category::withCount('complaints')->get();
        $categoryLabels = $categories->pluck('name')->toArray();
        $categoryCounts = $categories->pluck('complaints_count')->toArray();

        // 3. Tabel Pengaduan Terbaru dengan Fitur Filter & Pencarian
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

        $recentComplaints = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('admin.dashboard', compact(
            'stats',
            'statuses',
            'statusCounts',
            'categoryLabels',
            'categoryCounts',
            'recentComplaints'
        ));
    }
}
