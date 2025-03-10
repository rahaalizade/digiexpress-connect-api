<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Slider extends Model
{
    protected $appends = ["image_url", "image_mobile_url"];
    protected $fillable = ["image"];

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::disk("s3")->url($this->image) : null;
    }

    public function getImageMobileUrlAttribute()
    {
        return $this->image_mobile ? Storage::disk("s3")->url($this->image_mobile) : null;
    }
}
