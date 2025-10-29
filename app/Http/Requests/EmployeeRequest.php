<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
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
            'nama_lengkap' => 'required|string|max:255',
            'email' => $this->isMethod('post') 
                ? 'required|email|unique:employees,email' 
                : 'required|email|unique:employees,email,' . $this->id,
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string|max:255',
            'tanggal_masuk' => 'required|date',
            'department_id' => 'nullable|exists:departments,id',
            'jabatan_id' => 'nullable|exists:jabatans,id',
            'status' => 'required|in:aktif,nonaktif',
        ];
    }
}
