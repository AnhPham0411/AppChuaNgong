@extends('user.layout.app')

@section('title', $lesson->title)

@section('content')
<div class="max-w-4xl mx-auto py-12">
  <h2 class="text-2xl font-bold mb-4">{{ $lesson->title }}</h2>

  <h3 class="text-xl font-semibold mb-3">Danh sách bài tập</h3>
  <ul class="space-y-3">
    @foreach($lesson->exercises as $exercise)
      <li class="p-4 border rounded hover:bg-gray-50 flex justify-between">
        <span>{{ $exercise->question }}</span>
        <a href="{{ route('exercises.show',$exercise) }}" class="text-primary">Làm bài</a>
      </li>
    @endforeach
  </ul>
</div>
@endsection
