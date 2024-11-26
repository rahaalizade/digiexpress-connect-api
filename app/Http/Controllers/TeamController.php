<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Services\PostService;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    protected TeamService $team_service;

    public function __construct()
    {
        $this->team_service = new TeamService();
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

        return Response::Success("Team list", $this->team_service->getPostsWithQuery($request->get("q"), $request->get("team_id")));
    }

    public function get($team)
    {
        $validator = Validator::make(
            ['team' => $team],
            ['team' => 'required|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Team", $this->team_service->getOne($team));
    }
}
