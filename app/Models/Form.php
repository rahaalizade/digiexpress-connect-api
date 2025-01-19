<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Form extends Model
{
    protected $appends = ['image_url'];
    protected $casts = [
        'schema' => 'array',
    ];
    public function submissions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function getCountOfSubmissionsAttribute(): int
    {
        return $this->submissions()->count();
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::disk('s3')->temporaryUrl($this->image, now()->addMinutes(5))
            : null;
    }
}
