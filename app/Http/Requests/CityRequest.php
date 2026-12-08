<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST dan PUT wajib lengkap, PATCH boleh sebagian
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';
        $city = $this->route('city'); // null saat POST

        return [
            'province_id' => [
                $presence, 'integer',
                Rule::exists('provinces', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $presence, 'string', 'max:10',
                Rule::unique('cities', 'code')->ignore($city),
            ],
            'name' => [$presence, 'string', 'max:100'],
        ];
    }
}
