@extends('user.layout.app')

@section('title', 'Trang chủ')

@section('content')
    <!-- Hero Section -->
    {{-- <section class="relative w-full overflow-hidden">
        <div id="slider" class="flex transition-transform duration-700 ease-in-out">
            <div class="min-w-full relative overflow-hidden" style="
                    background-image: url('https://readdy.ai/api/search-image?query=friendly%20modern%20vietnamese%20person%20speaking%20confidently%20with%20microphone%20soft%20blue%20background%20minimalist%20clean%20illustration%20encouraging%20atmosphere%20left%20side%20white%20space%20for%20text%20right%20side%20character%20speaking&width=1200&height=600&seq=hero1&orientation=landscape');
                    background-size: cover;
                    background-position: center;
                  ">
                <div class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-transparent"></div>
                <div class="relative w-full px-6 py-20">
                    <div class="max-w-6xl mx-auto">
                        <div class="grid md:grid-cols-2 gap-12 items-center">
                            <div class="space-y-8">
                                <div class="space-y-4">
                                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight">
                                        Nói rõ ràng,
                                        <span class="text-primary">tự tin hơn</span>
                                        mỗi ngày
                                    </h1>
                                    <p class="text-lg text-gray-600 leading-relaxed">
                                        Khắc phục khó khăn phát âm và chữa ngọng tiếng Việt với
                                        phương pháp khoa học, AI thông minh và bài tập cá nhân hóa.
                                    </p>
                                </div>
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <button
                                        class="!rounded-button whitespace-nowrap bg-secondary text-white px-8 py-4 font-semibold text-lg hover:bg-secondary/90 transition-all transform hover:scale-105 shadow-lg">
                                        Bắt đầu luyện tập
                                    </button>
                                    <button
                                        class="!rounded-button whitespace-nowrap border-2 border-primary text-primary px-8 py-4 font-semibold text-lg hover:bg-primary hover:text-white transition-all">
                                        Xem demo
                                    </button>
                                </div>
                                <div class="flex items-center space-x-8 pt-4">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-primary">10K+</div>
                                        <div class="text-sm text-gray-600">Học viên</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-primary">95%</div>
                                        <div class="text-sm text-gray-600">Cải thiện</div>
                                    </div>
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-primary">4.9★</div>
                                        <div class="text-sm text-gray-600">Đánh giá</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="min-w-full bg-gradient-to-r from-blue-700 to-blue-500 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6">
                <div class="md:w-1/2 text-center md:text-left space-y-6">
                    <h2 class="text-4xl md:text-5xl font-bold">
                        Công cụ AI đầu tiên chữa phát âm cho người Việt Nam
                    </h2>
                    <a href="#contact"
                        class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition">Bắt
                        đầu luyện giọng miễn phí</a>
                </div>
                <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/3659/3659898.png" alt="AI Voice"
                        class="w-72 animate-bounce" />
                </div>
            </div>

            <div
                class="min-w-full bg-gradient-to-r from-indigo-600 to-blue-400 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6">
                <div class="md:w-1/2 text-center md:text-left space-y-6">
                    <h2 class="text-4xl md:text-5xl font-bold">
                        AI test giọng miễn phí
                    </h2>
                    <a href="#products"
                        class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition">Thử
                        ngay</a>
                </div>
                <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png" alt="Test Voice"
                        class="w-72 animate-pulse" />
                </div>
            </div>

            <div
                class="min-w-full bg-gradient-to-r from-blue-800 to-cyan-500 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6">
                <div class="md:w-1/2 text-center md:text-left space-y-6">
                    <h2 class="text-4xl md:text-5xl font-bold">
                        Khóa học cùng chuyên gia hàng đầu
                    </h2>
                    <a href="#pricing"
                        class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition">Đăng
                        ký ngay</a>
                </div>
                <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Expert"
                        class="w-72 animate-fadeIn" />
                </div>
            </div>
        </div>
        <button id="prev"
            class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full z-10">
            <i class="ri-arrow-left-s-line text-2xl"></i>
        </button>
        <button id="next"
            class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full z-10">
            <i class="ri-arrow-right-s-line text-2xl"></i>
        </button>

        <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3 z-10">
            <span class="dot w-3 h-3 bg-white rounded-full cursor-pointer"></span>
            <span class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"></span>
            <span class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"></span>
            <span class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"></span>
        </div>
    </section> --}}

    <!-- 🌟 SẢN PHẨM CỦA CHÚNG TÔI -->
    <section id="products" class="py-20 bg-gradient-to-b from-gray-50 to-white">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-10">🌟 Sản phẩm của chúng tôi</h2>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Luyện phát âm -->
                <div
                    class="group bg-white border border-gray-200 p-8 rounded-2xl shadow-sm hover:shadow-xl hover:border-blue-400 transition-all duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png" alt="Luyện phát âm"
                        class="w-20 mx-auto mb-5 opacity-90 group-hover:scale-105 transition-transform duration-300" />
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Luyện phát âm</h3>
                    <p class="text-gray-600 mb-5 leading-relaxed">
                        Rèn luyện phát âm tiếng Việt chuẩn với công nghệ AI nhận dạng giọng nói và so sánh âm vị.
                    </p>
                    <a href="{{ route('user.courses.index') }}"
                        class="inline-block bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-700 transition">Học
                        ngay</a>
                </div>

                <!-- Khóa học video -->
                <div
                    class="group bg-white border border-gray-200 p-8 rounded-2xl shadow-sm hover:shadow-xl hover:border-orange-400 transition-all duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Khóa học video"
                        class="w-20 mx-auto mb-5 opacity-90 group-hover:scale-105 transition-transform duration-300" />
                    <h3 class="text-xl font-semibold text-gray-800 mb-3">Khóa học video</h3>
                    <p class="text-gray-600 mb-5 leading-relaxed">
                        Xem các bài học video ngắn, súc tích giúp bạn cải thiện kỹ năng giao tiếp và phát âm tự nhiên.
                    </p>
                    <a href="{{ route('user.courses.index') }}"
                        class="inline-block bg-orange-500 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-orange-600 transition">Học
                        ngay</a>
                </div>
            </div>
        </div>
    </section>

    <!-- 💎 GÓI DỊCH VỤ -->
    <section id="pricing" class="py-20 bg-gray-50">
        <div class="max-w-6xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-extrabold text-gray-900 mb-12">💎 Gói dịch vụ</h2>

            <div class="grid md:grid-cols-4 gap-8">
                @php
                    $plans = [
                        ['title' => 'Gói miễn phí', 'color' => 'blue', 'price' => '0đ', 'icon' => 'ri-gift-line', 'desc' => 'Trải nghiệm cơ bản với AI test giọng.', 'id' => 'free'],
                        ['title' => '1 tháng', 'color' => 'orange', 'price' => '199.000đ', 'icon' => 'ri-calendar-2-line', 'desc' => 'Học toàn bộ chuyên đề cơ bản.', 'id' => '1month'],
                        ['title' => '3 tháng', 'color' => 'green', 'price' => '499.000đ', 'icon' => 'ri-time-line', 'desc' => 'Phù hợp cho người học nâng cao.', 'id' => '3month'],
                        ['title' => '6 tháng', 'color' => 'purple', 'price' => '899.000đ', 'icon' => 'ri-award-line', 'desc' => 'Luyện lâu dài và nhận ưu đãi đặc biệt.', 'id' => '6month'],
                    ];
                  @endphp

                @foreach($plans as $plan)
                    <div
                        class="relative bg-white border-2 border-{{ $plan['color'] }}-200 p-8 rounded-2xl shadow-sm hover:shadow-xl hover:border-{{ $plan['color'] }}-400 transition-all duration-300">
                        <div
                            class="absolute -top-6 left-1/2 -translate-x-1/2 w-12 h-12 bg-{{ $plan['color'] }}-600 text-white flex items-center justify-center rounded-full shadow-md">
                            <i class="{{ $plan['icon'] }} text-lg"></i>
                        </div>
                        <h3 class="text-xl font-semibold mt-8 mb-3">{{ $plan['title'] }}</h3>
                        <p class="text-gray-600 mb-6">{{ $plan['desc'] }}</p>
                        <span class="block text-2xl font-bold text-{{ $plan['color'] }}-600 mb-5">{{ $plan['price'] }}</span>
                        <a href="#{{ $plan['id'] }}"
                            class="inline-block bg-{{ $plan['color'] }}-600 text-white px-5 py-2.5 rounded-xl font-medium hover:bg-{{ $plan['color'] }}-700 transition">{{ $plan['price'] == '0đ' ? 'Trải nghiệm ngay' : 'Đăng ký ngay' }}</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>


    <!-- FORM LIÊN HỆ -->
    <section id="contact" class="py-20 bg-gradient-to-r from-blue-50 to-white">
        <div class="max-w-4xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">
                    📩 Liên hệ với chúng tôi
                </h2>
                <p class="text-gray-600">
                    Hãy chia sẻ những vấn đề của bạn để VietVoice đồng hành và hỗ trợ
                </p>
            </div>
            <form class="space-y-6 bg-white shadow-xl rounded-2xl p-8">
                <!-- Họ tên -->
                <div class="relative">
                    <i class="ri-user-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Họ và tên"
                        class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
                <!-- Số điện thoại -->
                <div class="relative">
                    <i class="ri-phone-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="tel" placeholder="Số điện thoại"
                        class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
                <!-- Email -->
                <div class="relative">
                    <i class="ri-mail-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="email" placeholder="Email"
                        class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition" />
                </div>
                <!-- Nội dung -->
                <div class="relative">
                    <i class="ri-edit-line absolute left-3 top-5 text-gray-400"></i>
                    <textarea placeholder="Mô tả vấn đề, yêu cầu của bạn..." rows="5"
                        class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"></textarea>
                </div>
                <!-- Nút gửi -->
                <button type="submit"
                    class="w-full bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition transform hover:scale-[1.02]">
                    Gửi ngay
                </button>
            </form>
        </div>
    </section>

@endsection
