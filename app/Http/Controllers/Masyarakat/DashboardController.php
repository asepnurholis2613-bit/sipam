<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $stats = [
            'total_my_complaints' => Complaint::where('user_id', $userId)->count(),
            'pending' => Complaint::where('user_id', $userId)->where('status', 'Menunggu Verifikasi')->count(),
            'in_progress' => Complaint::where('user_id', $userId)->where('status', 'Diproses')->count(),
            'resolved' => Complaint::where('user_id', $userId)->where('status', 'Selesai')->count(),
            'total_aspirations' => Aspiration::where('user_id', $userId)->count(),
        ];

        $recentComplaints = Complaint::with(['category', 'department'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recentAspirations = Aspiration::with(['category', 'department'])
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('masyarakat.dashboard', compact('stats', 'recentComplaints', 'recentAspirations'));
    }
}
