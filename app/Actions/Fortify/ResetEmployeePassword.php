<?php

namespace App\Actions\Fortify;

use App\Models\Employee;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetEmployeePassword implements ResetsUserPasswords
{
    use PasswordValidationRules;

    public function reset(Employee $employee, array $input): void
    {
        Validator::make($input, [
            'password' => $this->passwordRules(),
        ])->validate();

        $employee->forceFill([
            'password' => Hash::make($input['password']),
        ])->save();
    }
}
