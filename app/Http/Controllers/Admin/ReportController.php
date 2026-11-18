<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\Department;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category', 'department', 'assignedOfficer']);

        if ($request->filled('from_date')) {
            $query->whereDate('incident_date', '>=', $request->query('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('incident_date', '<=', $request->query('to_date'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        $complaints = $query->orderBy('created_at', 'desc')->get();

        $departments = Department::all();
        $categories = Category::all();

        // Statistik rekapitulasi filter
        $summary = [
            'total' => $complaints->count(),
            'pending' => $complaints->where('status', 'Menunggu Verifikasi')->count(),
            'process' => $complaints->where('status', 'Diproses')->count(),
            'need_info' => $complaints->where('status', 'Menunggu Informasi')->count(),
            'resolved' => $complaints->where('status', 'Selesai')->count(),
            'rejected' => $complaints->where('status', 'Ditolak')->count(),
        ];

        $isPrint = $request->boolean('print');
        if ($isPrint) {
            return view('admin.reports.print', compact('complaints', 'summary', 'departments', 'categories'));
        }

        return view('admin.reports.index', compact('complaints', 'summary', 'departments', 'categories'));
    }
}
