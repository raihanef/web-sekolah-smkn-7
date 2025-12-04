<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\OsisController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminOsisController;
use App\Http\Controllers\Admin\AdminTeacherController;
use App\Http\Controllers\Admin\AdminStudentController;
use App\Http\Controllers\Admin\AdminSubjectController;
use App\Http\Controllers\Admin\AdminClassController;
use App\Http\Controllers\Admin\AdminAttendanceController;
use App\Http\Controllers\AuthController; // ini yang kamu pakai
use App\Http\Controllers\Admin\AdminScheduleController;

// ================== Public (User) ==================

Route::get('/', [HomeController::class, 'index'])->name('home');

// halaman profil sekolah
Route::get('/sejarah', [HomeController::class, 'history'])->name('history');
Route::get('/visi-misi', [HomeController::class, 'visionMission'])->name('vision-mission');
Route::get('/jurusan', [HomeController::class, 'majors'])->name('majors');
Route::get('/tugas-tujuan', [HomeController::class, 'goals'])->name('goals');

// berita
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

// kegiatan OSIS
Route::get('/osis', [OsisController::class, 'index'])->name('osis.index');
Route::get('/osis/{slug}', [OsisController::class, 'show'])->name('osis.show');

// data guru & siswa
Route::get('/guru', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/siswa', [StudentController::class, 'index'])->name('students.index');

// ============ AUTH ============

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process')
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ================== Admin ==================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('news', AdminNewsController::class);
        Route::resource('osis', AdminOsisController::class);
        Route::resource('teachers', AdminTeacherController::class);
        Route::resource('students', AdminStudentController::class);
        Route::resource('subjects', AdminSubjectController::class);
        Route::resource('classes', AdminClassController::class);
        Route::resource('attendance', AdminAttendanceController::class)->except(['show']);
        Route::get('/attendance', [AdminAttendanceController::class, 'index'])
        ->name('attendance.index');

     Route::get('/attendance/class/{id}', [AdminAttendanceController::class, 'attendanceClass'])
        ->name('attendance.class');
Route::post('/attendance/class/{id}/store', [AdminAttendanceController::class, 'store'])
    ->name('admin.attendance.store');
    
        Route::get('classes/{class}/students', [AdminClassController::class, 'students'])
            ->name('classes.students');
        Route::post('/classes/{class}/students', [AdminClassController::class, 'storeStudents'])
            ->name('classes.students.store');
            Route::delete('classes/{class}/students/{student}', [AdminClassController::class, 'removeStudent'])
            ->name('classes.students.remove');
            // daftar jadwal index
Route::get('schedules', [AdminScheduleController::class, 'index'])->name('schedules.index');

// route untuk create / store / edit / update / destroy HARUS diletakkan sebelum route dinamis {classId}
Route::get('schedules/create', [AdminScheduleController::class, 'create'])->name('schedules.create');
Route::post('schedules', [AdminScheduleController::class, 'store'])->name('schedules.store');
Route::get('schedules/{id}/edit', [AdminScheduleController::class, 'edit'])->name('schedules.edit');
Route::put('schedules/{id}', [AdminScheduleController::class, 'update'])->name('schedules.update');
Route::delete('schedules/{id}', [AdminScheduleController::class, 'destroy'])->name('schedules.destroy');

// setelah rute statis, baru rute show per kelas (dinamis)
Route::get('schedules/{classId}', [AdminScheduleController::class, 'show'])->name('schedules.show');

// Riwayat Absensi (index + detail per siswa)
Route::get('attendance/history', [AdminAttendanceController::class, 'history'])->name('attendance.history');
Route::get('attendance/history/{studentId}', [AdminAttendanceController::class, 'historyDetail'])->name('attendance.detail');
Route::post('attendance/class/{classId}/save-single', [AdminAttendanceController::class, 'storeSingle'])
    ->name('attendance.storeSingle');
    });
