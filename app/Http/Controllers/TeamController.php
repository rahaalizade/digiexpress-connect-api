<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TeamController extends Controller
{
    public function list(Request $request)
    {
        return Response::Success("Team list", Team::all());
    }

    public function get(Team $team)
    {
        return Response::Success("Team", $team->with("jobs")->first());
    }
}
