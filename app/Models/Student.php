<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{
    protected $fillable = [
        'nama',
        'kelas',
        'tahun_ajaran',
    ];
    /**
     * Get the class that owns the Student
     *
     */
    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'kelas');
    }
}
