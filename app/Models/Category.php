<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function operations()
    {
        return $this->hasMany(Operation::class);
    }

    public function papers()
    {
        return $this->hasMany(Paper::class);
    }
}
