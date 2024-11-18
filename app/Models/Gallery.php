<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Gallery extends Model
{
    public function team()
    {
        return $this->belongsTo(Team::class, "team_id");
    }

    public function getImageAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }
}
