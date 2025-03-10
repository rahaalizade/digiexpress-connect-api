<?php

namespace App\Http\Controllers;

use App\Models\Guideline;
use App\Services\PaperService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class GuidelineController extends Controller
{
    protected PaperService $paper_service;

    public function __construct()
    {
        $this->paper_service = new PaperService();
    }

    public function list(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            ['q' => 'nullable|string|max:255', 'category_id' => 'nullable|integer', "flat" => "nullable|string"]
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Papers list", Guideline::all());
    }

    public function get($guideline)
    {
        $validator = Validator::make(
            ['guideline' => $guideline],
            ['guideline' => 'required|string']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Paper", Guideline::where("slug", $guideline)->first());
    }
}
