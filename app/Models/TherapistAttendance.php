<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TherapistAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'therapist_id',
        'date',
        'status',
        'attendance_bonus'
    ];

    public function therapist()
    {
        return $this->belongsTo(Therapist::class);
    }
}
