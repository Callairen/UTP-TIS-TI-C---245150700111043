<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreContainerRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'container_id' => ['required', 'string', 'regex:/^[A-Z]{2}[0-9]{5}$/'],
            'waste_type'   => ['required', 'string'],
            'weight_kg'    => ['required', 'numeric', 'min:10', 'max:5000'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->waste_type === 'Chemical' && $this->weight_kg > 1000) {
                $validator->errors()->add('weight_kg', 'Limbah Chemical tidak boleh lebih dari 1000 kg.');
            }
        });
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors'  => $validator->errors()
        ], 422));
    }
}
