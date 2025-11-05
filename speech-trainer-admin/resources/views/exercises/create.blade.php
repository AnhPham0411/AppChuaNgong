@extends('layouts.app')

@section('content')
<h2>Thêm bài tập cho: {{ $lesson->title }}</h2>
<form method="POST" action="{{ route('exercises.store',$lesson) }}">
    @csrf
    <label>Loại bài tập</label>
    <select name="type">
        <option value="speaking">Speaking</option>
        <option value="quiz">Quiz</option>
        <option value="theory_check">Theory Check</option>
    </select>
    <label>Câu hỏi</label>
    <textarea name="question"></textarea>
    <button type="submit">Lưu</button>
</form>
@endsection
