@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Sửa bài học</h1>
<form method="POST" action="{{ route('admin.lessons.update',$lesson) }}" class="space-y-4">
  @csrf @method('PUT')

  <label>Khóa học</label>
  <select name="course_id" class="border w-full p-2">
    @foreach($courses as $course)
      <option value="{{ $course->id }}" @if($lesson->course_id==$course->id) selected @endif>
        {{ $course->title }}
      </option>
    @endforeach
  </select>

  <label>Tiêu đề</label>
  <input type="text" name="title" value="{{ $lesson->title }}" class="border w-full p-2">

  <label>Mô tả</label>
  <textarea name="description" class="border w-full p-2">{{ $lesson->description }}</textarea>

  <label>Nội dung lý thuyết</label>
  <textarea name="theory_content" class="border w-full p-2">{{ $lesson->theory_content }}</textarea>

  <label>Video URL</label>
  <input type="text" name="video_url" value="{{ $lesson->video_url }}" class="border w-full p-2">

  <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cập nhật</button>
</form>
@endsection
