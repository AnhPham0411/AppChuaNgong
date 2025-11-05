<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
class ExerciseController extends Controller
{
    public function index()
    {
        $exercises = Exercise::with('lesson.course')->get();
        return view('admin.exercises.index', compact('exercises'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('admin.exercises.create', compact('courses'));
    }

    public function getLessonsByCourse($courseId)
    {
        $lessons = Lesson::where('course_id', $courseId)->get();
        return response()->json($lessons);
    }

    public function store(Request $request)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'type' => 'required|in:speaking,quiz,theory_check',
            'question' => 'nullable|string',
            'is_free' => 'boolean',
            'options' => 'nullable|array',
            'answer' => 'nullable|string',
            'audio_sample' => 'nullable|file|mimes:mp3'
        ]);

        $data = $request->only(['lesson_id', 'type', 'question', 'is_free', 'answer']);

        if ($request->type === 'quiz' && $request->has('options')) {
            $data['options'] = json_encode($request->options);
        }

        // Lưu vào DB trước để có exercise_id
        $exercise = Exercise::create($data);

        // 🔹 Nếu là speaking và có audio
        if ($request->type === 'speaking' && $request->hasFile('audio_sample')) {
            $file = $request->file('audio_sample');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = 'exercises/audio/' . $filename;

            // Kiểm tra file tồn tại
            if (!Storage::disk('public')->exists($path)) {
                $file->storeAs('exercises/audio', $filename, 'public');
            }

            // Cập nhật lại DB
            $exercise->update(['audio_sample' => $path]);

            // 🔹 Gửi sang Flask để tạo mẫu admin
            try {
                $response = Http::attach(
                    'audio',
                    file_get_contents($file->getRealPath()),
                    $filename
                )->post('http://127.0.0.1:5000/upload', [
                            'mode' => 'admin',
                            'exercise_id' => $exercise->id,
                            'admin_text' => $request->question ?? '',
                        ]);

                Log::info('Flask admin upload response', [
                    'exercise_id' => $exercise->id,
                    'response' => $response->json(),
                ]);
            } catch (\Exception $e) {
                Log::error('Flask admin upload error', [
                    'exercise_id' => $exercise->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Bài tập đã được thêm thành công.');
    }

    public function update(Request $request, Exercise $exercise)
    {
        $request->validate([
            'lesson_id' => 'required|exists:lessons,id',
            'type' => 'required|in:speaking,quiz,theory_check',
            'question' => 'nullable|string',
            'is_free' => 'boolean',
            'options' => 'nullable|array',
            'answer' => 'nullable|string',
            'audio_sample' => 'nullable|file|mimes:mp3'
        ]);

        $data = $request->only(['lesson_id', 'type', 'question', 'is_free', 'answer']);

        if ($request->type === 'quiz' && $request->has('options')) {
            $data['options'] = json_encode($request->options);
        }

        // 🔹 Nếu có file audio mới
        if ($request->type === 'speaking' && $request->hasFile('audio_sample')) {
            $file = $request->file('audio_sample');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = 'exercises/audio/' . $filename;

            if (!Storage::disk('public')->exists($path)) {
                $file->storeAs('exercises/audio', $filename, 'public');
            }

            $data['audio_sample'] = $path;

            // Gửi Flask cập nhật mẫu admin tương ứng exercise_id
            try {
                $response = Http::attach(
                    'audio',
                    file_get_contents($file->getRealPath()),
                    $filename
                )->post('http://127.0.0.1:5000/upload', [
                            'mode' => 'admin',
                            'exercise_id' => $exercise->id,
                            'admin_text' => $request->question ?? '',
                        ]);

                Log::info('Flask admin update response', [
                    'exercise_id' => $exercise->id,
                    'response' => $response->json(),
                ]);
            } catch (\Exception $e) {
                Log::error('Flask admin update error', [
                    'exercise_id' => $exercise->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $exercise->update($data);

        return redirect()->route('admin.exercises.index')
            ->with('success', 'Bài tập đã được cập nhật thành công.');
    }


    public function show(Exercise $exercise)
    {
        return view('admin.exercises.show', compact('exercise'));
    }

    public function edit(Exercise $exercise)
    {
        $courses = Course::all();
        if ($exercise->type === 'quiz' && $exercise->options) {
            $exercise->options = json_decode($exercise->options, true);
        }
        return view('admin.exercises.edit', compact('exercise', 'courses'));
    }

    // public function update(Request $request, Exercise $exercise)
    // {
    //     $request->validate([
    //         'lesson_id'    => 'required|exists:lessons,id',
    //         'type'         => 'required|in:speaking,quiz,theory_check',
    //         'question'     => 'nullable|string',
    //         'is_free'      => 'boolean',
    //         'options'      => 'nullable|array',
    //         'answer'       => 'nullable|string',
    //         'audio_sample' => 'nullable|file|mimes:mp3'
    //     ]);

    //     $data = $request->only(['lesson_id','type','question','is_free','answer']);

    //     if ($request->type === 'quiz' && $request->has('options')) {
    //         $data['options'] = json_encode($request->options);
    //     }

    //     if ($request->type === 'speaking' && $request->hasFile('audio_sample')) {
    //         $path = $request->file('audio_sample')->store('exercises/audio', 'public');
    //         $data['audio_sample'] = $path;

    //         try {
    //             $response = Http::attach(
    //                 'audio',
    //                 file_get_contents($request->file('audio_sample')->getRealPath()),
    //                 $request->file('audio_sample')->getClientOriginalName()
    //             )->post('http://127.0.0.1:5000/upload', [
    //                 'mode'       => 'admin',
    //                 'admin_text' => $request->question ?? ''
    //             ]);

    //             Log::info('Flask admin update response: ' . json_encode($response->json()));
    //         } catch (\Exception $e) {
    //             Log::error('Flask admin update error: '.$e->getMessage());
    //         }
    //     }

    //     $exercise->update($data);

    //     return redirect()->route('admin.exercises.index')
    //         ->with('success', 'Bài tập đã được cập nhật');
    // }

    public function destroy(Exercise $exercise)
    {
        $exercise->delete();
        return redirect()->route('admin.exercises.index')
            ->with('success', 'Bài tập đã bị xóa');
    }
}
