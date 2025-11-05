@extends('layouts.app')

@section('content')
<h2>{{ $lesson->title }}</h2>
<p>{{ $lesson->description }}</p>
<div>{!! $lesson->theory_content !!}</div>

<h3>Bài tập</h3>
<ul>
    @foreach($lesson->exercises as $ex)
        <li>{{ $ex->question }} ({{ $ex->type }})</li>
    @endforeach
</ul>
@endsection
