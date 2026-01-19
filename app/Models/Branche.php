<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branche extends Model
{
    use HasFactory,SoftDeletes;

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'address',
        'phone',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class)->withTrashed();
    }

    public function subscribers()
    {
        return $this->hasMany(Subscriber::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
