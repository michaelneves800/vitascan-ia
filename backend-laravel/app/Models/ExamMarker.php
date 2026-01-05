<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamMarker extends Model
{
    protected $fillable = [
        'exam_id', 
        'name', 
        'loinc_code', 
        'value', 
        'unit', 
        'reference_range'
    ];

    // Relacionamento: O marcador pertence a um exame
    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}