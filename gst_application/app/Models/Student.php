<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'gst_roll',
        'candidate_name',
        'father_name',
        'mother_name',
        'unit',
        'quota',
        'photo_path',
        'last_modified',
    ];

    protected $casts = [
        'last_modified' => 'datetime',
    ];

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
