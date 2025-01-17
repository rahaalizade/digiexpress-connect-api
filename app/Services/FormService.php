<?php

namespace App\Services;

use App\Models\Form;
use App\Models\Podcast;
use Illuminate\Support\Facades\Validator;

class FormService extends InternalService
{
    public function getOne($slug)
    {
        return Form::where('slug', $slug)->first()->makeHidden(['created_at', 'updated_at']);
    }
}
