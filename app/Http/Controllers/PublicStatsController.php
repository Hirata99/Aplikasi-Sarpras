<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Feedback;
use Illuminate\Http\Request;

class PublicStatsController extends Controller
{
    /**
     * Menampilkan halaman statistik & kotak saran.
     */
    public function index()
    {
        // Mengambil rekapitulasi data laporan
        $totalComplaints      = Complaint::count();
        $inProgressComplaints = Complaint::where('status', 'proses')->count();
        $resolvedComplaints   = Complaint::where('status', 'selesai')->count();

        // Mengambil data rating & saran
        $averageRating = Feedback::avg('rating') ?? 0;
        $totalFeedbacks = Feedback::count();

        return view('public.stats-and-feedback', compact(
            'totalComplaints',
            'inProgressComplaints',
            'resolvedComplaints',
            'averageRating',
            'totalFeedbacks'
        ));
    }

    /**
     * Menyimpan masukan/saran dan rating dari publik.
     */
    public function storeFeedback(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'name'    => 'nullable|string|max:100',
            'comment' => 'required|string|max:1000',
        ], [
            'rating.required'  => 'Harap pilih bintang penilaian terlebih dahulu.',
            'comment.required' => 'Kolom saran dan masukan tidak boleh kosong.',
        ]);

        // Simpan ke database
        Feedback::create([
            'name'    => $validated['name'] ?? 'Anonim',
            'rating'  => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return back()->with('success', 'Terima kasih! Saran dan penilaian Anda berhasil terkirim.');
    }
}