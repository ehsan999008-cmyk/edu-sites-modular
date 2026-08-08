<?php

namespace Modules\Course\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Files\Models\Attachment;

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
