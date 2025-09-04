<?php

namespace App\Http\Requests\Admin;

use App\Models\Photos;
use Illuminate\Foundation\Http\FormRequest;

class PhotosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('PUT')) {
            $rules = [
                'photo_name' => 'required|string|max:255',
                'image' => 'nullable|mimes:jpg,jpeg,png|max:5120',
                'visibility' => 'required|in:yes,no',
            ];
        } elseif ($this->isMethod('post')) {
            $rules = [
                'photo_name_1' => 'required|string|max:255',
                'image_1' => 'required|mimes:jpg,jpeg,png|max:5120',
                'visibility' => 'required|in:yes,no',
            ];
        }

        for ($i = 2; $i <= 5; $i++) {
            $rules["photo_name_$i"] = 'nullable|string|max:255';
            $rules["image_$i"] = 'nullable|mimes:jpg,jpeg,png|max:5120';
        }

        return $rules;
    }

    public function attributes(): array
    {
        for ($i = 1; $i <= 5; $i++) {
            $attrib["photo_name_$i"] = 'Photo Name ' . $i;
            $attrib["image_$i"] = 'Image ' . $i;
        }

        $attrib['visibility'] = 'Visibility';

        return $attrib;
    }

    public function messages(): array
    {
        $messages = [];
        $messages['photo_name.required'] = 'The Photo Name is required';
        $messages["image.required"] = "The Image is required";
        $messages["image.mimes"] = "Only JPG, JPEG, PNG images are allowed for Image";
        $messages["image.max"] = "Image must not exceed 5MB";
        for ($i = 1; $i <= 5; $i++) {
            $messages["photo_name_$i.required"] = "The Photo Name $i is required";
            $messages["image_$i.required"] = "The Image $i is required";
            $messages["image_$i.mimes"] = "Only JPG, JPEG, PNG images are allowed for Image $i";
            $messages["image_$i.max"] = "Image $i must not exceed 5MB";
        }

        return $messages;
    }
}
