<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BillingType extends Model
{
    use HasFactory;
    use \Illuminate\Database\Eloquent\SoftDeletes;

    protected $fillable = [
        'name',
        'amount',
        'is_recurring',
        'due_date_day',
        'late_fee_type',
        'late_fee_amount',
    ];

    protected $casts = [
        'is_recurring' => 'boolean',
    ];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
