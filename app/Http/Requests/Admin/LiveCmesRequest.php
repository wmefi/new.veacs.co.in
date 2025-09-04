<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LiveCmesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('PUT')) {
            return [
                'cme_category' => 'required',
                'cme_description' => 'required',
                'cme_image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
                'visibility' => 'required|in:yes,no',
            ];
        } elseif ($this->isMethod('post')) {
            return [
                'cme_category' => 'required',
                'cme_description' => 'required',
                'cme_image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
                'visibility' => 'required|in:yes,no',
            ];
        }

        return [];
    }

    public function attributes(): array
    {
        return [
            'cme_category'=> 'CME Category',
            'cme_description'=> 'CME Description',
            'cme_image' => 'CME Image',
            'visibility' => 'Visibility',
        ];
    }
}
