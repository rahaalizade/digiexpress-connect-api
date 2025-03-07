<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Team extends Model
{
    protected $appends = ['cover_url', 'manager_image_url', 'chart_url'];

    public function jobs()
    {
        return $this->hasMany(JobPosition::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function podcasts()
    {
        return $this->hasMany(Podcast::class);
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover ? Storage::disk('s3')->url($this->cover) : null;
    }

    public function getManagerImageUrlAttribute()
    {
        return $this->manager_image ? Storage::disk('s3')->url($this->manager_image) : null;
    }

    public function getChartUrlAttribute()
    {
        return $this->chart ? Storage::disk('s3')->url($this->chart) : null;
    }

    public function sub_teams()
    {
        return $this->hasMany(SubTeam::class);
    }
}
