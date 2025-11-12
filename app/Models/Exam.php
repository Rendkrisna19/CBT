<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'lesson_id',
        'classroom_id',
        'duration',
        'description',
        'random_question',
        'random_answer',
        'show_answer',
    ];

    /**
     * lesson
     *
     * @return void
     */
    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }

    /**
     * classroom
     *
     * @return void
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * questions
     *
     * @return void
     */
    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('id', 'DESC');
    }
    public function reusedQuestions()
    {
        return $this->belongsToMany(Question::class, 'exam_question')
            ->withPivot('lesson_id');
    }
    public function examQuestions()
    {
        return $this->belongsToMany(ExamQuestion::class)->withPivot('grouping_id');
    }

    public function questiondata()
    {
        return $this->belongsToMany(ExamQuestion::class)
            ->withPivot('grouping_id')
            ->withTimestamps();
    }
}
