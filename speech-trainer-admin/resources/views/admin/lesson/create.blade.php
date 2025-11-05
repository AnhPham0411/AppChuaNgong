@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Thêm bài học</h1>
<form method="POST" action="{{ route('admin.lessons.store') }}" class="space-y-4">
  @csrf
  <label>Khóa học</label>
  <select name="course_id" class="border w-full p-2">
    @foreach($courses as $course)
      <option value="{{ $course->id }}">{{ $course->title }}</option>
    @endforeach
  </select>

  <label>Tiêu đề</label>
  <input type="text" name="title" class="border w-full p-2">

  <label>Mô tả</label>
  <textarea name="description" class="border w-full p-2"></textarea>

  <label>Nội dung lý thuyết</label>
  <textarea name="theory_content" class="border w-full p-2"></textarea>

  <label>Video URL</label>
  <input type="text" name="video_url" class="border w-full p-2">

  <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Lưu</button>
</form>
@endsection
