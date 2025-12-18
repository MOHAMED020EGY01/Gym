<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscriber extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable = ['name','code','phone','Gender','branche_id'];
    
    const GENDER = [
        "male" => "Male",
        "female" => "Female",
    ];


    //******** Scope ********//
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['SearchByName'] ?? false, fn($q, $name) =>
            $q->where('name', 'like', "%{$name}%")
        );

        $query->when($filters['SearchByPhone'] ?? false, fn($q, $phone) =>
            $q->where('phone', 'like', "%{$phone}%")
        );

        $query->when($filters['SearchByBranch'] ?? false, fn($q, $branche) =>
            $q->where('branche_id', $branche)
        );

        $query->when($filters['SearchByGender'] ?? false, fn($q, $gender) =>
            $q->where('Gender', $gender)
        );

        $query->when($filters['SearchByCode'] ?? false, fn($q, $code) =>
            $q->where('code', $code)
        );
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
    

    //******** Relationship ********//

    public function standardSubscriptions()
    {
        return $this->belongsToMany(StandardSubscription::class, 'std_sb_fkeys', 'subscriber_id', 'standard_subscription_id')
            ->withPivot('subscriber_id','standard_subscription_id','AttendanceLessons','is_active','start_date','end_date','paid')
            ->withTimestamps();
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
