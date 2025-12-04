<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use App\Models\News;
use App\Models\Major;

class HomeController extends Controller
{
    public function index()
    {
        // profile sekolah (optional, kalau kamu pakai di home)
        $profile = SchoolProfile::first();

        // ambil 3 berita terbaru yang sudah dipublish
        $latestNews = News::where('is_published', true)
            ->orderByDesc('published_at') // yang terbaru duluan
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('home', compact('profile', 'latestNews'));
    }

    public function majors()
    {
        // ambil semua jurusan dari tabel majors
        $majors = Major::all();

        // sesuaikan dengan path file Blade kamu
        return view('profile.majors', compact('majors'));
    }

     public function goals()
    {
        $profile = SchoolProfile::first();

        return view('profile.goals', compact('profile'));
    }

    public function history()
    {
        // ambil 1 data profil sekolah (yang isinya history, goals, dll)
        $profile = SchoolProfile::first();

        // ini harus cocok sama lokasi view: resources/views/profile/history.blade.php
        return view('profile.history', compact('profile'));
    }

    public function visionMission()
    {
        // ambil 1 data profil sekolah
        $profile = SchoolProfile::first();

        // arahkan ke resources/views/profile/vision-mission.blade.php
        return view('profile.vision-mission', compact('profile'));
    }
}
