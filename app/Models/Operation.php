<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
