<?php

namespace App\Services;

use App\Models\Podcast;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class PodcastService extends InternalService
{
    public function getPostsWithQuery($q = null, $team_id = null, $sort = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'team_id' => $team_id, 'sort' => $sort],
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer', 'sort' => 'nullable|string|in:11,33,44,55']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Podcast::where("published", true)->with(["team" => function ($query) {
            $query->select("id", "name","cover");
        }]);
        if ($q) {
            $list->where(function ($query) use ($q) {
                $query->where("name", "like", "%" . $q . "%")
                    ->orWhere("name_en", "like", "%" . $q . "%")
                    ->orWhere("body", "like", "%" . $q . "%")
                    ->orWhere("description", "like", "%" . $q . "%");
            });
        }

        if ($team_id) {
            $list->where("team_id", $team_id);
        }

        if ($sort) {
            switch ($sort) {
                case 33:
                    $list->orderBy("created_at", "desc");
                    break;
                case 44:
                    $list->orderBy("views", "desc");
                    break;
                case 55:
                    $list->orderBy("likes", "desc");
                    break;
                default:
                    break;
            }
        }
        return $list->paginate(20);
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }

        $podcast = Podcast::where("published", true)->with(["team" => function ($query) {
            $query->select("id", "name","cover");
        }])->find($id);

        $podcast->related = $podcast->team->podcasts()->where("id", "!=", $id)->where("published", true)
            ->orderBy("id", "DESC")->with(["team" => function ($query) {
                $query->select("id", "name", "cover");
            }, "author" => function ($query) {
                $query->select("id", "name");
            }])->get()->take(4);

        return $podcast;
    }

    public function visit($post_id)
    {
        $post = Podcast::find($post_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid post ID');
        }
        $post->increment("views");
    }

    public function like($post_id)
    {
        $post = Podcast::find($post_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid post ID');
        }
        $post->increment("likes");
    }
}
