@extends('user.layout.app')

@section('title', 'Danh sách chuyên đề')

@section('content')
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">
    <!-- Tiêu đề & Mô tả -->
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-3">
        Chọn chuyên đề luyện phát âm
      </h2>
      <p class="text-gray-600 text-lg">
        Luyện tập theo từng chuyên đề để cải thiện phát âm tiếng Việt chuẩn hơn.
      </p>
    </div>

    <!-- Danh sách chuyên đề -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Ví dụ chuyên đề -->
      <div class="group bg-gray-50 border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all cursor-pointer">
        <div class="w-14 h-14 bg-primary/10 text-primary flex items-center justify-center rounded-xl mb-4 group-hover:bg-primary group-hover:text-white transition-all">
          <i class="ri-volume-up-line text-2xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Chữa ngọng L - N</h3>
        <p class="text-gray-600 mb-4">Học cách phân biệt và phát âm chuẩn các từ chứa phụ âm L và N.</p>
        <a href="{{ route('exercises.show', 1) }}" class="mt-auto px-5 py-2.5 bg-primary text-white rounded-lg hover:bg-primary/90 transition">
          Vào luyện tập
        </a>
      </div>

      <!-- Thêm các chuyên đề khác tương tự -->
    </div>
  </div>
</section>
@endsection
