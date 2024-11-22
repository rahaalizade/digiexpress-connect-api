<?php

namespace App\Http\Controllers;

use App\Models\JobPosition;
use App\Services\JobService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class JobsController extends Controller
{
    protected JobService $job_service;

    public function __construct()
    {
        $this->job_service = new JobService();
    }

    public function list()
    {
        return Response::Success("Jobs list",
            JobPosition::where("active", 1)->with("team")->get()
        );
    }

    public function allList(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Jobs list",
            $this->job_service->getJobsWithQuery(
                $request->get("q"), $request->get("team_id")
            ));
    }

    public function get($jobsPosition)
    {
        $validator = Validator::make(
            ['jobsPosition' => $jobsPosition],
            ['jobsPosition' => 'required|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Job",
            $this->job_service->getOne($jobsPosition)
        );
    }
}
