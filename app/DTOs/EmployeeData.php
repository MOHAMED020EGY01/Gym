<?php
namespace App\DTOs;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class EmployeeData
{
    public function __construct(
        public readonly string $name,
        public readonly string $phone,
        public readonly ?string $password,
        public readonly ?string $status,
        public readonly ?string $type_salary,
        public readonly ?int $branche_id,
        public readonly ?float $amount_due,
        public ?UploadedFile $image = null,

        public readonly ?string $role_id,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->validated('name'),
            phone: $request->validated('phone'),
            password: $request->validated('password'),
            branche_id: $request->validated('branche_id'),
            type_salary: $request->validated('type_salary'),
            amount_due: $request->validated('amount_due'),
            status: $request->validated('status'),
            image: $request->file('image'),

            role_id: $request->validated('role_id'),
        );
    }
}