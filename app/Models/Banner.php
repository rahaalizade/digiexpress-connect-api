<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        "page",
        "section",
        "image",
        "type",
        "link",
        "active",
    ];
    public const TYPES = [
        "A" => "A: 1,600px * 64px", // 1,600px * 64px
        "B" => "B: 2464px * 424px", // 2464px * 424px
        "C" => "C: 856px * 428px", // 856px * 428px
        "X" => "Unknown (Free)",
    ];
}
