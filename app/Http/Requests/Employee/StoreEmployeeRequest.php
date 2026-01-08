<?php 

namespace App\Http\Requests\Employee;

use App\Models\Employee;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add Policy logic here later
    }

    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'min:3', 'max:100'],
            'phone'       => ['required', 'string', 'max:15', 'unique:employees,phone'],
            'password'    => ['required', 'string', 'min:8', 'confirmed'],
            'branche_id'  => ['nullable', 'exists:branches,id'],
            'type_salary' => ['required', Rule::in(Employee::TYPE_SALARY)],
            'amount_due'  => ['required', 'numeric', 'min:0', 'max:999999'],
            'image'       => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Name is required',
            'phone.required' => 'Phone is required',
            'password.required' => 'Password is required',
            'branche_id.required' => 'Branch is required',
            'type_salary.required' => 'Type salary is required',
            'amount_due.required' => 'Amount due is required',
            'image.required' => 'Image is required',
        ];
    }
}