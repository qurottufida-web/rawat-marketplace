<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:20'],
            'phone' => ['required', 'string', 'max:120'], // nomor HP atau email pemesan
            'name' => ['required', 'string', 'min:2', 'max:60'],
            'rating' => ['required', 'numeric', 'between:1,5', 'multiple_of:0.5'],
            'comment' => ['required', 'string', 'min:10', 'max:600', 'not_regex:/https?:\/\//i'],
            'website' => ['nullable', 'max:0'], // honeypot anti-bot
        ];
    }
}
