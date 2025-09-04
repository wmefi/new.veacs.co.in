<?php

namespace App\Http\Requests\Admin;

use App\Models\Contact;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('put')) {
            return [
                'email_id' => 'required',
                'mobile_no' => 'required',
                'google_map_link'=>'required',
                'address'=>'required',
            ];
        }
        return [];
    }
     public function attributes(): array
    {
        return [
           'email_id' => 'Email Id',
           'mobile_no' => 'Mobile No',
           'google_map_link'=>'Google Map Link',
           'address'=>'Address',
        ];
    }
}
