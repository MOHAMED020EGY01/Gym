<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Payroll extends Model
{
    use HasFactory;

    public $incrementing = false;
    public $keyType = 'string';
    public $timestamps = false;
    protected $fillable = [
        'id',
        'employee_id',
        'paid_salary',
        'amount_due',
        'date',
    ];
    protected static function booted()
    {
        static::creating(function ($payroll) {
            $payroll->id = Str::uuid();
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id')
        ->withDefault()
        ->withTrashed();
    }
}
