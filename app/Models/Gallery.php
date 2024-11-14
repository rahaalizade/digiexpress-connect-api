<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public function team()
    {
        return $this->belongsTo(Team::class, "team_id");
    }
}
