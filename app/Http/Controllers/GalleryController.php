<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class GalleryController extends Controller
{
    public function list(Request $request)
    {
        $gallery = Gallery::query();
        if ($request->get("team_id") != null){
            $gallery->where("team_id", $request->get("team_id"));
        }
        return Response::Success("Gallery list", $gallery->with("team")->get());
    }

    public function get(Gallery $gallery)
    {
        return Response::Success("Gallery", $gallery->with("team")->first());
    }
}
