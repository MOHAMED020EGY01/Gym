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
        public readonly ?int $branche_id,
        public readonly ?string $type_salary,
        public readonly ?float $amount_due,
        public ?UploadedFile $image = null,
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
            image: $request->file('image'),
        );
    }
}