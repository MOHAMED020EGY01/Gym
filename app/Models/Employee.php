<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    const TYPE_SALRY = [
        'daily',
        'weekly',
        'monthly',
    ];
    protected $fillable = [
        'name',
        'phone',
        'password',
        'image',
        'branche_id',
        'type_salary',
        'amount_due'
    ];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];


    public function branche()
    {
        return $this->belongsTo(Branche::class)->withDefault();
    }

    public function payrolls()
    {
        return $this->hasMany(Payroll::class,'employee_id','id');
    }

    //default_image
    public function getDefaultImageAttribute()
    {
        if($this->image){
            return asset($this->image);
        }
        return asset('images/emplyee-icon.svg');
    }
}
