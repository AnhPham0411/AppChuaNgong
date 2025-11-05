@extends('user.layout.app')

@section('title', 'Trang chủ')

@section('content')
  <!-- Hero Section -->
    <section class="relative w-full overflow-hidden">
      <div
        id="slider"
        class="flex transition-transform duration-700 ease-in-out"
      >
        <div
          class="min-w-full relative overflow-hidden"
          style="
            background-image: url('https://readdy.ai/api/search-image?query=friendly%20modern%20vietnamese%20person%20speaking%20confidently%20with%20microphone%20soft%20blue%20background%20minimalist%20clean%20illustration%20encouraging%20atmosphere%20left%20side%20white%20space%20for%20text%20right%20side%20character%20speaking&width=1200&height=600&seq=hero1&orientation=landscape');
            background-size: cover;
            background-position: center;
          "
        >
          <div
            class="absolute inset-0 bg-gradient-to-r from-white/95 via-white/80 to-transparent"
          ></div>
          <div class="relative w-full px-6 py-20">
            <div class="max-w-6xl mx-auto">
              <div class="grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-8">
                  <div class="space-y-4">
                    <h1
                      class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight"
                    >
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
                      class="!rounded-button whitespace-nowrap bg-secondary text-white px-8 py-4 font-semibold text-lg hover:bg-secondary/90 transition-all transform hover:scale-105 shadow-lg"
                    >
                      Bắt đầu luyện tập
                    </button>
                    <button
                      class="!rounded-button whitespace-nowrap border-2 border-primary text-primary px-8 py-4 font-semibold text-lg hover:bg-primary hover:text-white transition-all"
                    >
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
          class="min-w-full bg-gradient-to-r from-blue-700 to-blue-500 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6"
        >
          <div class="md:w-1/2 text-center md:text-left space-y-6">
            <h2 class="text-4xl md:text-5xl font-bold">
              Công cụ AI đầu tiên chữa phát âm cho người Việt Nam
            </h2>
            <a
              href="#contact"
              class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition"
              >Bắt đầu luyện giọng miễn phí</a
            >
          </div>
          <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img
              src="{{ asset('storage/logo/banner1.png') }}"
              alt="AI Voice"
              class="w-72 animate-bounce"
            />
          </div>
        </div>

        <div
          class="min-w-full bg-gradient-to-r from-indigo-600 to-blue-400 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6"
        >
          <div class="md:w-1/2 text-center md:text-left space-y-6">
            <h2 class="text-4xl md:text-5xl font-bold">
              AI test giọng miễn phí
            </h2>
            <a
              href="#products"
              class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition"
              >Thử ngay</a
            >
          </div>
          <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img
              src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png"
              alt="Test Voice"
              class="w-72 animate-pulse"
            />
          </div>
        </div>

        <div
          class="min-w-full bg-gradient-to-r from-blue-800 to-cyan-500 text-white flex flex-col md:flex-row items-center justify-center py-20 px-6"
        >
          <div class="md:w-1/2 text-center md:text-left space-y-6">
            <h2 class="text-4xl md:text-5xl font-bold">
              Khóa học cùng chuyên gia hàng đầu
            </h2>
            <a
              href="#pricing"
              class="inline-block bg-yellow-400 text-black px-6 py-3 rounded-button font-semibold hover:bg-yellow-300 transition"
              >Đăng ký ngay</a
            >
          </div>
          <div class="md:w-1/2 mt-8 md:mt-0 flex justify-center">
            <img
              src="{{ asset('storage/logo/chuyengia.png') }}"
              alt="Expert"
              class="w-72 animate-fadeIn"
            />
          </div>
        </div>
      </div>
      <button
        id="prev"
        class="absolute top-1/2 left-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full z-10"
      >
        <i class="ri-arrow-left-s-line text-2xl"></i>
      </button>
      <button
        id="next"
        class="absolute top-1/2 right-4 -translate-y-1/2 bg-white/30 hover:bg-white/50 text-white p-3 rounded-full z-10"
      >
        <i class="ri-arrow-right-s-line text-2xl"></i>
      </button>

      <div
        class="absolute bottom-6 left-1/2 -translate-x-1/2 flex space-x-3 z-10"
      >
        <span class="dot w-3 h-3 bg-white rounded-full cursor-pointer"></span>
        <span
          class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"
        ></span>
        <span
          class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"
        ></span>
        <span
          class="dot w-3 h-3 bg-white/50 rounded-full cursor-pointer"
        ></span>
      </div>
    </section>

    <!-- ĐẶT VẤN ĐỀ -->
    <section class="py-20 bg-white">
      <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-bold text-gray-900 mb-4">
            “Bộ đôi luyện tập” – Người thật + giao diện AI
          </h2>
          <p class="text-lg text-gray-600 max-w-3xl mx-auto">
            Giọng nói chưa chuẩn – cơ hội đã vuột mất. Đã bao lần bạn ngại nói
            vì sợ phát âm sai, nói vấp hay thiếu tự tin?
            <span class="font-semibold text-blue-700">VietVoice</span> mang đến
            giải pháp giúp bạn thay đổi giọng nói để mở ra cơ hội mới.
          </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <!-- Card 1 -->
          <div
            class="group bg-gradient-to-b from-blue-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-flashlight-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">AI phản hồi tức thì</h3>
            <p class="text-gray-600">
              Chỉ ra lỗi phát âm & hướng dẫn sửa chi tiết, như có huấn luyện
              viên riêng.
            </p>
          </div>
          <!-- Card 2 -->
          <div
            class="group bg-gradient-to-b from-orange-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-orange-500 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-bar-chart-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">Lộ trình cá nhân hóa</h3>
            <p class="text-gray-600">
              Theo dõi tiến bộ từng ngày, nghe rõ sự khác biệt của chính bạn.
            </p>
          </div>
          <!-- Card 3 -->
          <div
            class="group bg-gradient-to-b from-green-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-green-500 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-star-smile-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">Tự tin tỏa sáng</h3>
            <p class="text-gray-600">
              Video kỹ năng mềm giúp bạn nói hay, nói có trọng lượng trong mọi
              tình huống.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- VỀ VIETVOICE -->
    <section id="about" class="py-20 bg-gray-50">
      <div
        class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center"
      >
        <!-- Text -->
        <div class="space-y-6">
          <h2 class="text-3xl font-bold text-gray-900">Về VietVoice</h2>
          <p class="text-lg text-gray-600 leading-relaxed">
            <span class="font-semibold text-blue-700">VietVoice</span> là nền
            tảng tiên phong tại Việt Nam ứng dụng công nghệ AI trong việc hỗ trợ
            người dùng luyện phát âm chuẩn tiếng Việt và nâng cao toàn diện kỹ
            năng giao tiếp – thuyết trình. Chúng tôi cung cấp hệ thống bài tập
            chỉnh sửa giọng nói được thiết kế bởi chuyên gia và được AI phản hồi
            tức thì, giúp người học khắc phục lỗi phát âm và cải thiện giọng nói
            theo từng bước tiến bộ.
          </p>
        </div>
        <!-- Image minh họa -->
        <div class="flex justify-center">
          <img
            src="https://cdn-icons-png.flaticon.com/512/4712/4712109.png"
            alt="VietVoice AI"
            class="w-80 rounded-2xl shadow-lg hover:scale-105 transition"
          />
        </div>
      </div>
    </section>

    <!-- SẢN PHẨM -->
    <section id="products" class="py-20 bg-white">
      <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-12">🌟 Sản phẩm của chúng tôi</h2>
        <div class="grid md:grid-cols-3 gap-8">
          <!-- Card 1 -->
          <div
            class="group bg-gradient-to-b from-blue-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-blue-600 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-mic-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">Test AI Voice</h3>
            <p class="text-gray-600 mb-4">
              Kiểm tra giọng nói của bạn với AI và nhận phản hồi tức thì.
            </p>
            <a
              href="{{ route('user.courses.index') }}"
              class="inline-block bg-blue-600 text-white px-5 py-2 rounded-button font-medium hover:bg-blue-700 transition"
              >Xem chi tiết</a
            >
          </div>
          <!-- Card 2 -->
          <div
            class="group bg-gradient-to-b from-orange-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-orange-500 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-voiceprint-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">Luyện phát âm</h3>
            <p class="text-gray-600 mb-4">
              Lộ trình luyện tập cá nhân hóa, cải thiện từng ngày.
            </p>
            <a
              href="#"
              class="inline-block bg-orange-500 text-white px-5 py-2 rounded-button font-medium hover:bg-orange-600 transition"
              >Xem chi tiết</a
            >
          </div>
          <!-- Card 3 -->
          <div
            class="group bg-gradient-to-b from-green-50 to-white border p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <div
              class="w-16 h-16 bg-green-500 text-white flex items-center justify-center rounded-xl mx-auto mb-6 group-hover:scale-110 transition"
            >
              <i class="ri-graduation-cap-line text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold mb-3">Khóa học video</h3>
            <p class="text-gray-600 mb-4">
              Học cùng chuyên gia qua video kỹ năng mềm và thuyết trình.
            </p>
            <a
              href="#"
              class="inline-block bg-green-500 text-white px-5 py-2 rounded-button font-medium hover:bg-green-600 transition"
              >Xem chi tiết</a
            >
          </div>
        </div>
      </div>
    </section>

    <!-- GÓI DỊCH VỤ -->
    {{-- <section id="pricing" class="py-20 bg-gray-50">
      <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-12">💎 Gói dịch vụ</h2>
        <div class="grid md:grid-cols-4 gap-8">
          <!-- Free -->
          <div
            class="bg-white border-2 border-blue-100 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <h3 class="text-xl font-semibold mb-4">Gói miễn phí</h3>
            <p class="text-gray-600 mb-6">
              Trải nghiệm cơ bản với AI test giọng.
            </p>
            <span class="block text-2xl font-bold text-blue-600 mb-4">0đ</span>
            <a
              href="#"
              class="inline-block bg-blue-600 text-white px-5 py-2 rounded-button font-medium hover:bg-blue-700 transition"
              >Bắt đầu</a
            >
          </div>
          <!-- 1 tháng -->
          <div
            class="bg-white border-2 border-orange-200 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <h3 class="text-xl font-semibold mb-4">1 tháng</h3>
            <p class="text-gray-600 mb-6">
              Luyện tập chuyên sâu trong 30 ngày.
            </p>
            <span class="block text-2xl font-bold text-orange-500 mb-4"
              >199.000đ</span
            >
            <a
              href="#"
              class="inline-block bg-orange-500 text-white px-5 py-2 rounded-button font-medium hover:bg-orange-600 transition"
              >Đăng ký ngay</a
            >
          </div>
          <!-- 3 tháng -->
          <div
            class="bg-white border-2 border-green-200 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <h3 class="text-xl font-semibold mb-4">3 tháng</h3>
            <p class="text-gray-600 mb-6">Theo dõi tiến bộ rõ rệt từng tuần.</p>
            <span class="block text-2xl font-bold text-green-600 mb-4"
              >499.000đ</span
            >
            <a
              href="#"
              class="inline-block bg-green-600 text-white px-5 py-2 rounded-button font-medium hover:bg-green-700 transition"
              >Đăng ký ngay</a
            >
          </div>
          <!-- 6 tháng -->
          <div
            class="bg-white border-2 border-purple-200 p-8 rounded-2xl shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2"
          >
            <h3 class="text-xl font-semibold mb-4">6 tháng</h3>
            <p class="text-gray-600 mb-6">
              Lộ trình dài hạn, tiết kiệm chi phí.
            </p>
            <span class="block text-2xl font-bold text-purple-600 mb-4"
              >899.000đ</span
            >
            <a
              href="#"
              class="inline-block bg-purple-600 text-white px-5 py-2 rounded-button font-medium hover:bg-purple-700 transition"
              >Đăng ký ngay</a
            >
          </div>
        </div>
      </div>
    </section> --}}

    <!-- LỢI ÍCH -->
    <section class="py-20 bg-white">
      <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold mb-12">✨ Lợi ích khi tham gia</h2>
        <div class="grid md:grid-cols-2 gap-8">
          <div
            class="flex items-start space-x-4 bg-gradient-to-r from-blue-50 to-white p-6 rounded-2xl shadow hover:shadow-lg transition"
          >
            <div
              class="w-12 h-12 bg-blue-600 text-white flex items-center justify-center rounded-lg"
            >
              <i class="ri-voiceprint-line text-2xl"></i>
            </div>
            <div class="text-left">
              <h3 class="font-semibold text-lg">Phát âm chuẩn</h3>
              <p class="text-gray-600">Giọng nói sáng rõ hơn mỗi ngày</p>
            </div>
          </div>
          <div
            class="flex items-start space-x-4 bg-gradient-to-r from-orange-50 to-white p-6 rounded-2xl shadow hover:shadow-lg transition"
          >
            <div
              class="w-12 h-12 bg-orange-500 text-white flex items-center justify-center rounded-lg"
            >
              <i class="ri-mic-line text-2xl"></i>
            </div>
            <div class="text-left">
              <h3 class="font-semibold text-lg">Tự tin giao tiếp</h3>
              <p class="text-gray-600">
                Thuyết trình trước đám đông dễ dàng hơn
              </p>
            </div>
          </div>
          <div
            class="flex items-start space-x-4 bg-gradient-to-r from-green-50 to-white p-6 rounded-2xl shadow hover:shadow-lg transition"
          >
            <div
              class="w-12 h-12 bg-green-500 text-white flex items-center justify-center rounded-lg"
            >
              <i class="ri-star-smile-line text-2xl"></i>
            </div>
            <div class="text-left">
              <h3 class="font-semibold text-lg">Gây ấn tượng mạnh</h3>
              <p class="text-gray-600">Trong học tập & công việc</p>
            </div>
          </div>
          <div
            class="flex items-start space-x-4 bg-gradient-to-r from-purple-50 to-white p-6 rounded-2xl shadow hover:shadow-lg transition"
          >
            <div
              class="w-12 h-12 bg-purple-600 text-white flex items-center justify-center rounded-lg"
            >
              <i class="ri-briefcase-line text-2xl"></i>
            </div>
            <div class="text-left">
              <h3 class="font-semibold text-lg">Nâng lợi thế cạnh tranh</h3>
              <p class="text-gray-600">Trên thị trường lao động</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CHIA SẺ -->
    <section class="bg-gray-100 py-20">
      <div
        class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center"
      >
        <!-- Hình giảng viên -->
        <div class="relative inline-block">
          <img
            src="https://scontent.fhan14-3.fna.fbcdn.net/v/t39.30808-6/514403227_24956485783940158_4567125531020798669_n.jpg?_nc_cat=103&ccb=1-7&_nc_sid=a5f93a&_nc_eui2=AeGp23bRk2BZpW0RcvY_prBAH57N42-50yUfns3jb7nTJVbIvXgJrmVKBjmNMND07a64SmTD2Wph6_WU8NNAslKP&_nc_ohc=xO4P3a0BwqQQ7kNvwHpC9f3&_nc_oc=AdlFtPtBAs9ITDx0PDhAHUIo8_Mdqxxzlqna8JDMsvzK0bzbdqjXUax0-KCIKmBvmkE&_nc_zt=23&_nc_ht=scontent.fhan14-3.fna&_nc_gid=q2-CGWJRRbzkkA2boY3HEg&oh=00_Afd9AcPx-ItJEDDmLSbXUYRc4wBo1gOGfDl4VMbHB6vKKQ&oe=69054ADD"
            alt="Giảng viên Thanh Nga"
            class="rounded-2xl shadow-lg transform rotate-[-3deg] hover:rotate-0 transition duration-500"
          />

          <!-- Caption đẹp hơn -->
          <div
            class="absolute -bottom-6 left-1/2 -translate-x-1/2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-3 rounded-full shadow-lg flex items-center space-x-2 font-semibold text-sm md:text-base hover:scale-105 transition"
          >
            <i class="ri-user-star-line text-lg"></i>
            <span>Giảng viên Thanh Nga</span>
          </div>
        </div>

        <!-- Nội dung + video -->
        <div class="space-y-6">
          <h2 class="text-3xl font-bold text-gray-900">
            Chia sẻ từ chuyên gia
          </h2>
          <p class="text-gray-600 leading-relaxed">
            “Chỉ sau 4 tuần luyện tập cùng VietVoice, nhiều học viên đã tự tin
            thuyết trình và giao tiếp trôi chảy hơn. Tôi tin rằng bất kỳ ai cũng
            có thể cải thiện giọng nói nếu có phương pháp đúng.”
          </p>
          <!-- Video demo -->
          <div
            class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-lg"
          >
            <iframe
              class="w-full h-64 rounded-xl"
              src="https://www.youtube.com/embed/_Zau71WD4DM"
              title="Video chia sẻ"
              frameborder="0"
              allowfullscreen
            ></iframe>
          </div>
          <!-- Nút CTA -->
          <a
            href="#contact"
            class="inline-block bg-blue-600 text-white px-6 py-3 rounded-button font-semibold hover:bg-blue-700 transition"
          >
            Xem thêm chia sẻ
          </a>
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
            <i
              class="ri-user-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
            ></i>
            <input
              type="text"
              placeholder="Họ và tên"
              class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            />
          </div>
          <!-- Số điện thoại -->
          <div class="relative">
            <i
              class="ri-phone-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
            ></i>
            <input
              type="tel"
              placeholder="Số điện thoại"
              class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            />
          </div>
          <!-- Email -->
          <div class="relative">
            <i
              class="ri-mail-line absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"
            ></i>
            <input
              type="email"
              placeholder="Email"
              class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            />
          </div>
          <!-- Nội dung -->
          <div class="relative">
            <i class="ri-edit-line absolute left-3 top-5 text-gray-400"></i>
            <textarea
              placeholder="Mô tả vấn đề, yêu cầu của bạn..."
              rows="5"
              class="w-full border pl-10 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
            ></textarea>
          </div>
          <!-- Nút gửi -->
          <button
            type="submit"
            class="w-full bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-600 transition transform hover:scale-[1.02]"
          >
            Gửi ngay
          </button>
        </form>
      </div>
    </section>
@endsection
