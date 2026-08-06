<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
    'teacher_id',
    'title',
    'description',
    'price',
    'cover_image',
];

public function teacher()
{
    return $this->belongsTo(Teacher::class);
}
public function chapters()
{
    return $this->hasMany(Chapter::class);
}
public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}
public function students()
{
    return $this->belongsToMany(User::class, 'enrollments');
}

}
