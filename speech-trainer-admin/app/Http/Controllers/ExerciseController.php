<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    // Trang danh sách chuyên đề
    public function index()
    {
        return view('user.exercises.index');
    }

    // Trang chi tiết bài tập
    public function show($id)
    {
        // $id có thể là id chuyên đề hoặc id bài
        return view('user.exercises.show', compact('id'));
    }
}
