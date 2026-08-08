<?php

namespace Modules\Files\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Course\Models\CourseSession;

class Attachment extends Model
{
    protected $fillable = [
        'session_id',
        'file_path',
        'type',
        'extension',
        'mime_type',
        'size',
    ];

    public function session()
    {
        return $this->belongsTo(CourseSession::class, 'session_id');
    }
}
