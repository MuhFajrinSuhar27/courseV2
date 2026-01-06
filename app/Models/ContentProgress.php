<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentProgress extends Model
{
    use HasFactory;

    protected $table = 'content_progress';

    protected $fillable = [
        'enrollment_id',
        'content_id',
        'is_done',
    ];

    protected $casts = [
        'is_done' => 'boolean',
    ];


     public function enrollment(): BelongsTo
     {
         return $this->belongsTo(Enrollment::class);
     }
 

    public function content(): BelongsTo
    {
        return $this->belongsTo(Content::class);
    }
}
