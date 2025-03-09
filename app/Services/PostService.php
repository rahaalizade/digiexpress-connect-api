<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\Validator;

class PostService extends InternalService
{
    public function getPostsWithQuery($q = null, $category_id = null, $sort = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'category_id' => $category_id, 'sort' => $sort],
            ['q' => 'nullable|string|max:255', 'category_id' => 'nullable|integer', 'sort' => 'nullable|string|in:11,33,44,55']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Post::where("published", true)
            ->with([
                "categories" => function ($query) {
                    $query->select("categories.id", "categories.name", "categories.slug");
                },
                "author" => function ($query) {
                    $query->select("users.id", "users.name");
                }
            ]);

        if ($q) {
            $list->where(function ($query) use ($q) {
                $query->where("title", "ilike", "%" . $q . "%")
                    ->orWhere("body", "ilike", "%" . $q . "%");
            });
        }

        if ($category_id) {
            $list->whereHas("categories", function ($query) use ($category_id) {
                $query->where("categories.id", $category_id);
            });
        }

        if ($sort) {
            switch ($sort) {
                case 33:
                    $list->orderBy("posts.created_at", "desc");
                    break;
                case 44:
                    $list->orderBy("posts.views", "desc");
                    break;
                case 55:
                    $list->orderBy("posts.likes", "desc");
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

        $post = Post::where("published", true)
            ->with(["categories:id,name,slug", "author:id,name"])
            ->find($id);

        if (!$post) {
            return null;
        }

        $categoryIds = $post->categories->pluck('id')->toArray();

        $relatedPosts = Post::where("published", true)
            ->where("id", "!=", $id)
            ->whereHas("categories", function ($query) use ($categoryIds) {
                $query->whereIn("categories.id", $categoryIds);
            })
            ->with(["categories:id,name,slug", "author:id,name"])
            ->limit(5)
            ->get();

        $post->related = $relatedPosts;
        return $post;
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
