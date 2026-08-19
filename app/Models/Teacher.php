<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['user_id', 'nip', 'gender', 'birth_place', 'birth_date', 'address', 'employment_status', 'joined_at'];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
