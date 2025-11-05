@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Danh sách khóa học</h1>
<a href="{{ route('admin.courses.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm khóa học</a>

<table class="w-full mt-4 border">
  <thead>
    <tr class="bg-gray-200">
      <th class="px-4 py-2">ID</th>
      <th class="px-4 py-2">Tiêu đề</th>
      <th class="px-4 py-2">Trạng thái</th>
      <th class="px-4 py-2">Hành động</th>
    </tr>
  </thead>
  <tbody>
    @foreach($courses as $course)
    <tr>
      <td class="border px-4 py-2">{{ $course->id }}</td>
      <td class="border px-4 py-2">{{ $course->title }}</td>
      <td class="border px-4 py-2">{{ $course->status }}</td>
      <td class="border px-4 py-2">
        <a href="{{ route('admin.courses.edit',$course) }}" class="text-blue-500">Sửa</a> |
        <form action="{{ route('admin.courses.destroy',$course) }}" method="POST" class="inline">
          @csrf @method('DELETE')
          <button type="submit" class="text-red-500">Xóa</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
