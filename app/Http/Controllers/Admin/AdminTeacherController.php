<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;   
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class AdminTeacherController extends Controller
{
    public function index()
    {
        // ambil semua guru + relasi jurusan (kalau ada)
        $teachers = Teacher::with('major')->latest()->get();
        // atau kalau mau paginate:
        // $teachers = Teacher::with('major')->latest()->paginate(9);

        return view('admin.teachers.indexguru', compact('teachers'));
        // sesuaikan dengan nama file Blade-mu
    }

        public function create()
    {
        // sesuaikan dengan nama file Blade kamu
        return view('admin.teachers.createguru');
    }

    public function store(Request $request)
    {
        // 1. Validasi
        $validated = $request->validate([
            'nip'           => 'required|string|max:50|unique:teachers,nip',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:teachers,email',
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string',
            'qualification' => 'required|string',
            'hire_date'     => 'required|date',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // 2. Upload foto (kalau ada)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('teachers', 'public');
        }

        // 3. Simpan ke database
        Teacher::create([
            'nip'           => $request->nip,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'hire_date'     => $request->hire_date,
            'photo'         => $photoPath,
        ]);

        // 4. Redirect balik ke index guru
        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // ---------- EDIT ----------
    public function edit(Teacher $teacher)
    {
        // $teacher otomatis diisi dari {teacher} di route resource
        return view('admin.teachers.editguru', compact('teacher'));
    }

    // ---------- UPDATE ----------
    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'nip'           => 'required|string|max:50|unique:teachers,nip,' . $teacher->id,
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|max:255|unique:teachers,email,' . $teacher->id,
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string',
            'qualification' => 'required|string',
            'hire_date'     => 'required|date',
            'photo'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // handle foto baru (kalau diupload)
        $photoPath = $teacher->photo;

        if ($request->hasFile('photo')) {
            // hapus foto lama kalau ada
            if ($teacher->photo) {
                Storage::disk('public')->delete($teacher->photo);
            }

            $photoPath = $request->file('photo')->store('teachers', 'public');
        }

        $teacher->update([
            'nip'           => $request->nip,
            'name'          => $request->name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'hire_date'     => $request->hire_date,
            'photo'         => $photoPath,
        ]);

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    
}

