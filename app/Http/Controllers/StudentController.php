<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Major; // sesuaikan nama model jurusan kalau beda
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        // ambil semua jurusan untuk dropdown filter
        $majors = Major::orderBy('name')->get();

        // ambil siswa dan relasi major supaya di-view langsung bisa pakai $student->major
        // gunakan eager loading untuk performa
        $students = Student::with('major')
            ->orderBy('name')
            ->get(); // kalau mau pagination: ->paginate(20);

        return view('students.siswa', compact('students', 'majors'));
        // catatan: view yang kamu kirimkan bisa disimpan sebagai resources/views/students/index.blade.php
    }
}
