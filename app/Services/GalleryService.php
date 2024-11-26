<?php

namespace App\Services;

use App\Models\Gallery;
use Illuminate\Support\Facades\Validator;

class GalleryService extends InternalService
{
    public function getGalleriesWithQuery($q = null, $team_id = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'team_id' => $team_id],
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Gallery::with(["team" => function ($query) {
            $query->select("id", "name", "cover");
        }]);
        if ($q) {
            $list->where(function ($query) use ($q) {
                $query->where("title", "like", "%" . $q . "%")
                    ->orWhere("description", "like", "%" . $q . "%");
            });
        }

        if ($team_id) {
            $list->where("team_id", $team_id);
        }
        return $list->simplePaginate(50);
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        return Gallery::with(["team" => function ($query) {
            $query->select("id", "name", "cover");
        }])->find($id);
    }

    public function visit($post_id)
    {
        $post = Gallery::find($post_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid post ID');
        }
        $post->increment("views");
    }

    public function like($gallery_id)
    {
        $post = Gallery::find($gallery_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid Gallery ID');
        }
        $post->increment("likes");
    }
}
