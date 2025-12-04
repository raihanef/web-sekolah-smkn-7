<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'name',
        'email',
        'phone',
        'address',
        'photo',
        'birth_date',
        'gender',
        'major_id',
        'admission_year',
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function classes()
    {
        return $this->belongsToMany(
            ClassModel::class,   // model relasi
            'student_class',     // nama tabel pivot
            'student_id',        // FK ke tabel students di pivot
            'class_id'           // FK ke tabel classes di pivot
        )->withPivot('academic_year')
        ->withTimestamps();
    }


    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
?>