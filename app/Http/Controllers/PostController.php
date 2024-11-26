<?php

namespace App\Http\Controllers;

use App\Services\JobService;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    protected PostService $post_service;

    public function __construct()
    {
        $this->post_service = new PostService();
    }

    public function list(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Post list",
            $this->post_service->getPostsWithQuery(
                $request->get("q"), $request->get("team_id")
            ));
    }

    public function get($post)
    {
        $validator = Validator::make(
            ['post' => $post],
            ['post' => 'required|integer|exists:posts,id']
        );

        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }

        $this->post_service->visit($post);

        return Response::Success("Job",
            $this->post_service->getOne($post)
        );
    }

    public function like($post)
    {
        $validator = Validator::make(
            ['post' => $post],
            ['post' => 'required|integer|exists:posts,id']
        );

        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }

        $this->post_service->like($post);

        return Response::Success("Post liked", []);
    }
}
