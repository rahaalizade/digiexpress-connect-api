<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SliderController extends Controller
{
    public function list(Request $request)
    {
        $sliders = Slider::query();
        if ($request->get("page")) {
            $sliders->where("page", $request->get("page"));
        }
        return Response::Success("Slider list", $sliders->get());
    }
}
