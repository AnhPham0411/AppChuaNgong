@extends('admin.layout.app')

@section('title', 'Quản lý người dùng')

@section('content')
  <h2 class="text-2xl font-bold mb-6">Quản lý người dùng</h2>

  <div class="bg-white rounded shadow p-6">
    <div class="flex justify-between items-center mb-4">
      <h3 class="text-lg font-semibold">Danh sách người dùng</h3>
      <a href="#" class="px-4 py-2 bg-primary text-white rounded hover:bg-primary/90">
        + Thêm người dùng
      </a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full text-sm border-collapse">
        <thead>
          <tr class="bg-gray-100 text-left">
            <th class="py-2 px-3 border">ID</th>
            <th class="py-2 px-3 border">Tên</th>
            <th class="py-2 px-3 border">Email</th>
            <th class="py-2 px-3 border">Vai trò</th>
            <th class="py-2 px-3 border">Ngày tạo</th>
            <th class="py-2 px-3 border">Hành động</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="py-2 px-3 border">1</td>
            <td class="py-2 px-3 border">Nguyễn Văn A</td>
            <td class="py-2 px-3 border">nguyenvana@example.com</td>
            <td class="py-2 px-3 border">User</td>
            <td class="py-2 px-3 border">2025-10-20</td>
            <td class="py-2 px-3 border space-x-2">
              <a href="#" class="px-2 py-1 bg-yellow-500 text-white rounded">Sửa</a>
              <a href="#" class="px-2 py-1 bg-red-500 text-white rounded">Xóa</a>
            </td>
          </tr>
          <tr>
            <td class="py-2 px-3 border">2</td>
            <td class="py-2 px-3 border">Trần Thị B</td>
            <td class="py-2 px-3 border">tranthib@example.com</td>
            <td class="py-2 px-3 border">Admin</td>
            <td class="py-2 px-3 border">2025-10-21</td>
            <td class="py-2 px-3 border space-x-2">
              <a href="#" class="px-2 py-1 bg-yellow-500 text-white rounded">Sửa</a>
              <a href="#" class="px-2 py-1 bg-red-500 text-white rounded">Xóa</a>
            </td>
          </tr>
          <!-- Thêm các dòng khác -->
        </tbody>
      </table>
    </div>
  </div>
@endsection
