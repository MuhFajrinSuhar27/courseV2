<?php

namespace App\Models;

use Illuminate\Mail\Mailables\Content;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    protected $fillable = ['course_id', 'title', 'order_index'];
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function contents()
    {
        return $this->hasMany(Content::class)->orderBy('order_index');
    }
}
