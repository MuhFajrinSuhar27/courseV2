<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id', 'course_id', 'progress_percent', 'is_completed'
    ];

    protected $casts = [
        'is_completed' => 'boolean',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }


    public function course()
    {
        return $this->belongsTo(Course::class);
    }


    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }
}