<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Teacher;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;



class AdminClassController extends Controller
{
    public function index()
    {
        // kalau mau ambil data kelas dari DB
        $classes = ClassModel::with(['major', 'homeroomTeacher', 'students'])->get();

        // sesuaikan dengan nama file blade-mu
        return view('admin.classes.indexclasses', compact('classes'));
    }

     public function students(ClassModel $class)
{
    // kelas + siswa yang sudah masuk kelas itu
    $class->load(['students', 'major', 'homeroomTeacher']);

    // siswa yang BELUM ada di kelas ini
    $availableStudents = Student::with('major')
    // siswa yang BELUM punya kelas sama sekali
    ->whereDoesntHave('classes')
    ->get();

    return view('admin.classes.students', compact('class', 'availableStudents'));
}

public function removeStudent(ClassModel $class, Student $student)
{
    // detach siswa dari kelas
    $class->students()->detach($student->id);

    return back()->with('success', 'Siswa berhasil dihapus dari kelas.');
}

public function storeStudents(Request $request, ClassModel $class)
{
    $request->validate([
        'student_ids'   => 'required|array',
        'student_ids.*' => 'exists:students,id',
    ]);

    // cek siswa yang sudah punya kelas
    $alreadyAssigned = Student::whereIn('id', $request->student_ids)
        ->whereHas('classes') // sudah terhubung ke kelas manapun
        ->pluck('name');

    if ($alreadyAssigned->isNotEmpty()) {
        return back()
            ->withErrors(['student_ids' => 'Beberapa siswa sudah terdaftar di kelas lain: ' . $alreadyAssigned->join(', ')])
            ->withInput();
    }

    // pake tahun ajaran kelas, kalau kosong fallback tahun sekarang
    $academicYear = $class->academic_year ?? date('Y') . '/' . (date('Y') + 1);

    $attachData = [];
    foreach ($request->student_ids as $studentId) {
        $attachData[$studentId] = ['academic_year' => $academicYear];
    }

    $class->students()->syncWithoutDetaching($attachData);

    return redirect()
        ->route('admin.classes.students', $class->id)
        ->with('success', 'Siswa berhasil ditambahkan ke kelas.');
}

public function manageStudents($id)
{
    $class = ClassModel::with(['students', 'major', 'homeroomTeacher'])
        ->findOrFail($id);

    return view('admin.classes.managestudents', compact('class'));
}


    public function create()
    {
        // kalau nanti mau dropdown dinamis
        $majors   = Major::all();
        $teachers = Teacher::with('major')->get(); // kalau mau sekalian relasi jurusan

        return view('admin.classes.createclasses', compact('majors', 'teachers'));
        // sesuaikan dengan nama file Tambah Kelas kamu
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'grade'              => 'required|string|max:10',
            'major_id'           => 'required|exists:majors,id',
            'name'               => [
                'required',
                'string',
                'max:100',
                Rule::unique('classes')->where(function ($query) use ($request) {
                    return $query->where('grade', $request->grade)
                                ->where('major_id', $request->major_id)
                                ->where('academic_year', $request->academic_year);
                }),
            ],
            'academic_year'      => 'required|string|max:20',
            'homeroom_teacher_id'=> 'required|exists:teachers,id',
        ], [
            'name.unique' => 'Kelas dengan tingkat, jurusan, dan tahun ajaran ini sudah ada.',
        ]);

        // sisanya (create + redirect) boleh tetap pakai kode kamu yang sekarang
        ClassModel::create([
            'grade'              => $validated['grade'],
            'major_id'           => $validated['major_id'],
            'name'               => $validated['name'],
            'academic_year'      => $validated['academic_year'],
            'homeroom_teacher_id'=> $validated['homeroom_teacher_id'],
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function edit(ClassModel $class)
{
    $majors   = Major::all();
    $teachers = Teacher::all();

    return view('admin.classes.editclasses', compact('class', 'majors', 'teachers'));
}

public function update(Request $request, ClassModel $class)
{
    // validasi dasar
    $validator = Validator::make($request->all(), [
        'grade'              => 'required|in:X,XI,XII',
        'major_id'           => 'required|exists:majors,id',
        'name'               => 'required|string|max:255',
        'academic_year'      => 'required|string|max:20',
        'homeroom_teacher_id'=> 'required|exists:teachers,id',
    ]);

    // cek duplikasi kelas (grade + major + name), tapi abaikan kelas yang lagi di-edit
    $validator->after(function ($v) use ($request, $class) {
        $exists = ClassModel::where('grade', $request->grade)
            ->where('major_id', $request->major_id)
            ->where('name', $request->name)
            ->where('id', '!=', $class->id)
            ->exists();

        if ($exists) {
            $v->errors()->add('name', 'Kelas dengan kombinasi ini sudah ada.');
        }
    });

    if ($validator->fails()) {
        return back()->withErrors($validator)->withInput();
    }

    // update data kelas
    $class->update([
        'grade'               => $request->grade,
        'major_id'            => $request->major_id,
        'name'                => $request->name,
        'academic_year'       => $request->academic_year,
        'homeroom_teacher_id' => $request->homeroom_teacher_id,
    ]);

    return redirect()
        ->route('admin.classes.index')
        ->with('success', 'Data kelas berhasil diperbarui.');
}

public function destroy($id)
{
    // cari kelas
    $class = ClassModel::findOrFail($id);

    // hapus
    $class->delete();

    // redirect balik
    return redirect()
        ->route('admin.classes.index')
        ->with('success', 'Kelas berhasil dihapus.');
}


}
