<?php

namespace App\Services;

use App\Models\JobPosition;
use App\Models\Post;
use App\Models\Team;
use Illuminate\Support\Facades\Validator;

class TeamService extends InternalService
{
    public function getTeamsWithQuery($q = null, $team_id = null)
    {
        $validator = Validator::make(
            ['q' => $q, 'team_id' => $team_id],
            ['q' => 'nullable|string|max:255', 'team_id' => 'nullable|integer']
        );

        if ($validator->fails()) {
            throw new \InvalidArgumentException('Invalid input parameters');
        }

        $list = Team::where("visible", true);
        if ($q) {
            $list->where(function($query) use ($q) {
                $query->where("name", "ilike", "%" . $q . "%")
                    ->orWhere("name_en", "ilike", "%" . $q . "%")
                    ->orWhere("description", "ilike", "%" . $q . "%");
            });
        }

        if ($team_id) {
            $list->where("team_id", $team_id);
        }
        return $list->orderBy("priority", "ASC")->with("sub_teams")->get();
    }

    public function getOne($id)
    {
        if (!is_numeric($id)) {
            throw new \InvalidArgumentException('Invalid ID');
        }

        return Team::with("jobs", "jobs.team")->find($id);
    }
}
