<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function news()
    {
        return $this->hasMany(News::class, 'author_id');
    }

    public function osisActivities()
    {
        return $this->hasMany(OsisActivity::class, 'created_by');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
?>