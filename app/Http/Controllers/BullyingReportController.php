<?php
// app/Http/Controllers/BullyingReportController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;

class BullyingReportController extends Controller
{
    public function create()
    {
        $category = Category::where('is_sensitive', true)->firstOrFail();

        return view('public.bullying-report', compact('category'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'photo'       => ['nullable', 'image', 'max:2048'],
        ]);

        $category = Category::where('is_sensitive', true)->firstOrFail();

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('complaints', 'public');
        }

        Complaint::create([
            'user_id'     => null, // anonim
            'category_id' => $category->id,
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'photo'       => $validated['photo'] ?? null,
            'status'      => 'pending',
        ]);

        return redirect()->route('bullying.create')
            ->with('success', 'Laporan anonim berhasil dikirim. Terima kasih telah berani melapor.');
    }
}