<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $primaryKey = 'employee_date';
    public $incrementing = false;
    protected $fillable = [
        'employee_date',
        'employee_id',
        'paid_salary',
        'amount_due',
        'date',
    ];
    protected static function booted()
    {
        static::creating(function ($payroll) {
            if (empty($payroll->employee_date) && $payroll->employee_id && $payroll->date) {
                $payroll->employee_date = $payroll->employee_id . '-' . $payroll->date;
            }
        });
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id')->withDefault();
    }
}
