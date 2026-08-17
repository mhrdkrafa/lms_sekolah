<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use SoftDeletes;

    protected $fillable = ['class_subject_teacher_id', 'material_category_id', 'title', 'content', 'status', 'published_at', 'created_by'];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function attachments()
    {
        return $this->hasMany(MaterialAttachment::class);
    }

    public function progress()
    {
        return $this->hasMany(MaterialProgress::class);
    }

    public function comments()
    {
        return $this->hasMany(MaterialComment::class);
    }
}
