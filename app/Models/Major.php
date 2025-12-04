<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Major extends Model
{
    protected $fillable = [
        'name',
        'description',
        'head_of_major',
    ];

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function classes()
    {
        return $this->hasMany(ClassModel::class, 'major_id');
    }
}
?>