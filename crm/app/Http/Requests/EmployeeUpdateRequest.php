<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class EmployeeUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $companyId = Auth::user()->id;
        $employeeId = $this->route('employee');

        return [
            'name' => 'required',
            'phone' => "required|unique:company_users,telefone,{$employeeId},id,company_id,{$companyId}",
            'email' => "required|email|unique:company_users,email,{$employeeId},id,company_id,{$companyId}",
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'O campo nome deve ser preenchido.',
            'phone.required' => 'O campo telefone deve ser preenchido.',
            'phone.unique' => 'Este telefone já está cadastrado na sua empresa.',
            'email.required' => 'O campo email deve ser preenchido.',
            'email.email' => 'O campo email deve ser um email válido.',
            'email.unique' => 'Este email já está cadastrado na sua empresa.'
        ];
    }
}
