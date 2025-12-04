<?php

namespace App\Http\Controllers;

use App\Models\Teacher;

class TeacherController extends Controller
{
    public function index()
    {
        // Ambil semua guru
        $teachers = Teacher::orderBy('name')->get();

        // Kirim ke view user/guru.blade.php (ubah sesuai foldermu)
        return view('teachers.guru', compact('teachers'));
    }
}
