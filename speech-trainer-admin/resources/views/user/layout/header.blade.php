<!-- Header -->
<header class="bg-white shadow-sm border-b border-gray-100">
    <div class="w-full px-6 py-4">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-3">
                <img src="{{ asset('storage/logo/logo.png') }}" alt="VietVoice Logo"
                    class="w-10 h-10 object-contain rounded-lg" />
                <h1 class="text-xl font-bold text-primary">VietVoice</h1>
            </div>

            <!-- Navigation -->
            <nav class="hidden md:flex items-center space-x-8">
                <!-- Trang chủ -->
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary transition-colors' }}">
                    Trang chủ
                </a>

                <!-- Về VietVoice -->
                <a href="{{ route('about') }}"
                    class="{{ request()->routeIs('about') ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary transition-colors' }}">
                    Về chúng tôi
                </a>

                <!-- Test AI Voice -->
                <a href="{{ route('user.courses.index') }}"
                    class="{{ request()->routeIs('user.courses.*') ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary transition-colors' }}">
                    Test AI Voice
                </a>

                <!-- Các sản phẩm -->
                <a href="{{ route('myproduct') }}"
                    class="{{ request()->routeIs('myproduct') ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary transition-colors' }}">
                    Các sản phẩm
                </a>

                <!-- Liên hệ -->
                <a href=""
                    class="{{ request()->routeIs('contact') ? 'text-primary font-semibold' : 'text-gray-600 hover:text-primary transition-colors' }}">
                    Liên hệ
                </a>


            </nav>

            <!-- Search + Profile -->
            <div class="flex items-center space-x-4">
                <div class="hidden md:flex items-center bg-gray-50 rounded-lg px-4 py-2 w-64">
                    <i class="ri-search-line text-gray-400 mr-2"></i>
                    <input type="text" placeholder="Tìm bài tập..."
                        class="bg-transparent border-none outline-none text-sm w-full" />
                </div>
                <div class="flex items-center space-x-2">
                    <div class="flex items-center bg-secondary/10 rounded-full px-3 py-1">
                        <i class="ri-fire-line streak-fire mr-1"></i>
                        <span class="text-sm font-semibold text-secondary">7</span>
                    </div>
                    <div class="relative">
                        <button id="profileToggle"
                            class="w-8 h-8 bg-primary rounded-full flex items-center justify-center focus:outline-none">
                            <span class="text-white text-sm font-semibold">A</span>
                        </button>

                        <div id="profileMenu"
                            class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg shadow-lg hidden z-50">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-sm font-semibold text-gray-800">Nguyễn Văn A</p>
                                <p class="text-xs text-gray-500">nguyenvana@example.com</p>
                            </div>
                            <ul class="py-2">
                                <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Hồ sơ cá
                                        nhân</a></li>
                                <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cài
                                        đặt</a></li>
                                <li><a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Đăng
                                        xuất</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
