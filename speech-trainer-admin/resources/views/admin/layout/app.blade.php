<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Admin Panel')</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

  <div class="flex min-h-screen">
    {{-- Sidebar --}}
    @include('admin.layout.sidebar')

    {{-- Nội dung chính --}}
    <div class="flex-1 flex flex-col">
      {{-- Header --}}
      <header class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-primary">Admin Dashboard</h1>
        <div class="flex items-center space-x-4">
          <span class="text-gray-600">Xin chào, Admin</span>
          <button class="px-3 py-1 bg-red-500 text-white rounded">Đăng xuất</button>
        </div>
      </header>

      {{-- Content --}}
      <main class="p-6 flex-1">
        @yield('content')
      </main>
    </div>
  </div>

</body>
</html>
