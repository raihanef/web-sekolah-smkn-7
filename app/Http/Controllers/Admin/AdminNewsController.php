<?php

// app/Http/Controllers/Admin/AdminNewsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;              // ← WAJIB ini
use Illuminate\Support\Facades\Auth;      // buat author_id
use Illuminate\Support\Str;              // buat slug
use Illuminate\Support\Facades\Storage; 

class AdminNewsController extends Controller
{
    public function index()
{
    $news = News::with('author')->latest()->paginate(6);
    return view('admin.news.indexberita', compact('news'));
}

    public function create()
    {
        // ini akan manggil resources/views/admin/news/createberita.blade.php
        return view('admin.news.createberita');
    }

public function store(Request $request)
{
    // 1. Validasi data
    $validated = $request->validate([
        'title'   => 'required|string|max:255',
        'content' => 'required',
        'image'   => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120', // max 5MB
        'is_published' => 'nullable', // checkbox, cukup nullable
    ]);

    // 2. Simpan gambar (jika ada)
    $imagePath = null;
    if ($request->hasFile('image')) {
        // pastikan sudah jalankan: php artisan storage:link
        $imagePath = $request->file('image')->store('news', 'public');
    }

    // 3. Siapkan data untuk create
    $data = [
        'title'        => $validated['title'],
        // BIARKAN slug dikosongkan, nanti model yang buatkan (boot)
        'slug'         => null,
        'content'      => $validated['content'],
        'image'        => $imagePath,
        'author_id'    => auth()->id(),
        'is_published' => $request->has('is_published'), // true/false
        'published_at' => $request->has('is_published') ? now() : null,
    ];

    // 4. Simpan ke database
    News::create($data);

    // 5. Redirect
    return redirect()
        ->route('admin.news.index')
        ->with('success', 'Berita berhasil ditambahkan!');
}

public function edit($id)
{
    $news = News::findOrFail($id);

    return view('admin.news.editberita', compact('news'));
}

public function update(Request $request, $id)
{
    $news = News::findOrFail($id);

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
    ]);

    // upload image baru jika ada
    if ($request->hasFile('image')) {
        if ($news->image) {
            Storage::disk('public')->delete($news->image);
        }
        $imagePath = $request->file('image')->store('news', 'public');
        $news->image = $imagePath;
    }

    $news->title = $request->title;
    $news->content = $request->content;

    // kalau diberi checkbox "publish"
    if ($request->has('is_published')) {
        $news->published_at = now();
    }

    $news->save();

    return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diupdate!');
}

public function destroy($id)
{
    $news = News::findOrFail($id);

    // Hapus gambar jika ada
    if ($news->image) {
        Storage::disk('public')->delete($news->image);
    }

    // Hapus berita dari database
    $news->delete();

    return redirect()
        ->route('admin.news.index')
        ->with('success', 'Berita berhasil dihapus!');
}

}


