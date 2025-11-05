<!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
      <div class="max-w-6xl mx-auto px-6">
        <div class="grid md:grid-cols-4 gap-8">
          <div class="space-y-4">
            <div class="flex items-center space-x-3">
              <div
                class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center"
              >
                <i class="ri-mic-line text-white text-lg"></i>
              </div>
              <h3 class="text-xl font-bold">VietVoice</h3>
            </div>
            <p class="text-gray-400">
              Nền tảng luyện phát âm tiếng Việt hàng đầu với công nghệ AI tiên
              tiến.
            </p>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Sản phẩm</h4>
            <ul class="space-y-2 text-gray-400">
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Bài tập phát âm</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Chữa ngọng</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Luyện nói</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Ứng dụng mobile</a
                >
              </li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Hỗ trợ</h4>
            <ul class="space-y-2 text-gray-400">
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Trung tâm trợ giúp</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Liên hệ</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Câu hỏi thường gặp</a
                >
              </li>
              <li>
                <a href="#" class="hover:text-white transition-colors"
                  >Cộng đồng</a
                >
              </li>
            </ul>
          </div>
          <div>
            <h4 class="font-semibold mb-4">Kết nối</h4>
            <div class="flex space-x-4">
              <a
                href="#"
                class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors"
              >
                <i class="ri-facebook-fill text-lg"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors"
              >
                <i class="ri-youtube-fill text-lg"></i>
              </a>
              <a
                href="#"
                class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-gray-700 transition-colors"
              >
                <i class="ri-instagram-fill text-lg"></i>
              </a>
            </div>
          </div>
        </div>
        <div
          class="border-t border-gray-800 mt-12 pt-8 text-center text-gray-400"
        >
          <p>&copy; 2024 VietVoice. Tất cả quyền được bảo lưu.</p>
        </div>
      </div>
    </footer>
<script>
    const slider = document.getElementById("slider");
    const dots = document.querySelectorAll(".dot");
    let index = 0;

    function showSlide(i) {
      index = (i + 4) % 4;
      slider.style.transform = `translateX(-${index * 100}%)`;
      dots.forEach((d, j) => {
        d.classList.toggle("bg-white", j === index);
        d.classList.toggle("bg-white/50", j !== index);
      });
    }

    document.getElementById("prev").onclick = () => showSlide(index - 1);
    document.getElementById("next").onclick = () => showSlide(index + 1);
    dots.forEach((d, i) => (d.onclick = () => showSlide(i)));

    // Auto slide
    setInterval(() => showSlide(index + 1), 5000);
  </script>
  <script>
    const menuBtn = document.getElementById("menuBtn");
    const mobileMenu = document.getElementById("mobileMenu");
    menuBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  </script>
