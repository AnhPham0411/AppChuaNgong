<?php
namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\UserExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserExerciseController extends Controller
{
    public function store(Request $request, Exercise $exercise)
    {
        UserExercise::create([
            'user_id' => Auth::id(),
            'exercise_id' => $exercise->id,
            'score' => $request->score,
            'recording_path' => $request->recording_path,
            'submitted_at' => now(),
        ]);

        return back()->with('success','Bài tập đã được nộp');
    }
}
