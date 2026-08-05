<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $complaints = $user->complaints()->with('category')->latest()->get();

        $summary = [
            'total'   => $complaints->count(),
            'pending' => $complaints->where('status', 'pending')->count(),
            'proses'  => $complaints->where('status', 'proses')->count(),
            'selesai' => $complaints->where('status', 'selesai')->count(),
            'ditolak' => $complaints->where('status', 'ditolak')->count(),
        ];

        $recent = $complaints->take(5);

        return view('dashboard', compact('summary', 'recent'));
    }
}