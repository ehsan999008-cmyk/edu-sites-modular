<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseSession extends Model
{
    protected $fillable = [
    'chapter_id',
    'title',
    'description',
    'order',
    ];
    public function chapter()
    {
     return $this->belongsTo(Chapter::class);
    }
     public function attachments()
    {
     return $this->hasMany(Attachment::class, 'session_id');
    }
}