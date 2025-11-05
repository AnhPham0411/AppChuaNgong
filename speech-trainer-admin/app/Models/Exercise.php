<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    protected $fillable = [
        'lesson_id', 'type', 'question', 'audio_sample', 'options', 'answer', 'is_free'
    ];

    protected $casts = [
        'options' => 'array',
        'is_free' => 'boolean',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
