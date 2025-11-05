<aside class="w-64 bg-gray-900 text-white flex flex-col min-h-screen">
  <div class="px-6 py-4 text-2xl font-bold border-b border-gray-700">
    Admin Panel
  </div>
  <nav class="flex-1 px-4 py-6 space-y-2">
    <a href="{{ route('admin.home') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      🏠 Trang chủ
    </a>
    <a href="{{ route('admin.courses.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      🎓 Quản lý khóa học
    </a>
    <a href="{{ route('admin.lessons.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      📚 Quản lý bài học
    </a>
    <a href="{{ route('admin.exercises.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      📝 Quản lý bài tập
    </a>
    {{-- <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      👥 Quản lý người dùng
    </a>
    <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">
      📊 Báo cáo
    </a> --}}
  </nav>
</aside>
