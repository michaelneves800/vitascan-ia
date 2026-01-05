<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'type', 
        'category', 
        'file_path', 
        'processed_path', 
        'analysis_result', 
        'score_analysis', 
        'ia_interpretation', 
        'exam_date'
    ];

    protected $casts = [
        'analysis_result' => 'array',
        'exam_date' => 'date',
        'score_analysis' => 'integer',
    ];

    public function markers(): HasMany
    {
        return $this->hasMany(ExamMarker::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}