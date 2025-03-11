<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TechnicalDoc extends Model
{
    protected $fillable = [
        'title',
        'description',
        'slug',
        'content',
    ];
    public function populate($val): array
    {
        $topics = [];
        foreach (@$val ?? [] as $topic) {
            if (@$topic["sub_topics"] && count(@$topic["sub_topics"])) {
                $subTopics = [];
                foreach (@$topic["sub_topics"] as $subTopic) {
                    $subTopic["icon_url"] = @$subTopic["icon"] ? Storage::disk("s3")->url($subTopic["icon"]) : null;
                    $subTopics[] = $subTopic;
                }
                $topic["sub_topics"] = $subTopics;
            }
            $topics[] = $topic;
        }
        return $topics;
    }

    public function content(): Attribute
    {
        return Attribute::make(
            get: fn($value) => $this->populate(json_decode($value, true) ?? []),
            set: fn($value) => json_encode($value, JSON_UNESCAPED_UNICODE)
        );
    }

}
