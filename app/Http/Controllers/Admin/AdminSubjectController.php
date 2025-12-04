<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;

class AdminSubjectController extends Controller
{
    // LIST DATA MATA PELAJARAN
    public function index()
    {
        // kalau mau nanti bisa paginate(9)
        $subjects = Subject::with('teacher')->paginate(6);

        // resources/views/admin/subjects/indexsubject.blade.php
        return view('admin.subjects.indexsubject', compact('subjects'));
    }

    // TAMPILKAN FORM TAMBAH
    public function create()
    {
        // ambil semua guru untuk dropdown
        $teachers = Teacher::orderBy('name')->get();

        // resources/views/admin/subjects/createsubject.blade.php
        return view('admin.subjects.createsubject', compact('teachers'));
    }


    
    // SIMPAN DATA BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:50|unique:subjects,code',
            'description'  => 'nullable|string',
            'credit_hours' => 'required|integer|min:1|max:10',
            'teacher_id'   => 'nullable|exists:teachers,id',
        ]);

        Subject::create($validated);

        // resource route: admin.subjects.index (BUKAN indexsubjects)
        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

     /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        $teachers = Teacher::with('major')->get();

        // View: resources/views/admin/subjects/editsubject.blade.php
        return view('admin.subjects.editsubject', compact('subject', 'teachers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'code'         => 'required|string|max:50|unique:subjects,code,' . $subject->id,
            'description'  => 'nullable|string',
            'credit_hours' => 'required|integer|min:1|max:10',
            'teacher_id'   => 'nullable|exists:teachers,id',
        ]);

        $subject->update([
            'name'         => $request->name,
            'code'         => $request->code,
            'description'  => $request->description,
            'credit_hours' => $request->credit_hours,
            'teacher_id'   => $request->teacher_id,
        ]);

        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Mata pelajaran berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')
                         ->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}

