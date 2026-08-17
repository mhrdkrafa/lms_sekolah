<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterialComment extends Model
{
    protected $fillable = ['material_id', 'user_id', 'parent_id', 'content'];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
