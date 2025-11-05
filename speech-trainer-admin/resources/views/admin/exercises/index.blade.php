@extends('admin.layout.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Danh sách bài tập</h1>
<a href="{{ route('admin.exercises.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">+ Thêm bài tập</a>

<table class="w-full mt-4 border">
  <thead>
    <tr class="bg-gray-200">
      <th class="px-4 py-2">ID</th>
      <th class="px-4 py-2">Câu hỏi</th>
      <th class="px-4 py-2">Loại</th>
      <th class="px-4 py-2">Bài học</th>
      <th class="px-4 py-2">Miễn phí?</th>
      <th class="px-4 py-2">Hành động</th>
    </tr>
  </thead>
  <tbody>
    @foreach($exercises as $ex)
    <tr>
      <td class="border px-4 py-2">{{ $ex->id }}</td>
      <td class="border px-4 py-2">{{ $ex->question }}</td>
      <td class="border px-4 py-2">{{ ucfirst($ex->type) }}</td>
      <td class="border px-4 py-2">{{ $ex->lesson->title ?? '' }}</td>
      <td class="border px-4 py-2">{{ $ex->is_free ? 'Free' : 'Paid' }}</td>
      <td class="border px-4 py-2 space-x-2">
        <a href="{{ route('admin.exercises.edit',$ex) }}" class="text-blue-500">Sửa</a>
        <form action="{{ route('admin.exercises.destroy',$ex) }}" method="POST" class="inline">
          @csrf @method('DELETE')
          <button type="submit" class="text-red-500" onclick="return confirm('Bạn có chắc muốn xóa?')">Xóa</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection
