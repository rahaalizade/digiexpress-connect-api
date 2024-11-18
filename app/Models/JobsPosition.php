<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class JobsPosition extends Model
{
    protected $table = 'job_positions';
    protected $hidden = ["cando_data"];
    protected $casts = ["cando_data" => "array"];
    public function team()
    {
        return $this->belongsTo(Team::class, "team_id");
    }

    public function getCoverAttribute($value)
    {
        if ($value) {
            return Storage::disk("s3")->url($value);
        }
        return null;
    }
}
