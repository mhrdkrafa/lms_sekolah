<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialProgress extends Model
{
    protected $table = 'material_progress';

    protected $fillable = ['material_id', 'student_id', 'is_completed', 'read_at'];

    protected $casts = [
        'is_completed' => 'boolean',
        'read_at' => 'datetime',
    ];
}
