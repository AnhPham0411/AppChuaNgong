<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::with('course')->get();
        return view('admin.lesson.index', compact('lessons'));
    }

    public function create(Course $course = null)
    {
        $courses = Course::all();
        return view('admin.lesson.create', compact('courses','course'));
    }

    public function store(Request $request, Course $course = null)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        if ($course) {
            $course->lessons()->create($request->all());
        } else {
            Lesson::create($request->all());
        }

        return redirect()->route('admin.lesson.index')
                         ->with('success','Bài học đã được thêm');
    }

    public function show(Lesson $lesson)
    {
        return view('admin.lesson.show', compact('lesson'));
    }

    public function edit(Lesson $lesson)
    {
        $courses = Course::all();
        return view('admin.lesson.edit', compact('lesson','courses'));
    }

    public function update(Request $request, Lesson $lesson)
    {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $lesson->update($request->all());
        return redirect()->route('admin.lesson.index')
                         ->with('success','Bài học đã được cập nhật');
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->delete();
        return redirect()->route('admin.lesson.index')
                         ->with('success','Bài học đã bị xóa');
    }
}
