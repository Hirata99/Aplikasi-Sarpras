<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data dengan eager loading & pagination
        $complaints = Complaint::with(['user', 'category'])
            ->latest()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->paginate(10)
            ->withQueryString(); // Maintain filter parameter saat pindah halaman pagination

        // Ambil statistik total (mengabaikan pagination)
        $stats = [
            'total'   => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'proses'  => Complaint::where('status', 'proses')->count(),
            'selesai' => Complaint::where('status', 'selesai')->count(),
        ];

        return view('admin.dashboard', compact('complaints', 'stats'));
    }
}