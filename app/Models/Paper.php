<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Paper extends Model
{
    protected  $appends = ['file_url'];
    protected $fillable = [
        'name',
        'about',
        'file',
        'active',
        'visible',
        'extra',
        'priority',
    ];
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getFileUrlAttribute()
    {
        return $this->file ? Storage::disk('s3')->url($this->file) : null;
    }
}
