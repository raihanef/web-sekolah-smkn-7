<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolProfile extends Model
{
    protected $fillable = [
        'school_name',
        'welcome_message',
        'principal_speech',
        'history',
        'vision',
        'mission',
        'goals',
        'address',
        'phone',
        'email',
    ];
}
?>