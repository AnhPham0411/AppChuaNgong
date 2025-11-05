@extends('user.layout.app')

@section('title', $course->title)

@section('content')
    <section class="py-20 bg-white">
        <div class="max-w-6xl mx-auto px-6">
            <!-- Tiêu đề & mô tả -->
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-3">{{ $course->title }}</h2>
                <p class="text-gray-600 text-lg">{{ $course->description }}</p>
            </div>

            <!-- Danh sách bài học -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="group bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-all">
                    <!-- Icon mặc định xanh -->
                    <div
                        class="w-14 h-14 bg-blue-50 text-blue-500 flex items-center justify-center rounded-xl mb-4 transition-all group-hover:bg-blue-500 group-hover:text-white">
                        <i class="ri-book-open-line text-2xl"></i>
                    </div>

                    <!-- Tiêu đề cố định -->
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Lý thuyết</h3>

                    <!-- Mô tả -->
                    <p class="text-gray-600 mb-4 line-clamp-2">
                        Tìm hiểu khái niệm, ví dụ minh họa và các quy tắc phát âm chuẩn tiếng Việt trước khi luyện tập thực
                        hành.
                    </p>

                    <!-- Nút hành động -->
                    <a href="{{ route('lessons.theory', $course->id) }}"
                        class="mt-auto px-5 py-2.5 rounded-lg bg-blue-500 text-white hover:bg-blue-600 transition">
                        Xem lý thuyết
                    </a>
                </div>


                @foreach($course->lessons as $lesson)
                    <div
                        class="group bg-gray-50 border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-lg transition-all">
                        <!-- Icon màu ngẫu nhiên -->
                        @php
                            $colors = [
                                ['bg-primary/10 text-primary group-hover:bg-primary group-hover:text-white', 'bg-primary text-white hover:bg-primary/90'],
                                ['bg-secondary/10 text-secondary group-hover:bg-secondary group-hover:text-white', 'bg-secondary text-white hover:bg-secondary/90'],
                                ['bg-yellow-100 text-yellow-500 group-hover:bg-yellow-500 group-hover:text-white', 'bg-yellow-500 text-white hover:bg-yellow-600'],
                                ['bg-pink-100 text-pink-500 group-hover:bg-pink-500 group-hover:text-white', 'bg-pink-500 text-white hover:bg-pink-600'],
                                ['bg-blue-100 text-blue-500 group-hover:bg-blue-500 group-hover:text-white', 'bg-blue-500 text-white hover:bg-blue-600'],
                                ['bg-green-100 text-green-500 group-hover:bg-green-500 group-hover:text-white', 'bg-green-500 text-white hover:bg-green-600'],
                            ];
                            $color = $colors[$lesson->id % count($colors)];
                          @endphp

                        <div class="w-14 h-14 {{ $color[0] }} flex items-center justify-center rounded-xl mb-4 transition-all">
                            <i class="ri-book-open-line text-2xl"></i>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-800 mb-2">{{ $lesson->title }}</h3>
                        <p class="text-gray-600 mb-4 line-clamp-2">
                            {{ $lesson->description ?? 'Bài học luyện phát âm và thực hành theo chuyên đề.' }}
                        </p>

                        <a href="{{ route('lessons.show', $lesson->id) }}"
                            class="mt-auto px-5 py-2.5 rounded-lg transition {{ $color[1] }}">
                            Vào học
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
