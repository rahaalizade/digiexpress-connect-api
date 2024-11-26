<?php

namespace App\Services;

use App\Models\JobPosition;
use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class PostService extends InternalService
{
    public function getPostsWithQuery($q = null, $team_id = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'team_id' => $team_id],
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Post::where("published", true)->with(["team" => function ($query) {
            $query->select("id", "name","cover");
        }, "author" => function ($query) {
            $query->select("id", "name");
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
        return $list->simplePaginate(20);
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        return Post::where("published", true)->with(["team" => function ($query) {
            $query->select("id", "name","cover");
        }, "author" => function ($query) {
            $query->select("id", "name");
        }])->find($id);
    }

    public function visit($post_id)
    {
        $post = Post::find($post_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid post ID');
        }
        $post->increment("views");
    }

    public function like($post_id)
    {
        $post = Post::find($post_id);
        if (!$post) {
            throw new \InvalidArgumentException('Invalid post ID');
        }
        $post->increment("likes");
    }
}
