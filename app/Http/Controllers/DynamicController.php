<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Dynamic;
use App\Models\Page;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DynamicController extends Controller
{
    public function pageInformation(Request $request, $page)
    {
        $page = strtoupper(strtolower($page));
        $page = str_replace(' ', '', $page);
        if (!in_array($page, array_keys(Page::PAGES))){
            return Response::Failed("Page Not Found", [], 404);
        }

        $dynamics = Dynamic::where("page", $page)->orWhereIn("page", [Page::TEXT, Page::GENERAL])->get();
        $banners = Banner::where("page", $page)->get();
        $slider = Slider::where("page", $page)->get();

        return Response::Success("Page Content", [
            "content" => $dynamics,
            "banner" => $banners,
            "slider" => $slider,
        ]);
    }
}
