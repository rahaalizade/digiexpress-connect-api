<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Services\FormService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class FormController extends Controller
{
    private $form_service;
    public function __construct()
    {
        $this->form_service = new FormService();
    }
    //api
    public function getBySlug(Request $request, $slug)
    {
        $validator = Validator::make(
            ['slug' => $slug],
            ['slug' => 'required|string|exists:forms,slug']
        );
        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }
        $form = $this->form_service->getOne($slug);
        if (!$form) {
            return Response::Failed("Form Not Found", [], 404);
        }
        return Response::Success("Form", $form);
    }

    public function submit(Request $request, $slug)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
            'data.*' => 'required',
        ]);
        if ($validator->fails()) {
            return Response::Failed($validator->messages(), 400);
        }
        $form = Form::where('slug', $slug)->first();
        if (!$form) {
            return Response::Failed("Form Not Found", [], 404);
        }
        $submission = $form->submissions()->create([
            'data' => $request->data,
            'ip_address' => $request->ip(),
            'locale' => $request->header('Accept-Language'),
        ]);
        return Response::Success("Submission Created", $submission);
    }
}
