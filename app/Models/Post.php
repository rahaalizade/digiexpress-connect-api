<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    protected $appends = ['cover_url', 'secondary_cover_url'];
    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover ? Storage::disk('s3')->url($this->cover) : null;
    }

    public function getSecondaryCoverUrlAttribute()
    {
        return $this->secondary_cover ? Storage::disk('s3')->url($this->secondary_cover) : null;
    }
}
