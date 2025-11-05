@extends('user.layout.app')

@section('title', 'Tiến độ học tập')

@section('content')
<main class="max-w-6xl mx-auto px-6 py-12">
  <h2 class="text-2xl font-bold text-gray-900 mb-6">Tiến độ của bạn</h2>

  <!-- Các box thống kê -->
  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    <!-- XP -->
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6">
      <div class="flex items-center mb-4">
        <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center text-white">
          <i class="ri-flashlight-line text-xl"></i>
        </div>
        <h3 class="ml-3 font-semibold">Điểm XP</h3>
      </div>
      <div class="text-2xl font-bold text-primary mb-2">1,250</div>
      <div class="w-full bg-white rounded-full h-2">
        <div class="bg-primary h-2 rounded-full" style="width:75%"></div>
      </div>
      <p class="text-xs text-gray-600 mt-2">750 XP để lên cấp</p>
    </div>

    <!-- Chuỗi ngày -->
    <div class="bg-gradient-to-br from-orange-50 to-orange-100 rounded-2xl p-6">
      <div class="flex items-center mb-4">
        <div class="w-12 h-12 bg-secondary rounded-full flex items-center justify-center text-white">
          <i class="ri-fire-line text-xl"></i>
        </div>
        <h3 class="ml-3 font-semibold">Chuỗi ngày</h3>
      </div>
      <div class="text-2xl font-bold text-secondary mb-2">7 ngày</div>
      <p class="text-sm text-gray-600">Kỷ lục: 15 ngày</p>
    </div>

    <!-- Thời gian -->
    <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6">
      <div class="flex items-center mb-4">
        <div class="w-12 h-12 bg-purple-500 rounded-full flex items-center justify-center text-white">
          <i class="ri-time-line text-xl"></i>
        </div>
        <h3 class="ml-3 font-semibold">Thời gian</h3>
      </div>
      <div class="text-2xl font-bold text-purple-600 mb-2">24h</div>
      <p class="text-sm text-gray-600">Tuần này: 5h 30p</p>
    </div>
  </div>

  <!-- Lịch sử -->
  <div class="bg-white rounded-2xl shadow p-6 mt-8">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold">Lịch sử bài tập</h3>
      <div class="flex gap-2">
        <button class="px-3 py-1 border rounded-button">7 ngày</button>
        <button class="px-3 py-1 border rounded-button">30 ngày</button>
        <button class="px-3 py-1 border rounded-button bg-primary text-white">Toàn thời gian</button>
      </div>
    </div>
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead>
          <tr class="text-left text-gray-600">
            <th class="py-2">Ngày</th>
            <th class="py-2">Bài</th>
            <th class="py-2">Điểm chính xác</th>
            <th class="py-2">Ghi chú</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-t">
            <td class="py-2">04/10/2025</td>
            <td class="py-2">Âm TR</td>
            <td class="py-2">85%</td>
            <td class="py-2">Nhấn rõ TR</td>
          </tr>
          <tr class="border-t">
            <td class="py-2">03/10/2025</td>
            <td class="py-2">Dấu hỏi - ngã</td>
            <td class="py-2">78%</td>
            <td class="py-2">Tăng kiểm soát âm điệu</td>
          </tr>
          <tr class="border-t">
            <td class="py-2">02/10/2025</td>
            <td class="py-2">Âm L</td>
            <td class="py-2">92%</td>
            <td class="py-2">Giữ tốc độ ổn định</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</main>
@endsection
