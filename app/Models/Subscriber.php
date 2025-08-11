<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    use HasFactory;

    protected $fillable = ['name','code','phone','Gender','branche_id'];


    public function standardSubscriptions()
    {
        return $this->belongsToMany(StandardSubscription::class, 'std_sb_fkeys', 'subscriber_id', 'standard_subscription_id')
            ->withPivot('is_active','start_date','end_date','paid')
            ->withTimestamps();
    }
    /**
     * Returns the active subscription for the subscriber.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function activeSubscription()
    {
        return $this->standardSubscriptions()->wherePivot('is_active', true);
    }
    

    public function branche()
    {
        return $this->belongsTo(Branche::class);
    }

    public function AttendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class);
    }
}
