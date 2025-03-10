<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Operation extends Model
{
    protected $appends = ['video_url'];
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

    public function getVideoUrlAttribute()
    {
        return $this->video ? Storage::disk('s3')->url($this->video) : null;
    }

    public function pupolate($val): array
    {
        $buttons = [];
        foreach (@$val ?? [] as $button) {
            $buttons[] = [
                'name' => @$button['name'],
                'link' => @$button['link'],
                'type' => @$button['type'],
                'icon' => @$button['icon'],
                'icon_url' => @$button['icon'] ? Storage::disk('s3')->url(@$button['icon']) : null,
            ];
        }
        return $buttons;
    }

    public function buttons(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->pupolate(json_decode($value, true) ?? []),
            set: fn($value) => json_encode($value, JSON_UNESCAPED_UNICODE)
        );
    }
}
