<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'phone',
        'name',
        'birth_date',
        'member_status',
        'referral_source'
    ];

    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class);
    }

    public function waLogs()
    {
        return $this->hasMany(WaLog::class);
    }
}
