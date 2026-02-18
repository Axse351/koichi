<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommissionPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'therapist_id',
        'week_start',
        'week_end',
        'total_commission',
        'total_attendance_bonus',
        'total_paid',
        'paid_at'
    ];

    public function therapist()
    {
        return $this->belongsTo(Therapist::class);
    }
}
