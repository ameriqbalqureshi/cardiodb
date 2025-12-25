<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClinicRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        // Require role-based check only
        if (! method_exists($user, 'hasRole')) {
            return false;
        }

        return $user->hasRole('admin');
    }

    protected function prepareForValidation()
    {
        // Convert checkbox values to boolean - unchecked checkboxes don't send any value
        $this->merge([
            'home_service_available' => $this->has('home_service_available') ? true : false,
            'online_reports' => $this->has('online_reports') ? true : false,
            'emergency_services' => $this->has('emergency_services') ? true : false,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'country_id' => ['nullable', 'integer', 'exists:countries,id'],
            'phone' => ['nullable', 'string', 'max:50'],
            'picture' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:2048'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'about' => ['nullable', 'string'],
            'facility_type' => ['nullable', 'string', 'in:clinic,hospital,diagnostic_center,imaging_center,laboratory,rehabilitation_center,physiotherapy_center,biomedical_engineering,biomedical_sales,medical_supplies,other'],
            'specialization_focus' => ['nullable', 'string', 'max:255'],
            'accreditation' => ['nullable', 'string', 'max:255'],
            'home_service_available' => ['nullable', 'boolean'],
            'online_reports' => ['nullable', 'boolean'],
            'emergency_services' => ['nullable', 'boolean'],
        ];
    }
}
