<?php

namespace App\Http\Requests\Admin;

use App\Models\LiveCmes;
use Illuminate\Foundation\Http\FormRequest;

class ReportCmesRequest extends FormRequest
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
        if ($this->isMethod('PUT')) {
            return [
                'lcid' => 'required',
                'cme_name' => 'required',
                'cme_venue' => 'required',
                'cme_date' => 'required',
                'agenda_file' => 'nullable|mimes:pdf|max:5120',
                'report_file' => 'nullable|mimes:pdf|max:5120',
                'status' => 'required|in:active,inactive',
            ];
        } elseif ($this->isMethod('post')) {
            return [
                'lcid' => 'required',
                'cme_name' => 'required',
                'cme_venue' => 'required',
                'cme_date' => 'required',
                'agenda_file' => 'required|nullable|mimes:pdf|max:5120',
                'report_file' => 'required|nullable|mimes:pdf|max:5120',
                'status' => 'required|in:active,inactive',
            ];
        }

        return [];
    }
    public function attributes(): array
    {
        return [
            'lcid' => 'CME Category',
            'cme_name' => 'CME Name',
            'cme_venue' => 'CME Venue',
            'cme_date' => 'CME Date',
            'agenda_file' => 'Agenda File',
            'report_file' => 'Report File',
            'status' => 'required|in:active,inactive',
        ];
    }
    public function messages(): array
    {
        $messages = [];

        $messages["agenda_file.required"] = "The Agenda File  is required";
        $messages["agenda_file.mimes"] = "Only pdf Agenda files are allowed for Agenda File ";
        $messages["agenda_file.max"] = "Agenda File  must not exceed 5MB";

        $messages["report_file.required"] = "The Report File  is required";
        $messages["report_file.mimes"] = "Only pdf Report File are allowed for Report File ";
        $messages["report_file.max"] = "Report File must not exceed 5MB";

        return $messages;
    }
}
