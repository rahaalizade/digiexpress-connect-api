<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Dynamic extends Model
{
    protected $appends = ['icon_url', 'image_url', "video_url", "video_thumbnail_url"];
    public function getIconUrlAttribute()
    {
        return $this->icon ? Storage::disk('s3')->url($this->icon) : null;
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? Storage::disk('s3')->url($this->image) : null;
    }

    public function getVideoUrlAttribute()
    {
        return $this->video ? Storage::disk('s3')->url($this->video) : null;
    }

    public function getVideoThumbnailUrlAttribute()
    {
        return $this->video_thumbnail ? Storage::disk('s3')->url($this->video_thumbnail) : null;
    }
}
