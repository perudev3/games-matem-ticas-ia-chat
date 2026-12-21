<?php

namespace App\\Models;

use Illuminate\\Database\\Eloquent\\Model;

class PracticeProgress extends Model
{
    protected $fillable = ['user_id', 'practice', 'level', 'exercise', 'completed_count', 'best_score'];
    protected $casts = ['level' => 'integer', 'exercise' => 'integer', 'completed_count' => 'integer', 'best_score' => 'integer'];
}
