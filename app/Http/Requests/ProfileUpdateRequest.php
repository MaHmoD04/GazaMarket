<?php

namespace App\Http\Requests;

use App\Support\AccountRules;
use Illuminate\Foundation\Http\FormRequest;

class ProfileUpdateRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        AccountRules::normalize($this);
    }

    public function rules(): array
    {
        return AccountRules::identity($this->user());
    }
}
