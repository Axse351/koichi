<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id',
        'package_name',
        'start_date',
        'end_date',
        'remaining_session'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
