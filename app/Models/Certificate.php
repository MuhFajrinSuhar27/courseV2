<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_id',
        'certificate_code',
        'issue_date',
    ];

    // Casting agar issue_date otomatis jadi objek Carbon (Date) saat dipanggil
    protected $casts = [
        'issue_date' => 'datetime',
    ];

    /**
     * Relasi ke Enrollment
     * Sertifikat ini milik pendaftaran siapa?
     */
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}