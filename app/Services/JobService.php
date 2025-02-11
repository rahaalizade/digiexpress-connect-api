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
                $query->where("name", "ilike", "%" . $q . "%")
                    ->orWhere("name_en", "ilike", "%" . $q . "%")
                    ->orWhere("body", "ilike", "%" . $q . "%")
                    ->orWhere("description", "ilike", "%" . $q . "%");
            });
        }

        if ($team_id) {
            $list->where("team_id", $team_id);
        }
        return $list->orderBy("priority", "ASC")->get();
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }
        return JobPosition::where("active", 1)->with("team")->find($id);
    }
}
