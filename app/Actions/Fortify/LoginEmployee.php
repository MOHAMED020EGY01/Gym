<?php

namespace App\Actions\Fortify;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginEmployee
{
    public function __invoke(Request $request)
    {
        $employee = Employee::where('name', $request->name)
            ->where('status', 'active')
            ->first();

        if (!$employee) {
            return null;
        }


        if (Hash::check($request->password, $employee->password)) {
            return $employee;
        }

        return null;

    }
}