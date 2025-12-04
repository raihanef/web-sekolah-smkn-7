<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = [
        'nip',
        'name',
        'email',
        'phone',
        'address',
        'photo',
        'qualification',
        'hire_date',
        'major_id', // ← tambahin ini kalau kolomnya ada
    ];

     protected $casts = [
        'hire_date' => 'date',   // 👈 TAMBAHKAN INI
    ];

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function homeroomClasses()
    {
        return $this->hasMany(ClassModel::class, 'homeroom_teacher_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }

    // ← INI YANG KURANG
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id');
    }
}
