<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'name',
        'descripiton',
        'abilities',
    ];
    protected $casts = [
        'abilities' => 'array',
    ];
    //********************* RELATIONSHIP ******************//
    public function employees()
    {
        return $this->hasMany(
            Employee::class,
            'role_id',
            'id'
        );
    }
}
