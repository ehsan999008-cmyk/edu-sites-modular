<?php

namespace Modules\Course\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\User\Models\User;

class Enrollment extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
