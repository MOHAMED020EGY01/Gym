<?php

namespace App\Actions\Fortify;

use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewEmployee implements CreatesNewUsers
{
    use PasswordValidationRules;

    public function create(array $input): Employee
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'type_salary' => ['required', 'string', 'max:255'],
            'amount_due' => ['required', 'string', 'max:255'],
            'password' => $this->passwordRules(),
        ])->validate();

        return Employee::create([
            'name' => $input['name'],
            'phone' => $input['phone'],
            'type_salary' => $input['type_salary'],
            'amount_due' => $input['amount_due'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
