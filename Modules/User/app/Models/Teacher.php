<?php

namespace Modules\User\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Course\Models\Course;

class Teacher extends Model
{
    protected $fillable = [
        'user_id',
        'bio',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }
}
