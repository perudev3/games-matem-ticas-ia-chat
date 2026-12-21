<?php

namespace App\\Http\\Controllers\\Api;

use App\\Http\\Controllers\\Controller;
use Illuminate\\Http\\Request;
use Illuminate\\Validation\\Rule;

class ProfileController extends Controller
{
    public function show(Request $request) { return response()->json(['user' => $request->user()]); }

    public function update(Request $request)
    {
        $user = $request->user();
        $data = $request->validate(['name' => ['sometimes','required','string','max:120'], 'email' => ['sometimes','required','email','max:190', Rule::unique('users')->ignore($user->id)]]);
        $user->fill($data)->save();
        return response()->json(['user' => $user->fresh()]);
    }
}
