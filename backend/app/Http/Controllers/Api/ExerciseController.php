<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;
use Illuminate\\Support\\Facades\\DB;

class ExerciseController extends Controller
{
    public function generate(Request $request)
    {
        $data = $request->validate([
            'practice' => ['required','string','max:100'],
            'level' => ['nullable','integer','min:1','max:20'],
            'book' => ['nullable','string','max:100'],
        ]);
        $level = $data['level'] ?? 1;
        $practice = mb_strtolower($data['practice']);
        if (str_contains($practice, 'suma')) {
            $a = random_int(1, 10 * $level); $b = random_int(1, 10 * $level); $operator = '+';
        } elseif (str_contains($practice, 'resta')) {
            $a = random_int(1, 10 * $level); $b = random_int(0, $a); $operator = '-';
        } elseif (str_contains($practice, 'multip')) {
            $a = random_int(1, min(12, $level + 3)); $b = random_int(1, min(12, $level + 3)); $operator = '×';
        } elseif (str_contains($practice, 'div')) {
            $b = random_int(1, min(12, $level + 3)); $result = random_int(1, min(12, $level + 3)); $a = $b * $result; $operator = '÷';
        } else {
            $a = random_int(1, 20 * $level); $b = random_int(1, 20 * $level); $operator = '+';
        }
        $answer = match ($operator) { '+' => $a + $b, '-' => $a - $b, '×' => $a * $b, '÷' => intdiv($a, $b) };
        $options = [$answer, $answer + random_int(1, 5), max(0, $answer - random_int(1, 5)), $answer + random_int(6, 10), max(0, $answer - random_int(6, 10))];
        $options = array_values(array_unique($options));
        while (count($options) < 4) $options[] = $answer + count($options) + 11;
        shuffle($options);
        return response()->json(['question' => "{$a} {$operator} {$b} = ?", 'options' => array_slice($options, 0, 4), 'answer' => $answer, 'practice' => $data['practice'], 'level' => $level]);
    }

    public function complete(Request $request)
    {
        $data = $request->validate(['practice' => ['required','string','max:100'], 'points' => ['required','integer','min:0','max:1000'], 'correct' => ['sometimes','boolean']]);
        $user = $request->user();
        return DB::transaction(function () use ($user, $data) {
            $progress = $user->practiceProgress()->firstOrCreate(['practice' => $data['practice']], ['level' => 1, 'exercise' => 0, 'completed_count' => 0, 'best_score' => 0]);
            $progress->increment('completed_count');
            $progress->update(['best_score' => max($progress->best_score, $data['points'])]);
            $user->increment('total_score', $data['points']);
            return response()->json(['user' => $user->fresh(), 'progress' => $progress->fresh()]);
        });
    }
}
