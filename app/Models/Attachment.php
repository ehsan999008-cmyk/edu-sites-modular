<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
