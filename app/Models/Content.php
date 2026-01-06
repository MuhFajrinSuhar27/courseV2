<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    protected $fillable = [
        'section_id', 
        'judul', 
        'isi_materi', 
        'content_type', 
        'duration_minutes', 
        'order_index'
    ];

  
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function progress()
    {
        return $this->hasMany(ContentProgress::class);
    }
}
