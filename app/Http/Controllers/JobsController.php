<?php

namespace App\Http\Controllers;

use App\Models\JobsPosition;
use App\Models\Team;
use Illuminate\Http\Response;

class JobsController extends Controller
{
    public function list()
    {
        return Response::Success("Jobs list", JobsPosition::where("active", 1)->with("team")->get());
    }

    public function get(JobsPosition $jobsPosition)
    {
        return Response::Success("Job", $jobsPosition->with("team")->first());
    }
}
