@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Danh sách bài học</h1>
<a href="{{ route('admin.lessons.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm bài học</a>

<table class="w-full mt-4 border">
  <thead>
    <tr class="bg-gray-200">
      <th class="px-4 py-2">ID</th>
      <th class="px-4 py-2">Tiêu đề</th>
      <th class="px-4 py-2">Khóa học</th>
      <th class="px-4 py-2">Hành động</th>
    </tr>
  </thead>
  <tbody>
    @foreach($lessons as $lesson)
    <tr>
      <td class="border px-4 py-2">{{ $lesson->id }}</td>
      <td class="border px-4 py-2">{{ $lesson->title }}</td>
      <td class="border px-4 py-2">{{ $lesson->course->title }}</td>
      <td class="border px-4 py-2">
        <a href="{{ route('admin.lessons.edit',$lesson) }}" class="text-blue-500">Sửa</a> |
        <form action="{{ route('admin.lessons.destroy',$lesson) }}" method="POST" class="inline">
          @csrf @method('DELETE')
          <button type="submit" class="text-red-500">Xóa</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
