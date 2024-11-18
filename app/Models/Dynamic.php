<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dynamic extends Model
{
    public function getIconAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }

    public function getImageAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }
}
