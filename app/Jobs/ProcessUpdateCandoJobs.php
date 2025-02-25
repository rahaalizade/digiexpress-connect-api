<?php

namespace App\Jobs;

use App\Exceptions\CandoException;
use App\Models\JobPosition;
use App\Models\Team;
use App\Services\CandoService;

class ProcessUpdateCandoJobs
{
    public CandoService $service;

    public function __invoke($x)
    {
        $this->service = new CandoService();
        return $this->handle();
    }

    public function __construct()
    {
        $this->service = new CandoService();
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $departments = $this->service->GetDepartments();
        if (@$departments["data"]) {
            foreach ($departments["data"]["departmentList"] as $dep) {
                $team = Team::where("cando_id", $dep["id"])->first();
                if ($team) {
                    $team->name = $dep["title"];
                } else {
                    $team = new Team();
                    $team->cando_id = $dep["id"];
                    $team->name = $dep["title"];
                }
                $team->save();
            }
        } else {
            return CandoException::class;
        }

        $jobs = $this->service->GetJobsList();
        $candoIds = [];
        if (@$jobs["data"]) {
            foreach ($jobs["data"]["jobs"] as $job) {
                $jData = @$this->service->GetJob($job["id"])["data"];
                if (!$jData){
                    return [];
                }
                $j = JobPosition::where("cando_id", $job["id"])->first();
                if (!$j) {
                    $j = new JobPosition();
                }
                $department = Team::where("cando_id", @$jData["department"]["id"])->first();
                if ($department){
                    $j->cando_data = @$jData;
                    $j->cando_id = @$job["id"];
                    $j->name = @$job["title"];
                    $j->team_id = $department->id;
                    $j->name_en = @$job["title"];
                    $j->cando_url = @$job["redirectUrl"];
                    $j->working_days = @$jData["workType"]["name"];
                    $j->gender = @$jData["preferredGender"]["name"];
                    $j->level = @$jData["seniorityLevel"]["name"];
                    $j->location = @$jData["city"]["name"];
                    $j->age = @$jData["minAge"] . " - " . @$jData["maxAge"];
                    $j->body = @$jData["description"];
                    $j->save();
                }
                $candoIds[] = @$job["id"];
            }
            foreach (JobPosition::all() as $dkxJob) {
                if (!in_array($dkxJob->cando_id, $candoIds)) {
                    $dkxJob->active = false;
                    $dkxJob->save();
                }
            }
        } else {
            return CandoException::class;
        }
//        return $this->service->GetJobsList();
//        return $this->service->GetJob(413);
    }
}
