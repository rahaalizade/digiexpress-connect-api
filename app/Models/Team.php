<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Team extends Model
{
    public function jobs()
    {
        return $this->hasMany(JobsPosition::class);
    }

    public function getCoverAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }

    public function getManagerImageAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }
}
