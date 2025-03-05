<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Operation extends Model
{
    protected $appends = ['video_url'];
    protected $fillable = [
        'title',
        'description',
        'cover',
        'slug',
        'buttons',
        'extra',
    ];

    protected $casts = [
        'buttons' => 'array',
        'extra' => 'array',
    ];


    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getVideoUrlAttribute()
    {
        return $this->video ? Storage::disk('s3')->url($this->video) : null;
    }
}
