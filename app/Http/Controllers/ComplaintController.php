<?php
// app/Http/Controllers/ComplaintController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ComplaintController extends Controller
{
    public function index(Request $request)
    {
        $complaints = $request->user()
            ->complaints()
            ->with('category')
            ->latest()
            ->get();

        return view('complaints.index', compact('complaints'));
    }

    public function create()
    {
        $categories = Category::where('is_sensitive', false)->get();

        return view('complaints.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'photo'       => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('complaints', 'public');
        }

        $validated['user_id'] = $request->user()->id;
        $validated['status'] = 'pending';

        Complaint::create($validated);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function show(Complaint $pengaduan)
    {
        $this->authorizeOwner($pengaduan);

        return view('complaints.show', ['complaint' => $pengaduan]);
    }

    public function edit(Complaint $pengaduan)
    {
        $this->authorizeOwner($pengaduan);

        $categories = Category::where('is_sensitive', false)->get();

        return view('complaints.edit', ['complaint' => $pengaduan, 'categories' => $categories]);
    }

    public function update(Request $request, Complaint $pengaduan)
    {
        $this->authorizeOwner($pengaduan);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'photo'       => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($pengaduan->photo) {
                Storage::disk('public')->delete($pengaduan->photo);
            }
            $validated['photo'] = $request->file('photo')->store('complaints', 'public');
        }

        $pengaduan->update($validated);

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(Complaint $pengaduan)
    {
        $this->authorizeOwner($pengaduan);

        if ($pengaduan->photo) {
            Storage::disk('public')->delete($pengaduan->photo);
        }

        $pengaduan->delete();

        return redirect()->route('pengaduan.index')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }

    private function authorizeOwner(Complaint $complaint): void
    {
        if ($complaint->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pengaduan ini.');
        }
    }
}