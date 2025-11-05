@extends('admin.layout.app')

@section('title', 'Admin Home')

@section('content')
  <h2 class="text-2xl font-bold mb-6">Tổng quan hệ thống</h2>

  <div class="grid md:grid-cols-3 gap-6">
    <div class="bg-white p-6 rounded shadow">
      <h3 class="text-lg font-semibold mb-2">👥 Người dùng</h3>
      <p class="text-3xl font-bold text-primary">1,250</p>
      <p class="text-sm text-gray-500">Tổng số người dùng</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
      <h3 class="text-lg font-semibold mb-2">📚 Bài học</h3>
      <p class="text-3xl font-bold text-secondary">320</p>
      <p class="text-sm text-gray-500">Đang hoạt động</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
      <h3 class="text-lg font-semibold mb-2">📊 Báo cáo</h3>
      <p class="text-3xl font-bold text-green-600">45</p>
      <p class="text-sm text-gray-500">Trong tháng này</p>
    </div>
  </div>
@endsection
