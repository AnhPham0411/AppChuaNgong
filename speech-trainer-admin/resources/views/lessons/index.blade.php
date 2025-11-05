@extends('layouts.app')

@section('content')
<h1>Danh sách bài học</h1>
<ul>
    @foreach($lessons as $lesson)
        <li>
            <a href="{{ route('lessons.show',$lesson) }}">{{ $lesson->title }}</a>
        </li>
    @endforeach
</ul>
@endsection
