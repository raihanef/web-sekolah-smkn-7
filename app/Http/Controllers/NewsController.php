<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        // ambil berita yang terpublish, pakai paginate kalau mau
        $news = News::where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9); // atau get() kalau nggak mau paginate

        // ARAHKAN KE VIEW userberita
        return view('news.userberita', compact('news'));
    }

     public function show(string $slug)
    {
        // ambil berita berdasarkan slug atau 404 kalau tidak ada
        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // update jumlah views
        $news->increment('views');

        // ambil berita terkait (misalnya berita lain terbaru, exclude yang ini)
        $relatedNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('news.detail', compact('news', 'relatedNews'));
        // pastikan file ini: resources/views/news/detail.blade.php
    }
}
