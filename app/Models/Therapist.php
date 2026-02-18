<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Therapist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'commission_percent',
        'is_active'
    ];

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }

    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function attendances()
    {
        return $this->hasMany(TherapistAttendance::class);
    }

    public function commissionPayments()
    {
        return $this->hasMany(CommissionPayment::class);
    }
}
