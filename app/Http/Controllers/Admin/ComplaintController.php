<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage; // <-- 1. TAMBAHKAN IMPORT INI

class ComplaintController extends Controller
{
    public function show(Complaint $pengaduan)
    {
        $pengaduan->load(['user', 'category']);

        return view('admin.complaints.show', ['complaint' => $pengaduan]);
    }

    public function updateStatus(Request $request, Complaint $pengaduan)
    {
        // 2. Tambahkan validasi untuk file gambar
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'proses', 'selesai', 'ditolak'])],
            'admin_response' => ['required_if:status,selesai,ditolak', 'nullable', 'string', 'min:5'],
            'response_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'], // Max 2MB
        ]);

        $updateData = [
            'status' => $validated['status'],
            'admin_response' => $validated['admin_response'] ?? null,
            'responded_at' => now(),
        ];

        // 3. Proses upload foto jika ada file yang dikirim
        if ($request->hasFile('response_photo')) {
            // Hapus foto lama jika admin mengganti fotonya
            if ($pengaduan->response_photo) {
                Storage::disk('public')->delete($pengaduan->response_photo);
            }

            // Simpan foto baru ke folder 'complaints/responses' di disk 'public'
            $updateData['response_photo'] = $request->file('response_photo')->store('complaints/responses', 'public');
        }

        $pengaduan->update($updateData);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }
}