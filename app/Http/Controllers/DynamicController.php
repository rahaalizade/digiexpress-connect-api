<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Dynamic;
use App\Models\Operation;
use App\Models\Page;
use App\Models\Paper;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DynamicController extends Controller
{
    public function pageInformation(Request $request, $page)
    {
        $page = strtoupper(strtolower($page));
        $page = str_replace(' ', '', $page);
        if (!in_array($page, array_keys(Page::PAGES))) {
            return Response::Failed("Page Not Found", [], 404);
        }

        $dynamics = Dynamic::where("page", $page)->orWhereIn("page", [Page::TEXT, Page::GENERAL])
            ->orderBy("priority", "ASC")
            ->get();
        $banners = Banner::where("page", $page)->get();
        $slider = Slider::where("page", $page)->get();

        return Response::Success("Page Content", [
            "content" => $dynamics,
            "banner" => $banners,
            "slider" => $slider,
        ]);
    }

    public function upload(Request $request)
    {
        try {
            $request->validate([
                'file' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
            ]);

            $file = $request->file('file');

            $slug = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . Str::random(10);
            $filePath = 'uploads/' . $slug . '.' . $file->getClientOriginalExtension();
            Storage::disk('s3')->put($filePath, file_get_contents($file), 'private');

            return Response::Success("File Uploaded", [
                'slug' => $slug,
                "url" => Storage::disk('s3')->temporaryUrl($filePath, now()->addMinutes(15)),
            ]);
        } catch (\Exception $e) {
            return Response::Failed($e->getMessage(), ['error' => 'File upload failed', 'message' => $e->getMessage()], 500);
        }
    }
}
