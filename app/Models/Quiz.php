<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'duration',
        'total_questions',
        'total_score',
        'quiz_date',
    ];

    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }
}
