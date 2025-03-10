<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Guideline extends Model
{
    protected $fillable = [
        'title',
        'description',
        'slug',
        'content',
    ];
    public function populate($val): array
    {
        $sections = [];
        foreach (@$val ?? [] as $section) {
            $section["icon_url"] = $section["icon"] ? Storage::disk("s3")->url($section["icon"]) : null;
            $sections[] = $section;
        }
        return $sections;
    }

    public function content(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->populate(json_decode($value, true) ?? []),
            set: fn($value) => json_encode($value, JSON_UNESCAPED_UNICODE)
        );
    }
}
