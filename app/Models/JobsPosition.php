<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobsPosition extends Model
{
    protected $table = 'job_positions';
    protected $hidden = ["cando_data"];
    protected $casts = ["cando_data" => "array"];
    public function team()
    {
        return $this->belongsTo(Team::class, "team_id");
    }
}
