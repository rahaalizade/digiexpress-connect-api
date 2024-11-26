<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Services\GalleryService;
use App\Services\TeamService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class GalleryController extends Controller
{
    protected GalleryService $gallery_service;

    public function __construct()
    {
        $this->gallery_service = new GalleryService();
    }

    public function list(Request $request)
    {
        return Response::Success("Gallery list", $this->gallery_service->getGalleriesWithQuery($request->get("q"), $request->get("team_id")));
    }

    public function get(Gallery $gallery)
    {
        return Response::Success("Gallery", $this->gallery_service->getOne($gallery->id));
    }

    public function like($gallery)
    {
        $validator = Validator::make(
            ['gallery' => $gallery],
            ['gallery' => 'required|integer|exists:galleries,id']
        );

        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }

        $this->gallery_service->like($gallery);

        return Response::Success("Podcast liked", []);
    }

}
