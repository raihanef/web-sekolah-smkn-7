<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Schedule;
use App\Models\ClassModel;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminScheduleController extends Controller
{

    public function index(Request $request)
    {
        // Optional filter by class, major, day
        $query = Schedule::with(['classModel', 'subject', 'teacher'])->orderBy('class_id')->orderBy('day')->orderBy('start_time');

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->input('class_id'));
        }

        if ($request->filled('day')) {
            $query->where('day', $request->input('day'));
        }

        // paginate supaya tidak overload
        $schedules = $query->paginate(30)->withQueryString();

        // untuk filter dropdown di view
        $classes = ClassModel::orderBy('grade')->orderBy('name')->get();
        $days = $this->days();

        return view('admin.schedules.indexschedule', compact('schedules', 'classes', 'days'));
    }

    /**
     * Menampilkan halaman kelola jadwal untuk 1 kelas
     * Route: admin.schedules.show (param: classId)
     */
    public function show($classId)
    {
        $class = ClassModel::with(['major','homeroomTeacher','schedules.subject','schedules.teacher'])
            ->findOrFail($classId);

        // Jadwal khusus untuk kelas ini (urut hari -> waktu)
        $schedules = $class->schedules->sortBy(function($s){
            // urut berdasarkan index hari yang sama urutannya di $this->days()
            $dayOrder = array_search($s->day, $this->days()) ?: 0;
            return $dayOrder . ' ' . ($s->start_time ?? '');
        });

        return view('admin.schedules.showschedule', compact('class','schedules'));
    }

    /**
     * Form create jadwal
     * Route: admin.schedules.create
     */
    public function create(Request $request)
{
    // ambil class jika class_id dikirim via query param ?class_id=123
    $selectedClassId = $request->input('class_id');

    $class = null;
    if ($selectedClassId) {
        $class = ClassModel::with(['major'])->find($selectedClassId);
    }

    $classes = ClassModel::orderBy('grade')->orderBy('name')->get();
    $subjects = Subject::orderBy('name')->get();
    $teachers = Teacher::orderBy('name')->get();
    $days = $this->days();

    // kirim $class (boleh null), plus collections
    return view('admin.schedules.createschedule', compact('classes','subjects','teachers','days','class'));
}

    /**
     * Store jadwal baru
     * Route: admin.schedules.store
     */
    public function store(Request $request)
{
    $rules = [
        'class_id'   => 'required|exists:classes,id',
        'subject_id' => 'required|exists:subjects,id',
        'teacher_id' => 'nullable|exists:teachers,id',
        'day'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
        'start_time' => 'required|date_format:H:i',
        'end_time'   => 'required|date_format:H:i|after:start_time',
    ];

    $validator = Validator::make($request->all(), $rules, [
        'class_id.required' => 'Pilih kelas.',
        'subject_id.required' => 'Pilih mata pelajaran.',
        'day.in' => 'Hari tidak valid.',
        'end_time.after' => 'Waktu selesai harus setelah waktu mulai.',
    ]);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $payload = $validator->validated();

    // normalisasi format waktu ke H:i:s
    $payload['start_time'] = Carbon::createFromFormat('H:i', $payload['start_time'])->format('H:i:s');
    $payload['end_time']   = Carbon::createFromFormat('H:i', $payload['end_time'])->format('H:i:s');

    // Optional: cek konflik jadwal sederhana (sama kelas + hari, bentrok waktu)
    $conflict = Schedule::where('class_id', $payload['class_id'])
                ->where('day', $payload['day'])
                ->where(function($q) use ($payload) {
                    // bentrok jika start < existing end && end > existing start
                    $q->where(function($q2) use ($payload){
                        $q2->where('start_time','<',$payload['end_time'])
                           ->where('end_time','>',$payload['start_time']);
                    });
                })
                ->exists();

    if ($conflict) {
        return redirect()->back()
            ->withInput()
            ->with('error', 'Terdapat konflik jadwal pada kelas dan hari yang sama. Silakan cek jadwal lain atau pilih waktu lain.');
    }

    // simpan jadwal
    $schedule = Schedule::create($payload);

    return redirect()->route('admin.schedules.show', $payload['class_id'])
                     ->with('success', 'Jadwal berhasil ditambahkan.');
}

    /**
     * Form edit jadwal
     * Route: admin.schedules.edit
     */
    public function edit($id)
    {
        $schedule = Schedule::findOrFail($id);
        $classes = ClassModel::orderBy('grade')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();
        $teachers = Teacher::orderBy('name')->get();
        $days = $this->days();

        return view('admin.schedules.edit', compact('schedule','classes','subjects','teachers','days'));
    }

    /**
     * Update jadwal
     * Route: admin.schedules.update
     */
    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        $rules = [
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'day'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $payload = $validator->validated();
        $payload['start_time'] = Carbon::createFromFormat('H:i', $payload['start_time'])->format('H:i:s');
        $payload['end_time']   = Carbon::createFromFormat('H:i', $payload['end_time'])->format('H:i:s');

        $schedule->update($payload);

        return redirect()->route('admin.schedules.show', $schedule->class_id)
                         ->with('success', 'Jadwal berhasil diupdate.');
    }

    /**
     * Hapus jadwal
     * Route: admin.schedules.destroy
     */
    public function destroy($id)
    {
        $schedule = Schedule::findOrFail($id);
        $classId = $schedule->class_id;
        $schedule->delete();

        return redirect()->route('admin.schedules.show', $classId)
                         ->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Array hari (helper)
     */
    protected function days()
    {
        return ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    }
}
