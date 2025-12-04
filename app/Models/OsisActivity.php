<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OsisActivity extends Model
{
    protected $table = 'osis_activities';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image',
        'activity_date',
        'location',
        'organizer',
        'created_by',
    ];

    protected $casts = [
        'activity_date' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
?>