<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Course;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('user.courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $course->load('lessons');
        return view('user.courses.show', compact('course'));
    }
}
