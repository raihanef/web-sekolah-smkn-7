<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminStudentController extends Controller
{
    // ========== INDEX ==========
    public function index()
    {
        // ambil semua siswa + relasi jurusan
        $students = Student::with('major')->latest()->get();
        // kalau mau paginate:
        // $students = Student::with('major')->latest()->paginate(15);

        return view('admin.students.indexstudents', compact('students'));
        // pastikan file Blade: resources/views/admin/students/indexsiswa.blade.php
    }

    // ========== CREATE ==========
    public function create()
    {
        // ambil semua jurusan untuk dropdown
        $majors = Major::all();

        return view('admin.students.createstudents', compact('majors'));
        // file Blade: resources/views/admin/students/createsiswa.blade.php
    }

    // ========== STORE ==========
    public function store(Request $request)
    {
        // 1. Validasi input
        $validated = $request->validate([
            'nis'            => 'required|string|max:50|unique:students,nis',
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255|unique:students,email',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
            'birth_date'     => 'nullable|date',
            'gender'         => 'required|in:L,P', // L = Laki-laki, P = Perempuan
            'major_id'       => 'nullable|exists:majors,id',
            'admission_year' => 'nullable|digits:4',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp,svg |max:5120',
        ]);

        // 2. Upload foto (kalau ada)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('students', 'public');
        }

        // 3. Simpan ke database
        Student::create([
            'nis'            => $request->nis,
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'birth_date'     => $request->birth_date,
            'gender'         => $request->gender,
            'major_id'       => $request->major_id,
            'admission_year' => $request->admission_year,
            'photo'          => $photoPath,
        ]);

        // 4. Balik ke index siswa
        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil ditambahkan!');
    }

    // ========== EDIT ==========
    public function edit(Student $student)
    {
        $majors = Major::all();

        return view('admin.students.editstudents', compact('student', 'majors'));
        // file Blade: resources/views/admin/students/editsiswa.blade.php
    }

    // ========== UPDATE ==========
    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis'            => 'required|string|max:50|unique:students,nis,' . $student->id,
            'name'           => 'required|string|max:255',
            'email'          => 'nullable|email|max:255|unique:students,email,' . $student->id,
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
            'birth_date'     => 'nullable|date',
            'gender'         => 'required|in:L,P',
            'major_id'       => 'nullable|exists:majors,id',
            'admission_year' => 'nullable|digits:4',
            'photo'          => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:5120',
        ]);

        // handle foto baru
        $photoPath = $student->photo;

        if ($request->hasFile('photo')) {
            // hapus foto lama kalau ada
            if ($student->photo) {
                Storage::disk('public')->delete($student->photo);
            }

            $photoPath = $request->file('photo')->store('students', 'public');
        }

        // update data
        $student->update([
            'nis'            => $request->nis,
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'birth_date'     => $request->birth_date,
            'gender'         => $request->gender,
            'major_id'       => $request->major_id,
            'admission_year' => $request->admission_year,
            'photo'          => $photoPath,
        ]);

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui!');
    }

    // ========== DESTROY ==========
    public function destroy(Student $student)
    {
        // hapus foto kalau ada
        if ($student->photo) {
            Storage::disk('public')->delete($student->photo);
        }

        $student->delete();

        // kalau kamu pakai form biasa (bukan AJAX)
        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Data siswa berhasil dihapus!');
    }
}
