<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StandardSubscription extends Model
{
    use HasFactory , SoftDeletes;

    protected $fillable = [
        'name',
        'price',
        'lessons',
        'duration',
        'duration_unit',
    ];

    public function subscribers()
    {
        return $this->belongsToMany(Subscriber::class, 'std_sb_fkeys', 'standard_subscription_id', 'subscriber_id')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}
