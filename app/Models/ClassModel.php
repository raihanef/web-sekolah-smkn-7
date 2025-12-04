<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassModel extends Model
{
    protected $table = 'classes';

    protected $fillable = [
        'name',
        'grade',
        'major_id',
        'homeroom_teacher_id',
        'academic_year',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function homeroomTeacher()
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function students()
    {
        return $this->belongsToMany(
            Student::class,      // model relasi
            'student_class',     // tabel pivot
            'class_id',          // FK ke tabel classes di pivot
            'student_id'         // FK ke tabel students di pivot
        )->withPivot('academic_year')
        ->withTimestamps();
    }


    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }
}
