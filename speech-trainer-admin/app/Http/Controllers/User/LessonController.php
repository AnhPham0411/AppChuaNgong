<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Lesson;

class LessonController extends Controller
{
    public function show(Lesson $lesson)
    {
        // load exercises của lesson
        $lesson->load('exercises');
        return view('user.lesson.show', compact('lesson'));
    }
}


