<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceHistory extends Model
{
    public $timestamps = false; // kita hanya pakai created_at
    protected $fillable = [
        'attendance_id','student_id','schedule_id','attendance_date','status','notes','recorded_by','created_at'
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
