<?php

namespace App\Services;

use App\Models\JobPosition;
use Illuminate\Support\Facades\Validator;

class JobService extends InternalService
{
    public function getJobsWithQuery($q = null, $team_id = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'team_id' => $team_id],
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = JobPosition::where(["active" => 1, "visible" => true])->with("team");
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
        return $list->get();
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        return JobPosition::where("active", 1)->with("team")->find($id);
    }
}
