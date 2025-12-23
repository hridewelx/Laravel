<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subject extends Model
{
    protected $fillable = [
        'student_id',
        'subject_name',
        'choice_order',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
