<?php

namespace App\Http\Controllers;

use App\Models\Lottery;
use App\Models\TechnicalDoc;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class LotteryController extends Controller
{
    public function q(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['code' => 'required|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }
        $lottery = Lottery::where("lottery_number", $request->code)->first();
        if (!$lottery) {
            return Response::Failed("Chance not found", 404);
        }

        return Response::Success("Technical doc", $lottery);
    }

    public function chance(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'count' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }
        $lottery = Lottery::all()->random($request->count);
        if (!$lottery) {
            return Response::Failed("Chance not found", 404);
        }

        return Response::Success("Technical doc", $lottery);
    }
}
