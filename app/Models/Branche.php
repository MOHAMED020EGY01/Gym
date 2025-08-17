<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branche extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'name',
        'address',
        'phone',
    ];

    public function user()
    {
        return $this->hasMany(Employee::class);
    }

    public function Subscribers()
    {
        return $this->hasMany(Subscriber::class);
    }

    public function AttendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
