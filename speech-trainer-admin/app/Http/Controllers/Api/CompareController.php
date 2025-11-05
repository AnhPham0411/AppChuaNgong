<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserAudio;
use App\Services\PythonAIService;
use Illuminate\Http\Request;

class CompareController extends Controller
{
    public function analyze(Request $request, PythonAIService $ai)
    {
        $request->validate([
            'lesson_id' => 'required|integer|exists:lessons,id',
            'audio' => 'required|file|mimes:mp3,wav',
        ]);

        $path = $request->file('audio')->store('user_audio', 'public');

        $result = $ai->analyzeAudio(storage_path("app/public/$path"), $request->lesson_id);

        $userAudio = UserAudio::create([
            'lesson_id' => $request->lesson_id,
            'user_id' => 1,
            'audio_path' => $path,
            'recognized_text' => $result['recognized_text'] ?? null,
            'similarity_score' => $result['similarity'] ?? 0,
            'diff_detail' => json_encode($result['diff'] ?? []),
        ]);

        return response()->json($userAudio);
    }
}
