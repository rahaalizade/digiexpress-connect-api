<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Banner extends Model
{
    protected $appends = ['image_url', "image_mobile_url"];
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

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::disk('s3')->url($this->image) : null;
    }

    public function getImageMobileUrlAttribute()
    {
        return $this->image_mobile ? Storage::disk('s3')->url($this->image_mobile) : null;
    }
}
