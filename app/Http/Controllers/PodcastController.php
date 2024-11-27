<?php

namespace App\Http\Controllers;

use App\Services\PodcastService;
use App\Services\PostService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class PodcastController extends Controller
{
    protected PodcastService $podcast_service;

    public function __construct()
    {
        $this->podcast_service = new PodcastService();
    }

    public function list(Request $request)
    {
        /*
         * 11 Default
         * 33 Sort By CreatedAt
         * 44 Sort By Views
         * 55 Sort By Like
         */
        $validator = Validator::make(
            $request->all(),
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer', 'sort' => 'nullable|string|in:11,33,44,55']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Podcast list",
            $this->podcast_service->getPostsWithQuery(
                $request->get("q"), $request->get("team_id"), $request->get("sort")
            ));
    }

    public function get($podcast)
    {
        $validator = Validator::make(
            ['podcast' => $podcast],
            ['podcast' => 'required|integer|exists:podcasts,id']
        );

        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }

        $this->podcast_service->visit($podcast);

        return Response::Success("Podcast",
            $this->podcast_service->getOne($podcast)
        );
    }

    public function like($podcast)
    {
        $validator = Validator::make(
            ['podcast' => $podcast],
            ['podcast' => 'required|integer|exists:podcasts,id']
        );

        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }

        $this->podcast_service->like($podcast);

        return Response::Success("Podcast liked", []);
    }
}
