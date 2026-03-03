<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriberRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:subscribers,email,' . $this->route('subscriberId'),
            'name'  => 'required|string|min:2|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Користувач з таким email вже існує.',
            'email.required' => 'Email є обовʼязковим полем.',
            'name.required' => 'Імʼя не може бути порожнім.',
        ];
    }
}
