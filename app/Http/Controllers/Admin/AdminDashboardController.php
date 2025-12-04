<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\News;
use App\Models\OsisActivity;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // total dari masing-masing tabel
        $totalStudents = Student::count();
        $totalTeachers = Teacher::count();
        $totalNews     = News::count();
        $publishedNews = News::where('is_published', true)->count();

        $totalOsisActivities = OsisActivity::count();
        $thisMonthOsis = OsisActivity::whereMonth('activity_date', now()->month)
            ->whereYear('activity_date', now()->year)
            ->count();

        // ==== STAT SISWA (pertumbuhan %) ====
        $now          = now();
        $lastMonth    = now()->subMonth();

        $studentsThisMonth = Student::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->count();

        $studentsLastMonth = Student::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->count();

        if ($studentsLastMonth > 0) {
            $studentGrowthPercent = round((($studentsThisMonth - $studentsLastMonth) / $studentsLastMonth) * 100);
        } else {
            // kalau bulan lalu belum ada data, kasih null aja
            $studentGrowthPercent = null;
        }

        // ==== STAT GURU (guru baru bulan ini) ====
        $newTeachersThisMonth = Teacher::whereYear('created_at', $now->year)
            ->whereMonth('created_at', $now->month)
            ->count();

            // ambil 5 siswa terbaru, eager-load jurusan (major) bila ada relasi
        $latestStudents = Student::with('major')   // ganti 'major' sesuai nama relasi di model Student
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // kirim data lain yg sudah ada di dashboard juga
        return view('admin.dashboard', compact('latestStudents'));
            
        return view('admin.dashboard', [
            'totalStudents'         => $totalStudents,
            'totalTeachers'         => $totalTeachers,
            'totalNews'             => $totalNews,
            'publishedNews'         => $publishedNews,
            'totalOsisActivities'   => $totalOsisActivities,
            'thisMonthOsis'         => $thisMonthOsis,
            'studentGrowthPercent'  => $studentGrowthPercent,
            'newTeachersThisMonth'  => $newTeachersThisMonth,
        ]);
    }
}
