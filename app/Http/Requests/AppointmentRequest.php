<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'service_id'   => 'required|exists:services,id',
            'stylist_id'   => 'required|exists:stylists,id',
            'time_slot_id' => 'required|exists:time_slots,id',
            'service_type' => 'required|in:at_salon,at_home',
            'address'      => 'required_if:service_type,at_home|nullable|string',
            'notes'        => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'service_id.required'   => 'Please select a service!',
            'stylist_id.required'   => 'Please select a stylist!',
            'time_slot_id.required' => 'Please select a time slot!',
            'service_type.required' => 'Please select service type!',
            'address.required_if'   => 'Address is required for at home service!',
        ];
    }
}