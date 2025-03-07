<?php

namespace App\Http\Controllers;

use App\Services\PaperService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class PapersController extends Controller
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

        return Response::Success("Papers list", $this->paper_service->getPapersWithQuery($request->get("q"), $request->get("category_id"), !(boolean)$request->get("flat")));
    }

    public function get($paper)
    {
        $validator = Validator::make(
            ['paper' => $paper],
            ['paper' => 'required|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Paper", $this->paper_service->getOne($paper));
    }
}
