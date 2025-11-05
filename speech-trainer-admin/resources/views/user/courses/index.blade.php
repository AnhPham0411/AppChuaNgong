@extends('user.layout.app')

@section('title', 'Danh sách chuyên đề')

@section('content')
<section class="py-20 bg-white">
  <div class="max-w-6xl mx-auto px-6">

    <!-- Giới thiệu tính năng -->
    <div class="text-center mb-16">
      <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
        🎙️ VietVoice - AI chỉnh giọng, tự tin tỏa sáng
      </h1>
      <p class="text-gray-600 text-lg max-w-2xl mx-auto leading-relaxed">
        VietVoice là nền tảng luyện phát âm thông minh sử dụng công nghệ
        <strong>AI nhận dạng giọng nói</strong> và <strong>phân tích âm vị (phoneme)</strong>
        giúp bạn cải thiện phát âm, nói tự nhiên và chuẩn xác hơn mỗi ngày.
      </p>
      <div class="mt-6">
        <a href="#courses"
           class="inline-block bg-primary text-white px-6 py-3 rounded-xl shadow hover:bg-primary/90 transition">
          Bắt đầu luyện tập ngay
        </a>
      </div>
    </div>

    <!-- Tiêu đề chuyên đề -->
    <div id="courses" class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-900 mb-3">
        Chọn chuyên đề luyện phát âm
      </h2>
      <p class="text-gray-600 text-lg">
        Luyện tập theo từng chuyên đề để cải thiện phát âm tiếng Việt chuẩn hơn.
      </p>
    </div>

    @php
      // Danh sách màu để random
      $colors = [
        ['bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white', 'bg-primary text-white hover:bg-primary/90'],
        ['bg-secondary/10 text-secondary group-hover:bg-secondary group-hover:text-white', 'bg-secondary text-white hover:bg-secondary/90'],
        ['bg-yellow-100 text-yellow-500 group-hover:bg-yellow-500 group-hover:text-white', 'bg-yellow-500 text-white hover:bg-yellow-600'],
        ['bg-pink-100 text-pink-500 group-hover:bg-pink-500 group-hover:text-white', 'bg-pink-500 text-white hover:bg-pink-600'],
        ['bg-blue-100 text-blue-500 group-hover:bg-blue-500 group-hover:text-white', 'bg-blue-500 text-white hover:bg-blue-600'],
        ['bg-green-100 text-green-500 group-hover:bg-green-500 group-hover:text-white', 'bg-green-500 text-white hover:bg-green-600'],
      ];
    @endphp

    <!-- Danh sách chuyên đề -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
      @foreach($courses as $course)
        @php
          $color = $colors[$course->id % count($colors)];
        @endphp
        <div class="group bg-gray-50 border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all">
          <div class="w-14 h-14 {{ $color[0] }} flex items-center justify-center rounded-xl mb-4 transition-all">
            <i class="ri-volume-up-line text-2xl"></i>
          </div>
          <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $course->title }}</h3>
          <p class="text-gray-600 mb-4">{{ $course->description }}</p>
          <a href="{{ route('courses.show', $course->id) }}"
             class="mt-auto px-5 py-2.5 rounded-lg transition {{ $color[1] }}">
            Vào luyện tập
          </a>
        </div>
      @endforeach
    </div>

  </div>
</section>
@endsection
