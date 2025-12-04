<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'author_id',
        'published_at',
        'is_published',
        'views',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (!$news->slug) {
                // bikin slug unik
                $baseSlug = Str::slug($news->title);
                $slug = $baseSlug;
                $counter = 1;

                // cek kalau sudah ada di DB
                while (static::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $news->slug = $slug;
            }

            // default views kalau null
            if ($news->views === null) {
                $news->views = 0;
            }
        });
    }
}
