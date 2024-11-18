<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    protected $fillable = [
        "page",
        "section",
        "image",
        "type",
        "link",
        "active",
    ];
    public const TYPES = [
        "A" => "A: 1,600px * 64px", // 1,600px * 64px
        "B" => "B: 2464px * 424px", // 2464px * 424px
        "C" => "C: 856px * 428px", // 856px * 428px
        "X" => "Unknown (Free)",
    ];

    public function getImageAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }

    public function getImageMobileAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }
}
