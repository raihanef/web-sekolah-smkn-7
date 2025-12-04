<?php

namespace App\Http\Controllers\Admin;

use App\Models\ClassModel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\Schedule;
use App\Models\Subject;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

class AdminAttendanceController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['major', 'homeroomTeacher', 'students'])
            ->orderBy('grade')
            ->orderBy('name')
            ->get();

        return view('admin.attendance.indexattendance', compact('classes'));
    }

    public function attendanceClass($classId)
    {
        $class = ClassModel::with(['students', 'schedules.subject', 'schedules.teacher'])
            ->findOrFail($classId);

        $students = $class->students;
        $date = request()->input('date', Carbon::now()->toDateString());

        $todayName = Carbon::parse($date)->format('l');
        $hariMap = [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu',
        ];
        $todayIndo = $hariMap[$todayName] ?? null;

        $schedulesQuery = Schedule::where('class_id', $class->id)
            ->with('subject', 'teacher');

        $schedules = $schedulesQuery->get();

        // Ambil SEMUA attendance records untuk tanggal ini, grouped by student
        $attendanceRecords = Attendance::whereIn('schedule_id', $schedules->pluck('id')->toArray())
            ->whereDate('attendance_date', $date)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('student_id');

        $present = $attendanceRecords->flatten()->where('status', 'Hadir')->count();
        $izin    = $attendanceRecords->flatten()->where('status', 'Izin')->count();
        $sakit   = $attendanceRecords->flatten()->where('status', 'Sakit')->count();
        $alpa    = $attendanceRecords->flatten()->where('status', 'Alpa')->count();

        $allSchedules = Schedule::where('class_id', $class->id)
            ->with('subject', 'teacher')
            ->get();

        return view('admin.attendance.classattendance', compact(
            'class', 'students', 'schedules', 'allSchedules', 'attendanceRecords', 
            'date', 'present', 'izin', 'sakit', 'alpa'
        ));
    }

    public function storeForClass(Request $request, $classId)
    {
        $payload = $request->validate([
            'date' => 'required|date',
            'records' => 'required|array',
            'records.*.student_id' => 'required|integer|exists:students,id',
            'records.*.schedule_id' => 'required|integer|exists:schedules,id',
            'records.*.status'     => 'required|string|in:Hadir,Izin,Sakit,Alpa',
            'records.*.notes'      => 'nullable|string',
        ]);

        $date = $payload['date'];

        foreach ($payload['records'] as $r) {
            // SOLUSI: Selalu CREATE record baru, abaikan unique constraint
            // Tambahkan timestamp ke notes untuk membedakan
            $timestamp = now()->format('H:i:s');
            $notes = trim(($r['notes'] ?? '') . ' [' . $timestamp . ']');
            
            Attendance::create([
                'student_id'      => $r['student_id'],
                'schedule_id'     => $r['schedule_id'],
                'attendance_date' => $date,
                'status'          => $r['status'],
                'notes'           => $notes,
            ]);
        }

        return redirect()->route('admin.attendance.class', $classId)
                         ->with('success', 'Absensi berhasil disimpan untuk tanggal '.$date);
    }

    public function create()
    {
        $students = Student::orderBy('name')->get();
        return view('admin.attendance.createattendance', compact('students'));
    }

    public function store($id, Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'records' => 'required|array',
            'records.*.student_id' => 'required|integer',
            'records.*.status'     => 'required|string',
            'records.*.notes'      => 'nullable|string',
        ]);

        $date = $data['date'];

        foreach ($data['records'] as $r) {
            Attendance::create([
                'student_id'  => $r['student_id'],
                'class_id'    => $id,
                'date'        => $date,
                'status'      => $r['status'],
                'notes'       => $r['notes'] ?? null,
                'recorded_by' => auth()->id(),
            ]);
        }

        return redirect()->route('admin.attendance.class', $id)
                         ->with('success', 'Absensi berhasil disimpan untuk tanggal '.$date);
    }

    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $students = Student::orderBy('name')->get();
        return view('admin.attendance.editattendance', compact('attendance','students'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'date'       => 'required|date',
            'status'     => 'required|in:present,absent,late,permit',
            'note'       => 'nullable|string|max:500',
        ]);

        $attendance->update($validated);

        return redirect()->route('admin.attendance.index')->with('success','Absensi diupdate.');
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('admin.attendance.index')->with('success','Absensi dihapus.');
    }

    public function class($id, Request $request)
    {
        $class = ClassModel::with(['major', 'homeroomTeacher', 'students'])->findOrFail($id);
        $date = $request->input('date', Carbon::now()->toDateString());

        $attendanceRecords = Attendance::where('class_id', $class->id)
                                      ->whereDate('date', $date)
                                      ->get()
                                      ->keyBy('student_id');

        $students = $class->students;
        $present = $attendanceRecords->where('status', 'Hadir')->count();
        $izin    = $attendanceRecords->where('status', 'Izin')->count();
        $sakit   = $attendanceRecords->where('status', 'Sakit')->count();
        $alpa    = $attendanceRecords->where('status', 'Alpa')->count();

        return view('admin.attendance.attendance', compact(
            'class', 'students', 'attendanceRecords', 'date', 'present', 'izin', 'sakit', 'alpa'
        ));
    }

    public function history(Request $request)
    {
        $classId   = $request->input('class_id');
        $subjectId = $request->input('subject_id');
        $period    = $request->input('period', 'month');

        $today = Carbon::today();
        switch ($period) {
            case 'today':
                $from = $today->copy();
                $to = $today->copy();
                break;
            case 'week':
                $from = $today->copy()->startOfWeek();
                $to   = $today->copy()->endOfWeek();
                break;
            case 'semester':
                $from = $today->copy()->subMonths(6);
                $to   = $today->copy();
                break;
            case 'all':
                $from = null;
                $to = null;
                break;
            default: // 'month'
                $from = $today->copy()->startOfMonth();
                $to   = $today->copy()->endOfMonth();
        }

        // Query untuk menghitung summary absensi per siswa - TANPA DISTINCT
        $attQuery = Attendance::query()
            ->select([
                'attendances.student_id',
                DB::raw("SUM(CASE WHEN attendances.status = 'Hadir' THEN 1 ELSE 0 END) as hadir"),
                DB::raw("SUM(CASE WHEN attendances.status = 'Izin' THEN 1 ELSE 0 END) as izin"),
                DB::raw("SUM(CASE WHEN attendances.status = 'Sakit' THEN 1 ELSE 0 END) as sakit"),
                DB::raw("SUM(CASE WHEN attendances.status = 'Alpa' THEN 1 ELSE 0 END) as alpa"),
                DB::raw("COUNT(attendances.id) as total"),
            ])
            ->join('schedules', 'attendances.schedule_id', '=', 'schedules.id')
            ->when($classId, fn($q) => $q->where('schedules.class_id', $classId))
            ->when($subjectId, fn($q) => $q->where('schedules.subject_id', $subjectId))
            ->when($from && $to, fn($q) => $q->whereBetween('attendances.attendance_date', [$from->toDateString(), $to->toDateString()]))
            ->groupBy('attendances.student_id');

        $summaries = $attQuery->get();

        $attendanceSummary = $summaries->map(function ($row) {
            $row->student = Student::with('classes')->find($row->student_id);
            return $row;
        });

        $classes  = ClassModel::orderBy('grade')->orderBy('name')->get();
        $subjects = Subject::orderBy('name')->get();

        return view('admin.attendance.historyattendance', compact(
            'attendanceSummary','classes','subjects','classId','subjectId','period'
        ));
    }

    public function historyDetail($studentId, Request $request)
    {
        $student = Student::with(['classes'])->findOrFail($studentId);

        $from = $request->input('from');
        $to   = $request->input('to');

        $query = Attendance::with(['schedule.subject','schedule.class','schedule.teacher'])
            ->where('student_id', $studentId)
            ->orderBy('attendance_date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($from && $to) {
            $query->whereBetween('attendance_date', [$from, $to]);
        }

        $attendances = $query->get();

        return view('admin.attendance.detail', compact('student','attendances'));
    }

    /**
     * SOLUSI TERBAIK: Simpan record baru setiap kali tanpa cek duplikat
     * Tambahkan timestamp otomatis ke notes untuk membedakan entry
     */
    public function storeSingle(Request $request, $classId)
{
    $validator = Validator::make($request->all(), [
        'student_id' => 'required|integer|exists:students,id',
        'schedule_id' => 'required|integer|exists:schedules,id',
        'attendance_date' => 'required|date',
        'status' => 'required|in:Hadir,Izin,Sakit,Alpa',
        'notes' => 'nullable|string|max:1000',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
    }

    $data = $validator->validated();

    try {
        // Langsung create baru tanpa cek duplikat
        $attendance = Attendance::create([
            'student_id' => $data['student_id'],
            'schedule_id' => $data['schedule_id'],
            'attendance_date' => $data['attendance_date'],
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil disimpan.',
            'attendance' => $attendance
        ]);
        
    } catch (\Exception $ex) {
        return response()->json([
            'status' => 'error',
            'message' => 'Gagal menyimpan absensi: ' . $ex->getMessage()
        ], 500);
    }
}
}