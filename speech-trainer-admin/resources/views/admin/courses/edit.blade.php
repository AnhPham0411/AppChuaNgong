@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Sửa khóa học</h1>
<form method="POST" action="{{ route('admin.courses.update',$course) }}" class="space-y-4">
  @csrf @method('PUT')
  <label>Tiêu đề</label>
  <input type="text" name="title" value="{{ $course->title }}" class="border w-full p-2">

  <label>Mô tả</label>
  <textarea name="description" class="border w-full p-2">{{ $course->description }}</textarea>

  <label>Trạng thái</label>
  <select name="status" class="border w-full p-2">
    <option value="draft" @if($course->status=='draft') selected @endif>Nháp</option>
    <option value="published" @if($course->status=='published') selected @endif>Công khai</option>
  </select>

  <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Cập nhật</button>
</form>
@endsection
