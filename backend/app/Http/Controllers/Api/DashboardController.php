<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;

class DashboardController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        $progress = $user->practiceProgress()->get();
        return response()->json([
            'user' => $user,
            'total_xp' => $user->total_score,
            'streak' => $user->streak,
            'completed_count' => $progress->sum('completed_count'),
            'progress' => $progress,
        ]);
    }
}
