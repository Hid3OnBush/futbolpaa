<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JugadoreRequest extends FormRequest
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
			'nombre' => 'required|string',
			's_nombre' => 'string',
			'ap_pat' => 'required|string',
			'ap_mat' => 'string',
			'genero' => 'required',
			'fecha_nac' => 'required',
			'puesto' => 'required',
			'fk_equipo' => 'required',
        ];
    }
}
