<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends Model
{
    use HasFactory;

    protected $table = 'exam_question';

    protected $fillable = [
        'question_id',
        'lesson_id',
        'grouping_id',
    ];
    public $timestamps = false;

    // Relasi ke Question
    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    // Relasi ke Lesson
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
