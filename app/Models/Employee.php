<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;

class Employee extends User
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    const STATUS = [
        'active' => 'active',
        'inactive' => 'inactive',
    ];
    const TYPE_SALARY = [
        'daily' => 'daily',
        'weekly' => 'weekly',
        'monthly' => 'monthly',
    ];

    protected $fillable = [
        'name',
        'phone',
        'password',
        'image',
        'branche_id',
        'role_id',
        'type_salary',
        'amount_due',
        'lastActive',
        'status'
    ];
    protected $casts = [
        'lastActive' => 'datetime',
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

    /**
     ** Local Scope Filter
     * Summary of scopeFilter
     * @param mixed $query
     * @param array $filters
     * @return void
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when(
            $filters['SearchByName'] ?? false,
            fn($q, $name) =>
            $q->where('name', 'like', "%{$name}%")
        );

        $query->when(
            $filters['SearchByPhone'] ?? false,
            fn($q, $phone) =>
            $q->where('phone', 'like', "%{$phone}%")
        );

        $query->when(
            $filters['SearchByBranch'] ?? false,
            fn($q, $branche) =>
            $q->where('branche_id', $branche)
        );

        $query->when(
            $filters['SearchByAmountDue'] ?? false,
            fn($q, $amount_due) =>
            $q->where('amount_due', '>=', $amount_due)
        );

    }

    //********** Relation **********//
    public function branche()
    {
        return $this->belongsTo(Branche::class)->withDefault();
    }
    public function payrolls()
    {
        return $this->hasMany(Payroll::class, 'employee_id', 'id');
    }

    public function role()
    {
        return $this->belongsTo(
            Role::class,
            'role_id',
            'id'
        )->withDefault();
    }

    //********** Attribute **********//
    public function getDefaultImageAttribute()
    {
        if ($this->image) {
            return asset($this->image);
        }
        return asset('imagesDefault/employee/emplyee-icon.svg');
    }
}
