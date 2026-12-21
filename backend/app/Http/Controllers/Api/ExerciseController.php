<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $options = [$answer];
        while (count($options) < 4) {
            $candidate = max(0, $answer + random_int(-10, 10));
            if (!in_array($candidate, $options, true)) $options[] = $candidate;
        }
        shuffle($options);
        return response()->json(['question' => "{$a} {$operator} {$b} = ?", 'options' => $options, 'answer' => $answer, 'points' => 20, 'practice' => $data['practice'], 'level' => $level]);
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
