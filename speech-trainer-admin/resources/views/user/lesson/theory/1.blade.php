@extends('user.layout.app')

@section('title', 'Lý thuyết: Phát âm L và N')

@section('content')
    <section class="py-20 bg-white">
        <div class="max-w-5xl mx-auto px-6">

            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-primary mb-4">
                    Hướng Dẫn Thực Hành Phát Âm “L” Và “N” Chuẩn
                </h1>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Phát âm chuẩn “L” (âm miệng) và “N” (âm mũi) giúp bạn nói tự nhiên, dễ nghe và chuyên nghiệp hơn — đặc
                    biệt trong giao tiếp, thuyết trình, hay giảng dạy.
                    Hãy luyện tập cùng <strong>AI VietVoice</strong> để nhận phản hồi tức thì và tiến bộ nhanh chóng.
                </p>
            </div>

            <!-- Card Lý thuyết -->
            <div class="bg-gray-50 border border-gray-100 rounded-2xl p-8 shadow-sm hover:shadow-lg transition-all">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bước 1: Đặt Lưỡi Đúng Vị Trí</h2>
                <p class="text-gray-700 leading-relaxed mb-4">
                    <strong>Âm “L”:</strong> Đầu lưỡi chạm nhẹ vào phần sau răng cửa hàm trên, miệng mở vừa; uốn cong rồi
                    bật lên, hơi thoát qua hai bên lưỡi.
                    {{-- <em>(Hãy ghi âm bạn nói “L” và so sánh với giọng mẫu bên dưới.)</em> --}}
                </p>

                {{-- <div class="flex items-center gap-4 mb-6">
                    <audio controls class="w-1/2">
                        <source src="{{ asset('storage/audio/L-mau.mp3') }}" type="audio/mpeg">
                        Trình duyệt không hỗ trợ audio.
                    </audio>
                    <button onclick="startRecording('L')"
                        class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary/90">
                        🎤 Ghi âm tôi phát âm “L”
                    </button>
                </div> --}}

                <p class="text-gray-700 leading-relaxed mb-4">
                    <strong>Âm “N”:</strong> Đầu lưỡi chạm nhẹ vòm cứng gần răng hàm trên, bật xuống nhanh, hơi đi qua mũi.
                    <em>(Thử ghi âm “N” và nghe lại sự rung trong mũi.)</em>
                </p>

                {{-- <div class="flex items-center gap-4 mb-6">
                    <audio controls class="w-1/2">
                        <source src="{{ asset('storage/audio/N-mau.mp3') }}" type="audio/mpeg">
                    </audio>
                    <button onclick="startRecording('N')"
                        class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-primary/90">
                        🎤 Ghi âm tôi phát âm “N”
                    </button>
                </div> --}}

                <img src="{{ asset('storage/theory/nl.png') }}" alt="Hướng dẫn vị trí lưỡi"
                    class="w-full rounded-xl shadow mb-8">

                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bước 2: Lặp Lại Để Xây Thói Quen</h2>
                <p class="text-gray-700 mb-4">
                    Lặp lại âm đơn lẻ (“L-L-L”, “N-N-N”) chậm rãi.
                    Xen kẽ “L-N-L-N”, tăng tốc dần. Dành <strong>10 phút/ngày</strong> để cơ miệng linh hoạt và giảm nhầm
                    lẫn.
                </p>

                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bước 3: Đọc Văn Bản – Áp Dụng Thực Tế</h2>
                <p class="text-gray-700 mb-4">
                    Hãy bắt đầu với những từ đơn giản như <strong>“Lan”</strong> và <strong>“núi”</strong> – đọc to, ghi âm
                    lại và tự lắng nghe để cảm nhận sự khác biệt giữa các âm.
                    Bạn có thể luyện trực tiếp cùng <strong>VietVoice</strong>, nơi cung cấp hệ thống bài tập từ cơ bản đến
                    nâng cao, giúp bạn cải thiện phát âm mỗi ngày một cách hiệu quả.
                </p>




                <h2 class="text-2xl font-semibold text-gray-800 mb-4">Bước 4: Áp Dụng Trong Giao Tiếp</h2>
                <p class="text-gray-700 mb-6">
                    Luyện qua <strong>gọi điện, họp online, thuyết trình</strong>.
                    Giữ tốc độ vừa phải, tập trung rõ “L/N”. Nhận phản hồi từ bạn bè hoặc AI.
                    Sau <strong>1 tuần</strong>, lỗi phát âm sẽ biến mất, giọng bạn tự nhiên và chuyên nghiệp hơn.
                </p>

                <div class="text-center">
                    <a href="{{ route('courses.show', 1) }}"
                        class="inline-block bg-primary text-white px-8 py-3 rounded-xl text-lg shadow hover:bg-primary/90 transition">
                        🚀 Thực hành cùng AI ngay nào!
                    </a>
                </div>
            </div>
        </div>
    </section>

    <script>
        function startRecording(sound) {
            alert("🎙️ Bắt đầu ghi âm âm '" + sound + "' — (chức năng sẽ được tích hợp sau)");
        }
    </script>
@endsection
