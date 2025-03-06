<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paper extends Model
{
    protected $fillable = [
        'name',
        'about',
        'file',
        'active',
        'visible',
        'extra',
        'priority',
    ];
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
