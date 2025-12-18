<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AttendanceRecord extends Model
{
    use HasFactory;
    public $timestamps = false;
protected $fillable = [
        'date_time',
        'subscriber_id',
        'branche_id',
        'standardRecord'
    ];



    //******** Relationship ********//
    public function subscriber()
    {
        return $this->belongsTo(Subscriber::class);
    }

    public function branche()
    {
        return $this->belongsTo(Branche::class);
    }
    
}
