<?php

namespace App\Http\Controllers;

use App\Models\Aspiration;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Department;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'total_complaints' => Complaint::count(),
            'pending_complaints' => Complaint::where('status', 'Menunggu Verifikasi')->count(),
            'process_complaints' => Complaint::where('status', 'Diproses')->count(),
            'resolved_complaints' => Complaint::where('status', 'Selesai')->count(),
            'total_aspirations' => Aspiration::count(),
        ];

        $recentComplaints = Complaint::with(['category', 'department'])
            ->whereIn('status', ['Diproses', 'Selesai'])
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)->withCount('complaints')->get();
        $departments = Department::withCount('complaints')->get();

        return view('landing.index', compact('stats', 'recentComplaints', 'categories', 'departments'));
    }

    public function tracking(Request $request)
    {
        $ticketNumber = trim($request->query('ticket', ''));
        $complaint = null;
        $searched = false;

        if (!empty($ticketNumber)) {
            $searched = true;
            $complaint = Complaint::with(['category', 'department', 'assignedOfficer', 'histories.user', 'responses.user'])
                ->where('ticket_number', $ticketNumber)
                ->first();
        }

        return view('landing.tracking', compact('ticketNumber', 'complaint', 'searched'));
    }
}
