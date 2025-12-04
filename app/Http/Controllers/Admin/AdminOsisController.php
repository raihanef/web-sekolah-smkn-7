<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OsisActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class AdminOsisController extends Controller
{
    // LIST / INDEX
    public function index()
    {
        // ambil kegiatan OSIS + relasi pembuat (user)
        $activities = OsisActivity::with('creator')
            ->latest('activity_date')   // urutkan berdasarkan tanggal kegiatan
            ->paginate(6);              // sama kayak berita

        // nanti bikin view: resources/views/admin/osis/indexosis.blade.php
        return view('admin.osis.indexosis', compact('activities'));
    }

    // TAMPIL FORM TAMBAH
    public function create()
    {
        // nanti bikin view: resources/views/admin/osis/createosis.blade.php
        return view('admin.osis.createosis');
    }

    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'activity_date' => 'required|date',
            'location'      => 'nullable|string|max:255',
            'organizer'     => 'nullable|string|max:255',
        ]);

        // upload gambar (kalau ada)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('osis', 'public');
        }

        // bikin slug unik
        $slugBase = Str::slug($validated['title']);
        $slug = $slugBase;
        $count = OsisActivity::where('slug', 'like', $slugBase . '%')->count();
        if ($count) {
            $slug = $slugBase . '-' . ($count + 1);
        }

        OsisActivity::create([
            'title'         => $validated['title'],
            'slug'          => $slug,
            'description'   => $validated['description'],
            'image'         => $imagePath,
            'activity_date' => $validated['activity_date'],
            'location'      => $validated['location'] ?? null,
            'organizer'     => $validated['organizer'] ?? null,
            'created_by'    => Auth::id(),
        ]);

        return redirect()
            ->route('admin.osis.index')
            ->with('success', 'Kegiatan OSIS berhasil ditambahkan!');
    }

    // TAMPIL FORM EDIT
    public function edit($id)
    {
        $activity = OsisActivity::findOrFail($id);

        // nanti bikin view: resources/views/admin/osis/editosis.blade.php
        return view('admin.osis.editosis', compact('activity'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $activity = OsisActivity::findOrFail($id);

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
            'activity_date' => 'required|date',
            'location'      => 'nullable|string|max:255',
            'organizer'     => 'nullable|string|max:255',
        ]);

        // kalau ada gambar baru, hapus lama & simpan baru
        if ($request->hasFile('image')) {
            if ($activity->image) {
                Storage::disk('public')->delete($activity->image);
            }
            $imagePath = $request->file('image')->store('osis', 'public');
            $activity->image = $imagePath;
        }

        $activity->title         = $validated['title'];
        $activity->description   = $validated['description'];
        $activity->activity_date = $validated['activity_date'];
        $activity->location      = $validated['location'] ?? null;
        $activity->organizer     = $validated['organizer'] ?? null;

        // kalau mau slug ikut berubah saat title diubah:
        // $activity->slug = Str::slug($validated['title']); // optional

        $activity->save();

        return redirect()
            ->route('admin.osis.index')
            ->with('success', 'Kegiatan OSIS berhasil diupdate!');
    }

    // HAPUS DATA
    public function destroy($id)
    {
        $activity = OsisActivity::findOrFail($id);

        // hapus gambar kalau ada
        if ($activity->image) {
            Storage::disk('public')->delete($activity->image);
        }

        $activity->delete();

        return redirect()
            ->route('admin.osis.index')
            ->with('success', 'Kegiatan OSIS berhasil dihapus!');
    }
}
