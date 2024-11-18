<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobsPosition extends Model
{
    protected $table = 'job_positions';
    protected $appends = ['cover_url'];
    protected $hidden = ["cando_data"];
    protected $casts = ["cando_data" => "array"];
    public function team()
    {
        return $this->belongsTo(Team::class, "team_id");
    }

    public function getCoverUrlAttribute()
    {
        return $this->cover ? Storage::disk("s3")->url($this->cover) : null;
    }
}
