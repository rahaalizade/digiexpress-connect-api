<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\OperationService;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class OperationController extends Controller
{
    protected OperationService $operation_service;

    public function __construct()
    {
        $this->operation_service = new OperationService();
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

        return Response::Success("Operations list", $this->operation_service->getOperationsWithQuery($request->get("q"), $request->get("category_id")), !(boolean)$request->get("flat"));
    }

    public function get($operation)
    {
        $validator = Validator::make(
            ['operation' => $operation],
            ['operation' => 'required|integer']
        );

        if ($validator->fails()) {
            return Response::Failed("Invalid input parameters", 400);
        }

        return Response::Success("Operation", $this->operation_service->getOne($operation));
    }

    public function categoryList()
    {
        return Response::Success("Categories list", Category::where("visible", true)->get());
    }
}
