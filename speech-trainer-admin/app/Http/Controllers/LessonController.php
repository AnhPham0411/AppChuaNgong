<?php
namespace App\Http\Controllers;

use App\Models\Lesson;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function index()
    {
        $lessons = Lesson::all();
        return view('lessons.index', compact('lessons'));
    }

    public function create()
    {
        return view('lessons.create');
    }

    public function store(Request $request)
    {
        Lesson::create($request->all());
        return redirect()->route('lessons.index');
    }

    public function show(Lesson $lesson)
    {
        return view('lessons.show', compact('lesson'));
    }
}
