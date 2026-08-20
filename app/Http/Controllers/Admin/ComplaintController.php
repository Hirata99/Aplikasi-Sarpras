<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $query = Complaint::with(['user', 'category']);

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Fitur Search (Berdasarkan judul atau nama user)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $complaints = $query->latest()->paginate(10);

        return view('admin.dashboard', compact('complaints'));
    }

    // Export Excel / CSV
    public function exportExcel(Request $request)
    {
        $query = Complaint::with(['user', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $complaints = $query->latest()->get();

        $fileName = 'laporan-pengaduan-' . now()->format('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Pelapor', 'Judul Pengaduan', 'Kategori', 'Status', 'Tanggal Masuk'];

        $callback = function () use ($complaints, $columns) {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM agar rapi di Microsoft Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns);

            foreach ($complaints as $index => $item) {
                fputcsv($file, [
                    $index + 1,
                    $item->user->name ?? 'Anonim',
                    $item->title,
                    $item->category->name ?? 'Umum',
                    ucfirst($item->status),
                    $item->created_at ? $item->created_at->format('d/m/Y H:i') : '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Export PDF
    public function exportPdf(Request $request)
    {
        $query = Complaint::with(['user', 'category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $complaints = $query->latest()->get();

        $pdf = Pdf::loadView('admin.exports.complaints-pdf', compact('complaints'));
        return $pdf->download('laporan-pengaduan-' . now()->format('Y-m-d') . '.pdf');
    }

    public function show(Complaint $pengaduan)
    {
        $pengaduan->load(['user', 'category']);

        return view('admin.complaints.show', ['complaint' => $pengaduan]);
    }

    public function updateStatus(Request $request, Complaint $pengaduan)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'proses', 'selesai', 'ditolak'])],
            'admin_response' => ['required_if:status,selesai,ditolak', 'nullable', 'string', 'min:5'],
            'response_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $updateData = [
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
            'responded_at' => now(),
        ];

        if ($request->hasFile('response_photo')) {
            if ($pengaduan->response_photo) {
                Storage::disk('public')->delete($pengaduan->response_photo);
            }

            $updateData['response_photo'] = $request->file('response_photo')->store('complaints/responses', 'public');
        }

        $pengaduan->update($updateData);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}