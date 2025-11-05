@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Thêm khóa học</h1>
<form method="POST" action="{{ route('admin.courses.store') }}" class="space-y-4">
  @csrf
  <label>Tiêu đề</label>
  <input type="text" name="title" class="border w-full p-2">

  <label>Mô tả</label>
  <textarea name="description" class="border w-full p-2"></textarea>

  <label>Trạng thái</label>
  <select name="status" class="border w-full p-2">
    <option value="draft">Nháp</option>
    <option value="published">Công khai</option>
  </select>

  <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Lưu</button>
</form>
@endsection
