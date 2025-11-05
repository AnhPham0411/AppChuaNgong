<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
class ExerciseController extends Controller
{
    public function show(Exercise $exercise)
    {
        $exercise->load('lesson.exercises');
        $lesson = $exercise->lesson;
        return view('user.exercises.show', compact('exercise', 'lesson'));
    }

    // Nộp bài tập
    public function submit(Request $request, Exercise $exercise)
    {
        if ($exercise->type === 'speaking' && $request->hasFile('user_audio')) {
            try {
                // 🔹 Kiểm tra file mẫu (admin audio)
                if (empty($exercise->audio_sample)) {
                    return back()->withErrors(['error' => 'Không tìm thấy file mẫu cho bài nói.']);
                }

                $adminAudioPath = Storage::disk('public')->path($exercise->audio_sample);

                if (!file_exists($adminAudioPath)) {
                    return back()->withErrors(['error' => 'File mẫu không tồn tại trong máy chủ.']);
                }

                // 🔹 Gửi cả file người dùng và file mẫu sang Flask để so sánh
                $response = Http::timeout(60)
                    ->attach(
                        'user_audio',
                        file_get_contents($request->file('user_audio')->getRealPath()),
                        $request->file('user_audio')->getClientOriginalName()
                    )
                    ->attach(
                        'admin_audio',
                        file_get_contents($adminAudioPath),
                        basename($adminAudioPath)
                    )
                    ->post('http://127.0.0.1:5000/compare', [
                        'exercise_id' => $exercise->id,
                        'admin_text' => $exercise->question ?? '',
                    ]);

                if ($response->failed()) {
                    return back()->withErrors(['error' => 'Flask API phản hồi lỗi: ' . $response->body()]);
                }

                $result = $response->json();

                return back()->with('result', [
                    'score' => $result['score'] ?? null,
                    'message' => $result['message'] ?? 'Kết quả chưa xác định',
                    'status' => $result['status'] ?? 'unknown',
                ]);

            } catch (\Exception $e) {
                return back()->withErrors(['error' => 'Lỗi khi gọi Flask API: ' . $e->getMessage()]);
            }
        }

        // 🔹 Nếu là dạng trắc nghiệm (quiz)
        if ($exercise->type === 'quiz') {
            $answer = trim($request->input('answer', ''));
            $isCorrect = strcasecmp($answer, $exercise->answer) === 0;

            return back()->with('result', [
                'is_correct' => $isCorrect,
                'expected' => $exercise->answer,
                'user' => $answer,
            ]);
        }

        // 🔹 Trường hợp khác
        return back()->withErrors(['error' => 'Loại bài tập không hợp lệ hoặc thiếu dữ liệu.']);
    }


}
