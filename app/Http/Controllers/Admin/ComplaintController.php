<?php
// app/Http/Controllers/Admin/ComplaintController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ComplaintController extends Controller
{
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
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
            'responded_at' => now(),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}