<!doctype html>
<html lang="en" dir="ltr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
      @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
      body { font-family: 'Inter', sans-serif; }
    </style>
  </head>
  <body class="min-h-screen bg-gradient-to-b from-gray-900 via-gray-800 to-black text-gray-100">

    <!-- Navbar -->
    <nav class="w-full bg-white/5 backdrop-blur-lg border-b border-gray-700/40 shadow-lg sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

        <!-- Logo -->
        <a href="/" class="text-2xl font-bold tracking-wide bg-gradient-to-r from-teal-400 to-green-500 text-transparent bg-clip-text">
          MyApp
        

        <!-- Links -->
        <ul class="hidden md:flex items-center gap-8 text-gray-200">
          <li><a href="{{ route('admin.usersControl') }}"class="hover:text-teal-400 transition">users</a></li>
          <li><a href="{{ route('admin.dashboard') }}"  class="hover:text-teal-400 transition">home</a></li>
        </ul>

        <!-- Auth Buttons -->
        <div class="hidden md:flex items-center gap-4">
              <a href="{{ route('logout') }}" class="px-4 py-2 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">Logout</a>
        </div>

        <!-- Mobile Menu Icon -->
        <button id="menuBtn" class="md:hidden text-gray-200 hover:text-teal-400 transition text-2xl">☰</button>
      </div>


    <script>
      const menuBtn = document.getElementById('menuBtn');
      const mobileMenu = document.getElementById('mobileMenu');

      menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
      });
    </script>

  </body>
</html>
