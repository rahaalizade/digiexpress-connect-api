<?php

namespace App\Http\Controllers;

use App\Models\Guideline;
use App\Models\TechnicalDoc;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class TechnicalDocController extends Controller
{
    public function list(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['q' => 'nullable|string|max:255', 'category_id' => 'nullable|integer', "flat" => "nullable|string"]
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Technical docs list", TechnicalDoc::all());
    }

    public function get($technical_doc)
    {
        $validator = Validator::make(
            ['technical_doc' => $technical_doc],
            ['technical_doc' => 'required|string']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Technical doc", TechnicalDoc::where("slug", $technical_doc)->first());
    }

}
