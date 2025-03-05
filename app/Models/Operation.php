<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Operation extends Model
{
    protected $fillable = [
        'title',
        'description',
        'cover',
        'slug',
        'buttons',
        'extra',
    ];

    protected $casts = [
        'buttons' => 'array',
        'extra' => 'array',
    ];


    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }
}
