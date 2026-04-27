<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLicitatieRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'datetime_gasire' => 'nullable|date',
            'datetime_inceput_scriere' => 'nullable|date',
            'datetime_trimitere' => 'nullable|date',
            'client' => 'required|string|max:255',
            'valoare_maxima' => 'nullable|numeric|min:0',
            'valoare_estimata' => 'nullable|numeric|min:0',
            'valoare_acceptata' => 'nullable|numeric|min:0',
            'timp_necesar_implementare' => 'nullable|string|max:255',
            'status' => 'required|in:gasita,in_scriere,trimisa,in_asteptare,acceptata,refuzata',
            'observatii' => 'nullable|string',
        ];
    }
}
