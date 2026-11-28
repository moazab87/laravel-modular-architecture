<?php

namespace Modules\Reviews\Http;

use Illuminate\Foundation\Http\FormRequest;

final class StoreReviewRequest extends FormRequest
{
    public function validationData(): array
    {
        return $this->isJson() ? $this->json()->all() : $this->request->all();
    }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer:strict', 'between:1,5'],
            'comment' => ['required', 'string', 'max:500'],
        ];
    }
}
